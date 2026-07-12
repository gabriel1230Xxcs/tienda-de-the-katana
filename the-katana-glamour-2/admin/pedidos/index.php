<?php
session_start();

if(!isset($_SESSION["id"])){
    header("Location: ../login.php");
    exit();
}

require_once("../../database/conexion.php");

$sql="SELECT *
FROM pedidos
ORDER BY fecha DESC";

$pedidos=mysqli_query($conexion,$sql);

?>

<!DOCTYPE html>

<html lang="es">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Pedidos</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">

<link rel="stylesheet" href="../../assets/css/style.css">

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

<div class="row">

<div class="col-md-6">

<h3>

Pedidos / Facturación

</h3>

</div>

<div class="col-md-6 text-end">

<span class="badge bg-warning text-dark">

Total:

<?= mysqli_num_rows($pedidos) ?>

</span>

</div>

</div>

</div>

<div class="card-body">

<table class="table table-hover table-bordered">

<thead class="table-dark">

<tr>

<th>#</th>

<th>Cliente</th>

<th>Teléfono</th>

<th>Total</th>

<th>Estado</th>

<th>Fecha</th>

<th>Acciones</th>

</tr>

</thead>

<tbody>

<?php

while($fila=mysqli_fetch_assoc($pedidos)){

?>

<tr>

<td>

<?= $fila["id"] ?>

</td>

<td>

<strong>

<?= $fila["cliente"] ?>

</strong>

</td>

<td>

<?= $fila["telefono"] ?>

</td>

<td>

RD$

<?= number_format($fila["total"],2) ?>

</td>

<td>

<?php

switch($fila["estado"]){

case "Pendiente":

echo "<span class='badge bg-warning text-dark'>Pendiente</span>";

break;

case "En proceso":

echo "<span class='badge bg-primary'>En proceso</span>";

break;

case "Entregado":

echo "<span class='badge bg-success'>Entregado</span>";

break;

case "Cancelado":

echo "<span class='badge bg-danger'>Cancelado</span>";

break;

}

?>

</td>

<td>

<?= date("d/m/Y H:i",strtotime($fila["fecha"])) ?>

</td>

<td>

<div class="btn-group">

<a
href="ver.php?id=<?= $fila["id"] ?>"
class="btn btn-success btn-sm">

<i class="bi bi-eye"></i>

</a>

<a
href="cambiar_estado.php?id=<?= $fila["id"] ?>"
class="btn btn-warning btn-sm">

<i class="bi bi-arrow-repeat"></i>

</a>

<a
href="factura.php?id=<?= $fila["id"] ?>"
class="btn btn-primary btn-sm">

<i class="bi bi-printer"></i>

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

Total de pedidos:

<?= mysqli_num_rows($pedidos) ?>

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