<?php
session_start();

// Generar código de pedido
$codigo = "FS-" . rand(10000,99999);

// Vaciar carrito después de la compra
unset($_SESSION['carrito']);
?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Compra Exitosa | Fashion Styles</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">


<style>

body{
    background: linear-gradient(135deg,#f8f9fa,#e9ecef);
    font-family: Arial, sans-serif;
}


.success-box{

    max-width:600px;
    margin:auto;
    margin-top:80px;
    background:white;
    border-radius:20px;
    padding:40px;
    box-shadow:0px 10px 30px rgba(0,0,0,0.15);

}


.icon{

    font-size:90px;
    color:#28a745;

    animation: zoom 1s infinite alternate;

}


@keyframes zoom{

    from{
        transform:scale(1);
    }

    to{
        transform:scale(1.15);
    }

}


.logo{

    font-size:35px;
    font-weight:bold;
    color:#111;

}


.logo span{

    color:#e91e63;

}


.codigo{

    background:#f8f9fa;
    padding:15px;
    border-radius:10px;
    font-size:20px;
    font-weight:bold;

}


.btn-fashion{

    background:#e91e63;
    color:white;
    border-radius:30px;
    padding:12px 35px;

}


.btn-fashion:hover{

    background:#c2185b;
    color:white;

}


</style>

</head>


<body>


<div class="container">


<div class="success-box text-center">


<div class="logo mb-3">
    Fashion <span>Styles</span>
</div>


<div class="icon">

<i class="fa-solid fa-circle-check"></i>

</div>



<h1 class="text-success mt-3">

¡Compra Exitosa!

</h1>


<p class="fs-5">

Gracias por confiar en <b>Fashion Styles</b>

</p>


<p>

Tu pedido fue registrado correctamente.

</p>



<div class="codigo mt-4 mb-4">

Código de pedido:
<br>

<?php echo $codigo; ?>

</div>



<div class="alert alert-success">

<i class="fa-solid fa-truck"></i>

Tu pedido será preparado y enviado próximamente.

</div>




<a href="index.php" class="btn btn-fashion">

<i class="fa-solid fa-cart-shopping"></i>

 Seguir comprando

</a>


<a href="mis_pedidos.php" class="btn btn-outline-dark rounded-pill ms-2">

<i class="fa-solid fa-file-lines"></i>

 Ver pedido

</a>



</div>


</div>


</body>

</html>