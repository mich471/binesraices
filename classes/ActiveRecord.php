<?php

namespace App;

class ActiveRecord {

    // Base de datos
    protected static $db;

    // Este arreglo nos permite identificar que forma van a tener los datos para mapear el objeto que estamos creando en crear.php
    protected static $columnaDB = [];
    
    protected static $tabla = '';

    // Errores
    protected static $errores = [];

    // Definir la conexión a la base de datos
    public static function setDB($database)
    {
        self::$db = $database;
    }

    public function guardar()
    {
        if (!is_null($this->id)) {
            // Actualizar
            $this->actualizar();
        } else {
            // Creando un nuevo registro
            $this->crear();
        }
    }

    public function crear()
    {
        // Sanitizar datos
        $atributos = $this->sanitizarAtributos();

        // Insertar en la base de datos
        $query = "INSERT INTO " . static::$tabla . " (";
        $query .= join(', ', array_keys($atributos));
        $query .= ") VALUES ('";
        $query .= join("', '", array_values($atributos));
        $query .= "') ";

        $resultado = self::$db->query($query);

        if ($resultado) {
            // Redireccionar al usuario: sirve para que los usuarios no metan datos duplicados
            header('Location: /admin?resultado=1'); // funciona solo si no hay html previo
        }
    }

    public function actualizar()
    {
        // Sanitizar datos
        $atributos = $this->sanitizarAtributos();

        $valores = [];
        foreach ($atributos as $key => $value) {
            $valores[] = "{$key} = '" . static::$db->escape_string($value) . "'";
        }

        $query = "UPDATE " . static::$tabla . " SET ";
        $query .= join(', ', $valores);
        $query .= " WHERE id = '" . self::$db->escape_string($this->id) . "' ";
        $query .= "LIMIT 1";

        // Ejecutar la consulta
        $resultado = self::$db->query($query);

        if ($resultado) {
            // Redireccionar al usuario: sirve para que los usuarios no metan datos duplicados
            header('Location: /admin?resultado=2'); // funciona solo si no hay html previo
        }
    }

    // Eliminar un registro
    public function eliminar()
    {
        // Eliminar propiedad
        $query = "DELETE FROM " . static::$tabla . " WHERE id = '" . self::$db->escape_string($this->id) . "' LIMIT 1";

        $resultado = self::$db->query($query);
        if ($resultado) {
            $this->borrarImagen();
            header('Location: /admin?resultado=3'); // funciona solo si no hay html previo
        }
    }

    // Identificar y unir los atributos de BD
    public function atributos()
    {
        $atributos = [];
        foreach (static::$columnaDB as $columna) {
            if ($columna === 'id') continue; // ignoramos el id para pasar al siguiente elemento porque cuando vamos a crear un nuevo registro id no existe
            $atributos[$columna] = $this->$columna; // sintaxis para acceder a variables
        }
        return $atributos;
    }

    // Subida de archivos
    public function setImagen($imagen)
    {
        // Elimina la imagen previa
        if (!is_null($this->id)) {
            $this->borrarImagen();
        }
        // Asignar el atributo de imagen el nombre de la imagen
        if ($imagen) {
            $this->imagen = $imagen;
        }
    }

    // Elimina el archivo
    public function borrarImagen()
    {
        // Comprobar si existe el archivo
        $existeArchivo = file_exists(CARPETA_IMAGENES . $this->imagen);
        if ($existeArchivo) {
            unlink(CARPETA_IMAGENES . $this->imagen);
        }
    }

    public function sanitizarAtributos()
    {
        $atributos = $this->atributos(); // sintaxis para acceder a métodos
        $sanitizado = [];

        foreach ($atributos as $key => $value) {
            $sanitizado[$key] = static::$db->escape_string($value);
        }
        return $sanitizado;
    }

    // Validación
    public static function getErrores()
    {
        return static::$errores;
    }

    public function validar()
    {
       static::$errores = [];
        return static::$errores;
    }

    // Lista todas las propiedades
    public static function all()
    {
        $query = "SELECT * FROM " . static::$tabla;

        $resultado = self::consultarSQL($query);

        return $resultado;
    }

    //obtiene determinado nueero de registros
    public static function get($cantidad) {
        $query = "SELECT * FROM " . static::$tabla . " LIMIT " .$cantidad;

        //debuguear($query);

        $resultado = self::consultarSQL($query);

        return $resultado;
    }

    // Busca un registro por id
    public static function find($id)
    {
        $query = "SELECT * FROM " . static::$tabla . " WHERE id = ${id}";
        $resultado = self::consultarSQL($query);
        return array_shift($resultado);
    }

    public static function consultarSQL($query)
    {
        // Consultar la base de datos
        $resultado = self::$db->query($query);

        // Iterar los resultados
        $array = [];
        while ($registro = $resultado->fetch_assoc()) {
            $array[] = static::crearObjeto($registro);
        }

        // Liberar la memoria
        $resultado->free();

        // Retornar los resultados
        return $array;
    }

    protected static function crearObjeto($registro)
    {
        $objeto = new static;

        foreach ($registro as $key => $value) {
            if (property_exists($objeto, $key)) {
                $objeto->$key = $value;
            }
        }

        return $objeto;
    }

    // Sincroniza el objeto en memoria con los cambios realizados por el usuario
    public function sincronizar($args = [])
    {
        foreach ($args as $key => $value) {
            if (property_exists($this, $key) && !is_null($value)) {
                $this->$key = $value;
            }
        }
    }
}
