<?php

require '../../includes/app.php';

use App\Vendedor;

estaAutenticado();

// validar la URL por id VALIDO
$id = $_GET['id'];
$id = filter_var($id, FILTER_VALIDATE_INT);

if (!$id) {
    header('location: /admin');
}

//Obtener los datos del vendedor
$vendedor = Vendedor::find($id);

//debuguear($vendedor);
// Arreglos con mensajes de error
$errores = Vendedor::getErrores();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    //asignar los atributos
    $args = $_POST['vendedor'];

    // sincronizar objeto memoria con lo que el usuario escribio
    $vendedor->sincronizar($args);

    // Validacion
    $errores = $vendedor->validar();

    if (empty($errores)) {
        // Almacenar lo datos
        $vendedor->guardar();
    }
}

incluirTemplate('header');

?>

<main class="contenedor seccion">
    <h1>Actualizar Vendedor(a)</h1>

    <a href="/admin" class="boton boton-verde">Volver</a>

    <?php foreach ($errores as $error) : ?>
        <div class="alerta error">
            <?php echo $error; ?>
        </div>
    <?php endforeach; ?>

    <form class="formulario" method="POST">
       <?php include '../../includes/templates/formulario_vendedores.php' ; ?>

        <input type="submit" value="Guardar Cambios" class="boton boton-verde">
    </form>

</main>

<?php
incluirTemplate('footer');
?>