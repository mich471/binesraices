<?php

namespace App;

class Propiedad extends ActiveRecord
{
    protected static $tabla = 'propiedades';
    protected static $columnaDB = ['id', 'titulo', 'precio', 'imagen', 'descripcion', 'habitaciones', 'wc', 'estacionamiento', 'creado', 'vendedores_id'];

    public $id;
    public $titulo;
    public $precio;
    public $imagen;
    public $descripcion;
    public $habitaciones;
    public $wc;
    public $creado;
    public $estacionamiento;
    public $vendedores_id;

    public function __construct($args = [])
    {
        $this->id = $args['id'] ?? NULL;
        $this->titulo = $args['titulo'] ?? '';
        $this->precio = $args['precio'] ?? '';
        $this->imagen = $args['imagen'] ?? '';
        $this->descripcion = $args['descripcion'] ?? '';
        $this->habitaciones = $args['habitaciones'] ?? '';
        $this->wc = $args['wc'] ?? '';
        $this->creado = date('Y/m/d');
        $this->estacionamiento = $args['estacionamiento'] ?? '';
        $this->vendedores_id = $args['vendedores_id'] ?? '';
    }

    public function validar()
    {
        if (!$this->titulo) {
            static::$errores[] = "Debes añadir un título";
        }

        if (!$this->precio) {
            static::$errores[] = "El precio es obligatorio";
        }

        if (strlen($this->descripcion) < 50) {
            static::$errores[] = "La descripción es obligatoria y debe tener 50 caracteres";
        }

        if (!$this->habitaciones) {
            static::$errores[] = "El número de habitaciones es obligatorio";
        }

        if (!$this->wc) {
            static::$errores[] = "El número de baños es obligatorio";
        }

        if (!$this->estacionamiento) {
            static::$errores[] = "El número de estacionamientos es obligatorio";
        }

        if (!$this->vendedores_id) {
            static::$errores[] = "Elige un vendedor";
        }

        if (!$this->imagen) {
            static::$errores[] = "La imagen de la propiedad es obligatoria";
        }

        return static::$errores;
    }
}
