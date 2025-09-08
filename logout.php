<?php
session_start(); // Iniciar la sesión para acceder a las variables
if (isset($_SESSION['username'])) {
    // Destruir todas las variables de sesión
    session_unset();
    session_destroy();
    // Redirigir al usuario a la página de inicio de sesión
    header('Location: index.php');
    exit();
} else {
    // Si no hay sesión activa, redirigir igualmente
    header('Location: index.php');
    exit();
}
?>