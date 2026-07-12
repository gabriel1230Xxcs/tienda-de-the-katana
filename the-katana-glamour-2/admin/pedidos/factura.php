<?php
session_start();

if(!isset($_SESSION["id"])){
    header("Location: ../login.php");
    exit();
}

require_once("../../database/conexion.php");

if(!isset($_GET["id"])){
    header("Location: index.php");
    exit();
}

$id = intval($_GET["id"]);

$sqlPedido = mysqli_query($conexion,"
SELECT *
FROM pedidos
WHERE id='$id'
");

if(mysqli_num_rows($sqlPedido)==0){
    header("Location: index.php");
    exit();
}

$pedido = mysqli_fetch_assoc($sqlPedido);

$sqlDetalle = mysqli_query($conexion,"
SELECT

detalle_pedidos.*,

productos.nombre

FROM detalle_pedidos

INNER JOIN productos

ON detalle_pedidos.producto_id=productos.id

WHERE detalle_pedidos.pedido_id='$id'
");

?>

<!DOCTYPE html>

<html lang="es">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1">

<title>Factura #<?= $pedido["id"] ?></title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{

background:#f4f4f4;

}

.factura{

max-width:900px;

margin:40px auto;

background:white;

padding:40px;

border-radius:15px;

box-shadow:0 8px 20px rgba(0,0,0,.08);

}

.logo{

font-size:30px;

font-weight:bold;

color:#D4AF37;

}

@media print{

body{

background:white;

}

.no-print{

display:none;

}

.factura{

box-shadow:none;

margin:0;

border:none;

}

}

</style>

</head>

<body>

<div class="factura">

<div class="row">

<div class="col-md-6">

<div class="logo">

THE KATANA GLAMOUR

</div>

<p>

Sistema de Facturación

</p>

</div>

<div class="col-md-6 text-end">

<h3>

FACTURA

</h3>

<strong>

No.

<?= $pedido["id"] ?>

</strong>

</div>

</div>

<hr>

<div class="row">

<div class="col-md-6">

<strong>

Cliente:

</strong>

<?= $pedido["cliente"] ?>

<br>

<strong>

Teléfono:

</strong>

<?= $pedido["telefono"] ?>

<br>

<strong>

Dirección:

</strong>

<?= $pedido["direccion"] ?>

</div>

<div class="col-md-6 text-end">

<strong>

Fecha:

</strong>

<?= date("d/m/Y H:i",strtotime($pedido["fecha"])) ?>

<br>

<strong>

Estado:

</strong>

<?= $pedido["estado"] ?>

</div>

</div>

<br>

<table class="table table-bordered">

<thead class="table-dark">

<tr>

<th>

Producto

</th>

<th>

Cantidad

</th>

<th>

Precio

</th>

<th>

Subtotal

</th>

</tr>

</thead>

<tbody>

<?php

while($fila=mysqli_fetch_assoc($sqlDetalle)){

?>

<tr>

<td>

<?= $fila["nombre"] ?>

</td>

<td>

<?= $fila["cantidad"] ?>

</td>

<td>

RD$

<?= number_format($fila["precio"],2) ?>

</td>

<td>

RD$

<?= number_format($fila["cantidad"]*$fila["precio"],2) ?>

</td>

</tr>

<?php

}

?>

</tbody>

<tfoot>

<tr>

<th colspan="3" class="text-end">

TOTAL

</th>

<th>

RD$

<?= number_format($pedido["total"],2) ?>

</th>

</tr>

</tfoot>

</table>

<br>

<div class="row">

<div class="col-md-6">

<p>

Gracias por su compra.

</p>

</div>

<div class="col-md-6 text-end">

_____________________

<br>

Firma

</div>

</div>

<hr>

<div class="no-print">

<a
href="ver.php?id=<?= $pedido["id"] ?>"
class="btn btn-secondary">

Volver

</a>

<button
onclick="window.print()"
class="btn btn-success">

Imprimir Factura

</button>

</div>

</div>

</body>

</html>

<?php

mysqli_close($conexion);

?>