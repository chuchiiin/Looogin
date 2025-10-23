<?php
session_start();

// Destruir todas las variables de sesión
$_SESSION = array();

// Destruir la sesión
session_destroy();

// Destruir cookies
setcookie("user", "", time() - 3600);
setcookie("password", "", time() - 3600);

// Redirigir al login
header("Location: login.php");
exit();
?>