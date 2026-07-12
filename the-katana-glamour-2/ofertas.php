<?php
session_start();

require_once("database/conexion.php");

$sql = "
SELECT
    productos.*,
    categorias.nombre AS categoria
FROM productos
INNER JOIN categorias
ON productos.categoria_id = categorias.id
WHERE productos.estado = 1
AND productos.en_oferta = 1
ORDER BY productos.id DESC
";

$resultado = mysqli_query($conexion, $sql);

if(!$resultado){
    die("Error en la consulta: ".mysqli_error($conexion));
}

$total = mysqli_num_rows($resultado);
?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width,initial-scale=1">

<title>Ofertas</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">

<style>

body{
    background:#f5f5f5;
}

.titulo{
    font-size:40px;
    font-weight:bold;
    text-align:center;
    margin:40px 0;
}

.card{
    border:none;
    border-radius:15px;
    box-shadow:0 8px 20px rgba(0,0,0,.08);
    transition:.3s;
}

.card:hover{
    transform:translateY(-6px);
}

.card img{
    height:270px;
    object-fit:cover;
}

.precio{
    font-size:28px;
    font-weight:bold;
    color:#dc3545;
}

</style>

</head>

<body>

<?php include("includes/navbar.php"); ?>

<div class="container">

<div class="titulo">

🔥 OFERTAS ESPECIALES 🔥

</div>

<div class="row">

<?php

while($fila=mysqli_fetch_assoc($resultado)){

?>

<div class="col-md-3 mb-4">

<div class="card border border-danger">

<span class="badge bg-danger position-absolute m-2">

🔥 OFERTA

</span>

<?php

if($fila["imagen"]!=""){

?>

<img
src="uploads/productos/<?= $fila["imagen"] ?>"
class="card-img-top">

<?php

}else{

?>

<img
src="assets/img/no-image.png"
class="card-img-top">

<?php

}

?>

<div class="card-body">

<h5>

<?= $fila["nombre"] ?>

</h5>

<p class="text-muted">

<?= $fila["categoria"] ?>

</p>

<p class="text-decoration-line-through text-secondary mb-1">

RD$ <?= number_format($fila["precio"],2) ?>

</p>

<div class="precio">

RD$ <?= number_format($fila["precio_oferta"],2) ?>

</div>

<hr>

<div class="d-grid gap-2">

<a
href="detalle_producto.php?id=<?= $fila["id"] ?>"
class="btn btn-danger">

Ver Producto

</a>

<a
href="carrito.php?agregar=<?= $fila["id"] ?>"
class="btn btn-outline-dark">

<i class="bi bi-cart-plus"></i>

Agregar al Carrito

</a>

</div>

</div>

</div>

</div>

<?php

}

?>

</div>

<?php

if($total==0){

?>

<div class="alert alert-warning text-center mt-4">

<h4>

No hay productos en oferta por el momento.

</h4>

<p>

Muy pronto tendremos nuevas promociones.

</p>

<a
href="productos.php"
class="btn btn-dark">

Ver Todos los Productos

</a>

</div>

<?php

}

?>

<hr>

<div class="row mt-4">

<div class="col-md-6">

<a
href="index.php"
class="btn btn-secondary">

<i class="bi bi-arrow-left"></i>

Volver al Inicio

</a>

</div>

<div class="col-md-6 text-end">

<span class="badge bg-dark fs-6">

Productos en Oferta:

<?= $total ?>

</span>

</div>

</div>

</div>

<?php include("includes/footer.php"); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>

<?php

mysqli_close($conexion);

?>
