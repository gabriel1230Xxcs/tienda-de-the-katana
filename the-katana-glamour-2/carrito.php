<?php
session_start();

require_once("database/conexion.php");

if(!isset($_SESSION["carrito"])){

$_SESSION["carrito"]=[];

}

if(isset($_GET["agregar"])){

$id=intval($_GET["agregar"]);

if(isset($_SESSION["carrito"][$id])){

$_SESSION["carrito"][$id]++;

}else{

$_SESSION["carrito"][$id]=1;

}

header("Location: carrito.php");

exit();

}

if(isset($_GET["eliminar"])){

$id=intval($_GET["eliminar"]);

unset($_SESSION["carrito"][$id]);

header("Location: carrito.php");

exit();

}

$total=0;

?>

<!DOCTYPE html>

<html lang="es">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width,initial-scale=1">

<title>Carrito</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{

background:#f4f4f4;

}

img{

width:70px;

height:70px;

object-fit:cover;

border-radius:10px;

}

</style>

</head>

<body>

<div class="container mt-5">

<h2>

Carrito de Compras

</h2>

<hr>

<table class="table table-bordered table-hover bg-white">

<thead class="table-dark">

<tr>

<th>Imagen</th>

<th>Producto</th>

<th>Cantidad</th>

<th>Precio</th>

<th>Subtotal</th>

<th></th>

</tr>

</thead>

<tbody>

<?php

foreach($_SESSION["carrito"] as $id=>$cantidad){

$sql=mysqli_query($conexion,"
SELECT *
FROM productos
WHERE id='$id'
");

if(mysqli_num_rows($sql)>0){

$p=mysqli_fetch_assoc($sql);

$subtotal=$cantidad*$p["precio"];

$total+=$subtotal;

?>

<tr>

<td>

<?php

if($p["imagen"]!=""){

?>

<img
src="uploads/productos/<?= $p["imagen"] ?>">

<?php

}

?>

</td>

<td>

<?= $p["nombre"] ?>

</td>

<td>

<?= $cantidad ?>

</td>

<td>

RD$

<?= number_format($p["precio"],2) ?>

</td>

<td>

RD$

<?= number_format($subtotal,2) ?>

</td>

<td>

<a
href="?eliminar=<?= $id ?>"
class="btn btn-danger btn-sm">

Eliminar

</a>

</td>

</tr>

<?php

}

}

?>

</tbody>

<tfoot>

<tr>

<th colspan="4">

TOTAL

</th>

<th>

RD$

<?= number_format($total,2) ?>

</th>

<th>

</th>

</tr>

</tfoot>

</table>

<div class="row g-2">

<div class="col-md-4">

<a
href="index.php"
class="btn btn-secondary w-100">

Seguir Comprando

</a>

</div>

<div class="col-md-4">

<a
href="checkout.php"
class="btn btn-success w-100">

Finalizar Compra

</a>

</div>

<div class="col-md-4">

<a
href="whatsapp_carrito.php"
class="btn btn-success w-100">

<i class="bi bi-whatsapp"></i>

Enviar por WhatsApp

</a>

</div>

</div>

</div>

</body>

</html>