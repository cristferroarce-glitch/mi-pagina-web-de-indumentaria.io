<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Fashion Styles | Tienda Online</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow">

<div class="container">

<a class="navbar-brand fw-bold fs-3" href="index.php">

<i class="fa-solid fa-shirt text-warning"></i>

Fashion <span class="text-warning">Styles</span>

</a>

<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">

<span class="navbar-toggler-icon"></span>

</button>

<div class="collapse navbar-collapse" id="menu">

<ul class="navbar-nav mx-auto">

<li class="nav-item">
<a class="nav-link active" href="index.php">
<i class="fa fa-house"></i> Inicio
</a>
</li>

<li class="nav-item">
<li class="nav-item">
<a class="nav-link" href="hombre.php">Hombre</a>
</li>
</a>
</li>

<li class="nav-item">
<li class="nav-item">
<a class="nav-link" href="mujer.php">Mujer</a>
</a>
</li>

<li class="nav-item">
<li class="nav-item">
<a class="nav-link" href="ninos.php">Niños</a>
</a>
</li>

<li class="nav-item">
<a class="nav-link" href="accesorios.php">Accesorios</a>
</a>
</li>

<li class="nav-item">
<a class="nav-link" href="ofertas.html">Ofertas</a>
</a>
</li>

<li class="nav-item">
<a class="nav-link" href="contactos.html">Contacto</a>
</a>
</li>

</ul>

<form class="d-flex">

<input class="form-control" placeholder="Buscar...">

<button class="btn btn-warning ms-2">

<i class="fa fa-search"></i>

</button>

</form>
<div class="ms-3 d-flex gap-2">

<a href="login.php" class="btn btn-outline-light">
<i class="fa fa-user"></i> Iniciar Sesión
</a>

<a href="registro.php" class="btn btn-success">
<i class="fa fa-user-plus"></i> Registrarse
</a>

<a href="carrito.php" class="btn btn-warning position-relative">

<i class="fa fa-cart-shopping"></i>

<span class="badge bg-danger position-absolute top-0 start-100 translate-middle">

<?php
session_start();

if(isset($_SESSION['carrito'])){
    echo count($_SESSION['carrito']);
}else{
    echo 0;
}
?>

</span>

</a>

</div>

<i class="fa fa-cart-shopping"></i>

<span class="badge bg-danger position-absolute top-0 start-100 translate-middle">

0

</span>

</a>

</div>

</div>

</div>

</nav>

<!-- SLIDER -->

<div id="slider" class="carousel slide" data-bs-ride="carousel">

<div class="carousel-inner">

<div class="carousel-item active">

<img src="img/banner1.avif" width="100%"  class="d-block w-100">

</div>

<div class="carousel-item">

<img src="img/banner2.avif" width="100%" class="d-block w-100">

</div>

<div class="carousel-item">

<img src="img/banner3.avif" width="100%"  class="d-block w-100">

</div>

</div>

<button class="carousel-control-prev" data-bs-target="#slider" data-bs-slide="prev">

<span class="carousel-control-prev-icon"></span>

</button>

<button class="carousel-control-next" data-bs-target="#slider" data-bs-slide="next">

<span class="carousel-control-next-icon"></span>

</button>

</div>

<!-- CATEGORIAS -->

<section class="container py-5">

<h2 class="text-center mb-5">

Categorías

</h2>

<div class="row">

<div class="col-md-3">

<div class="card shadow">

<img src="img/hombre.avif" class="card-img-top">

<div class="card-body text-center">

<h5>Hombre</h5>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card shadow">

<img src="img/mujer.jpg" class="card-img-top">

<div class="card-body text-center">

<h5>Mujer</h5>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card shadow">

<img src="img/ninos.avif" class="card-img-top">

<div class="card-body text-center">

<h5>Niños</h5>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card shadow">

<img src="img/accesorios.jpg" class="card-img-top">

<div class="card-body text-center">

<h5>Accesorios</h5>

</div>

</div>

</div>

</div>

</section>

<!-- PRODUCTOS -->

<section class="container">

<h2 class="text-center mb-5">

Productos Destacados

</h2>

<div class="row">

<?php

for($i=1;$i<=8;$i++){

?>

<div class="col-lg-3 col-md-6 mb-4">

<div class="card shadow h-100">

<img src="img/producto.webp" class="card-img-top">

<div class="card-body text-center">

<h5>Polo Fashion <?=$i?></h5>

<div class="mb-2 text-warning">

★★★★★

</div>

<p class="mb-1">
    <del class="text-secondary">S/ 99.90</del><p>

</p>

<h4 class="text-danger">

S/79.90

</h4>

<a href="agregar_carrito.php?id=<?=$i?>"  class="btn btn-dark w-100">

<i class="fa fa-cart-plus"></i>

Agregar al carrito

</a>                

</div>

</div>

</div>

<?php
}
?>

</div>

</div>

</section>

<!-- OFERTA -->

<section class="bg-warning text-center py-5 mt-5">

<div class="container">

<h1>

🔥 Hasta 50% de Descuento

</h1>

<p>

Solo esta semana

</p>

<a href="#" class="btn btn-dark btn-lg">

Comprar Ahora

</a>

</div>

</section>

<!-- NEWSLETTER -->

<section class="bg-dark text-white py-5">

<div class="container text-center">

<h2>

Suscríbete

</h2>

<p>

Recibe promociones y novedades.

</p>

<div class="row justify-content-center">

<div class="col-md-6">

<div class="input-group">

<input class="form-control" placeholder="Correo electrónico">

<button class="btn btn-warning">

Suscribirme

</button>

</div>

</div>

</div>

</div>

</section>

<!-- FOOTER -->

<footer class="bg-black text-white pt-5 pb-3">

<div class="container">

<div class="row">

<div class="col-md-4">

<h4 class="text-warning">

Fashion Styles

</h4>

<p>

La mejor moda para toda la familia.

</p>

</div>

<div class="col-md-4">

<h4>

Enlaces

</h4>

<p>Inicio</p>

<p>Productos</p>

<p>Ofertas</p>

<p>Contacto</p>

</div>

<div class="col-md-4">

<h4>

Síguenos

</h4>

<i class="fab fa-facebook fa-2x me-3"></i>

<i class="fab fa-instagram fa-2x me-3"></i>

<i class="fab fa-tiktok fa-2x"></i>

</div>

</div>

<hr>

<p class="text-center">

© 2026 Fashion Styles | Todos los derechos reservados

</p>

</div>

</footer>

<a href="https://wa.me/51930184229"

class="btn btn-success rounded-circle"

style="position:fixed;bottom:20px;right:20px;width:60px;height:60px;font-size:28px;display:flex;align-items:center;justify-content:center;z-index:999;">

<i class="fab fa-whatsapp"></i>

</a>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="js/script.js"></script>

</body>

</html>