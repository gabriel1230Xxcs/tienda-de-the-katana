<?php
session_start();

if(!isset($_SESSION["id"])){
    header("Location: ../login.php");
    exit();
}

require_once("../../database/conexion.php");

$config = mysqli_query($conexion,"
SELECT *
FROM configuracion
LIMIT 1
");

$datos = mysqli_fetch_assoc($config);

if(isset($_POST["guardar"])){

$empresa=mysqli_real_escape_string($conexion,$_POST["empresa"]);
$telefono=mysqli_real_escape_string($conexion,$_POST["telefono"]);
$correo=mysqli_real_escape_string($conexion,$_POST["correo"]);
$direccion=mysqli_real_escape_string($conexion,$_POST["direccion"]);
$facebook=mysqli_real_escape_string($conexion,$_POST["facebook"]);
$instagram=mysqli_real_escape_string($conexion,$_POST["instagram"]);
$whatsapp=mysqli_real_escape_string($conexion,$_POST["whatsapp"]);

$logo=$datos["logo"];

if(isset($_FILES["logo"]) && $_FILES["logo"]["error"]==0){

if($logo!="" && file_exists("../../assets/img/".$logo)){

unlink("../../assets/img/".$logo);

}

$extension=pathinfo($_FILES["logo"]["name"],PATHINFO_EXTENSION);

$logo=time().".".$extension;

move_uploaded_file(

$_FILES["logo"]["tmp_name"],

"../../assets/img/".$logo

);

}

mysqli_query($conexion,"
UPDATE configuracion SET

empresa='$empresa',
telefono='$telefono',
correo='$correo',
direccion='$direccion',
facebook='$facebook',
instagram='$instagram',
whatsapp='$whatsapp',
logo='$logo'

WHERE id=1
");

header("Location:index.php");
exit();

}

?>
<!DOCTYPE html>

<html lang="es">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width,initial-scale=1">

<title>Configuración</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">

<link rel="stylesheet"
href="../../assets/css/style.css">

<style>

body{

background:#f4f4f4;

}

.card{

border:none;

border-radius:18px;

box-shadow:0 8px 20px rgba(0,0,0,.08);

}
/* ===========================
   RESPONSIVE
=========================== */

@media (max-width:768px){

.sidebar{
    position:relative;
    width:100%;
    height:auto;
    padding:15px;
}

.main{
    margin-left:0;
    padding:15px;
}

.row{
    margin:0;
}

.col-md-3,
.col-md-4,
.col-md-6,
.col-md-12{
    width:100%;
    margin-bottom:15px;
}

.card{
    margin-bottom:15px;
}

table{
    display:block;
    overflow-x:auto;
    white-space:nowrap;
}

.btn{
    width:100%;
    margin-bottom:10px;
}

input,
select,
textarea{
    width:100%;
}

}
</style>

</head>

<body>

<div class="container mt-5">

<div class="card">

<div class="card-header bg-dark text-white">

<h3>

Configuración del Sistema

</h3>

</div>

<div class="card-body">

<form
method="POST"
enctype="multipart/form-data">

<div class="row">

<div class="col-md-6 mb-3">

<label>

Empresa

</label>

<input
type="text"
name="empresa"
class="form-control"
value="<?= $datos["empresa"] ?>">

</div>

<div class="col-md-6 mb-3">

<label>

Teléfono

</label>

<input
type="text"
name="telefono"
class="form-control"
value="<?= $datos["telefono"] ?>">

</div>

<div class="col-md-6 mb-3">

<label>

Correo

</label>

<input
type="email"
name="correo"
class="form-control"
value="<?= $datos["correo"] ?>">

</div>

<div class="col-md-6 mb-3">

<label>

WhatsApp

</label>

<input
type="text"
name="whatsapp"
class="form-control"
value="<?= $datos["whatsapp"] ?>">

</div>

<div class="col-md-12 mb-3">

<label>

Dirección

</label>

<input
type="text"
name="direccion"
class="form-control"
value="<?= $datos["direccion"] ?>">

</div>

<div class="col-md-6 mb-3">

<label>

Facebook

</label>

<input
type="text"
name="facebook"
class="form-control"
value="<?= $datos["facebook"] ?>">

</div>

<div class="col-md-6 mb-3">

<label>

Instagram

</label>

<input
type="text"
name="instagram"
class="form-control"
value="<?= $datos["instagram"] ?>">

</div>

<div class="col-md-12 mb-3">

<label>

Logo

</label>

<br>

<?php

if($datos["logo"]!=""){

?>

<img
src="../../assets/img/<?= $datos["logo"] ?>"
width="150"
class="img-thumbnail mb-3">

<?php

}

?>

<input
type="file"
name="logo"
class="form-control">

</div>

<div class="col-md-6">

<a
href="../dashboard.php"
class="btn btn-secondary w-100">

Volver

</a>

</div>

<div class="col-md-6">

<button
type="submit"
name="guardar"
class="btn btn-warning w-100">

Guardar Configuración

</button>

</div>

</div>

</form>

</div>

</div>

</div>

</body>

</html>