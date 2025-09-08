<?php
session_start();
include 'functions.php'; // Incluir el archivo de funciones

// Redirigir al login si el usuario no está autenticado
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Verificar si el usuario tiene el rol de administrador
if ($_SESSION['role'] !== 'admin') {
    header('Location: acceso_denegado.php'); // Redirigir a una página de acceso denegado
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración | Agua Cruceña</title>
    <link rel="stylesheet" href="css/styles.css">
    <script src="javascript/scripts.js" defer></script>
</head>
<body>
    <?php includeHeader(); ?>

    <main>
        <section class="admin">
            <h1>Panel de Administración</h1>

            <!-- Formulario para agregar o editar productos -->
            <form id="product-form" class="crud-form" enctype="multipart/form-data">
                <input type="hidden" id="product-id" name="id" value="">
                
                <label for="name">Nombre del Producto</label>
                <input type="text" id="name" name="name" placeholder="Ejemplo: Agua Embotellada" required>
                
                <label for="description">Descripción</label>
                <textarea id="description" name="description" placeholder="Descripción del producto" required></textarea>
                
                <label for="price">Precio</label>
                <input type="number" id="price" name="price" step="0.01" min="0" placeholder="Precio del producto" required>
                
                <label for="image">Subir Imagen</label>
                <input type="file" id="image" name="image" accept="image/*" required>
                
                <button type="submit" class="btn">Guardar Producto</button>
            </form>

            <!-- Tabla para mostrar los productos -->
            <h3>Lista de Productos</h3>
            <table class="product-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Precio</th>
                        <th>Imagen</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="product-list">
                    <!-- Contenido generado dinámicamente con JavaScript -->
                </tbody>
            </table>

            <!-- Formulario para crear un nuevo usuario -->
            <h3>Crear Nuevo Usuario</h3>
            <form id="new-user-form" action="crear_usuario.php" method="POST" novalidate>
                <div>
                    <label for="username">Usuario:</label>
                    <input type="text" id="username" name="username" class="login-input" 
                           placeholder="Ingresa el usuario" required>
                </div>
                <div>
                    <label for="email">Correo Electrónico:</label>
                    <input type="email" id="email" name="email" class="login-input" 
                           placeholder="Ingresa el correo electrónico" required>
                </div>
                <div>
                    <label for="password">Contraseña:</label>
                    <input type="password" id="password" name="password" class="login-input" 
                           placeholder="Ingresa la contraseña" required>
                </div>
                <div>
                    <label for="role">Rol:</label>
                    <select id="role" name="role" required>
                        <option value="user">Usuario</option>
                        <option value="admin">Administrador</option>
                    </select>
                </div>
                <button type="submit" class="btn">Crear Usuario</button>
            </form>
        </section>
    </main>

    <?php includeFooter(); ?>
</body>
</html>