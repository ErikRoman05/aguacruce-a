<?php
include 'functions.php';
$productos = fetchProducts($conn); // Obtén los productos desde la base de datos
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos | Agua Cruceña</title>
    <link rel="stylesheet" href="css/styles.css">
    
</head>
<body>
    <?php includeHeader(); ?>
    <main>
        <section class="products">
            <h2>Productos</h2>
            <div class="product-grid" id="product-grid">
                <?php foreach ($productos as $producto): ?>
                    <div class="product-item">
                        <img src="<?php echo htmlspecialchars($producto['imagen']); ?>" alt="<?php echo htmlspecialchars($producto['nombre']); ?>" class="product-img">
                        <h3><?php echo htmlspecialchars($producto['nombre']); ?></h3>
                        <p><?php echo htmlspecialchars($producto['descripcion']); ?></p>
                        <p><strong>Precio:</strong> Bs <?php echo number_format($producto['precio'], 2); ?></p>
                        <form action="<?php echo isset($_SESSION['username']) ? 'añadir_al_carrito.php' : 'login.php'; ?>" method="POST">
                            <input type="hidden" name="producto_id" value="<?php echo htmlspecialchars($producto['id']); ?>">
                            <label for="cantidad_<?php echo htmlspecialchars($producto['id']); ?>">Cantidad:</label>
                            <input type="number" id="cantidad_<?php echo htmlspecialchars($producto['id']); ?>" name="cantidad" value="1" min="1" max="<?php echo htmlspecialchars($producto['stock']); ?>" required>
                            <button type="submit" class="btn">Añadir al Carrito</button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    </main>
    <?php includeFooter(); ?>
</body>
</html>