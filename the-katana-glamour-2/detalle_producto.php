<?php
require_once("database/conexion.php");

if(!isset($_GET["id"])){
    header("Location:index.php");
    exit();
}

$id = intval($_GET["id"]);

$sql = "SELECT

productos.*,

categorias.nombre AS categoria,

subcategorias.nombre AS subcategoria,

tipos_productos.nombre AS tipo

FROM productos

INNER JOIN categorias
ON productos.categoria_id=categorias.id

INNER JOIN subcategorias
ON productos.subcategoria_id=subcategorias.id

INNER JOIN tipos_productos
ON productos.tipo_producto_id=tipos_productos.id

WHERE productos.id='$id'
AND productos.estado=1";

$resultado=mysqli_query($conexion,$sql);
if(!$resultado){
    die("Error SQL: " . mysqli_error($conexion));
}

if(mysqli_num_rows($resultado)==0){

header("Location:index.php");
exit();

}

$producto=mysqli_fetch_assoc($resultado);

$mensaje="Hola, estoy interesado en este producto:%0A%0A";

$mensaje.="Producto: ".$producto["nombre"]."%0A";

$mensaje.="Categoría: ".$producto["categoria"]."%0A";

$mensaje.="Precio: RD$ ".number_format($producto["precio"],2)."%0A%0A";

$mensaje.="Quiero más información.";

$telefono="18292694682"; // CAMBIAR POR EL WHATSAPP DE LA EMPRESA

?>
<!DOCTYPE html>

<html lang="es">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width,initial-scale=1">

<title>

<?= $producto["nombre"] ?>

</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">

<style>

body{

background:#f5f5f5;

}

.navbar{

background:#111;

}

.navbar-brand{

color:#D4AF37!important;

font-weight:bold;

}

.card{

border:none;

border-radius:20px;

box-shadow:0 8px 20px rgba(0,0,0,.08);

}

img{

width:100%;

height:500px;

object-fit:cover;

border-radius:15px;

}

.precio{

font-size:35px;

font-weight:bold;

color:#D4AF37;

}

</style>

</head>

<body>

<nav class="navbar navbar-expand-lg">

<div class="container">

<a
href="index.php"
class="navbar-brand">

THE KATANA GLAMOUR

</a>

</div>

</nav>

<div class="container mt-5">

<div class="card">

<div class="card-body">

<div class="row">

<div class="col-md-6">

<?php

if($producto["imagen"]!=""){

?>

<img
src="uploads/productos/<?= $producto["imagen"] ?>">

<?php

}else{

?>

<img
src="assets/img/no-image.png">

<?php

}

?>

</div>

<div class="col-md-6">

<h2>

<?= $producto["nombre"] ?>

</h2>

<hr>

<p>

<strong>

Categoría:

</strong>

<?= $producto["categoria"] ?>

</p>

<p>

<strong>

Subcategoría:

</strong>

<?= $producto["subcategoria"] ?>

</p>

<p>

<strong>

Tipo:

</strong>

<?= $producto["tipo"] ?>

</p>

<p>

<?= $producto["descripcion"] ?>

</p>

<?php if($producto["en_oferta"]==1){ ?>

<span class="badge bg-danger mb-3">

🔥 OFERTA

</span>

<p class="text-decoration-line-through text-muted mb-1 fs-5">

RD$ <?= number_format($producto["precio"],2) ?>

</p>

<h2 class="text-danger fw-bold">

RD$ <?= number_format($producto["precio_oferta"],2) ?>

</h2>

<?php }else{ ?>

<h2 class="precio">

RD$ <?= number_format($producto["precio"],2) ?>

</h2>

<?php } ?>

<hr>

<div class="d-grid gap-2">

<a
href="carrito.php?agregar=<?= $producto["id"] ?>"
class="btn btn-dark btn-lg">

<i class="bi bi-cart-plus"></i>

Agregar al carrito

</a>

<a
target="_blank"
href="https://wa.me/<?= $telefono ?>?text=<?= $mensaje ?>"
class="btn btn-success btn-lg">

<i class="bi bi-whatsapp"></i>

Comprar por WhatsApp

</a>

<a
href="index.php"
class="btn btn-secondary">

Volver

</a>

</div>

</div>

</div>

</div>

</div>

</div>

</body>

</html>