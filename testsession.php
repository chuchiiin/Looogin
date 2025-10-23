<?php
session_start();

if (isset($_SESSION["KEY"])) {
    echo "SESION INICIADA";
} else {
    echo "CREANDO SESIÓN";
    $_SESSION["KEY"] = "ALGO";
}
?>

