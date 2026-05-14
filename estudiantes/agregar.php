<?php
session_start();

if(!isset($_SESSION['admin'])){

header('Location: ../login.php');

}

include("../conexion.php");

if($_POST){

    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $edad = $_POST['edad'];
    $carrera = $_POST['carrera'];

    $sql = "INSERT INTO estudiantes
    (nombre, apellido, edad, carrera)

    VALUES
    ('$nombre','$apellido','$edad','$carrera')";

    mysqli_query($conexion, $sql);

    echo "
    <script>
    alert('Estudiante agregado correctamente');
    window.location='listar.php';
    </script>
    ";
}

?>

<!DOCTYPE html>
<html>
<head>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- DataTables -->
    <link rel="stylesheet"
    href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">

    <title>Agregar</title>

    <link rel="stylesheet" href="../css/estilos.css">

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

<div class="card-header bg-primary text-white">

<h3>
<i class="bi bi-person-plus-fill"></i>
Agregar Estudiante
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
    required>

    </div>

    <div class="mb-3">

    <label class="form-label">
    Apellido
    </label>

    <input type="text"
    name="apellido"
    class="form-control"
    required>

    </div>

    <div class="mb-3">

    <label class="form-label">
    Edad
    </label>

    <input type="number"
    name="edad"
    class="form-control"
    required>

    </div>

    <div class="mb-3">

    <label class="form-label">
    Carrera
    </label>

    <input type="text"
    name="carrera"
    class="form-control"
    required>

    </div>

    <div class="d-flex gap-2">

    <button class="btn btn-primary">

    <i class="bi bi-save-fill"></i>

    Guardar

    </button>

    <a href="listar.php"
    class="btn btn-secondary">

    <i class="bi bi-arrow-left"></i>

    Volver

    </a>

    </div>

</form>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>

<script src="../js/app.js"></script>

</body>
</html>