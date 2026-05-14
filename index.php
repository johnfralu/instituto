<?php
session_start();

if(!isset($_SESSION['admin'])){

header('Location: login.php');

}

include('conexion.php');

$estudiantes = mysqli_fetch_assoc(
mysqli_query($conexion,
"SELECT COUNT(*) total FROM estudiantes"));

$cursos = mysqli_fetch_assoc(
mysqli_query($conexion,
"SELECT COUNT(*) total FROM cursos"));

$inscripciones = mysqli_fetch_assoc(
mysqli_query($conexion,
"SELECT COUNT(*) total FROM inscripciones"));
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<title>Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link rel="stylesheet" href="css/estilos.css">

<script>

if(localStorage.getItem('modo') === 'oscuro'){

    document.documentElement.classList.add('dark-mode');

}

</script>

</head>
<body>

<nav class="navbar navbar-dark bg-dark">
<div class="container-fluid">

<a class="navbar-brand">
<i class="bi bi-mortarboard-fill"></i>
Sistema Instituto
</a>

<div class="d-flex gap-2">

<button onclick="modoOscuro()"
        class="btn btn-outline-light">

<i class="bi bi-moon-stars-fill"></i>

</button>

<a href="logout.php"
class="btn btn-danger">

<i class="bi bi-box-arrow-right"></i>

Cerrar Sesión

</a>
</div>

</div>
</nav>
<div class="container mt-5">

<div class="row">

<div class="col-md-4">
<div class="card card-dashboard bg-primary text-white p-4">

<div class="card-icon">
<i class="bi bi-people-fill"></i>
</div>

<h2><?= $estudiantes['total'] ?></h2>
<p>Estudiantes</p>

<a href="estudiantes/listar.php"
class="btn btn-light">
Ver
</a>

</div>
</div>

<div class="col-md-4">
<div class="card card-dashboard bg-success text-white p-4">

<div class="card-icon">
<i class="bi bi-book-fill"></i>
</div>

<h2><?= $cursos['total'] ?></h2>
<p>Cursos</p>

<a href="cursos/listar.php"
class="btn btn-light">
Ver
</a>

</div>
</div>

<div class="col-md-4">
<div class="card card-dashboard bg-danger text-white p-4">

<div class="card-icon">
<i class="bi bi-journal-check"></i>
</div>

<h2><?= $inscripciones['total'] ?></h2>
<p>Inscripciones</p>

<a href="inscripciones/listar.php"
class="btn btn-light">
Ver
</a>

</div>
</div>

</div>

</div>

<script src="js/app.js"></script>

</body>
</html>