<?php
session_start();

require_once("database/conexion.php");

if(!isset($_SESSION["carrito"]) || count($_SESSION["carrito"])==0){

    header("Location: carrito.php");
    exit();

}

$telefono = "18292694682"; // TU NÚMERO DE WHATSAPP

$mensaje = "🛍️ *NUEVO PEDIDO*%0A%0A";

$total = 0;

foreach($_SESSION["carrito"] as $id=>$cantidad){

    $sql = mysqli_query($conexion,"
    SELECT nombre,precio,precio_oferta,en_oferta
    FROM productos
    WHERE id='$id'
    ");

    if(mysqli_num_rows($sql)>0){

        $producto = mysqli_fetch_assoc($sql);

        if($producto["en_oferta"]==1){

            $precio = $producto["precio_oferta"];

        }else{

            $precio = $producto["precio"];

        }

        $subtotal = $precio * $cantidad;

        $total += $subtotal;

        $mensaje .= "• ".$producto["nombre"];
        $mensaje .= " x".$cantidad;
        $mensaje .= "%0A";
        $mensaje .= "RD$ ".number_format($subtotal,2);
        $mensaje .= "%0A%0A";

    }

}

$mensaje .= "--------------------%0A";

$mensaje .= "💰 TOTAL: RD$ ".number_format($total,2)."%0A%0A";

$mensaje .= "Gracias por su compra.";

header("Location: https://wa.me/".$telefono."?text=".$mensaje);

exit();

?>