<?php

include("conexion.php");


if(isset($_GET['categoria'])){

$categoria = $_GET['categoria'];


$sql = "SELECT * FROM productos 
WHERE categoria='$categoria'";


$resultado = mysqli_query($conexion,$sql);


}else{

echo "No existe categoría";

exit();

}

?>


<!DOCTYPE html>

<html>

<head>

<title>Productos</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>


<body>


<div class="container mt-5">


<h1 class="text-center">

<?php echo $categoria; ?>

</h1>


<div class="row">


<?php

while($producto=mysqli_fetch_assoc($resultado)){

?>


<div class="col-md-3 mt-4">


<div class="card shadow">


<img src="img/<?php echo $producto['imagen']; ?>" 
class="card-img-top">


<div class="card-body text-center">


<h5>

<?php echo $producto['nombre']; ?>

</h5>


<h4 class="text-danger">

S/<?php echo $producto['precio']; ?>

</h4>


<a href="agregar_carrito.php?id=<?php echo $producto['id']; ?>" 
class="btn btn-dark">

Agregar carrito

</a>


</div>

</div>


</div>


<?php } ?>


</div>


</div>


</body>

</html>