<?php
include 'functions.php'; // Asegúrate de que functions.php esté correctamente enlazado
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio | Agua Cruceña</title>
    <link rel="stylesheet" href="css/styles.css"> <!-- Ruta del CSS -->
</head>
<body>
    <?php includeHeader(); ?> <!-- Header dinámico -->

    <main>
        <!-- Sección de Introducción -->
        <section class="intro">
            <h1>Bienvenidos a Agua Cruceña</h1>
            <p>Proporcionamos agua de alta calidad, con compromiso social y ambiental.</p>
        </section>

        <!-- Sección de Servicios -->
        <section class="services">
            <h1>Servicios</h1>
            <div class="service-item">
                <img src="imagenes/Abastecimiento.jpg" alt="Agua Purificada">
                <p>Abastecimiento de Agua Purificada</p>
            </div>
            <div class="service-item">
                <img src="imagenes/productos.jpg" alt="Distribución para Empresas y Hogares">
                <p>Distribución para Empresas y Hogares</p>
            </div>
            <div class="service-item">
                <img src="imagenes/imagen3.jpg" alt="Soluciones en Gestión de Agua">
                <p>Soluciones en Gestión de Agua</p>
            </div>
        </section>

        <!-- Sección de Contacto -->
        <section class="contact">
            <h1>Contáctanos</h1>
            <p>Si tienes preguntas o necesitas más información, ¡estamos aquí para ayudarte!</p>
            <a href="contactanos.php" class="cta-btn">Contactar</a> <!-- Actualizado para apuntar a contactanos.php -->
        </section>
    </main>

    <?php includeFooter(); ?> <!-- Footer dinámico -->
</body>
</html>
