<?php
session_start();

if(!isset($_SESSION['admin'])){

header('Location: ../login.php');
exit();

}

include("../conexion.php");

$id = $_GET['id'];

$sql = "SELECT * FROM cursos WHERE id = $id";

$resultado = mysqli_query($conexion, $sql);

$fila = mysqli_fetch_assoc($resultado);

if($_POST){

    $nombre_curso = $_POST['nombre_curso'];
    $docente = $_POST['docente'];

    $update = "UPDATE cursos SET

    nombre_curso='$nombre_curso',
    docente='$docente'

    WHERE id=$id";

    mysqli_query($conexion, $update);

    echo "
    <script>
    alert('Curso actualizado correctamente');
    window.location='listar.php';
    </script>
    ";

}
?>

<!DOCTYPE html>
<html lang="es">
<head>

<meta charset="UTF-8">

<title>Editar Curso</title>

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

Editar Curso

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
value="<?= $fila['nombre_curso'] ?>"
required>

</div>

<div class="mb-3">

<label class="form-label">
Docente
</label>

<input type="text"
name="docente"
class="form-control"
value="<?= $fila['docente'] ?>"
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