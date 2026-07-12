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

$sql = "SELECT *
FROM pedidos
WHERE id='$id'";

$resultado = mysqli_query($conexion,$sql);

if(mysqli_num_rows($resultado)==0){

    header("Location: index.php");
    exit();

}

$pedido = mysqli_fetch_assoc($resultado);

$sqlDetalle="SELECT

detalle_pedidos.*,

productos.nombre,

productos.imagen

FROM detalle_pedidos

INNER JOIN productos

ON detalle_pedidos.producto_id=productos.id

WHERE detalle_pedidos.pedido_id='$id'";

$detalle=mysqli_query($conexion,$sqlDetalle);

?>

<!DOCTYPE html>

<html lang="es">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1">

<title>Ver Pedido</title>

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

text-decoration:none;

color:white;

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

img{

border-radius:10px;

object-fit:cover;

}
/* ===========================
   RESPONSIVE
=========================== */

@media (max-width:768px){

.sidebar{
    position:relative;
    width:100%;
    height:auto;
    padding:15px;
}

.main{
    margin-left:0;
    padding:15px;
}

.row{
    margin:0;
}

.col-md-3,
.col-md-4,
.col-md-6,
.col-md-12{
    width:100%;
    margin-bottom:15px;
}

.card{
    margin-bottom:15px;
}

table{
    display:block;
    overflow-x:auto;
    white-space:nowrap;
}

.btn{
    width:100%;
    margin-bottom:10px;
}

input,
select,
textarea{
    width:100%;
}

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

<a href="index.php">

<i class="bi bi-receipt"></i>

Pedidos

</a>

<a href="../configuracion/index.php">

<i class="bi bi-gear"></i>

Configuración

</a>

<a href="../logout.php">

<i class="bi bi-box-arrow-right"></i>

Salir

</a>

</div>

<div class="main">

<div class="card">

<div class="card-header bg-dark text-white">

<h3>

Detalle del Pedido #<?= $pedido["id"] ?>

</h3>

</div>

<div class="card-body">

<div class="row">

<div class="col-md-6">

<strong>Cliente:</strong>

<?= $pedido["cliente"] ?>

<br><br>

<strong>Teléfono:</strong>

<?= $pedido["telefono"] ?>

<br><br>

<strong>Dirección:</strong>

<?= $pedido["direccion"] ?>

<br><br>

<strong>Fecha:</strong>

<?= date("d/m/Y H:i",strtotime($pedido["fecha"])) ?>

</div>

<div class="col-md-6">

<strong>Estado:</strong>

<span class="badge bg-warning">

<?= $pedido["estado"] ?>

</span>

<br><br>

<strong>Total:</strong>

<h3 class="text-success">

RD$

<?= number_format($pedido["total"],2) ?>

</h3>

</div>

</div>

<hr>

<h4>

Productos del Pedido

</h4>

<table class="table table-bordered table-hover">

<thead class="table-dark">

<tr>

<th>Imagen</th>

<th>Producto</th>

<th>Cantidad</th>

<th>Precio</th>

<th>Subtotal</th>

</tr>

</thead>

<tbody>

<?php

while($fila=mysqli_fetch_assoc($detalle)){

?>

<tr>

<td width="90">

<?php

if($fila["imagen"]!=""){

?>

<img
src="../../uploads/productos/<?= $fila["imagen"] ?>"
width="70"
height="70">

<?php

}else{

?>

Sin imagen

<?php

}

?>

</td>

<td>

<?= $fila["nombre"] ?>

</td>

<td>

<?= $fila["cantidad"] ?>

</td>

<td>

RD$ <?= number_format($fila["precio"],2) ?>

</td>

<td>

RD$ <?= number_format($fila["cantidad"]*$fila["precio"],2) ?>

</td>

</tr>

<?php

}

?>

</tbody>

<tfoot>

<tr>

<th colspan="4" class="text-end">

TOTAL

</th>

<th>

RD$ <?= number_format($pedido["total"],2) ?>

</th>

</tr>

</tfoot>

</table>

<hr>

<div class="row">

<div class="col-md-4">

<a
href="index.php"
class="btn btn-secondary w-100">

<i class="bi bi-arrow-left"></i>

Volver

</a>

</div>

<div class="col-md-4">

<a
href="cambiar_estado.php?id=<?= $pedido["id"] ?>"
class="btn btn-warning w-100">

<i class="bi bi-arrow-repeat"></i>

Cambiar Estado

</a>

</div>

<div class="col-md-4">

<a
href="factura.php?id=<?= $pedido["id"] ?>"
class="btn btn-success w-100">

<i class="bi bi-printer"></i>

Imprimir Factura

</a>

</div>

</div>

</div>

</div>

</div>

</body>

</html>

<?php

mysqli_close($conexion);

?>