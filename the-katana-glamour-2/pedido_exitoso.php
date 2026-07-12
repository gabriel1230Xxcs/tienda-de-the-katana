<?php
session_start();
?>

<!DOCTYPE html>

<html lang="es">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Pedido Realizado</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css" rel="stylesheet">

<style>

body{

background:#f5f5f5;

}

.card{

border:none;

border-radius:20px;

box-shadow:0 10px 25px rgba(0,0,0,.1);

margin-top:80px;

}

.icono{

font-size:90px;

color:green;

}

</style>

</head>

<body>

<div class="container">

<div class="row justify-content-center">

<div class="col-md-7">

<div class="card">

<div class="card-body text-center p-5">

<div class="icono">

<i class="bi bi-check-circle-fill"></i>

</div>

<h2 class="mt-4">

¡Pedido realizado correctamente!

</h2>

<p class="mt-3">

Gracias por comprar en <strong>THE KATANA GLAMOUR</strong>.

</p>

<p>

Hemos recibido tu pedido y pronto nos pondremos en contacto contigo por WhatsApp.

</p>

<div class="d-grid gap-2 mt-4">

<a
href="index.php"
class="btn btn-dark">

Volver al Inicio

</a>

<a
href="productos.php"
class="btn btn-warning">

Seguir Comprando

</a>

</div>

</div>

</div>

</div>

</div>

</div>

</body>

</html>