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

/* No permitir eliminar el usuario logueado */

if($id == $_SESSION["id"]){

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

<div class="alert alert-warning text-center">

<h3>

No puedes eliminar el usuario que tiene la sesión iniciada.

</h3>

<a
href="index.php"
class="btn btn-warning">

Volver

</a>

</div>

</div>

</body>

</html>

<?php

exit();

}

/* Eliminar usuario */

$eliminar=mysqli_query($conexion,"
DELETE FROM usuarios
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

<title>Usuario Eliminado</title>

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="alert alert-success text-center">

<h3>

<i class="bi bi-check-circle-fill"></i>

Usuario eliminado correctamente.

</h3>

<p>

Redireccionando...

</p>

<a
href="index.php"
class="btn btn-success">

Ir ahora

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

Error al eliminar el usuario.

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