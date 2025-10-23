<?php
session_start();

// Función para destruir cookies
function DestroyCookie() {
    setcookie("user", "", time() - 3600);
    setcookie("password", "", time() - 3600);
}

// Función para actualizar cookies
function ActualizaCookie($usuario, $password) {
    setcookie("user", $usuario, time() + 3600);
    setcookie("password", $password, time() + 3600);
}

// Función para actualizar sesión
function ActualizaSesion($usuario) {
    $_SESSION["usuario"] = $usuario;
    $_SESSION["login_time"] = time();
}

// Función para redirigir
function RedirigeAInicio() {
    header("Location: inicio.php");
    exit();
}

// Función para notificar error
function NotificaError($mensaje) {
    $_SESSION["error"] = $mensaje;
    header("Location: login.php");
    exit();
}

// Función principal de validación
function ValidateUsuarioContrasena($usuario, $password) {
    // Usuarios válidos - puedes modificarlos
    $usuarios_validos = [
        "admin" => "1234",
        "usuario" => "password",
        "alumno" => "alumno123"
    ];
    
    return isset($usuarios_validos[$usuario]) && $usuarios_validos[$usuario] === $password;
}

// Lógica principal del login
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = trim($_POST["usuario"] ?? "");
    $password = trim($_POST["password"] ?? "");
    $recordar = isset($_POST["recordar"]);
    
    // Validar campos vacíos
    if (empty($usuario) || empty($password)) {
        NotificaError("Usuario y contraseña son requeridos");
    }
    
    // Validar usuario y contraseña
    if (ValidateUsuarioContrasena($usuario, $password)) {
        // VERDADERO - Login exitoso
        ActualizaSesion($usuario);
        
        if ($recordar) {
            ActualizaCookie($usuario, $password);
        } else {
            DestroyCookie();
        }
        
        RedirigeAInicio();
        
    } else {
        // FALSO - Credenciales incorrectas
        DestroyCookie();
        NotificaError("Usuario o contraseña incorrectos");
    }
}

// Si ya está logueado, redirigir al inicio
if (isset($_SESSION["usuario"])) {
    RedirigeAInicio();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            max-width: 400px; 
            margin: 50px auto; 
            padding: 20px; 
        }
        .error { 
            color: red; 
            margin-bottom: 15px; 
            padding: 10px; 
            background: #ffe6e6; 
            border: 1px solid red; 
        }
        .form-group { 
            margin-bottom: 15px; 
        }
        label { 
            display: block; 
            margin-bottom: 5px; 
        }
        input[type="text"], input[type="password"] { 
            width: 100%; 
            padding: 8px; 
            border: 1px solid #ddd; 
        }
        input[type="checkbox"] { 
            margin-right: 5px; 
        }
        button { 
            background: #0078d4; 
            color: white; 
            padding: 10px 20px; 
            border: none; 
            cursor: pointer; 
        }
        button:hover { background: #106ebe; }
    </style>
</head>
<body>
    <h2>Iniciar Sesión</h2>
    
    <?php if (isset($_SESSION["error"])): ?>
        <div class="error">
            <?php 
            echo $_SESSION["error"];
            unset($_SESSION["error"]);
            ?>
        </div>
    <?php endif; ?>
    
    <form method="POST" action="">
        <div class="form-group">
            <label for="usuario">Usuario:</label>
            <input type="text" id="usuario" name="usuario" 
                   value="<?php echo $_COOKIE["user"] ?? ''; ?>" required>
        </div>
        
        <div class="form-group">
            <label for="password">Contraseña:</label>
            <input type="password" id="password" name="password" 
                   value="<?php echo $_COOKIE["password"] ?? ''; ?>" required>
        </div>
        
        <div class="form-group">
            <label>
                <input type="checkbox" name="recordar" 
                       <?php echo isset($_COOKIE["user"]) ? 'checked' : ''; ?>>
                Recordar mis datos
            </label>
        </div>
        
        <button type="submit">Ingresar</button>
    </form>
</body>
</html>