<?php
//Importar la cionexion
require 'includes/config/database.php';
$db = conectarDB();

// Crear un email y pasword
$email = "correo@correo.com";
$password = "12345";

$passwordHas = password_hash($password, PASSWORD_DEFAULT);

var_dump($passwordHas);

//Qury para crear el usuario 
$query = "INSERT INTO usuarios (email, password) VALUES ('${email}', '${passwordHas}');";

//echo $query;

//Agregando a la base de datos
mysqli_query($db, $query);