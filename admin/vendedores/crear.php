<?php

require '../../includes/app.php';

use App\Vendedor;

estaAutenticado();

$vendedor = new Vendedor;

// Arreglos con mensajes de error
$errores = Vendedor::getErrores();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    //Crear una nueva instancia
    $vendedor = new Vendedor($_POST['vendedor']);
    
    //valisar que no hayan campos vacios
    $errores = $vendedor->validar();

    //No hay errores
    if(empty($errores)) {
        $vendedor->guardar();
    }
     //Mensaje de exito o error
     if ($resultado) {
        // Redireccionar al usuario: sirve para que los usuarios no metan datos duplicados
        header('Location: /admin?resultado=1'); // funciona solo si no hay html previo
    }
}

incluirTemplate('header');

?>

<main class="contenedor seccion">
    <h1>Registar Vendedores</h1>

    <a href="/admin" class="boton boton-verde">Volver</a>

    <?php foreach ($errores as $error) : ?>
        <div class="alerta error">
            <?php echo $error; ?>
        </div>
    <?php endforeach; ?>

    <form class="formulario" method="POST" action="/admin/vendedores/crear.php" >
       <?php include '../../includes/templates/formulario_vendedores.php' ; ?>

        <input type="submit" value="Registrar Vendedor(a)" class="boton boton-verde">
    </form>

</main>

<?php
incluirTemplate('footer');
?>