<?php
session_start();
include 'functions.php';

if (!isset($_SESSION['carrito']) || empty($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

$carrito = $_SESSION['carrito'];
$total = array_sum(array_map(function($producto) {
    return $producto['precio'] * $producto['cantidad'];
}, $carrito));
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito de Compras | Agua Cruceña</title>
    <link rel="stylesheet" href="css/styles.css">
    <script src="javascript/scripts.js" defer></script>
</head>
<body>
    <?php includeHeader(); ?>
    <main>
        <section class="carrito">
            <h2>Carrito de Compras</h2>
            <div class="carrito-items">
                <?php if (empty($carrito)): ?>
                    <p>No hay productos en tu carrito.</p>
                <?php else: ?>
                    <ul>
                        <?php foreach ($carrito as $producto_id => $producto): ?>
                            <li class="carrito-item">
                                <img src="<?php echo htmlspecialchars($producto['imagen']); ?>" alt="<?php echo htmlspecialchars($producto['nombre']); ?>" class="carrito-img">
                                <div>
                                    <h3><?php echo htmlspecialchars($producto['nombre']); ?></h3>
                                    <p><?php echo htmlspecialchars($producto['descripcion']); ?></p>
                                    <p><strong>Precio:</strong> Bs <?php echo number_format($producto['precio'], 2); ?></p>
                                    <p><strong>Cantidad:</strong> <?php echo htmlspecialchars($producto['cantidad']); ?></p>
                                    <p><strong>Total:</strong> Bs <?php echo number_format($producto['precio'] * $producto['cantidad'], 2); ?></p>
                                    <form action="actualizar_carrito.php" method="POST">
                                        <input type="hidden" name="producto_id" value="<?php echo htmlspecialchars($producto_id); ?>">
                                        <label for="cantidad_<?php echo htmlspecialchars($producto_id); ?>">Cantidad:</label>
                                        <input type="number" id="cantidad_<?php echo htmlspecialchars($producto_id); ?>" name="cantidad" value="<?php echo htmlspecialchars($producto['cantidad']); ?>" min="1" max="<?php echo htmlspecialchars($producto['stock']); ?>" required>
                                        <button type="submit" class="btn">Actualizar</button>
                                    </form>
                                    <form action="eliminar_del_carrito.php" method="POST">
                                        <input type="hidden" name="producto_id" value="<?php echo htmlspecialchars($producto_id); ?>">
                                        <button type="submit" class="btn">Eliminar</button>
                                    </form>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <p><strong>Total del Pedido:</strong> Bs <?php echo number_format($total, 2); ?></p>
                    <form action="pago.php" method="POST" class="carrito-form">
                        <div>
                            <label for="nombre">Nombre:</label>
                            <input type="text" id="nombre" name="nombre" required>
                        </div>
                        <div>
                            <label for="direccion">Dirección:</label>
                            <input type="text" id="direccion" name="direccion" required>
                        </div>
                        <div>
                            <label for="metodo_pago">Método de Pago:</label>
                            <select id="metodo_pago" name="metodo_pago" required>
                                <option value="qr">QR</option>
                                <option value="presencial">Presencial</option>
                            </select>
                        </div>
                        <button type="submit" class="btn">Proceder al Pago</button>
                    </form>
                <?php endif; ?>
            </div>
        </section>
    </main>
    <?php includeFooter(); ?>
</body>
</html>