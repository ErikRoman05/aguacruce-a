<?php
include 'db/connection.php';

// Iniciar la sesión
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Función para incluir el encabezado en todas las páginas
function includeHeader() {
    echo '<header>
        <div class="logo"><img src="imagenes/logo.png" alt="Agua Cruceña"></div>
        <div class="user-container">';
    
    // Mostrar el nombre del usuario si está autenticado
    if (isset($_SESSION['username'])) {
        echo '<span class="user-name">Hola, ' . htmlspecialchars($_SESSION['username']) . '</span>';
    }

    echo '</div>
        <nav>
            <ul>
                <li><a href="index.php">Inicio</a></li>
                <li><a href="sobre_nosotros.php">Sobre Nosotros</a></li>
                <li><a href="productos.php">Productos</a></li>';
    
    if (isset($_SESSION['username']) && isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
        echo '<li><a href="panel_administracion.php">Panel de Administración</a></li>
              <li><a href="logout.php">Cerrar Sesión</a></li>';
    } else if (isset($_SESSION['username'])) {
        echo '<li><a href="logout.php">Cerrar Sesión</a></li>';
    } else {
        echo '<li><a href="login.php">Iniciar Sesion</a></li>';
    }

    echo    '</ul>
        </nav>
    </header>';
}

// Función para incluir el pie de página en todas las páginas
function includeFooter() {
    echo '<footer style="text-align: center; padding: 20px; background-color:#00c6ff; border-top: 1px solid #ddd;">
        <p>© 2024 Agua Cruceña - Todos los derechos reservados.</p>
        <div style="margin-top: 10px;">
            <a href="https://www.facebook.com" target="_blank" style="margin: 0 10px;">
                <i class="fab fa-facebook" style="font-size: 30px; color: #3b5998;"></i>
            </a>
            <a href="https://www.twitter.com" target="_blank" style="margin: 0 10px;">
                <i class="fab fa-twitter" style="font-size: 30px; color: #1DA1F2;"></i>
            </a>
            <a href="https://www.instagram.com" target="_blank" style="margin: 0 10px;">
                <i class="fab fa-instagram" style="font-size: 30px; color: #C13584;"></i>
            </a>
        </div>
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    </footer>';
}

// Función para verificar el inicio de sesión
function verifyLogin($conn, $username, $password) {
    $sql = "SELECT password, role FROM usuarios WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('s', $username);

    if ($stmt->execute()) {
        $result = $stmt->get_result();
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) { // Compara contraseñas
                $_SESSION['username'] = $username;
                $_SESSION['role'] = $user['role']; // Almacenar el rol del usuario en la sesión
                header('Location: panel_administracion.php');
                exit;
            }
        }
    }
    echo '<p style="color: red;">Credenciales incorrectas.</p>';
    return false;
}

// Función para manejar el cierre de sesión
function logout() {
    session_start();
    session_destroy();
    header('Location: index.php');
    exit;
}

// Función para obtener todos los productos desde la base de datos
function fetchProducts($conn) {
    if (!$conn) {
        echo 'Error de conexión a la base de datos.';
        return [];
    }

    $sql = "SELECT id, nombre, descripcion, precio, imagen, stock FROM productos";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        return $result->fetch_all(MYSQLI_ASSOC);
    } else {
        return [];
    }
}

// Función para obtener un producto por ID
function fetchProductById($conn, $producto_id) {
    if (!$conn) {
        echo 'Error de conexión a la base de datos.';
        return null;
    }

    $sql = "SELECT * FROM productos WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $producto_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        return $result->fetch_assoc();
    } else {
        return null;
    }
}
// Función para verificar el stock de los productos en el carrito
function verificarStock($conn, $carrito) {
    foreach ($carrito as $producto) {
        $sql = "SELECT stock FROM productos WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('i', $producto['id']);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            if ($row['stock'] < $producto['cantidad']) {
                return false; // No hay suficiente stock
            }
        } else {
            return false; // Producto no encontrado
        }
    }
    return true; // Hay suficiente stock para todos los productos
}

// Función para insertar un nuevo pedido
function insertarPedido($conn, $nombre, $direccion, $metodo_pago, $total, $carrito) {
    if (!verificarStock($conn, $carrito)) {
        return false; // No hay suficiente stock
    }

    $sql = "INSERT INTO pedidos (nombre, direccion, metodo_pago, total) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssd", $nombre, $direccion, $metodo_pago, $total);
    if ($stmt->execute()) {
        $pedido_id = $conn->insert_id;

        // Actualizar el stock de los productos
        foreach ($carrito as $producto) {
            $sql = "UPDATE productos SET stock = stock - ? WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param('ii', $producto['cantidad'], $producto['id']);
            $stmt->execute();
        }

        return $pedido_id; // Devuelve el ID del pedido insertado
    } else {
        return false;
    }
}

