<?php
// home.php (controlador)
session_start();

// Proteger la página: si no está logueado, redirigir al login
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

require_once 'includes/db_connection.php';

// Obtener la información del usuario logueado
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT first_name, last_name, email, bio, avatar_url, registration_date FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user_data = $result->fetch_assoc();
$stmt->close();
$conn->close();

// Si no se encuentra el usuario, cerrar sesión
if (!$user_data) {
    header("Location: logout.php");
    exit();
}

// Incluir la vista
include 'views/home_view.html';
