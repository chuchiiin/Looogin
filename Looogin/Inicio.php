<?php
session_start();

// Verificar si el usuario está logueado
if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 50px auto; padding: 20px; }
        .success { background: #e6ffe6; border: 1px solid green; padding: 15px; margin-bottom: 20px; }
        .info { margin: 20px 0; }
        a { color: #0078d4; text-decoration: none; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="success">
        <h2>¡Login Exitoso!</h2>
        <p>Bienvenido, <?php echo htmlspecialchars($_SESSION["usuario"]); ?></p>
    </div>
    
    <div class="info">
        <h3>Información de la sesión:</h3>
        <p><strong>Usuario:</strong> <?php echo $_SESSION["usuario"]; ?></p>
        <p><strong>Hora de login:</strong> <?php echo date('Y-m-d H:i:s', $_SESSION["login_time"]); ?></p>
        <p><strong>Cookies activas:</strong> 
            <?php echo isset($_COOKIE["user"]) ? 'Sí' : 'No'; ?>
        </p>
    </div>
    
    <p><a href="logout.php">Cerrar Sesión</a></p>
</body>
</html>