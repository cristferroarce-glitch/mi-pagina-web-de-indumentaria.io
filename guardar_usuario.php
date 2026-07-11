<?php
require_once "conexion.php";

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $nombre=$_POST["nombre"];
    $correo=$_POST["correo"];
    $password=$_POST["password"];

    // Encriptar contraseña
    $password=password_hash($password,PASSWORD_DEFAULT);

    $rol="Cliente";
    $estado="Activo";

    try{

        // Verificar si el correo ya existe
        $sql=$conexion->prepare("SELECT id_usuario FROM usuarios WHERE correo=:correo");
        $sql->execute([
            ":correo"=>$correo
        ]);

        if($sql->rowCount()>0){

            echo "<script>
            alert('El correo ya está registrado');
            window.location='registro.php';
            </script>";
            exit();

        }

        // Registrar usuario
        $insert=$conexion->prepare("INSERT INTO usuarios
        (nombre,correo,password,rol,estado)
        VALUES
        (:nombre,:correo,:password,:rol,:estado)");

        $insert->execute([

            ":nombre"=>$nombre,
            ":correo"=>$correo,
            ":password"=>$password,
            ":rol"=>$rol,
            ":estado"=>$estado

        ]);

        echo "<script>
        alert('Registro exitoso');
        window.location='login.php';
        </script>";

    }catch(PDOException $e){

        echo "Error: ".$e->getMessage();

    }

}
?>