<?php
session_start();
include 'functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = htmlspecialchars($_POST['nombre']);
    $direccion = htmlspecialchars($_POST['direccion']);
    $metodo_pago = htmlspecialchars($_POST['metodo_pago']);
    $carrito = $_SESSION['carrito'];
    $total = array_sum(array_map(function($producto) {
        return $producto['precio'] * $producto['cantidad'];
    }, $carrito));

    // Insertar el pedido en la base de datos
    $pedido_id = insertarPedido($conn, $nombre, $direccion, $metodo_pago, $total, $carrito);

    if ($pedido_id) {
        // Limpiar el carrito
        unset($_SESSION['carrito']);

        // Redirigir a la página de confirmación
        header("Location: confirmacion.php?pedido_id=$pedido_id&metodo_pago=$metodo_pago");
        exit;
    } else {
        echo "<script>alert('Hubo un problema al procesar tu pedido. Por favor, intenta de nuevo.'); window.history.back();</script>";
    }
}
?>