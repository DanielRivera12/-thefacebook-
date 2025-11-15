<?php
// contact.php (controlador)
session_start();

// Proteger la página: si no está logueado, redirigir
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// Incluir la vista
include 'views/contact_view.html';