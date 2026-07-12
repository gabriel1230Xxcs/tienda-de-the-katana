<?php
session_start();

if(!isset($_SESSION["id"])){
    header("Location: ../login.php");
    exit();
}

require_once("../../database/conexion.php");

if($_SERVER["REQUEST_METHOD"]=="POST"){

$nombre=mysqli_real_escape_string($conexion,$_POST["nombre"]);
$correo=mysqli_real_escape_string($conexion,$_POST["correo"]);
$password=md5($_POST["password"]);
$rol=mysqli_real_escape_string($conexion,$_POST["rol"]);
$estado=mysqli_real_escape_string($conexion,$_POST["estado"]);
$telefono=mysqli_real_escape_string($conexion,$_POST["telefono"]);
$direccion=mysqli_real_escape_string($conexion,$_POST["direccion"]);

$verificar=mysqli_query($conexion,"
SELECT id
FROM usuarios
WHERE correo='$correo'
");

if(mysqli_num_rows($verificar)>0){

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

El correo ya está registrado.

</h3>

<a
href="agregar.php"
class="btn btn-danger">

Volver

</a>

</div>

</div>

</body>

</html>

<?php

exit();

}

$sql="INSERT INTO usuarios(

nombre,
correo,
password,
rol,
estado,
telefono,
direccion

)

VALUES(

'$nombre',
'$correo',
'$password',
'$rol',
'$estado',
'$telefono',
'$direccion'

)";

if(mysqli_query($conexion,$sql)){

?>

<!DOCTYPE html>

<html lang="es">

<head>

<meta charset="UTF-8">

<meta http-equiv="refresh" content="2;url=index.php">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<title>Usuario Guardado</title>

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="alert alert-success text-center">

<h3>

<i class="bi bi-check-circle-fill"></i>

Usuario registrado correctamente.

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

Error al guardar el usuario.

</h3>

<p>

<?= mysqli_error($conexion) ?>

</p>

<a
href="agregar.php"
class="btn btn-danger">

Volver

</a>

</div>

</div>

</body>

</html>

<?php

}

}

mysqli_close($conexion);

?>