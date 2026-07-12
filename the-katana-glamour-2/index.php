<?php
session_start();

require_once("database/conexion.php");

$config=mysqli_query($conexion,"
SELECT *
FROM configuracion
LIMIT 1
");

$empresa=mysqli_fetch_assoc($config);

$destacados=mysqli_query($conexion,"
SELECT *
FROM productos
WHERE estado=1
ORDER BY id DESC
LIMIT 8
");

$nuevos=mysqli_query($conexion,"
SELECT *
FROM productos
WHERE estado=1
ORDER BY id DESC
LIMIT 4
");

$ofertas=mysqli_query($conexion,"
SELECT *
FROM productos
WHERE estado=1
AND en_oferta=1
ORDER BY id DESC
LIMIT 4
");

?>
<!DOCTYPE html>

<html lang="es">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1">

<title>

<?= $empresa["empresa"] ?>

</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">

<link rel="stylesheet"
href="assets/css/style.css">

<style>

body{

background:#f8f8f8;

}

.hero{

height:1100px;

background-image:url("assets/img/banner.png");

background-repeat:no-repeat;

background-position:center center;

background-size:cover;

display:flex;

align-items:center;

justify-content:center;

text-align:center;

color:white;

}

.hero h1{

font-size:65px;

font-weight:bold;

text-shadow:2px 2px 10px black;

}

.hero p{

font-size:22px;

margin-top:15px;

}

.btn-shop{

padding:15px 40px;

font-size:20px;

}

.titulo{

font-size:40px;

font-weight:bold;

margin:70px 0 40px;

text-align:center;

}

.card{

border:none;

border-radius:18px;

box-shadow:0 8px 20px rgba(0,0,0,.08);

transition:.3s;

}

.card:hover{

transform:translateY(-8px);

}

.card img{

height:300px;

object-fit:cover;

}

.precio{

font-size:25px;

font-weight:bold;

color:#D4AF37;

}

.categoria{

background:#111;

color:white;

padding:70px 0;

}

</style>

</head>

<body>

<?php include("includes/navbar.php"); ?>

<section class="hero">

<div>

<h1>

THE KATANA GLAMOUR

</h1>

<p>

Moda Premium para Hombre y Mujer

</p>

<a
href="productos.php"
class="btn btn-warning btn-shop">

Comprar Ahora

</a>

</div>

</section>

<section class="container">

<h2 class="titulo">

Productos Destacados

</h2>

<div class="row">

<?php

while($fila=mysqli_fetch_assoc($destacados)){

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

<?php if($fila["en_oferta"]==1){ ?>

<p class="text-decoration-line-through text-muted mb-1">

RD$ <?= number_format($fila["precio"],2) ?>

</p>

<div class="precio text-danger fw-bold">

RD$ <?= number_format($fila["precio_oferta"],2) ?>

</div>

<?php }else{ ?>

<?php if($fila["en_oferta"]==1){ ?>

<span class="badge bg-danger mb-2">

🔥 OFERTA

</span>

<p class="text-decoration-line-through text-muted mb-1">

RD$ <?= number_format($fila["precio"],2) ?>

</p>

<div class="precio text-danger fw-bold">

RD$ <?= number_format($fila["precio_oferta"],2) ?>

</div>

<?php }else{ ?>

<div class="precio">

RD$ <?= number_format($fila["precio"],2) ?>

</div>

<?php } ?>

<?php } ?>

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

</section>

<section class="categoria">

<div class="container">

<div class="row text-center">

<div class="col-md-3">

<i class="bi bi-gender-male display-3"></i>

<h3 class="mt-3">

Hombre

</h3>

<a
href="productos.php?categoria=Hombres"
class="btn btn-outline-light">

Ver Más

</a>

</div>

<div class="col-md-3">

<i class="bi bi-gender-female display-3"></i>

<h3 class="mt-3">

Mujer

</h3>

<a
href="productos.php?categoria=Mujeres"
class="btn btn-outline-light">

Ver Más

</a>

</div>

<div class="col-md-3">

<i class="bi bi-bag display-3"></i>

<h3 class="mt-3">

Accesorios

</h3>

<a
href="productos.php?categoria=Accesorios"
class="btn btn-outline-light">

Ver Más

</a>

</div>

<div class="col-md-3">

<i class="bi bi-lightning-charge-fill display-3"></i>

<h3 class="mt-3">

Ofertas

</h3>

<a
href="ofertas.php"
class="btn btn-warning">

Ver Ofertas

</a>

</div>

</div>

</div>

</section>

<section class="container">

<h2 class="titulo">

Nuevos Productos

</h2>

<div class="row">

<?php

while($fila=mysqli_fetch_assoc($nuevos)){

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

<?php if($fila["en_oferta"]==1){ ?>

<p class="text-decoration-line-through text-muted mb-1">

RD$ <?= number_format($fila["precio"],2) ?>

</p>

<div class="precio text-danger fw-bold">

RD$ <?= number_format($fila["precio_oferta"],2) ?>

</div>

<?php }else{ ?>

<div class="precio">

RD$ <?= number_format($fila["precio"],2) ?>

</div>

<?php } ?>

<hr>

<div class="d-grid gap-2">

<a
href="detalle_producto.php?id=<?= $fila["id"] ?>"
class="btn btn-dark">

Ver Producto

</a>

<a
href="favoritos.php?agregar=<?= $fila["id"] ?>"
class="btn btn-outline-danger">

❤️ Favorito

</a>

</div>

</div>

</div>

</div>

<?php

}

?>

</div>

</section>

<section class="container">

<h2 class="titulo">

🔥 Productos en Oferta

</h2>

<div class="row">

<?php

while($fila=mysqli_fetch_assoc($ofertas)){

?>

<div class="col-md-3 mb-4">

<div class="card border border-danger">

<span
class="badge bg-danger position-absolute m-2">

OFERTA

</span>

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

<?php if($fila["en_oferta"]==1){ ?>

<p class="text-decoration-line-through text-muted mb-1">

RD$ <?= number_format($fila["precio"],2) ?>

</p>

<div class="precio text-danger fw-bold">

RD$ <?= number_format($fila["precio_oferta"],2) ?>

</div>

<?php }else{ ?>

<div class="precio">

RD$ <?= number_format($fila["precio"],2) ?>

</div>

<?php } ?>

<hr>

<a
href="detalle_producto.php?id=<?= $fila["id"] ?>"
class="btn btn-danger w-100">

Comprar

</a>

</div>

</div>

</div>

<?php

}

?>

</div>

</section>

<section class="container my-5">

<div class="row">

<div class="col-md-6">

<div class="p-5 bg-dark text-white rounded text-center">

<h2>

✨ Moda Exclusiva

</h2>

<p>

Descubre prendas, calzado y accesorios seleccionados para ofrecer estilo, elegancia y calidad.

</p>

<a
href="productos.php"
class="btn btn-warning">

Ver Productos

</a>

</div>

</div>

<div class="col-md-6">

<div class="p-5 bg-warning rounded text-center">

<h2>

💳 Métodos de Pago

</h2>

<p>

Aceptamos transferencias bancarias y coordinamos tu compra por WhatsApp de forma rápida y sencilla.

</p>

<a
href="contacto.php"
class="btn btn-dark">

Ver Información

</a>

</div>

</div>

</div>

</section>

<section class="container my-5">

<h2 class="titulo">

¿Por qué comprar con nosotros?

</h2>

<div class="row text-center">

<div class="col-md-3">

<i class="bi bi-patch-check-fill display-3 text-success"></i>

<h4 class="mt-3">

Calidad Garantizada

</h4>

<p>

Trabajamos con productos originales y de excelente calidad.

</p>

</div>

<div class="col-md-3">

<i class="bi bi-stars display-3 text-primary"></i>

<h4 class="mt-3">

Moda Exclusiva

</h4>

<p>

Seleccionamos prendas y accesorios con estilo y calidad para cada ocasión.

</p>

</div>

<div class="col-md-3">

<i class="bi bi-headset display-3 text-danger"></i>

<h4 class="mt-3">

Soporte

</h4>

<p>

Te ayudamos antes y después de tu compra.

</p>

</div>

<div class="col-md-3">

<i class="bi bi-shield-lock-fill display-3 text-warning"></i>

<h4 class="mt-3">

Compra Segura

</h4>

<p>

Tus datos estarán protegidos durante todo el proceso.

</p>

</div>

</div>

</section>

<section class="container my-5">

<div class="card">

<div class="card-body text-center p-5">

<h2>

Suscríbete a nuestras ofertas

</h2>

<p>

Recibe promociones y nuevos productos directamente en tu correo.

</p>

<form class="row justify-content-center">

<div class="col-md-5">

<input
type="email"
class="form-control"
placeholder="Correo electrónico">

</div>

<div class="col-md-2">

<button
class="btn btn-warning w-100"
type="submit">

Suscribirme

</button>

</div>

</form>

</div>

</div>

</section>

<?php include("includes/footer.php"); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

<script>

// Animación al hacer scroll
window.addEventListener("scroll",function(){

const navbar=document.querySelector(".navbar");

if(window.scrollY>80){

navbar.classList.add("shadow");

}else{

navbar.classList.remove("shadow");

}

});

// Botón para volver arriba

const boton=document.createElement("button");

boton.innerHTML="↑";

boton.id="btnTop";

document.body.appendChild(boton);

boton.style.position="fixed";
boton.style.bottom="20px";
boton.style.right="20px";
boton.style.width="50px";
boton.style.height="50px";
boton.style.border="none";
boton.style.borderRadius="50%";
boton.style.background="#D4AF37";
boton.style.color="#000";
boton.style.fontSize="22px";
boton.style.cursor="pointer";
boton.style.display="none";
boton.style.zIndex="9999";

window.addEventListener("scroll",function(){

if(window.scrollY>300){

boton.style.display="block";

}else{

boton.style.display="none";

}

});

boton.onclick=function(){

window.scrollTo({

top:0,

behavior:"smooth"

});

};

</script>

</body>

</html>

<?php

mysqli_close($conexion);

?>