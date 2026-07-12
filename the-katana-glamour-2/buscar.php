<?php
session_start();

require_once("database/conexion.php");

$buscar="";

if(isset($_GET["buscar"])){

$buscar=mysqli_real_escape_string($conexion,$_GET["buscar"]);

}

$sql="SELECT

productos.*,

categorias.nombre AS categoria

FROM productos

INNER JOIN categorias

ON productos.categoria_id=categorias.id

WHERE productos.estado=1

AND(

productos.nombre LIKE '%$buscar%'

OR productos.descripcion LIKE '%$buscar%'

OR categorias.nombre LIKE '%$buscar%'

)

ORDER BY productos.id DESC";

$resultado=mysqli_query($conexion,$sql);

?>

<!DOCTYPE html>

<html lang="es">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width,initial-scale=1">

<title>

Buscar Productos

</title>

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

transform:translateY(-6px);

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

Resultado de la búsqueda

</h2>

<hr>

<div class="row">

<?php

while($fila=mysqli_fetch_assoc($resultado)){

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

<p>

<?= $fila["categoria"] ?>

</p>

<div class="precio">

RD$

<?= number_format($fila["precio"],2) ?>

</div>

<hr>

<a
href="detalle_producto.php?id=<?= $fila["id"] ?>"
class="btn btn-dark w-100">

Ver Producto

</a>

</div>

</div>

</div>

<?php

}

?>
</div>

<?php

if(mysqli_num_rows($resultado)==0){

?>

<div class="col-12">

<div class="alert alert-warning text-center">

<h4>

No se encontraron productos para:

<b>

<?= htmlspecialchars($buscar) ?>

</b>

</h4>

<a
href="index.php"
class="btn btn-dark mt-3">

Volver al Inicio

</a>

</div>

</div>

<?php

}

?>

</div>

<hr>

<div class="row mt-4">

<div class="col-md-6">

<a
href="index.php"
class="btn btn-secondary">

<i class="bi bi-arrow-left"></i>

Volver

</a>

</div>

<div class="col-md-6 text-end">

<span class="badge bg-dark fs-6">

Resultados encontrados:

<?= mysqli_num_rows($resultado) ?>

</span>

</div>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>

<?php

mysqli_close($conexion);

?>