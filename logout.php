<?php
// logout.php

// REQUISITO: Iniciar la sesión para poder manipularla
session_start();

// 1. Destruir todas las variables de sesión
$_SESSION = array();

// 2. Si se desea destruir la cookie de sesión, también se debe borrar del cliente.
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 3. Finalmente, destruir la sesión
session_destroy();

// 4. Redirigir al usuario a la página de inicio de sesión (index.php)
header("Location: index.php");
exit();
?>