<?php
session_start();

if(!isset($_SESSION['admin'])){

header('Location: ../login.php');
exit();

}

include("../conexion.php");

$id = $_GET['id'];

$sql = "SELECT * FROM estudiantes WHERE id = $id";

$resultado = mysqli_query($conexion, $sql);

$fila = mysqli_fetch_assoc($resultado);

if($_POST){

    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $edad = $_POST['edad'];
    $carrera = $_POST['carrera'];

    $update = "UPDATE estudiantes SET

    nombre='$nombre',
    apellido='$apellido',
    edad='$edad',
    carrera='$carrera'

    WHERE id=$id";

    mysqli_query($conexion, $update);

    echo "
    <script>
    alert('Estudiante actualizado correctamente');
    window.location='listar.php';
    </script>
    ";

}
?>

<!DOCTYPE html>
<html lang="es">
<head>

<meta charset="UTF-8">

<title>Editar Estudiante</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link rel="stylesheet"
href="../css/estilos.css">

<script>

if(localStorage.getItem('modo') === 'oscuro'){

    document.documentElement.classList.add('dark-mode');

}

</script>

</head>
<body>

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-6">

<div class="card shadow-lg border-0 rounded-4">

<div class="card-header bg-warning text-dark">

<h3>

<i class="bi bi-pencil-square"></i>

Editar Estudiante

</h3>

</div>

<div class="card-body p-4">

<form method="POST">

<div class="mb-3">

<label class="form-label">
Nombre
</label>

<input type="text"
name="nombre"
class="form-control"
value="<?= $fila['nombre'] ?>"
required>

</div>

<div class="mb-3">

<label class="form-label">
Apellido
</label>

<input type="text"
name="apellido"
class="form-control"
value="<?= $fila['apellido'] ?>"
required>

</div>

<div class="mb-3">

<label class="form-label">
Edad
</label>

<input type="number"
name="edad"
class="form-control"
value="<?= $fila['edad'] ?>"
required>

</div>

<div class="mb-3">

<label class="form-label">
Carrera
</label>

<input type="text"
name="carrera"
class="form-control"
value="<?= $fila['carrera'] ?>"
required>

</div>

<div class="d-flex gap-2">

<button class="btn btn-warning">

<i class="bi bi-check-circle-fill"></i>

Actualizar

</button>

<a href="listar.php"
class="btn btn-secondary">

<i class="bi bi-arrow-left"></i>

Volver

</a>

</div>

</form>

</div>

</div>

</div>

</div>

</div>

</body>
</html>