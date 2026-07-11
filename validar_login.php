<?php
// =======================================
// SISTEMA DE LOGIN SEGURO (FASHION STYLES)
// =======================================

session_start();
require_once "conexion.php"; // Es mejor usar require_once para archivos críticos de conexión

// Verificar que el formulario fue enviado
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Validar que los campos no vengan vacíos
    $correo   = isset($_POST['correo']) ? trim($_POST['correo']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';

    if (empty($correo) || empty($password)) {
        $_SESSION['error_login'] = "Por favor, complete todos los campos.";
        header("Location: login.php");
        exit();
    }

    try {
        /* OJO: Ya no buscamos la contraseña directamente en el SQL.
           Buscamos solo por correo para verificar la contraseña de forma segura en PHP.
        */
        $sql = "SELECT id_usuario, nombre, correo, password, rol, estado 
                FROM usuarios 
                WHERE correo = :correo 
                LIMIT 1";

        // Preparar la consulta con PDO
        $stmt = $conexion->prepare($sql);
        $stmt->execute([':correo' => $correo]);
        
        $usuario = $stmt->fetch();

        // Verificar si el usuario existe y si está 'Activo'
        if ($usuario) {
            if ($usuario['estado'] !== 'Activo') {
                $_SESSION['error_login'] = "Tu cuenta se encuentra inactiva. Contacta al administrador.";
                header("Location: login.php");
                exit();
            }

            /* ¡AQUÍ ESTÁ LA MAGIA DE LA SEGURIDAD!
               password_verify() comprueba si la contraseña escrita coincide 
               con el hash seguro (de tipo BCRYPT/ARGON2) guardado en la Base de Datos.
            */
            if (password_verify($password, $usuario['password'])) {
                
                // Regenerar el ID de sesión para evitar ataques de "Fijación de Sesión"
                session_regenerate_id(true);

                // Guardar los datos necesarios en la sesión
                $_SESSION['id_usuario'] = $usuario['id_usuario'];
                $_SESSION['nombre']     = $usuario['nombre'];
                $_SESSION['correo']     = $usuario['correo'];
                $_SESSION['rol']        = $usuario['rol'];

                // Redirección limpia hacia el panel de administración
                header("Location: admin/dashboard.php");
                exit();
            }
        }

        // Si llegó aquí es porque el correo no existe o la contraseña no coincide
        // Usamos el mismo mensaje para ambos casos (Buena práctica: no dar pistas a atacantes)
        $_SESSION['error_login'] = "Correo o contraseña incorrectos.";
        header("Location: login.php");
        exit();

    } catch (PDOException $e) {
        // Registrar error internamente en el servidor
        error_log("Error en Login: " . $e->getMessage());
        $_SESSION['error_login'] = "Ocurrió un error en el servidor. Inténtalo más tarde.";
        header("Location: login.php");
        exit();
    }
} else {
    // Si intentan entrar a este archivo sin enviar el formulario, los mandamos al login
    header("Location: login.php");
    exit();
}