<?php
session_start();

if(!isset($_SESSION['admin'])){

header('Location: ../login.php');

}

include("../conexion.php");

$sql = "SELECT * FROM estudiantes";
$resultado = mysqli_query($conexion, $sql);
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

    <title>Estudiantes</title>

    <link rel="stylesheet" href="../css/estilos.css">

    <script>

if(localStorage.getItem('modo') === 'oscuro'){

    document.documentElement.classList.add('dark-mode');

}

</script>

</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">

<div class="container-fluid">

<a class="navbar-brand" href="../index.php">
    <i class="bi bi-mortarboard-fill"></i>
    Instituto
</a>

<button class="navbar-toggler"
        data-bs-toggle="collapse"
        data-bs-target="#menu">

<span class="navbar-toggler-icon"></span>

</button>

<div class="collapse navbar-collapse" id="menu">

<ul class="navbar-nav me-auto">

<li class="nav-item">
<a class="nav-link" href="../estudiantes/listar.php">
<i class="bi bi-people-fill"></i>
Estudiantes
</a>
</li>

<li class="nav-item">
<a class="nav-link" href="../cursos/listar.php">
<i class="bi bi-book-fill"></i>
Cursos
</a>
</li>

<li class="nav-item">
<a class="nav-link" href="../inscripciones/listar.php">
<i class="bi bi-journal-check"></i>
Inscripciones
</a>
</li>

<li class="nav-item">
<a class="nav-link" href="../reportes/reportes.php">
<i class="bi bi-bar-chart-fill"></i>
Reportes
</a>
</li>

</ul>

<div class="d-flex gap-2">

<button onclick="modoOscuro()"
        class="btn btn-outline-light">

<i class="bi bi-moon-stars-fill"></i>

</button>

<a href="../index.php"
class="btn btn-secondary mb-1">

<i class="bi bi-arrow-left"></i>
Volver al Inicio

</a>

<a href="../logout.php"
class="btn btn-danger">

<i class="bi bi-box-arrow-right"></i>

Cerrar Sesión

</a>
</div>

</div>

</div>

</nav>

<div class="container">

<h1>Estudiantes</h1>

<a href="agregar.php"
class="btn btn-primary mb-3">

<i class="bi bi-plus-circle"></i>
Agregar Estudiante

</a>

<table id="tabla1" class="table table-striped table-hover">

<thead>

<tr>
    <th>ID</th>
    <th>Nombre</th>
    <th>Apellido</th>
    <th>Edad</th>
    <th>Carrera</th>
    <th>Acciones</th>
</tr>

</thead>

<tbody>

<?php while($fila = mysqli_fetch_assoc($resultado)){ ?>

<tr>

    <td><?= $fila['id'] ?></td>
    <td><?= $fila['nombre'] ?></td>
    <td><?= $fila['apellido'] ?></td>
    <td><?= $fila['edad'] ?></td>
    <td><?= $fila['carrera'] ?></td>

    <td>

        <a href="editar.php?id=<?= $fila['id'] ?>"
        class="btn btn-warning btn-sm">

        <i class="bi bi-pencil-square"></i>

        Editar

        </a>

        <a href="eliminar.php?id=<?= $fila['id'] ?>"
        class="btn btn-danger btn-sm"
        onclick="return confirm('¿Seguro que deseas eliminar este registro?')">

        <i class="bi bi-trash-fill"></i>

        Eliminar

        </a>

    </td>

</tr>

<?php } ?>

</tbody>

</table>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>

<script src="../js/app.js"></script>

</body>
</html>