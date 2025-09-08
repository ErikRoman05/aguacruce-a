<?php
session_start();
include 'functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $producto_id = $_POST['producto_id'];
    $cantidad = filter_var($_POST['cantidad'], FILTER_VALIDATE_INT);

    // Verificar la conexión a la base de datos
    if (!$conn) {
        echo "<script>alert('Error de conexión a la base de datos.'); window.history.back();</script>";
        exit;
    }

    $producto = fetchProductById($conn, $producto_id);

    if ($producto) {
        if (!isset($_SESSION['carrito'])) {
            $_SESSION['carrito'] = [];
        }

        // Verificar si el producto ya está en el carrito
        if (isset($_SESSION['carrito'][$producto_id])) {
            // Incrementar la cantidad si ya está en el carrito
            $_SESSION['carrito'][$producto_id]['cantidad'] += $cantidad;
        } else {
            // Añadir el producto al carrito con la cantidad seleccionada
            $producto['cantidad'] = $cantidad;
            $_SESSION['carrito'][$producto_id] = $producto;
        }

        // Verificar si hay suficiente stock
        if ($_SESSION['carrito'][$producto_id]['cantidad'] <= $producto['stock']) {
            header('Location: carrito.php'); // Redirigir al carrito
            exit;
        } else {
            // Si no hay suficiente stock, reducir la cantidad y mostrar un mensaje
            $_SESSION['carrito'][$producto_id]['cantidad'] -= $cantidad;
            echo "<script>alert('No hay suficiente stock para este producto.'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('Producto no encontrado.'); window.history.back();</script>";
    }
}
?>