<?php
session_start();

if(!isset($_SESSION['admin'])){

header('Location: ../login.php');

}

include("../conexion.php");

$id = $_GET['id'];

$sql = "DELETE FROM inscripciones
WHERE id = $id";

mysqli_query($conexion, $sql);

    echo "
    <script>
    alert('Inscripción eliminada correctamente');
    window.location='listar.php';
    </script>
    ";