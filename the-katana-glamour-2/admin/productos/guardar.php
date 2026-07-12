<?php
session_start();

if (!isset($_SESSION["id"])) {
    header("Location: ../login.php");
    exit();
}

require_once("../../database/conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $categoria      = mysqli_real_escape_string($conexion, $_POST["categoria"]);
    $subcategoria   = mysqli_real_escape_string($conexion, $_POST["subcategoria"]);
    $tipo           = mysqli_real_escape_string($conexion, $_POST["tipo"]);
    $nombre         = mysqli_real_escape_string($conexion, $_POST["nombre"]);
    $descripcion    = mysqli_real_escape_string($conexion, $_POST["descripcion"]);

    $precio         = mysqli_real_escape_string($conexion, $_POST["precio"]);
    $precio_oferta  = mysqli_real_escape_string($conexion, $_POST["precio_oferta"]);
    $stock          = mysqli_real_escape_string($conexion, $_POST["stock"]);
    $estado         = mysqli_real_escape_string($conexion, $_POST["estado"]);

    $en_oferta = isset($_POST["en_oferta"]) ? 1 : 0;

    $imagen = "";

    if (isset($_FILES["imagen"]) && $_FILES["imagen"]["error"] == 0) {

        $carpeta = "../../uploads/productos/";

        if (!file_exists($carpeta)) {
            mkdir($carpeta, 0777, true);
        }

        $extension = pathinfo($_FILES["imagen"]["name"], PATHINFO_EXTENSION);

        $imagen = time() . "_" . rand(1000, 9999) . "." . $extension;

        move_uploaded_file(
            $_FILES["imagen"]["tmp_name"],
            $carpeta . $imagen
        );
    }

    $sql = "INSERT INTO productos(

        categoria_id,
        subcategoria_id,
        tipo_producto_id,
        nombre,
        descripcion,
        precio,
        precio_oferta,
        en_oferta,
        imagen,
        stock,
        estado

    )

    VALUES(

        '$categoria',
        '$subcategoria',
        '$tipo',
        '$nombre',
        '$descripcion',
        '$precio',
        '$precio_oferta',
        '$en_oferta',
        '$imagen',
        '$stock',
        '$estado'

    )";

    if (mysqli_query($conexion, $sql)) {

        mysqli_close($conexion);

        header("Location: index.php");
        exit();

    } else {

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

            <div class="alert alert-danger">

                <h3>Error al guardar el producto</h3>

                <hr>

                <p><?= $error ?></p>

                <a href="agregar.php" class="btn btn-danger">

                    Volver

                </a>

            </div>

        </div>

        </body>

        </html>

        <?php

    }

} else {

    header("Location: index.php");
    exit();

}
?>