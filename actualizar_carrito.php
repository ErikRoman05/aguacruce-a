<?php
session_start();
include 'functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $producto_id = $_POST['producto_id'];
    $cantidad = filter_var($_POST['cantidad'], FILTER_VALIDATE_INT);

    if (isset($_SESSION['carrito'][$producto_id])) {
        if ($cantidad > 0) {
            $_SESSION['carrito'][$producto_id]['cantidad'] = $cantidad;
        } else {
            unset($_SESSION['carrito'][$producto_id]);
        }
    }

    header('Location: carrito.php');
    exit;
}
?>