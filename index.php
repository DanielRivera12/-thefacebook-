<?php
// ==========================================================
// 1. LÓGICA PHP: INICIO DE SESIÓN Y REDIRECCIÓN
// ==========================================================

session_start();

// Si el usuario ya está logueado, redirigir a la página principal
if (isset($_SESSION['user_id'])) {
    header("Location: home.php");
    exit();
}

// Incluir la conexión a la base de datos
require_once 'includes/db_connection.php';

$login_error = ''; // Mensaje de error del login

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $conn->real_escape_string($_POST['email']);
    $password = $conn->real_escape_string($_POST['password']);

    $stmt = $conn->prepare("SELECT id, first_name, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Comparar contraseñas (texto plano según tus requisitos)
        if ($password === $user['password']) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['first_name'] = $user['first_name'];

            header("Location: home.php");
            exit();
        } else {
            $login_error = "Contraseña incorrecta. Inténtalo de nuevo.";
        }
    } else {
        $login_error = "El correo ingresado no está registrado.";
    }

    $stmt->close();
}

$conn->close();

// Incluir el HTML de la vista
include 'views/index_view.html';