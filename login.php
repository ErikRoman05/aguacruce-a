<?php
session_start();
if (isset($_SESSION['username'])) {
    header('Location: panel_administracion.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión | Agua Cruceña</title>
    <link rel="stylesheet" href="css/styles.css">
    <script src="javascript/scripts.js" defer></script>
</head>
<body class="login-body">
    <main class="login-container">
        <h1 class="login-header">Iniciar Sesión</h1>
        <form action="procesar_login.php" method="POST" novalidate>
            <div>
                <label for="username">Usuario:</label>
                <input type="text" id="username" name="username" class="login-input" 
                       placeholder="Ingresa tu usuario" required>
            </div>
            <div>
                <label for="password">Contraseña:</label>
                <input type="password" id="password" name="password" class="login-input" 
                       placeholder="Ingresa tu contraseña" required>
            </div>
            <button type="submit" class="login-button">Iniciar Sesión</button>
        </form>
        <div class="login-options">
            <a href="registro.php">Crear una nueva cuenta</a>
        </div>
    </main>
</body>
</html>