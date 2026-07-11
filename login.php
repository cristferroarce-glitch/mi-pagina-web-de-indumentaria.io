<?php
session_start();

if(isset($_SESSION['usuario'])){
    header("Location: admin/dashboard.php");
}
?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login | Fashion Styles</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

body{

background:linear-gradient(135deg,#111,#222,#444);
height:100vh;
display:flex;
justify-content:center;
align-items:center;
font-family:Arial,Helvetica,sans-serif;

}

.card{

width:420px;
border:none;
border-radius:20px;
box-shadow:0 15px 35px rgba(0,0,0,.4);

}

.card-header{

background:#111;
color:#fff;
text-align:center;
padding:25px;
font-size:28px;
font-weight:bold;
border-radius:20px 20px 0 0;

}

.form-control{

height:50px;

}

.btn-login{

background:#ffc107;
border:none;
height:50px;
font-size:18px;
font-weight:bold;

}

.btn-login:hover{

background:#e0a800;

}

.logo{

font-size:55px;
color:#ffc107;
margin-bottom:15px;

}

</style>

</head>

<body>

<div class="card">

<div class="card-header">

<div class="logo">

<i class="fa-solid fa-shirt"></i>

</div>

Fashion Styles

</div>

<div class="card-body p-4">

<form action="validar_login.php" method="POST">

<div class="mb-3">

<label>Correo</label>

<input
type="email"
name="correo"
class="form-control"
placeholder="correo"
required>

</div>

<div class="mb-3">

<label>Contraseña</label>

<input
type="password"
name="password"
class="form-control"
placeholder="contraseña"
required>

</div>

<div class="d-grid">

<button class="btn btn-login">

<i class="fa-solid fa-right-to-bracket"></i>

Iniciar Sesión

</button>

</div>

</form>

<hr>

<div class="text-center">

<a href="index.php">

Volver a la tienda

</a>

</div>

</div>

</div>
