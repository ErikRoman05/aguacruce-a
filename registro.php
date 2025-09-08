<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Nueva Cuenta | Agua Cruceña</title>
    <link rel="stylesheet" href="css/styles.css">
    <script src="javascript/scripts.js" defer></script>
</head>
<body class="login-body">
    <main class="login-container">
        <h1 class="login-header">Crear Nueva Cuenta</h1>
        <form action="procesar_registro.php" method="POST" novalidate>
            <div>
                <label for="username">Usuario:</label>
                <input type="text" id="username" name="username" class="login-input" 
                       placeholder="Ingresa tu usuario" required>
            </div>
            <div>
                <label for="email">Correo Electrónico:</label>
                <input type="email" id="email" name="email" class="login-input" 
                       placeholder="Ingresa tu correo electrónico" required>
            </div>
            <div>
                <label for="password">Contraseña:</label>
                <input type="password" id="password" name="password" class="login-input" 
                       placeholder="Ingresa tu contraseña" required>
            </div>
            <button type="submit" class="login-button">Crear Cuenta</button>
        </form>
    </main>
</body>
</html>
