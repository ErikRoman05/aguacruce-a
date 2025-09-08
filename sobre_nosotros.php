<?php
include 'functions.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sobre Nosotros | Agua Cruceña</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/styles.css"> <!-- Enlace al archivo CSS externo -->
</head>
<body>
    <?php includeHeader(); ?>

    <main>
        <section id="sobre-nosotros">
            <h2>¿Quiénes Somos?</h2>
            <div class="sobre-nosotros-content">
                <img src="imagenes/fotoGrupal.jpeg" alt="Foto del equipo de Agua Cruceña" class="sobre-nosotros-img">
                <div class="sobre-nosotros-text">
                    <p>Agua Cruceña es una empresa dedicada a la distribución de agua potable, ofreciendo soluciones a hogares, empresas y comunidades con productos de la más alta calidad.</p>
                    <h3>Misión</h3>
                    <p>Proporcionar agua con calidad, continuidad y cantidad adecuada, conservando el ecosistema de nuestro país para el desarrollo de la vida y protección de la salud.</p>
                    <h3>Visión</h3>
                    <p>Gestionar aguas esenciales con diferentes características para la protección del medio ambiente y el desarrollo de la sociedad, prestando servicios públicos de abastecimiento continuo con responsabilidad, profesionalidad, transparencia e integridad.</p>
                    <h3>Valores</h3>
                    <p>La empatía y la responsabilidad, el compromiso con la sociedad, y la transparencia.</p>
                </div>
            </div>
        </section>
    </main>

    <?php includeFooter(); ?>
</body>
</html>
