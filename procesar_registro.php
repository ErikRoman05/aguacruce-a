<?php
include 'db/connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = htmlspecialchars($_POST['username']);
    $email = htmlspecialchars($_POST['email']);
    $password = $_POST['password'];

    // Verificar que todos los campos están llenos
    if (empty($username) || empty($email) || empty($password)) {
        echo "<script>alert('Por favor, completa todos los campos.'); window.location.href = 'registro.php';</script>";
        exit;
    }

    $hashed_password = hash('sha256', $password); // Generar el hash con SHA2

    $sql = "INSERT INTO usuarios (username, email, password, role) VALUES (?, ?, ?, 'user')";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('sss', $username, $email, $hashed_password);
    
    if ($stmt->execute()) {
        echo "<script>alert('Cuenta creada exitosamente. Ahora puedes iniciar sesión.'); window.location.href = 'login.php';</script>";
    } else {
        echo "Error al crear la cuenta: " . $stmt->error;
    }
    
    $stmt->close();
    $conn->close();
}
?>
