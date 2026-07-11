<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Registro | Fashion Styles</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">


<style>

body{

background:#f5f5f5;

}

.card{

border-radius:20px;

}

.logo{

font-size:35px;

font-weight:bold;

}

</style>

</head>


<body>


<div class="container mt-5">


<div class="row justify-content-center">


<div class="col-md-5">


<div class="card shadow p-4">


<div class="text-center">


<div class="logo">

<i class="fa-solid fa-shirt text-warning"></i>

Fashion Styles

</div>


<h3 class="mt-3">

Crear Cuenta

</h3>


</div>



<form action="guardar_usuario.php" method="POST">



<label>

Nombre completo

</label>


<div class="input-group mb-3">

<span class="input-group-text">

<i class="fa fa-user"></i>

</span>


<input type="text" 
name="nombre" 
class="form-control"
placeholder="Ingrese su nombre"
required>

</div>




<label>

Correo electrónico

</label>


<div class="input-group mb-3">


<span class="input-group-text">

<i class="fa fa-envelope"></i>

</span>


<input type="email"
name="correo"
class="form-control"
placeholder="correo@gmail.com"
required>


</div>





<label>

Contraseña

</label>


<div class="input-group mb-3">


<span class="input-group-text">

<i class="fa fa-lock"></i>

</span>


<input
type="password"
name="password"
class="form-control mb-3"
placeholder="Contraseña"
required>


</div>




<button class="btn btn-warning w-100">

<i class="fa fa-user-plus"></i>

Registrarse

</button>


</form>


<div class="text-center mt-3">

¿Ya tienes cuenta?

<a href="login.php">

Iniciar sesión

</a>


</div>



</div>


</div>


</div>


</div>


</body>

</html>