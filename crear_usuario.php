<?php
session_start();
include 'db/connection.php';

// Verificar si el usuario tiene el rol de administrador
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php'); // Redirigir a la página principal si no es admin
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = htmlspecialchars($_POST['username']);
    $email = htmlspecialchars($_POST['email']);
    $password = $_POST['password'];
    $role = htmlspecialchars($_POST['role']);

    // Verificar que todos los campos están llenos
    if (empty($username) || empty($email) || empty($password) || empty($role)) {
        echo "<script>alert('Por favor, completa todos los campos.'); window.location.href = 'panel_administracion.php';</script>";
        exit;
    }

    $hashed_password = hash('sha256', $password); // Generar el hash con SHA2

    $sql = "INSERT INTO usuarios (username, email, password, role) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ssss', $username, $email, $hashed_password, $role);
    
    if ($stmt->execute()) {
        echo "<script>alert('Usuario creado exitosamente.'); window.location.href = 'panel_administracion.php';</script>";
    } else {
        echo "Error al crear el usuario: " . $stmt->error;
    }
    
    $stmt->close();
    $conn->close();
}
?>
