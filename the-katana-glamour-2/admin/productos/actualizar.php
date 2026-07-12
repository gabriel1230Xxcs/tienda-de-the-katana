<?php
session_start();

if(!isset($_SESSION["id"])){
    header("Location: ../login.php");
    exit();
}

require_once("../../database/conexion.php");

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $id = intval($_POST["id"]);

    $categoria = mysqli_real_escape_string($conexion,$_POST["categoria"]);
    $subcategoria = mysqli_real_escape_string($conexion,$_POST["subcategoria"]);
    $tipo = mysqli_real_escape_string($conexion,$_POST["tipo"]);
    $nombre = mysqli_real_escape_string($conexion,$_POST["nombre"]);
    $descripcion = mysqli_real_escape_string($conexion,$_POST["descripcion"]);

    $precio = mysqli_real_escape_string($conexion,$_POST["precio"]);
    $precio_oferta = mysqli_real_escape_string($conexion,$_POST["precio_oferta"]);
    $stock = mysqli_real_escape_string($conexion,$_POST["stock"]);
    $estado = mysqli_real_escape_string($conexion,$_POST["estado"]);

    $en_oferta = isset($_POST["en_oferta"]) ? 1 : 0;

    // Obtener imagen actual
    $consulta = mysqli_query($conexion,"
        SELECT imagen
        FROM productos
        WHERE id='$id'
    ");

    $producto = mysqli_fetch_assoc($consulta);

    $imagen = $producto["imagen"];

    

    // Cambiar imagen
    if(isset($_FILES["imagen"]) && $_FILES["imagen"]["error"]==0){

        if($imagen != "" && file_exists("../../uploads/productos/".$imagen)){
            unlink("../../uploads/productos/".$imagen);
        }

        $extension = pathinfo($_FILES["imagen"]["name"],PATHINFO_EXTENSION);

        $imagen = time().rand(1000,9999).".".$extension;

        move_uploaded_file(
            $_FILES["imagen"]["tmp_name"],
            "../../uploads/productos/".$imagen
        );
    }

    $sql = "
    UPDATE productos SET

    categoria_id='$categoria',
    subcategoria_id='$subcategoria',
    tipo_producto_id='$tipo',
    nombre='$nombre',
    descripcion='$descripcion',
    precio='$precio',
    precio_oferta='$precio_oferta',
    en_oferta='$en_oferta',
    imagen='$imagen',
    stock='$stock',
    estado='$estado'

    WHERE id='$id'
    ";

    if(mysqli_query($conexion,$sql)){

        mysqli_close($conexion);

        header("Location: index.php");
        exit();

    }else{

        $error = mysqli_error($conexion);

        mysqli_close($conexion);
?>
<!DOCTYPE html>

<html lang="es">

<head>

<meta charset="UTF-8">

<title>Error</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="alert alert-danger text-center">

<h3>Error al actualizar el producto</h3>

<p><?php echo $error; ?></p>

<a href="editar.php?id=<?php echo $id; ?>" class="btn btn-danger">

Volver

</a>

</div>

</div>

</body>

</html>

<?php

    }

}else{

    header("Location: index.php");
    exit();

}
?>