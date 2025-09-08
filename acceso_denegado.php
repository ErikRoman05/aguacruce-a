<?php
session_start();
include 'functions.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso Denegado | Agua Cruceña</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <?php includeHeader(); ?>
    <main>
        <section class="acceso-denegado">
            <h2>Acceso Denegado</h2>
            <p>No tienes los permisos necesarios para acceder a esta acción.</p>
            <a href="index.php" class="btn">Volver al Inicio</a>
        </section>
    </main>
    <?php includeFooter(); ?>
</body>
</html>