<?php 

function conectarDB() : mysqli  { /* mysqli indica que nos va retornar una conexion de mysqli */
    $db = new mysqli('localhost', 'root', 'ZAQ!2wsx', 'bienesraices_crud');

    if(!$db) {
        echo "Error no se pudo conectar";
        exit; // detener la condiciopn del codigo en caso de que no pueda conectarse
    } 

    return $db; 
    
}
