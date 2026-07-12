<?php
session_start();

if(!isset($_SESSION["id"])){
    header("Location: ../login.php");
    exit();
}

require_once("../../database/conexion.php");

$sql="SELECT *
FROM usuarios
ORDER BY id DESC";

$usuarios=mysqli_query($conexion,$sql);

?>

<!DOCTYPE html>

<html lang="es">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1">

<title>Usuarios</title>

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

<a href="../productos/index.php">

<i class="bi bi-box-seam"></i>

Productos

</a>

<a href="../pedidos/index.php">

<i class="bi bi-receipt"></i>

Pedidos

</a>

<a href="../configuracion/index.php">

<i class="bi bi-gear"></i>

Configuración

</a>

<a href="index.php">

<i class="bi bi-people"></i>

Usuarios

</a>

<a href="../logout.php">

<i class="bi bi-box-arrow-right"></i>

Salir

</a>

</div>

<div class="main">

<div class="card">

<div class="card-header bg-dark text-white">

<div class="row">

<div class="col-md-6">

<h3>

Usuarios del Sistema

</h3>

</div>

<div class="col-md-6 text-end">

<a
href="agregar.php"
class="btn btn-warning">

<i class="bi bi-plus-circle"></i>

Nuevo Usuario

</a>

</div>

</div>

</div>

<div class="card-body">

<table class="table table-hover table-bordered">

<thead class="table-dark">

<tr>

<th>ID</th>

<th>Nombre</th>

<th>Correo</th>

<th>Rol</th>

<th>Estado</th>

<th>Fecha</th>

<th>Acciones</th>

</tr>

</thead>

<tbody>

<?php

while($fila=mysqli_fetch_assoc($usuarios)){

?>

<tr>

<td>

<?= $fila["id"] ?>

</td>

<td>

<?= $fila["nombre"] ?>

</td>

<td>

<?= $fila["correo"] ?>

</td>

<td>

<?php

if($fila["rol"]=="Administrador"){

?>

<span class="badge bg-primary">

Administrador

</span>

<?php

}else{

?>

<span class="badge bg-secondary">

Empleado

</span>

<?php

}

?>

</td>

<td>

<?php

if($fila["estado"]==1){

?>

<span class="badge bg-success">

Activo

</span>

<?php

}else{

?>

<span class="badge bg-danger">

Inactivo

</span>

<?php

}

?>

</td>

<td>

<?= date("d/m/Y",strtotime($fila["fecha"])) ?>

</td>

<td>

<div class="btn-group">

<a
href="editar.php?id=<?= $fila["id"] ?>"
class="btn btn-warning btn-sm">

<i class="bi bi-pencil-square"></i>

</a>

<a
href="eliminar.php?id=<?= $fila["id"] ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('¿Desea eliminar este usuario?');">

<i class="bi bi-trash"></i>

</a>

</div>

</td>

</tr>

<?php

}

?>

</tbody>

<tfoot>

<tr>

<th colspan="7">

Total de usuarios:

<?= mysqli_num_rows($usuarios) ?>

</th>

</tr>

</tfoot>

</table>

<hr>

<a
href="../dashboard.php"
class="btn btn-secondary">

<i class="bi bi-arrow-left"></i>

Volver al Dashboard

</a>

</div>

</div>

</div>

</body>

</html>

<?php

mysqli_close($conexion);

?>