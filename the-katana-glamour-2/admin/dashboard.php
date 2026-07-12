<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

if(!isset($_SESSION["id"])){
    header("Location: login.php");
    exit();
}

require_once("../database/conexion.php");

$totalProductos = mysqli_num_rows(mysqli_query($conexion,"SELECT id FROM productos"));
$totalPedidos   = mysqli_num_rows(mysqli_query($conexion,"SELECT id FROM pedidos"));
$totalUsuarios  = mysqli_num_rows(mysqli_query($conexion,"SELECT id FROM usuarios"));
?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/style.css">

<style>

body{
    background:#f4f4f4;
}

.sidebar{

    width:260px;
    height:100vh;
    background:#111;
    position:fixed;
    left:0;
    top:0;
    padding:25px;

}

.sidebar h2{

    color:#D4AF37;
    font-weight:bold;
    margin-bottom:40px;

}

.sidebar a{

    display:block;
    color:white;
    text-decoration:none;
    padding:15px;
    margin-bottom:10px;
    border-radius:10px;
    transition:.3s;

}

.sidebar a:hover{

    background:#D4AF37;
    color:#111;

}

.main{

    margin-left:260px;
    padding:40px;

}

.card-dashboard{

    border:none;
    border-radius:20px;
    padding:25px;
    box-shadow:0 10px 30px rgba(0,0,0,.08);

}

.numero{

    font-size:45px;
    font-weight:bold;
    color:#D4AF37;

}

.usuario{

    float:right;
    color:#777;

}

.card{
    border:none;
    border-radius:18px;
}

@media (max-width:768px){

.sidebar{
    position:relative;
    width:100%;
    height:auto;
}

.main{
    margin-left:0;
    padding:15px;
}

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

<div class="sidebar">

<h2>

The Katana<br>

Admin

</h2>

<a href="dashboard.php">

<i class="bi bi-speedometer2"></i>

Dashboard

</a>

<a href="productos/index.php">

<i class="bi bi-box-seam"></i>

Productos

</a>

<a href="pedidos/index.php">

<i class="bi bi-receipt"></i>

Pedidos / Facturación

</a>

<a href="configuracion/index.php">

<i class="bi bi-gear"></i>

Configuración

</a>

<a href="logout.php">

<i class="bi bi-box-arrow-right"></i>

Cerrar sesión

</a>

</div>

<div class="main">

<h1>

Panel de Administración

</h1>

<p class="usuario">

Bienvenido

<b>

<?= $_SESSION["usuario"] ?>

</b>

</p>

<br><br>

<div class="row">

<div class="col-md-4 mb-4">

<div class="card-dashboard bg-white">

<h4>

Productos

</h4>

<div class="numero">

<?= $totalProductos ?>

</div>

</div>

</div>

<div class="col-md-4 mb-4">

<div class="card-dashboard bg-white">

<h4>

Pedidos

</h4>

<div class="numero">

<?= $totalPedidos ?>

</div>

</div>

</div>

<div class="col-md-4 mb-4">

<div class="card-dashboard bg-white">

<h4>

Usuarios

</h4>

<div class="numero">

<?= $totalUsuarios ?>

</div>

</div>

</div>

</div>

</div>

</body>

</html>