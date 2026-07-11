<?php
session_start();
?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Mi Carrito | Fashion Styles</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

body{
    background:#f5f5f5;
}

.card{
    border-radius:15px;
}

.table th{
    background:#212529;
    color:white;
}

</style>

</head>

<body>

<div class="container py-5">

<div class="card shadow">

<div class="card-header bg-dark text-white">

<h2 class="mb-0">
<i class="fa-solid fa-cart-shopping"></i>
Mi Carrito de Compras
</h2>

</div>

<div class="card-body">

<?php

$total=0;

if(isset($_SESSION['carrito']) && count($_SESSION['carrito'])>0){

?>

<table class="table table-hover table-bordered align-middle">

<thead>

<tr>

<th>#</th>

<th>Producto</th>

<th>Precio</th>

</tr>

</thead>

<tbody>

<?php

$contador=1;

foreach($_SESSION['carrito'] as $id){

$precio=79.90;

$total+=$precio;

?>

<tr>

<td><?php echo $contador++; ?></td>

<td>Polo Fashion <?php echo $id; ?></td>

<td class="text-danger fw-bold">
S/<?php echo number_format($precio,2); ?>
</td>

</tr>

<?php
}
?>

<tr>

<td colspan="2" class="text-end fw-bold">

TOTAL

</td>

<td class="fw-bold text-success">

S/<?php echo number_format($total,2); ?>

</td>

</tr>

</tbody>

</table>

<div class="d-flex justify-content-between">

<a href="index.php" class="btn btn-primary">

<i class="fa fa-arrow-left"></i>

Seguir Comprando

</a>

<a href="vaciar.php" class="btn btn-danger">

<i class="fa fa-trash"></i>

Vaciar Carrito

</a>

<a href="compra_exitosa.php" class="btn btn-success">
    <i class="fa fa-credit-card"></i>
    Comprar Ahora
</a>

</div>

<?php

}else{

?>

<div class="alert alert-warning text-center">

<h3>

<i class="fa-solid fa-cart-shopping"></i>

Tu carrito está vacío

</h3>

<br>

<a href="index.php" class="btn btn-primary">

Ir a Comprar

</a>

</div>

<?php

}

?>

</div>

</div>

</div>

</body>

</html>