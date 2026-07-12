<?php
session_start();

if(!isset($_SESSION["carrito"]) || count($_SESSION["carrito"])==0){
    header("Location: carrito.php");
    exit();
}
?>

<!DOCTYPE html>

<html lang="es">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width,initial-scale=1">

<title>Finalizar Compra</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-7">

<div class="card shadow">

<div class="card-header bg-dark text-white">

<h3>Finalizar Compra</h3>

</div>

<div class="card-body">

<form action="guardar_pedido.php" method="POST">

<div class="mb-3">

<label>Nombre Completo</label>

<input
type="text"
name="cliente"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Teléfono</label>

<input
type="text"
name="telefono"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Dirección</label>

<textarea
name="direccion"
class="form-control"
rows="4"
required></textarea>

</div>

<button
class="btn btn-success w-100">

Confirmar Pedido

</button>

</form>

</div>

</div>

</div>

</div>

</div>

</body>

</html>