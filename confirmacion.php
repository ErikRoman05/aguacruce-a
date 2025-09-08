<?php
session_start();
include 'functions.php';

if (!isset($_GET['pedido_id']) || !isset($_GET['metodo_pago'])) {
    header('Location: index.php');
    exit;
}

$pedido_id = htmlspecialchars($_GET['pedido_id']);
$metodo_pago = htmlspecialchars($_GET['metodo_pago']);

// Obtener los detalles del pedido desde la base de datos
$pedido = fetchOrderById($conn, $pedido_id);

if (!$pedido) {
    echo "<script>alert('Pedido no encontrado.'); window.history.back();</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmación de Pedido | Agua Cruceña</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <?php includeHeader(); ?>
    <main>
        <section class="confirmacion">
            <h2>Pedido Realizado con Éxito</h2>
            <p>Gracias por tu compra, <?php echo htmlspecialchars($pedido['nombre']); ?>. Tu pedido ha sido procesado con éxito.</p>
            <h3>Detalles del Pedido</h3>
            <p><strong>Pedido ID:</strong> <?php echo htmlspecialchars($pedido_id); ?></p>
            <p><strong>Nombre:</strong> <?php echo htmlspecialchars($pedido['nombre']); ?></p>
            <p><strong>Dirección:</strong> <?php echo htmlspecialchars($pedido['direccion']); ?></p>
            <p><strong>Total:</strong> Bs <?php echo number_format($pedido['total'], 2); ?></p>
            <p><strong>Método de Pago:</strong> <?php echo htmlspecialchars($pedido['metodo_pago']); ?></p>

            <?php if ($metodo_pago === 'qr'): ?>
                <h3>Escanea el Código QR para Pagar</h3>
                <img src="imagenes/qr.jpg" alt="Código QR de Pago" class="qr-code">
            <?php endif; ?>

            <a href="index.php" class="btn">Volver al Inicio</a>
        </section>
    </main>
    <?php includeFooter(); ?>
</body>
</html>