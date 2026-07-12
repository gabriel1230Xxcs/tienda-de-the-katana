<?php

require_once(__DIR__."/../database/conexion.php");

$config=mysqli_query($conexion,"
SELECT *
FROM configuracion
LIMIT 1
");

$empresa=mysqli_fetch_assoc($config);

?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">

<div class="container">

<a
class="navbar-brand fw-bold"
href="index.php">

<a class="navbar-brand d-flex align-items-center" href="index.php">

<img
src="assets/img/logo.png"
alt="Logo"
height="65"
class="me-3">

<span class="fw-bold text-white">

THE KATANA GLAMOUR

</span>

</a>

</a>

<button
class="navbar-toggler"
type="button"
data-bs-toggle="collapse"
data-bs-target="#menu">

<span class="navbar-toggler-icon"></span>

</button>

<div
class="collapse navbar-collapse"
id="menu">

<ul class="navbar-nav ms-auto">

<li class="nav-item">

<a
class="nav-link"
href="index.php">

Inicio

</a>

</li>

<li class="nav-item">

<a
class="nav-link"
href="productos.php?categoria=Hombres">

Hombre

</a>

</li>

<li class="nav-item">

<a
class="nav-link"
href="productos.php?categoria=Mujeres">

Mujer

</a>

</li>

<li class="nav-item">

<a
class="nav-link"
href="ofertas.php">

Ofertas

</a>

</li>

<li class="nav-item">

<a
class="nav-link"
href="contacto.php">

Contacto

</a>

</li>

<li class="nav-item">

<a
class="nav-link"
href="carrito.php">

🛒 Carrito

<?php

if(isset($_SESSION["carrito"])){

echo " (".count($_SESSION["carrito"]).")";

}

?>

</a>

</li>

</ul>

<form
class="d-flex ms-3"
action="buscar.php"
method="GET">

<input
class="form-control me-2"
type="search"
name="buscar"
placeholder="Buscar...">

<button
class="btn btn-warning">

Buscar

</button>

</form>

</div>

</div>

</nav>