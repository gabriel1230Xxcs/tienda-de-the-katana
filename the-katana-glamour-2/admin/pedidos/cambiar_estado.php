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

$pedido = mysqli_query($conexion,"
SELECT *
FROM pedidos
WHERE id='$id'
");

if(mysqli_num_rows($pedido)==0){

    header("Location: index.php");
    exit();

}

$datos = mysqli_fetch_assoc($pedido);

$estadoActual = $datos["estado"];

if(isset($_POST["guardar"])){

    $estado = mysqli_real_escape_string($conexion,$_POST["estado"]);

    mysqli_query($conexion,"
    UPDATE pedidos
    SET estado='$estado'
    WHERE id='$id'
    ");

    header("Location: ver.php?id=".$id);
    exit();

}

?>

<!DOCTYPE html>

<html lang="es">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Cambiar Estado</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">

<link rel="stylesheet" href="../../assets/css/style.css">

<style>

body{
background:#f4f4f4;
}

.contenedor{
max-width:700px;
margin:50px auto;
}

.card{
border:none;
border-radius:18px;
box-shadow:0 8px 20px rgba(0,0,0,.08);
}

</style>

</head>

<body>

<div class="container contenedor">

<div class="card">

<div class="card-header bg-dark text-white">

<h3>

<i class="bi bi-arrow-repeat"></i>

Cambiar Estado del Pedido

</h3>

</div>

<div class="card-body">

<form method="POST">

<div class="mb-4">

<label class="form-label">

Estado Actual

</label>

<input
type="text"
class="form-control"
value="<?= $estadoActual ?>"
readonly>

</div>

<div class="mb-4">

<label class="form-label">

Nuevo Estado

</label>

<select
name="estado"
class="form-select"
required>

<option
value="Pendiente"
<?=($estadoActual=="Pendiente")?"selected":"";?>>

Pendiente

</option>

<option
value="En proceso"
<?=($estadoActual=="En proceso")?"selected":"";?>>

En proceso

</option>

<option
value="Entregado"
<?=($estadoActual=="Entregado")?"selected":"";?>>

Entregado

</option>

<option
value="Cancelado"
<?=($estadoActual=="Cancelado")?"selected":"";?>>

Cancelado

</option>

</select>

</div>

<div class="row">

<div class="col-md-6">

<a
href="ver.php?id=<?= $id ?>"
class="btn btn-secondary w-100">

<i class="bi bi-arrow-left"></i>

Volver

</a>

</div>

<div class="col-md-6">

<button
type="submit"
name="guardar"
class="btn btn-warning w-100">

<i class="bi bi-save"></i>

Guardar Cambios

</button>

</div>

</div>

</form>

</div>

</div>

</div>

</body>

</html>

<?php

mysqli_close($conexion);

?>