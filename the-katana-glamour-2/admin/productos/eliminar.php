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

/* Buscar imagen */

$sql = mysqli_query($conexion,"
SELECT imagen
FROM productos
WHERE id='$id'
");

if(mysqli_num_rows($sql)==0){

    header("Location: index.php");
    exit();

}

$producto = mysqli_fetch_assoc($sql);

/* Eliminar imagen */

if($producto["imagen"]!=""){

    $ruta="../../uploads/productos/".$producto["imagen"];

    if(file_exists($ruta)){

        unlink($ruta);

    }

}

/* Eliminar producto */

$eliminar=mysqli_query($conexion,"
DELETE FROM productos
WHERE id='$id'
");

if($eliminar){

?>

<!DOCTYPE html>

<html lang="es">

<head>

<meta charset="UTF-8">

<meta http-equiv="refresh" content="2;url=index.php">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<title>Producto Eliminado</title>

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="alert alert-success text-center">

<h3>

<i class="bi bi-check-circle-fill"></i>

Producto eliminado correctamente.

</h3>

<p>

Redireccionando...

</p>

<a
href="index.php"
class="btn btn-success">

Volver

</a>

</div>

</div>

</body>

</html>

<?php

}else{

?>

<!DOCTYPE html>

<html lang="es">

<head>

<meta charset="UTF-8">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<title>Error</title>

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="alert alert-danger text-center">

<h3>

Error al eliminar el producto.

</h3>

<p>

<?= mysqli_error($conexion) ?>

</p>

<a
href="index.php"
class="btn btn-danger">

Volver

</a>

</div>

</div>

</body>

</html>

<?php

}

mysqli_close($conexion);

?>