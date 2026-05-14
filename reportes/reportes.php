<?php
session_start();

if(!isset($_SESSION['admin'])){

header('Location: ../login.php');

}

include("../conexion.php");

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- DataTables -->
    <link rel="stylesheet"
    href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">

    <meta charset="UTF-8">

    <title>Reportes</title>

    <link rel="stylesheet"
          href="../css/estilos.css">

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

<h1>Reportes del Sistema</h1>

<!-- ================================================= -->
<!-- REPORTE 1 -->
<!-- ================================================= -->

<h2>
    1. Cantidad de estudiantes por carrera
</h2>

<?php

$sql1 = "SELECT

carrera,
COUNT(*) AS total

FROM estudiantes

GROUP BY carrera";

$resultado1 = mysqli_query($conexion, $sql1);

?>

<table id="tabla4" class="table table-striped table-hover">

<thead>
<tr>
    <th>Carrera</th>
    <th>Total Estudiantes</th>
</tr>
</thead>

<tbody>
<?php while($fila = mysqli_fetch_assoc($resultado1)){ ?>

<tr>

    <td>
        <?= $fila['carrera'] ?>
    </td>

    <td>
        <?= $fila['total'] ?>
    </td>

</tr>

<?php } ?>

</tbody>

</table>

<br><br>

<!-- ================================================= -->
<!-- REPORTE 2 -->
<!-- ================================================= -->

<h2>
    2. Cantidad de estudiantes inscritos por curso
</h2>

<?php

$sql2 = "SELECT

c.nombre_curso,
COUNT(i.estudiante_id) AS total_estudiantes

FROM cursos c

LEFT JOIN inscripciones i
ON c.id = i.curso_id

GROUP BY c.nombre_curso";

$resultado2 = mysqli_query($conexion, $sql2);

?>

<table id="tabla5" class="table table-striped table-hover">

<thead>
<tr>
    <th>Curso</th>
    <th>Total Estudiantes</th>
</tr>
</thead>

<tbody>

<?php while($fila = mysqli_fetch_assoc($resultado2)){ ?>

<tr>

    <td><?= $fila['nombre_curso'] ?></td>

    <td><?= $fila['total_estudiantes'] ?></td>

</tr>

<?php } ?>

</tbody>

</table>

<br><br>

<!-- ================================================= -->
<!-- REPORTE 3 -->
<!-- ================================================= -->

<h2>
    3. Curso con mayor número de estudiantes
</h2>

<?php

$sql3 = "SELECT

c.nombre_curso,
COUNT(i.estudiante_id) AS total

FROM cursos c

INNER JOIN inscripciones i
ON c.id = i.curso_id

GROUP BY c.nombre_curso

ORDER BY total DESC

LIMIT 1";

$resultado3 = mysqli_query($conexion, $sql3);

$fila3 = mysqli_fetch_assoc($resultado3);

?>

<table id="tabla6" class="table table-striped table-hover">

<thead>
<tr>
    <th>Curso</th>
    <th>Total Estudiantes</th>
</tr>
</thead>

<tbody>

<tr>

    <td><?= $fila3['nombre_curso'] ?></td>

    <td><?= $fila3['total'] ?></td>

</tr>

</tbody>

</table>

<br><br>

<!-- ================================================= -->
<!-- REPORTE 4 -->
<!-- ================================================= -->

<h2>
    4. Lista completa de inscripciones
</h2>

<?php

$sql4 = "SELECT

e.nombre,
e.apellido,
c.nombre_curso

FROM inscripciones i

INNER JOIN estudiantes e
ON i.estudiante_id = e.id

INNER JOIN cursos c
ON i.curso_id = c.id";

$resultado4 = mysqli_query($conexion, $sql4);

?>

<table id="tabla7" class="table table-striped table-hover">

<thead>

<tr>
    <th>Nombre</th>
    <th>Apellido</th>
    <th>Curso</th>
</tr>

</thead>

<tbody>

<?php while($fila = mysqli_fetch_assoc($resultado4)){ ?>

<tr>

    <td>
        <?= $fila['nombre'] ?>
    </td>

    <td>
        <?= $fila['apellido'] ?>
    </td>

    <td>
        <?= $fila['nombre_curso'] ?>
    </td>

</tr>

<?php } ?>

</tbody>

</table>

<br><br>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>

<script src="../js/app.js"></script>

</body>
</html>