<?php
session_start();
include 'db/connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = htmlspecialchars($_POST['username']);
    $password = $_POST['password'];
    $hashed_password = hash('sha256', $password); // Generar el hash con SHA2

    $sql = "SELECT id, role FROM usuarios WHERE username = ? AND password = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ss', $username, $hashed_password);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($id, $role);
        $stmt->fetch();
        $_SESSION['username'] = $username;
        $_SESSION['role'] = $role; // Almacenar el rol del usuario en la sesión

        if ($role === 'admin') {
            header('Location: panel_administracion.php');
        } else {
            header('Location: index.php'); // Redirige a una página para usuarios normales
        }
        exit;
    } else {
        echo '<p style="color: red;">Usuario o contraseña incorrectos.</p>';
    }

    $stmt->close();
}
$conn->close();
?>
