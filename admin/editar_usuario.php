<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login_admin.php");
    exit;
}
include '../conexion.php';

if ($_POST) {
    $id = $_POST['id'];
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $password = $_POST['password'] ?? '';
    
    // Validaciones
    if (empty($nombre) || empty($email)) {
        $error = "Nombre y correo electrónico son obligatorios.";
    } else {
        // Verificar si el email ya existe (excepto para el mismo usuario)
        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ? AND id != ?");
        $stmt->execute([$email, $id]);
        if ($stmt->fetch()) {
            $error = "El correo electrónico ya está registrado.";
        } else {
            if (!empty($password)) {
                // Actualizar con nueva contraseña
                $passwordHash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE usuarios SET nombre=?, email=?, password=? WHERE id=?");
                $stmt->execute([$nombre, $email, $passwordHash, $id]);
            } else {
                // Actualizar sin cambiar contraseña
                $stmt = $pdo->prepare("UPDATE usuarios SET nombre=?, email=? WHERE id=?");
                $stmt->execute([$nombre, $email, $id]);
            }
            
            header("Location: usuarios.php?mensaje=actualizado");
            exit;
        }
    }
}

// Si hay error, redirigir con mensaje
if (isset($error)) {
    header("Location: usuarios.php?error=" . urlencode($error));
    exit;
}
?>