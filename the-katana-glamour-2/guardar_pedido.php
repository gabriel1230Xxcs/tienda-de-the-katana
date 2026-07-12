<?php
session_start();

require_once("database/conexion.php");

if(!isset($_SESSION["carrito"]) || count($_SESSION["carrito"])==0){

    header("Location: carrito.php");
    exit();

}

$cliente = mysqli_real_escape_string($conexion,$_POST["cliente"]);
$telefono = mysqli_real_escape_string($conexion,$_POST["telefono"]);
$direccion = mysqli_real_escape_string($conexion,$_POST["direccion"]);

$total = 0;

/* Calcular total */

foreach($_SESSION["carrito"] as $id=>$cantidad){

    $sql = mysqli_query($conexion,"
    SELECT precio
    FROM productos
    WHERE id='$id'
    ");

    $producto = mysqli_fetch_assoc($sql);

    $total += $producto["precio"] * $cantidad;

}

/* Guardar pedido */

mysqli_query($conexion,"
INSERT INTO pedidos
(cliente,telefono,direccion,total)

VALUES

('$cliente','$telefono','$direccion','$total')
");

$pedido_id = mysqli_insert_id($conexion);

/* Guardar detalle */

foreach($_SESSION["carrito"] as $id=>$cantidad){

    $sql = mysqli_query($conexion,"
    SELECT precio
    FROM productos
    WHERE id='$id'
    ");

    $producto = mysqli_fetch_assoc($sql);

    $precio = $producto["precio"];

    $subtotal = $precio * $cantidad;

    mysqli_query($conexion,"
    INSERT INTO detalle_pedidos
    (pedido_id,producto_id,cantidad,precio,subtotal)

    VALUES

    ('$pedido_id','$id','$cantidad','$precio','$subtotal')
    ");

}

/* Vaciar carrito */

unset($_SESSION["carrito"]);

header("Location: pedido_exitoso.php");

exit();

?>