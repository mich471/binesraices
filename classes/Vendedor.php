<?php

namespace App;

class Vendedor extends ActiveRecord 
{
    protected static $tabla = 'vendedores';
    protected static $columnaDB = ['id', 'nombre', 'apellido', 'telefono'];

    public $id;
    public $nombre;
    public $apellido;
    public $telefono;

    public function __construct($args = [])
    {
        $this->id = $args['id'] ?? NULL;
        $this->nombre = $args['nombre'] ?? '';
        $this->apellido = $args['apellido'] ?? '';
        $this->telefono = $args['telefono'] ?? '';
    }

    public function validar()
    {
        if (!$this->nombre) {
            self::$errores[] = "El nombre es obligatorio"; 
        }
        if (!$this->apellido) {
            self::$errores[] = "El apellido es obligatorio"; 
        }
        // if (!$this->telefono) {
        //     self::$errores[] = "El Telefono es obligatorio"; 
        // }

        if (!preg_match('/^\d{10}$/', $this->telefono)) {
            self::$errores[] = "Ingresa un numero de celular correcto";
        }
        
        return self::$errores;
    }
}
