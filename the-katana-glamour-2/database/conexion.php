<?php

$host = "localhost";
$usuario = "root";
$password = "";
$basedatos = "the_katana_glamour_v2";

$conexion = new mysqli($host, $usuario, $password, $basedatos);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$conexion->set_charset("utf8");
?>