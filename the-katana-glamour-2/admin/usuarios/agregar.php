<?php
session_start();

if(!isset($_SESSION["id"])){
    header("Location: ../login.php");
    exit();
}

require_once("../../database/conexion.php");

?>

<!DOCTYPE html>

<html lang="es">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1">

<title>Nuevo Usuario</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">

<link rel="stylesheet"
href="../../assets/css/style.css">

<style>

body{

background:#f4f4f4;

}

.sidebar{

position:fixed;

left:0;

top:0;

width:260px;

height:100vh;

background:#111;

padding:25px;

}

.sidebar h2{

color:#D4AF37;

margin-bottom:35px;

}

.sidebar a{

display:block;

padding:14px;

margin-bottom:10px;

color:white;

text-decoration:none;

border-radius:10px;

transition:.3s;

}

.sidebar a:hover{

background:#D4AF37;

color:#111;

}

.main{

margin-left:260px;

padding:35px;

}

.card{

border:none;

border-radius:18px;

box-shadow:0 8px 20px rgba(0,0,0,.08);

}

</style>

</head>

<body>

<div class="sidebar">

<h2>

Katana Admin

</h2>

<a href="../dashboard.php">

<i class="bi bi-speedometer2"></i>

Dashboard

</a>

<a href="index.php">

<i class="bi bi-people"></i>

Usuarios

</a>

<a href="../logout.php">

<i class="bi bi-box-arrow-right"></i>

Cerrar sesión

</a>

</div>

<div class="main">

<div class="card">

<div class="card-header bg-dark text-white">

<h3>

Nuevo Usuario

</h3>

</div>

<div class="card-body">

<form
action="guardar.php"
method="POST">

<div class="row">

<div class="col-md-6 mb-3">

<label>

Nombre Completo

</label>

<input
type="text"
name="nombre"
class="form-control"
required>

</div>

<div class="col-md-6 mb-3">

<label>

Correo

</label>

<input
type="email"
name="correo"
class="form-control"
required>

</div>

<div class="col-md-6 mb-3">

<label>

Contraseña

</label>

<input
type="password"
name="password"
class="form-control"
required>

</div>

<div class="col-md-6 mb-3">

<label>

Rol

</label>

<select
name="rol"
class="form-select">

<option value="Administrador">

Administrador

</option>

<option value="Empleado">

Empleado

</option>

</select>

</div>

<div class="col-md-6 mb-3">

<label>

Estado

</label>

<select
name="estado"
class="form-select">

<option value="1">

Activo

</option>

<option value="0">

Inactivo

</option>

</select>

</div>

<div class="col-md-6 mb-3">

<label>

Teléfono

</label>

<input
type="text"
name="telefono"
class="form-control">

</div>

<div class="col-md-12 mb-3">

<label>

Dirección

</label>

<textarea
name="direccion"
class="form-control"
rows="3"></textarea>

</div>

<hr>

<div class="col-md-6">

<a
href="index.php"
class="btn btn-secondary w-100">

<i class="bi bi-arrow-left"></i>

Cancelar

</a>

</div>

<div class="col-md-6">

<button
type="submit"
class="btn btn-warning w-100">

<i class="bi bi-save"></i>

Guardar Usuario

</button>

</div>

</div>

</form>

</div>

</div>

</div>

</body>

</html>