<?php
// edit_profile.php
session_start();

// 1. SEGURIDAD: Proteger la página y obtener ID del usuario
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

require_once 'includes/db_connection.php';
$user_id = $_SESSION['user_id'];
$message = ''; // Variable para mensajes de éxito o error

// 2. LÓGICA DE ACTUALIZACIÓN (MÉTODO POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $new_bio = $_POST['bio'] ?? '';
    $avatar_file = $_FILES['avatar_file'] ?? null;
    $new_avatar_url = null; 

    // ----------------------------------------------------
    // --- LÓGICA DE CARGA DE ARCHIVO (UPLOAD) ---
    // ----------------------------------------------------
    
    if ($avatar_file && $avatar_file['error'] === UPLOAD_ERR_OK) {
        
        $target_dir = "images/avatars/"; 
        $file_extension = strtolower(pathinfo($avatar_file['name'], PATHINFO_EXTENSION));
        
        $unique_filename = $user_id . '_avatar.' . $file_extension;
        $target_file = $target_dir . $unique_filename;

        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
        if (!in_array($file_extension, $allowed_types)) {
            $message = "❌ Error: Solo se permiten archivos JPG, JPEG, PNG y GIF.";
            $conn->close();
            goto skip_update;
        }
        
        if (move_uploaded_file($avatar_file["tmp_name"], $target_file)) {
            $new_avatar_url = $target_file; 
        } else {
            $message = "❌ Error al mover el archivo subido. Revisa permisos.";
            $conn->close();
            goto skip_update;
        }
    }
    
    // ----------------------------------------------------
    // --- OBTENER URL ACTUAL (Si no se subió un archivo nuevo) ---
    // ----------------------------------------------------
    // Si NO se subió un archivo, obtenemos la URL que ya estaba guardada.

    if (!$new_avatar_url) {
        $stmt_get_current = $conn->prepare("SELECT avatar_url FROM users WHERE id = ?");
        $stmt_get_current->bind_param("i", $user_id);
        $stmt_get_current->execute();
        $current_avatar_result = $stmt_get_current->get_result();
        $current_avatar = $current_avatar_result->fetch_assoc();
        $new_avatar_url = $current_avatar['avatar_url'] ?? 'images/default_avatar.gif'; 
        $stmt_get_current->close();
    }


    // ----------------------------------------------------
    // --- CONSULTA DE ACTUALIZACIÓN (UPDATE) ---
    // ----------------------------------------------------
    $stmt = $conn->prepare("UPDATE users SET bio = ?, avatar_url = ? WHERE id = ?");
    $stmt->bind_param("ssi", $new_bio, $new_avatar_url, $user_id);

    if ($stmt->execute()) {
        $message = "✅ ¡Tu perfil ha sido actualizado con éxito!";
    } else {
        $message = "❌ Error al actualizar el perfil: " . $stmt->error;
    }
    
    $stmt->close();

    skip_update: ; 
}

// 3. RECUPERACIÓN DE DATOS ACTUALES (para pre-llenar el formulario)
$stmt = $conn->prepare("SELECT first_name, last_name, bio, avatar_url FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user_data = $result->fetch_assoc();
$stmt->close();
$conn->close();

if (!$user_data) {
    header("Location: logout.php");
    exit();
}

// Variables para el formulario
$current_bio = htmlspecialchars($user_data['bio'] ?? '');
$current_avatar_url = htmlspecialchars($user_data['avatar_url'] ?? 'images/default_avatar.gif');
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>thefacebook - Editar Perfil</title>
    <link rel="stylesheet" href="css/style.css"> 
</head>
<body>
    <nav class="navbar">
        <div class="navbar-left">
            <a href="home.php">**thefacebook**</a>
        </div>
        <div class="navbar-right">
            <img src="<?php echo $current_avatar_url; ?>" alt="Tu Avatar" class="nav-avatar">
            <a href="home.php">Perfil</a> | 
            <a href="contact.php">Contacto</a> |
            <a href="logout.php">Cerrar Sesión (<?php echo htmlspecialchars($user_data['first_name']); ?>)</a>
        </div>
    </nav>

    <main class="content-container">
        <h1>Editar Perfil de <?php echo htmlspecialchars($user_data['first_name'] . ' ' . $user_data['last_name']); ?></h1>

        <?php if ($message): ?>
            <div style="padding: 10px; margin-bottom: 20px; border: 1px solid #6d84b4; background-color: #f0f3f8; color: #3b5998;">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <div class="profile-card">
            
            <form action="edit_profile.php" method="POST" enctype="multipart/form-data" style="width: 100%;">
                
                <h2>Biografía (Bio)</h2>
                <textarea name="bio" rows="6" style="width: 100%; border: 1px solid #ccc; padding: 10px; font-size: 13px;"><?php echo $current_bio; ?></textarea>
                <p style="font-size: 11px; color: #666; margin-bottom: 20px;">Describe tus intereses, estudios o lo que quieras.</p>

                <h2>Foto de Perfil (Subir Archivo)</h2>
                <input type="file" name="avatar_file">
                <p style="font-size: 11px; color: #666; margin-top: 5px;">Sube una imagen (JPG, PNG). El archivo actual es: **<?php echo basename($current_avatar_url); ?>**</p>
                
                <div class="form-buttons" style="text-align: left; padding-top: 20px; border-top: 1px solid #eee;">
                    <button type="submit" class="register-button-large" style="background-color: #3b5998; color: white;">Guardar Cambios</button>
                    <a href="home.php" class="register-button-large" style="background-color: #eee; color: #333;">Cancelar</a>
                </div>

            </form>
        </div>
    </main>
</body>
</html>