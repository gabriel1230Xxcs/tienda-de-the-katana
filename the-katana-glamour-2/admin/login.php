<?php
session_start();

require_once("../database/conexion.php");

if(isset($_SESSION["id"])){
    header("Location: dashboard.php");
    exit();
}

$error = "";

if(isset($_POST["ingresar"])){

    $correo = trim($_POST["correo"]);
    $password = trim($_POST["password"]);

    if($correo == "" || $password == ""){
        $error = "Complete todos los campos.";
    }else{

        $sql = "SELECT * FROM usuarios WHERE correo=? AND estado=1";

        $stmt = mysqli_prepare($conexion,$sql);

        mysqli_stmt_bind_param($stmt,"s",$correo);

        mysqli_stmt_execute($stmt);

        $resultado = mysqli_stmt_get_result($stmt);

        if(mysqli_num_rows($resultado)==1){

            $usuario = mysqli_fetch_assoc($resultado);

            // Compatible con la contraseña MD5 que tienes ahora
            if(md5($password)==$usuario["password"]){

                $_SESSION["id"]=$usuario["id"];
                $_SESSION["usuario"]=$usuario["nombre"];
                $_SESSION["rol"]=$usuario["rol"];

                header("Location: dashboard.php");
                exit();

            }else{

                $error="Contraseña incorrecta.";

            }

        }else{

            $error="El usuario no existe.";

        }

    }

}
?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Login | Katana Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body class="login-body">

<div class="container">

<div class="login-box">

<div class="logo">

<i class="bi bi-shop"></i>

</div>

<h2 class="text-center mt-3">

The Katana Glamour

</h2>

<p class="text-center text-muted">

Panel Administrativo

</p>

<?php if($error!=""){ ?>

<div class="alert alert-danger">

<?= $error ?>

</div>

<?php } ?>

<form method="POST">

<div class="mb-3">

<label class="form-label">

Correo electrónico

</label>

<input
type="email"
name="correo"
class="form-control"
placeholder="Ingrese su correo"
required>

</div>

<div class="mb-4">

<label class="form-label">

Contraseña

</label>

<input
type="password"
name="password"
class="form-control"
placeholder="Ingrese su contraseña"
required>

</div>

<button
type="submit"
name="ingresar"
class="btn btn-dorado w-100">

<i class="bi bi-box-arrow-in-right"></i>

Ingresar

</button>

</form>

<hr>

<div class="text-center text-secondary">

© <?php echo date("Y"); ?> The Katana Glamour

</div>

</div>

</div>

</body>

</html>