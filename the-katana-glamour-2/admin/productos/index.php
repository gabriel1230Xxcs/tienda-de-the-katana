<?php
session_start();

if (!isset($_SESSION["id"])) {
    header("Location: ../login.php");
    exit();
}

require_once("../../database/conexion.php");

$buscar = "";

if (isset($_GET["buscar"])) {
    $buscar = trim($_GET["buscar"]);
}

$sql = "SELECT
productos.*,
categorias.nombre AS categoria,
subcategorias.nombre AS subcategoria,
tipos_productos.nombre AS tipo
FROM productos
INNER JOIN categorias
ON productos.categoria_id=categorias.id
INNER JOIN subcategorias
ON productos.subcategoria_id=subcategorias.id
INNER JOIN tipos_productos
ON productos.tipo_producto_id=tipos_productos.id";

if($buscar!=""){

$sql.=" WHERE

productos.nombre LIKE '%$buscar%'

OR categorias.nombre LIKE '%$buscar%'

OR subcategorias.nombre LIKE '%$buscar%'

OR tipos_productos.nombre LIKE '%$buscar%'";

}

$sql.=" ORDER BY productos.id DESC";

$resultado=mysqli_query($conexion,$sql);

?>

<!DOCTYPE html>

<html lang="es">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1">

<title>Productos</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">

<link rel="stylesheet"
href="../../assets/css/style.css">

<style>

body{

background:#f4f4f4;

}

.sidebar{

position:fixed;

left:0;

top:0;

width:260px;

height:100vh;

background:#111;

padding:25px;

}

.sidebar h2{

color:#D4AF37;

font-weight:bold;

margin-bottom:35px;

}

.sidebar a{

display:block;

padding:14px;

margin-bottom:10px;

border-radius:10px;

text-decoration:none;

color:white;

transition:.3s;

}

.sidebar a:hover{

background:#D4AF37;

color:#111;

}

.main{

margin-left:260px;

padding:35px;

}

.card{

border:none;

border-radius:18px;

box-shadow:0 8px 20px rgba(0,0,0,.08);

}

img{

border-radius:10px;

object-fit:cover;

}

.stock-bajo{

color:red;

font-weight:bold;

}

.stock-normal{

color:green;

font-weight:bold;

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

Katana Admin

</h2>

<a href="../dashboard.php">

<i class="bi bi-speedometer2"></i>

Dashboard

</a>

<a href="index.php">

<i class="bi bi-box-seam"></i>

Productos

</a>

<a href="../pedidos/index.php">

<i class="bi bi-receipt"></i>

Pedidos

</a>

<a href="../configuracion/index.php">

<i class="bi bi-gear"></i>

Configuración

</a>

<a href="../logout.php">

<i class="bi bi-box-arrow-right"></i>

Salir

</a>

</div>

<div class="main">

<div class="card">

<div class="card-body">

<div class="row">

<div class="col-md-6">

<h3>

Lista de Productos

</h3>

</div>

<div class="col-md-6 text-end">

<a
href="agregar.php"
class="btn btn-warning">

<i class="bi bi-plus-circle"></i>

Agregar Producto

</a>

</div>

</div>

<hr>

<form
method="GET">

<div class="row">

<div class="col-md-10">

<input
type="text"
name="buscar"
class="form-control"
placeholder="Buscar producto..."
value="<?= $buscar ?>">

</div>

<div class="col-md-2">

<button
class="btn btn-dark w-100">

Buscar

</button>

</div>

</div>

</form>

<br>

<table class="table table-hover table-bordered align-middle">

<thead class="table-dark">

<tr>

<th>ID</th>

<th>Imagen</th>

<th>Producto</th>

<th>Categoría</th>

<th>Subcategoría</th>

<th>Tipo</th>

<th>Precio</th>

<th>Stock</th>

<th>Estado</th>

<th>Acciones</th>

</tr>

</thead>

<tbody>

<?php

while($fila=mysqli_fetch_assoc($resultado)){

?>

<tr>

<td>

<?= $fila["id"] ?>

</td>

<td width="90">

<?php

if($fila["imagen"]!=""){

?>

<img
src="../../uploads/productos/<?= $fila["imagen"] ?>"
width="70"
height="70">

<?php

}else{

?>

<img
src="../../assets/img/no-image.png"
width="70"
height="70">

<?php

}

?>

</td>

<td>

<b>

<?= $fila["nombre"] ?>

</b>

<br>

<small class="text-secondary">

<?= $fila["descripcion"] ?>

</small>

</td>

<td>

<?= $fila["categoria"] ?>

</td>

<td>

<?= $fila["subcategoria"] ?>

</td>

<td>

<?= $fila["tipo"] ?>

</td>

<td>

RD$

<?= number_format($fila["precio"],2) ?>

</td>

<td>

<?php

if($fila["stock"]<=5){

?>

<span class="stock-bajo">

<?= $fila["stock"] ?>

</span>

<?php

}else{

?>

<span class="stock-normal">

<?= $fila["stock"] ?>

</span>

<?php

}

?>

</td>

<td>

<?php

if($fila["estado"]==1){

?>

<span class="badge bg-success">

Activo

</span>

<?php

}else{

?>

<span class="badge bg-danger">

Inactivo

</span>

<?php

}

?>

</td>

<td>

<div class="btn-group">

<a
href="editar.php?id=<?= $fila["id"] ?>"
class="btn btn-primary btn-sm">

<i class="bi bi-pencil"></i>

</a>

<a
href="eliminar.php?id=<?= $fila["id"] ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('¿Desea eliminar este producto?')">

<i class="bi bi-trash"></i>

</a>

<a
href="#"
class="btn btn-success btn-sm">

<i class="bi bi-eye"></i>

</a>

</div>

</td>

</tr>

<?php

}

?>

</tbody>

<tfoot>

<tr>

<th colspan="10">

Total de Productos:

<?= mysqli_num_rows($resultado) ?>

</th>

</tr>

</tfoot>

</table>

<hr>

<div class="row">

<div class="col-md-6">

<a
href="../dashboard.php"
class="btn btn-secondary">

<i class="bi bi-arrow-left"></i>

Volver al Dashboard

</a>

</div>

<div class="col-md-6 text-end">

<a
href="agregar.php"
class="btn btn-warning">

<i class="bi bi-plus-circle"></i>

Nuevo Producto

</a>

</div>

</div>

</div>

</div>

</div>

</body>

</html>

<?php

mysqli_close($conexion);

?>