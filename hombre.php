<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Hombre | Fashion Styles</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

body{
    background:#f8f9fa;
}

.banner{
    background:linear-gradient(rgba(0,0,0,.5),rgba(0,0,0,.5)),url("img/hombre.jpg");
    background-size:cover;
    background-position:center;
    color:white;
    padding:90px 0;
}

.card{
    border:none;
    border-radius:15px;
    transition:0.3s;
}

.card:hover{
    transform:translateY(-8px);
}

.card img{
    height:300px;
    object-fit:cover;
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

<!-- NAVBAR -->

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
<a class="nav-link active" href="hombre.php">Hombre</a>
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

<!-- BANNER -->

<section class="banner text-center">

<div class="container">

<h1 class="display-4 fw-bold">

Moda para Hombre

</h1>

<p class="lead">

Descubre las últimas tendencias para un estilo moderno y elegante.

</p>

</div>

</section>

<!-- PRODUCTOS -->

<div class="container py-5">

<div class="row g-4">

<div class="col-md-3">

<div class="card shadow">

<img src="img/polo1.jpg" class="card-img-top">

<div class="card-body text-center">

<h5>Polo Premium</h5>

<p class="text-muted">
<del>S/ 99.90</del>
</p>

<p class="precio">
S/ 79.90
</p>

<a href="agregar_carrito.php?id=401" class="btn btn-warning w-100">

<i class="fa-solid fa-cart-shopping"></i>

Agregar al carrito

</a>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card shadow">

<img src="img/jean1.jpg" class="card-img-top">

<div class="card-body text-center">

<h5>Jean Slim Fit</h5>

<p class="text-muted">
<del>S/ 169.90</del>
</p>

<p class="precio">
S/ 129.90
</p>

<a href="agregar_carrito.php?id=402" class="btn btn-warning w-100">

<i class="fa-solid fa-cart-shopping"></i>

Agregar al carrito

</a>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card shadow">

<img src="img/casaca1.jpg" class="card-img-top">

<div class="card-body text-center">

<h5>Casaca Urbana</h5>

<p class="text-muted">
<del>S/ 229.90</del>
</p>

<p class="precio">
S/ 179.90
</p>

<a href="agregar_carrito.php?id=403" class="btn btn-warning w-100">

<i class="fa-solid fa-cart-shopping"></i>

Agregar al carrito

</a>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card shadow">

<img src="img/zapatilla1.jpg" class="card-img-top">

<div class="card-body text-center">

<h5>Zapatillas Urban</h5>

<p class="text-muted">
<del>S/ 249.90</del>
</p>

<p class="precio">
S/ 199.90
</p>

<a href="agregar_carrito.php?id=404" class="btn btn-warning w-100">

<i class="fa-solid fa-cart-shopping"></i>

Agregar al carrito

</a>

</div>

</div>

</div>

</div>

</div>

<!-- PROMOCIÓN -->

<section class="bg-primary text-white text-center py-5">

<div class="container">

<h2>

👔 Colección Exclusiva para Hombre

</h2>

<p>

Encuentra polos, jeans, casacas y zapatillas con descuentos especiales.

</p>

<a href="ofertas.php" class="btn btn-light btn-lg">

Ver Ofertas

</a>

</div>

</section>

<!-- FOOTER -->

<footer class="py-4">

<div class="container text-center">

<h4 class="text-warning">

Fashion Styles

</h4>

<p>

Moda masculina con calidad y elegancia.

</p>

<hr>

<p>

© 2026 Fashion Styles | Todos los derechos reservados.

</p>

</div>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>