<?php
session_start();

if(!isset($_SESSION['admin'])){

header('Location: ../login.php');

}

include("../conexion.php");

if($_POST){

    $nombre_curso = $_POST['nombre_curso'];
    $docente = $_POST['docente'];

    $sql = "INSERT INTO cursos
    (nombre_curso, docente)

    VALUES
    ('$nombre_curso','$docente')";

    mysqli_query($conexion, $sql);

    echo "
    <script>
    alert('Curso agregado correctamente');
    window.location='listar.php';
    </script>
    ";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>

<meta charset="UTF-8">

<title>Agregar Curso</title>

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

<div class="card-header bg-success text-white">

<h3>

<i class="bi bi-book-fill"></i>

Agregar Curso

</h3>

</div>

<div class="card-body p-4">

<form method="POST">

<div class="mb-3">

<label class="form-label">
Nombre del Curso
</label>

<input type="text"
name="nombre_curso"
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label">
Docente
</label>

<input type="text"
name="docente"
class="form-control"
required>

</div>

<div class="d-flex gap-2">

<button class="btn btn-success">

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

</div>

</div>

</div>

</div>

</div>

</body>
</html>