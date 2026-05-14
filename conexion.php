<?php

$servidor = "127.0.0.1";
$usuario = "root";
$password = "";
$bd = "instituto";
$puerto = 33065;

$conexion = mysqli_connect(
    $servidor,
    $usuario,
    $password,
    $bd,
    $puerto
);

if(!$conexion){

    die("Error de conexión: " . mysqli_connect_error());

}

?>