// Función para obtener un pedido por ID
function fetchOrderById($conn, $pedido_id) {
    if (!$conn) {
        echo 'Error de conexión a la base de datos.';
        return null;
    }

    $sql = "SELECT * FROM pedidos WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $pedido_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        return $result->fetch_assoc();
    } else {
        return null;
    }
}

// Manejar solicitudes POST (Guardar, Eliminar, Enviar mensajes)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? null;

    try {
        if ($action === 'save_product') {
            saveProduct($conn);
        } elseif ($action === 'delete_product') {
            deleteProduct($conn);
        } elseif ($action === 'send_contact') {
            sendContactMessage($conn);
        } elseif ($action === 'login') {
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';
            verifyLogin($conn, $username, $password);
        }
    } catch (Exception $e) {
        echo 'Error inesperado: ' . $e->getMessage();
    }
}

// Función para guardar o actualizar un producto (con manejo de imagen)
function saveProduct($conn) {
    if (!$conn) {
        echo 'Error de conexión a la base de datos.';
        return;
    }

    $id = $_POST['id'] ?? null;
    $name = htmlspecialchars($_POST['name']);
    $description = htmlspecialchars($_POST['description']);
    $price = filter_var($_POST['price'], FILTER_VALIDATE_FLOAT);

    // Manejo de la imagen subida
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $imageTmpName = $_FILES['image']['tmp_name'];
        $imageName = basename($_FILES['image']['name']);
        $uploadDir = 'imagenes/';
        $uploadFile = $uploadDir . $imageName;

        if (!move_uploaded_file($imageTmpName, $uploadFile)) {
            echo 'Error al subir la imagen.';
            return;
        }
    } else {
        echo 'Debe subir una imagen.';
        return;
    }

    if (!$name || !$description || !$price) {
        echo 'Todos los campos son obligatorios.';
        return;
    }

    if ($id) {
        $sql = "UPDATE productos SET nombre=?, descripcion=?, precio=?, imagen=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('ssdsi', $name, $description, $price, $uploadFile, $id);
    } else {
        $sql = "INSERT INTO productos (nombre, descripcion, precio, imagen) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('ssds', $name, $description, $price, $uploadFile);
    }

    if ($stmt->execute()) {
        echo 'Producto guardado exitosamente.';
    } else {
        echo 'Error al guardar el producto: ' . $stmt->error;
    }

    $stmt->close();
}

// Función para eliminar un producto
function deleteProduct($conn) {
    if (!$conn) {
        echo 'Error de conexión a la base de datos.';
        return;
    }

    $id = filter_var($_POST['id'], FILTER_VALIDATE_INT);

    if (!$id) {
        echo 'ID inválido.';
        return;
    }

    $sql = "DELETE FROM productos WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $id);

    if ($stmt->execute()) {
        echo 'Producto eliminado exitosamente.';
    } else {
        echo 'Error al eliminar el producto: ' . $stmt->error;
    }

    $stmt->close();
}

// Función para enviar un mensaje de contacto
function sendContactMessage($conn) {
    if (!$conn) {
        echo 'Error de conexión a la base de datos.';
        return;
    }

    $name = htmlspecialchars($_POST['name']);
    $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
    $message = htmlspecialchars($_POST['message']);

    if (!$name || !$email || !$message) {
        echo 'Todos los campos son obligatorios.';
        return;
    }

    $sql = "INSERT INTO mensajes (nombre, email, mensaje, fecha_envio) VALUES (?, ?, ?, NOW())";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        echo 'Error en la preparación de la consulta: ' . $conn->error;
        return;
    }

    $stmt->bind_param('sss', $name, $email, $message);

    if ($stmt->execute()) {
        echo 'Gracias por tu mensaje. Nos pondremos en contacto contigo pronto.';
    } else {
        echo 'Error al enviar el mensaje: ' . $stmt->error;
    }

    $stmt->close();
}



// Manejar solicitudes GET (para cargar productos dinámicamente)
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'fetch_products') {
    $products = fetchProducts($conn);
    echo json_encode($products);
    exit;
}
?>