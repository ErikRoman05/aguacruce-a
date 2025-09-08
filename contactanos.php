<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contáctanos | Agua Cruceña</title>
    <link rel="stylesheet" href="css/styles.css">
    <script src="js/scripts.js" defer></script>
</head>
<body>
    <?php include 'functions.php'; includeHeader(); ?>
    <main>
        <section class="contact">
            <h2>Contáctanos</h2>
            <p>Si tienes preguntas o deseas más información, ¡estamos aquí para ayudarte!</p>
            <form id="contact-form" method="POST" action="functions.php">
                <input type="hidden" name="action" value="send_contact">
                <label for="name">Nombre:</label>
                <input type="text" id="name" name="name" placeholder="Tu nombre" required>
                
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" placeholder="Tu correo electrónico" required>
                
                <label for="message">Mensaje:</label>
                <textarea id="message" name="message" placeholder="Escribe tu mensaje aquí..." required></textarea>
                
                <button type="submit">Enviar</button>
            </form>
            <div id="contact-response"></div>
        </section>
    </main>
    <?php includeFooter(); ?>
</body>
</html>
