<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

include('conexion.php');

if($_POST){

    $usuario = $_POST['usuario'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM usuarios
    WHERE usuario='$usuario'
    AND password='$password'";

    $resultado = mysqli_query($conexion,$sql);

    if(mysqli_num_rows($resultado)>0){

        $_SESSION['admin']=$usuario;

        header('Location: index.php');
        exit();

    }else{

        $error = "Usuario o contraseña incorrectos";

    }

}

?>

<!DOCTYPE html>
<html lang="es">
<head>

<meta charset="UTF-8">

<title>Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

body{
    background: linear-gradient(135deg,#0d6efd,#6610f2);
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

.login-card{
    width: 100%;
    max-width: 400px;
    border: none;
    border-radius: 20px;
    overflow: hidden;
}

.login-header{
    background: #212529;
    color: white;
    text-align: center;
    padding: 30px;
}

.login-header i{
    font-size: 60px;
}

.card-body{
    padding: 35px;
}

.btn-login{
    border-radius: 10px;
    padding: 10px;
    font-weight: bold;
}

.form-control{
    border-radius: 10px;
    padding: 12px;
}

</style>

<script>

if(localStorage.getItem('modo') === 'oscuro'){

    document.documentElement.classList.add('dark-mode');

}

</script>

</head>
<body>

<div class="card shadow-lg login-card">

<div class="login-header">

<i class="bi bi-mortarboard-fill"></i>

<h2 class="mt-3">
Sistema Instituto
</h2>

<p>
Inicio de sesión administrador
</p>

</div>

<div class="card-body">

<?php if(isset($error)){ ?>

<div class="alert alert-danger">

<i class="bi bi-exclamation-triangle-fill"></i>

<?= $error ?>

</div>

<?php } ?>

<form method="POST">

<div class="mb-3">

<label class="form-label">
Usuario
</label>

<div class="input-group">

<span class="input-group-text">
<i class="bi bi-person-fill"></i>
</span>

<input type="text"
name="usuario"
class="form-control"
placeholder="Ingrese usuario"
required>

</div>

</div>

<div class="mb-3">

<label class="form-label">
Contraseña
</label>

<div class="input-group">

<span class="input-group-text">
<i class="bi bi-lock-fill"></i>
</span>

<input type="password"
name="password"
class="form-control"
placeholder="Ingrese contraseña"
required>

</div>

</div>

<button class="btn btn-primary w-100 btn-login">

<i class="bi bi-box-arrow-in-right"></i>

Ingresar

</button>

</form>

</div>

</div>

</body>
</html>