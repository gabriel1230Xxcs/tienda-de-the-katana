<?php
session_start();

require_once("database/conexion.php");

/* ===========================
   FILTRO POR CATEGORÍA
=========================== */

$categoria = "";

if(isset($_GET["categoria"])){

    $categoria = mysqli_real_escape_string($conexion,$_GET["categoria"]);

}

/* ===========================
   CONSULTA
=========================== */

$sql = "

SELECT

productos.*,

categorias.nombre AS categoria,

subcategorias.nombre AS subcategoria,

tipos_productos.nombre AS tipo

FROM productos

INNER JOIN categorias
ON productos.categoria_id = categorias.id

INNER JOIN subcategorias
ON productos.subcategoria_id = subcategorias.id

INNER JOIN tipos_productos
ON productos.tipo_producto_id = tipos_productos.id

WHERE productos.estado = 1

";

if($categoria!=""){

    $sql.=" AND categorias.nombre='$categoria' ";

}

$sql.=" ORDER BY productos.id DESC";

$resultado=mysqli_query($conexion,$sql);

if(!$resultado){

die(mysqli_error($conexion));

}

?>

<!DOCTYPE html>

<html lang="es">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Productos | The Katana Glamour</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">

<link rel="stylesheet" href="assets/css/style.css">

<style>

body{

background:#f5f5f5;

}

.titulo{

font-size:45px;

font-weight:bold;

text-align:center;

margin:50px 0;

}

.card{

border:none;

border-radius:18px;

overflow:hidden;

box-shadow:0 10px 25px rgba(0,0,0,.10);

transition:.30s;

}

.card:hover{

transform:translateY(-8px);

}

.card img{

height:300px;

object-fit:cover;

}

.precio{

font-size:28px;

font-weight:bold;

color:#D4AF37;

}

.badge-categoria{

background:#111;

padding:8px 12px;

border-radius:30px;

color:white;

font-size:14px;

}

</style>

</head>

<body>

<?php include("includes/navbar.php"); ?>

<div class="container">

<h1 class="titulo">

Nuestros Productos

</h1>

<div class="row">

<?php

while($fila=mysqli_fetch_assoc($resultado)){

?>

<div class="col-lg-3 col-md-4 col-sm-6 mb-4">

<div class="card h-100">

<?php

if(!empty($fila["imagen"])){

?>

<img
src="uploads/productos/<?= $fila["imagen"] ?>"
class="card-img-top"
alt="<?= $fila["nombre"] ?>">

<?php

}else{

?>

<img
src="assets/img/no-image.png"
class="card-img-top"
alt="Sin imagen">

<?php

}

?>

<div class="card-body">

<span class="badge-categoria">

<?= $fila["categoria"] ?>

</span>

<h5 class="mt-3">

<?= $fila["nombre"] ?>

</h5>

<p class="text-muted">

<?= $fila["subcategoria"] ?>

</p>

<div class="precio">

RD$ <?= number_format($fila["precio"],2) ?>

</div>

<p class="mt-2">

<?php

if($fila["stock"]>0){

?>

<span class="text-success">

<i class="bi bi-check-circle-fill"></i>

Disponible

</span>

<?php

}else{

?>

<span class="text-danger">

<i class="bi bi-x-circle-fill"></i>

Agotado

</span>

<?php

}

?>

</p>

<div class="d-grid gap-2">

<a
href="detalle_producto.php?id=<?= $fila["id"] ?>"
class="btn btn-dark">

<i class="bi bi-eye"></i>

Ver Producto

</a>

<a
href="carrito.php?agregar=<?= $fila["id"] ?>"
class="btn btn-warning">

<i class="bi bi-cart-plus"></i>

Agregar al carrito

</a>

</div>

</div>

</div>

</div>

<?php

}

?>

<?php

if(mysqli_num_rows($resultado)==0){

?>

<div class="col-12">

<div class="alert alert-warning text-center p-5">

<h3>

<i class="bi bi-exclamation-triangle-fill"></i>

No hay productos disponibles.

</h3>

<p>

Todavía no se han agregado productos a la tienda.

</p>

<a
href="index.php"
class="btn btn-dark">

Volver al Inicio

</a>

</div>

</div>

<?php

}

?>

</div>

<hr class="my-5">

<div class="row align-items-center">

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

Total de Productos:

<?php

echo mysqli_num_rows($resultado);

?>

</span>

</div>

</div>

</div>

<?php include("includes/footer.php"); ?>