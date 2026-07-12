<?php
session_start();

require_once("database/conexion.php");

if(!isset($_SESSION["favoritos"])){

$_SESSION["favoritos"]=[];

}

if(isset($_GET["agregar"])){

$id=intval($_GET["agregar"]);

if(!in_array($id,$_SESSION["favoritos"])){

$_SESSION["favoritos"][]=$id;

}

header("Location:favoritos.php");

exit();

}

if(isset($_GET["eliminar"])){

$id=intval($_GET["eliminar"]);

$clave=array_search($id,$_SESSION["favoritos"]);

if($clave!==false){

unset($_SESSION["favoritos"][$clave]);

}

header("Location:favoritos.php");

exit();

}

?>

<!DOCTYPE html>

<html lang="es">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width,initial-scale=1">

<title>Favoritos</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">

<style>

body{

background:#f5f5f5;

}

.card{

border:none;

border-radius:15px;

box-shadow:0 8px 20px rgba(0,0,0,.08);

transition:.3s;

}

.card:hover{

transform:translateY(-5px);

}

.card img{

height:260px;

object-fit:cover;

}

.precio{

font-size:24px;

font-weight:bold;

color:#D4AF37;

}

</style>

</head>

<body>

<?php include("includes/navbar.php"); ?>

<div class="container mt-5">

<h2>

❤️ Mis Favoritos

</h2>

<hr>

<div class="row">

<?php

foreach($_SESSION["favoritos"] as $id){

$sql=mysqli_query($conexion,"
SELECT *
FROM productos
WHERE id='$id'
AND estado=1
");

if(mysqli_num_rows($sql)>0){

$fila=mysqli_fetch_assoc($sql);

?>

<div class="col-md-3 mb-4">

<div class="card">

<?php

if($fila["imagen"]!=""){

?>

<img
src="uploads/productos/<?= $fila["imagen"] ?>"
class="card-img-top">

<?php

}else{

?>

<img
src="assets/img/no-image.png"
class="card-img-top">

<?php

}

?>

<div class="card-body">

<h5>

<?= $fila["nombre"] ?>

</h5>

<div class="precio">

RD$

<?= number_format($fila["precio"],2) ?>

</div>

<hr>

<a
href="detalle_producto.php?id=<?= $fila["id"] ?>"
class="btn btn-dark w-100 mb-2">

Ver Producto

</a>

<a
href="?eliminar=<?= $fila["id"] ?>"
class="btn btn-danger w-100">

Eliminar

</a>

</div>

</div>

</div>

<?php

}

}

?>

</div>

<?php

if(count($_SESSION["favoritos"])==0){

?>

<div class="col-12">

<div class="alert alert-warning text-center">

<h4>

No tienes productos en favoritos.

</h4>

<p>

Explora nuestros productos y agrega tus favoritos.

</p>

<a
href="productos.php"
class="btn btn-dark">

Ver Productos

</a>

</div>

</div>

<?php

}

?>

<hr>

<div class="row mt-4">

<div class="col-md-6">

<a
href="index.php"
class="btn btn-secondary">

<i class="bi bi-arrow-left"></i>

Volver al Inicio

</a>

</div>

<div class="col-md-6 text-end">

<span class="badge bg-dark fs-6">

Favoritos:

<?= count($_SESSION["favoritos"]) ?>

</span>

</div>

</div>

</div>

<?php include("includes/footer.php"); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>

<?php

mysqli_close($conexion);

?>
