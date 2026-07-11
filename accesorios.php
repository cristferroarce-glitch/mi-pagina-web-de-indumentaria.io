<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Accesorios | Fashion Styles</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

body{
    background:#f8f9fa;
}

.banner{
    background:linear-gradient(rgba(0,0,0,.6),rgba(0,0,0,.6)),url("img/accesorios.jpg");
    background-size:cover;
    background-position:center;
    color:white;
    padding:80px 0;
}

.card{
    transition:.3s;
    border:none;
    border-radius:15px;
}

.card:hover{
    transform:translateY(-8px);
}

.precio{
    color:#dc3545;
    font-size:24px;
    font-weight:bold;
}

footer{
    background:#111;
    color:white;
}

</style>

</head>

<body>

<!-- Navbar -->

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">

<div class="container">

<a class="navbar-brand fw-bold" href="index.php">
<i class="fa-solid fa-shirt text-warning"></i>
Fashion <span class="text-warning">Styles</span>
</a>

<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="menu">

<ul class="navbar-nav ms-auto">

<li class="nav-item">
<a class="nav-link" href="index.php">Inicio</a>
</li>

<li class="nav-item">
<a class="nav-link active" href="accesorios.php">Accesorios</a>
</li>

<li class="nav-item">
<a class="nav-link" href="ofertas.php">Ofertas</a>
</li>

<li class="nav-item">
<a class="nav-link" href="contactos.html">Contacto</a>
</li>

</ul>

</div>

</div>

</nav>

<!-- Banner -->

<section class="banner text-center">

<div class="container">

<h1 class="display-4 fw-bold">

Accesorios

</h1>

<p class="lead">

Complementa tu estilo con nuestros mejores accesorios.

</p>

</div>

</section>

<!-- Productos -->

<div class="container py-5">

<div class="row g-4">

<div class="col-md-3">

<div class="card shadow">

<img src="img/reloj.jpg" class="card-img-top">

<div class="card-body text-center">

<h5>Reloj Deportivo</h5>

<p class="precio">S/ 149.90</p>

<a href="agregar_carrito.php?id=101" class="btn btn-warning w-100">
<i class="fa-solid fa-cart-shopping"></i>
Agregar al carrito
</a>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card shadow">

<img src="img/gorra.jpg" class="card-img-top">

<div class="card-body text-center">

<h5>Gorra Casual</h5>

<p class="precio">S/ 49.90</p>

<a href="agregar_carrito.php?id=102" class="btn btn-warning w-100">
<i class="fa-solid fa-cart-shopping"></i>
Agregar al carrito
</a>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card shadow">

<img src="img/lentes.jpg" class="card-img-top">

<div class="card-body text-center">

<h5>Lentes de Sol</h5>

<p class="precio">S/ 89.90</p>

<a href="agregar_carrito.php?id=103" class="btn btn-warning w-100">
<i class="fa-solid fa-cart-shopping"></i>
Agregar al carrito
</a>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card shadow">

<img src="img/mochila.jpg" class="card-img-top">

<div class="card-body text-center">

<h5>Mochila Urbana</h5>

<p class="precio">S/ 119.90</p>

<a href="agregar_carrito.php?id=104" class="btn btn-warning w-100">
<i class="fa-solid fa-cart-shopping"></i>
Agregar al carrito
</a>

</div>

</div>

</div>

</div>

</div>

<footer class="py-4">

<div class="container text-center">

<h4 class="text-warning">

Fashion Styles

</h4>

<p>Los mejores accesorios para complementar tu outfit.</p>

<hr>

<p>© 2026 Fashion Styles | Todos los derechos reservados.</p>

</div>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>