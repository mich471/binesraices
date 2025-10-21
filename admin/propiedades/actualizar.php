<?php

use App\Propiedad;
use Intervention\Image\ImageManagerStatic as Image;

require '../../includes/app.php';
$auth = estaAutenticado();

// validar la URL por id VALIDO
$id = $_GET['id'];
$id = filter_var($id, FILTER_VALIDATE_INT);

if (!$id) {
    header('location: /admin');
}

//Obtener los datos de la propiedad
$propiedad = Propiedad::find($id);

//debuguear($propiedad);

// consultar para obtener los vendedores
$consulta = "SELECT * FROM vendedores";
$resultado = mysqli_query($db, $consulta);

// Arreglos con mensajes de error
$errores = Propiedad::getErrores();

//ejecutar el codigo despues de que el usuario envie el formulario
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    //asignar los atributos
    $args = $_POST['propiedad'];
   
    $propiedad->sincronizar($args);

    //debuguear($propiedad);

    // Validacion
    $errores = $propiedad->validar();

     /** SUBIDA DE ARCHIVOS  **/
    //Generar un nombre unico
    $nombreImagen = md5(uniqid(rand(), true))  . ".jpg";

    /**setear imagen */
    //Realiza un resize a la imagen con intervention
    if ($_FILES['propiedad']['tmp_name']['imagen']) {
        $image = Image::make($_FILES['propiedad']['tmp_name']['imagen'])->fit(800, 600);
        $propiedad->setImagen($nombreImagen);
    }

    // Revisar que el arreglo de errores este vacio
    if (empty($errores)) {
    // Almacenar la imagen
    if ($_FILES['propiedad']['tmp_name']['imagen']){
        $image->save(CARPETA_IMAGENES . $nombreImagen);
    }
    $propiedad->guardar();
}
}

incluirTemplate('header');
?>

<main class="contenedor seccion">
    <h1>Actualizar Propiedad</h1>

    <a href="/admin" class="boton boton-verde">Volver</a>

    <?php foreach ($errores as $error) : ?>
        <div class="alerta error">
            <?php echo $error; ?>
        </div>
    <?php endforeach; ?>

    <form class="formulario" method="POST" enctype="multipart/form-data">
        <?php include '../../includes/templates/formulario_propiedaddes.php'; ?>

        <input type="submit" value="Actualizar Propiedad" class="boton boton-verde">
    </form>

</main>

<?php
incluirTemplate('footer');
?>
