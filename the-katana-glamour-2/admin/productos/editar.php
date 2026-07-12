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

$sql = "SELECT * FROM productos WHERE id='$id'";
$resultado = mysqli_query($conexion,$sql);

if(mysqli_num_rows($resultado)==0){
    header("Location: index.php");
    exit();
}

$producto = mysqli_fetch_assoc($resultado);

$categorias = mysqli_query($conexion,"
SELECT *
FROM categorias
WHERE estado=1
ORDER BY nombre ASC
");

$subcategorias = mysqli_query($conexion,"
SELECT *
FROM subcategorias
WHERE estado=1
ORDER BY nombre ASC
");

$tipos = mysqli_query($conexion,"
SELECT *
FROM tipos_productos
WHERE estado=1
ORDER BY nombre ASC
");

?>

<!DOCTYPE html>

<html lang="es">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1">

<title>Editar Producto</title>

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
margin-bottom:35px;
}

.sidebar a{
display:block;
padding:14px;
margin-bottom:10px;
text-decoration:none;
color:white;
border-radius:10px;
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

<h2>Katana Admin</h2>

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

<div class="card-header bg-dark text-white">

<h3>

<i class="bi bi-pencil-square"></i>

Editar Producto

</h3>

</div>

<div class="card-body">

<form
action="actualizar.php"
method="POST"
enctype="multipart/form-data">

<input
type="hidden"
name="id"
value="<?= $producto["id"] ?>">

<div class="row">

<div class="col-md-4 mb-3">

<label>Categoría</label>

<select
name="categoria"
class="form-select"
required>

<?php while($cat=mysqli_fetch_assoc($categorias)){ ?>

<option
value="<?= $cat["id"] ?>"
<?=($producto["categoria_id"]==$cat["id"])?"selected":"";?>>

<?= $cat["nombre"] ?>

</option>

<?php } ?>

</select>

</div>

<div class="col-md-4 mb-3">

<label>Subcategoría</label>

<select
name="subcategoria"
class="form-select"
required>

<?php while($sub=mysqli_fetch_assoc($subcategorias)){ ?>

<option
value="<?= $sub["id"] ?>"
<?=($producto["subcategoria_id"]==$sub["id"])?"selected":"";?>>

<?= $sub["nombre"] ?>

</option>

<?php } ?>

</select>

</div>

<div class="col-md-4 mb-3">

<label>Tipo</label>

<select
name="tipo"
class="form-select"
required>

<?php while($tipo=mysqli_fetch_assoc($tipos)){ ?>

<option
value="<?= $tipo["id"] ?>"
<?=($producto["tipo_producto_id"]==$tipo["id"])?"selected":"";?>>

<?= $tipo["nombre"] ?>

</option>

<?php } ?>

</select>

</div>

<div class="col-md-12 mb-3">

<label>

Nombre del Producto

</label>

<input
type="text"
name="nombre"
class="form-control"
value="<?= $producto["nombre"] ?>"
required>

</div>

<div class="col-md-12 mb-3">

<label>

Descripción

</label>

<textarea
name="descripcion"
class="form-control"
rows="5"><?= $producto["descripcion"] ?></textarea>

</div>

<div class="col-md-3 mb-3">

<label>

Precio Normal

</label>

<input
type="number"
step="0.01"
name="precio"
class="form-control"
value="<?= $producto["precio"] ?>"
required>

</div>

<div class="col-md-3 mb-3">

<label>

Precio Oferta

</label>

<input
type="number"
step="0.01"
name="precio_oferta"
class="form-control"
value="<?= $producto["precio_oferta"] ?>">

</div>

<div class="col-md-3 mb-3">

<label>

Stock

</label>

<input
type="number"
name="stock"
class="form-control"
value="<?= $producto["stock"] ?>"
required>

</div>

<div class="col-md-3 mb-3">

<label>

Estado

</label>

<select
name="estado"
class="form-select">

<option
value="1"
<?=($producto["estado"]==1)?"selected":"";?>>

Activo

</option>

<option
value="0"
<?=($producto["estado"]==0)?"selected":"";?>>

Inactivo

</option>

</select>

</div>

<div class="col-md-12 mb-3">

<label>

Imagen Actual

</label>

<br>

<?php

if($producto["imagen"]!=""){

?>

<img
src="../../uploads/productos/<?= $producto["imagen"] ?>"
width="150"
class="img-thumbnail">

<?php

}else{

?>

<div class="alert alert-secondary">

Este producto no tiene imagen.

</div>

<?php

}

?>

</div>

<div class="col-md-12 mb-4">

<div class="form-check form-switch">

<input
class="form-check-input"
type="checkbox"
id="en_oferta"
name="en_oferta"
value="1"
<?= ($producto["en_oferta"] == 1) ? "checked" : "" ?>>

<label
class="form-check-label fw-bold text-danger"
for="en_oferta">

🔥 Producto en Oferta

</label>

</div>

<small class="text-muted">

Si activas esta opción, el producto aparecerá automáticamente en la página de ofertas.

</small>

</div>

<div class="col-md-6">

<a
href="index.php"
class="btn btn-secondary w-100">

<i class="bi bi-arrow-left"></i>

Cancelar

</a>

</div>

<div class="col-md-6">

<button
type="submit"
class="btn btn-warning w-100">

<i class="bi bi-save"></i>

Actualizar Producto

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