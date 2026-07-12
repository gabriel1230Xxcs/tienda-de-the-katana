<?php
session_start();

require_once("database/conexion.php");

$config=mysqli_query($conexion,"
SELECT *
FROM configuracion
LIMIT 1
");

$empresa=mysqli_fetch_assoc($config);

?>

<!DOCTYPE html>

<html lang="es">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1">

<title>Contacto</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">

<style>

body{

background:#f4f4f4;

}

.contacto{

padding:70px 0;

}

.card{

border:none;

border-radius:20px;

box-shadow:0 8px 20px rgba(0,0,0,.08);

}

iframe{

border-radius:15px;

}

</style>

</head>

<body>

<?php include("includes/navbar.php"); ?>

<div class="container contacto">

<div class="row">

<div class="col-md-6">

<div class="card">

<div class="card-body p-4">

<h2>

Contáctanos

</h2>

<hr>

<p>

<i class="bi bi-building"></i>

<strong>

Empresa:

</strong>

<?= $empresa["empresa"] ?>

</p>

<p>

<i class="bi bi-telephone"></i>

<strong>

Teléfono:

</strong>

<?= $empresa["telefono"] ?>

</p>

<p>

<i class="bi bi-whatsapp"></i>

<strong>

WhatsApp:

</strong>

<?= $empresa["whatsapp"] ?>

</p>

<p>

<i class="bi bi-envelope"></i>

<strong>

Correo:

</strong>

<?= $empresa["correo"] ?>

</p>

<p>

<i class="bi bi-geo-alt"></i>

<strong>

Dirección:

</strong>

<?= $empresa["direccion"] ?>

</p>

<hr>

<a
target="_blank"
href="<?= $empresa["facebook"] ?>"
class="btn btn-primary">

Facebook

</a>

<a
target="_blank"
href="<?= $empresa["instagram"] ?>"
class="btn btn-danger">

Instagram

</a>

</div>

</div>

</div>

<div class="col-md-6">

<div class="card">

<div class="card-body">

<h3>

Envíanos un mensaje

</h3>

<form>

<div class="mb-3">

<label>

Nombre

</label>

<input
type="text"
class="form-control">

</div>

<div class="mb-3">

<label>

Correo

</label>

<input
type="email"
class="form-control">

</div>

<div class="mb-3">

<label>

Mensaje

</label>

<textarea
class="form-control"
rows="6"></textarea>

</div>

<button
class="btn btn-warning w-100">

Enviar

</button>

</form>

</div>

</div>

</div>

</div>

<hr class="mt-5">

<h3 class="text-center">

Nuestra Ubicación

</h3>

<br>

<div class="ratio ratio-16x9">
    
<iframe
src="https://www.google.com/maps?q=18.42852210998535,-68.98727416992188&z=17&output=embed"
width="100%"
height="450"
style="border:0;"
allowfullscreen=""
loading="lazy">

</iframe>

</div>

<?php include("includes/footer.php"); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>

<?php

mysqli_close($conexion);

?>