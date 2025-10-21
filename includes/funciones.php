<?php

define('TEMPLATE_URL', __DIR__ . '/templates');
define('FUNCIONES_URL', __DIR__ . 'funciones.php');
define('CARPETA_IMAGENES', __DIR__ .'/../imagenes/');

function incluirTemplate( string $nombre, bool $inicio = false) {
    include TEMPLATE_URL . "/${nombre}.php"; // realiza el llamado al template
}

function estaAutenticado() {
    session_start();

    $aut = $_SESSION['login'];
    
    if (!$aut) {
        header('Location: /');
    }
}

function debuguear($variable) {
    echo "<pre>";
    var_dump($variable);
    echo "</pre>";
    exit;
}

//escapa / Sanitizar el Html
function s($html) {
    $s = htmlspecialchars($html);
    return $s;
}

function validarTipoContenido($tipo) {
    $tipos =['vendedor', 'propiedad'];

    return in_array($tipo, $tipos);
}


//muestra los mensajes 
function mostrarNotificacion ($codigo) {
    $mensaje = '';

    switch ($codigo) {
        case 1:     
            $mensaje = 'Creado correctamente';
            break;
        
        case 2:     
            $mensaje = 'Actualizado correctamente';
            break;
        
        case 3:     
            $mensaje = 'Eliminado correctamente';
            break;    
        
        default:
           $mensaje = false;
            break;
    }
    return $mensaje;
}