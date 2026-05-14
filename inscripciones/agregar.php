<?php
session_start();

if(!isset($_SESSION['admin'])){

header('Location: ../login.php');

}

include("../conexion.php");

$estudiantes = mysqli_query($conexion,
"SELECT * FROM estudiantes");

$cursos = mysqli_query($conexion,
"SELECT * FROM cursos");

if($_POST){

    $estudiante_id = $_POST['estudiante_id'];
    $curso_id = $_POST['curso_id'];

    $sql = "INSERT INTO inscripciones
    (estudiante_id, curso_id)

    VALUES
    ('$estudiante_id','$curso_id')";

    mysqli_query($conexion, $sql);

    echo "
    <script>
    alert('Inscripción realizada correctamente');
    window.location='listar.php';
    </script>
    ";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>

<meta charset="UTF-8">

<title>Nueva Inscripción</title>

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

<div class="card-header bg-danger text-white">

<h3>

<i class="bi bi-journal-check"></i>

Nueva Inscripción

</h3>

</div>

<div class="card-body p-4">

<form method="POST">

<div class="mb-3">

<label class="form-label">
Estudiante
</label>

<select name="estudiante_id"
class="form-select"
required>

<option value="">
Seleccione un estudiante
</option>

<?php while($e = mysqli_fetch_assoc($estudiantes)){ ?>

<option value="<?= $e['id'] ?>">

<?= "{$e['nombre']} {$e['apellido']}" ?>

</option>

<?php } ?>

</select>

</div>

<div class="mb-3">

<label class="form-label">
Curso
</label>

<select name="curso_id"
class="form-select"
required>

<option value="">
Seleccione un curso
</option>

<?php while($c = mysqli_fetch_assoc($cursos)){ ?>

<option value="<?= $c['id'] ?>">

<?= $c['nombre_curso'] ?>

</option>

<?php } ?>

</select>

</div>

<div class="d-flex gap-2">

<button class="btn btn-danger">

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