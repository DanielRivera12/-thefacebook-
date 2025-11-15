<?php
require_once 'includes/db_connection.php';

$allowed_domains = ['uvg.edu.gt']; 
$errors = [];
$success_message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = $conn->real_escape_string($_POST['first_name']);
    $last_name  = $conn->real_escape_string($_POST['last_name']);
    $email      = $conn->real_escape_string($_POST['email']);
    $password   = $conn->real_escape_string($_POST['password']);

    $email_parts = explode('@', $email);
    $domain = end($email_parts);

    if (!in_array(strtolower($domain), $allowed_domains)) {
        $errors[] = "❌ El registro solo está permitido con correos de la universidad (@" . implode(" o @", $allowed_domains) . ").";
    }

    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email); 
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $errors[] = "⚠️ Este correo universitario ya se encuentra registrado.";
    }
    $stmt->close();

    if (empty($errors)) {
        $sql = "INSERT INTO users (first_name, last_name, email, password) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $first_name, $last_name, $email, $password); 

        if ($stmt->execute()) {
            header("Location: index.php?registered=true");
            exit();
        } else {
            $errors[] = "Error al registrar en la base de datos: " . $stmt->error;
        }
        $stmt->close();
    }
}

$conn->close();

// Cargar la vista (HTML)
include 'views/register_view.html';
?>
