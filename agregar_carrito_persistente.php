<?php
session_start();
include 'conexion.php';

if (!isset($_SESSION['usuario_id'])) {
    echo json_encode(['error' => 'Debes iniciar sesión']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$usuario_id = $_SESSION['usuario_id'];
$producto_id = $input['id'];

$stmt = $pdo->prepare("INSERT INTO carrito (usuario_id, producto_id) VALUES (?, ?) ON DUPLICATE KEY UPDATE cantidad = cantidad + 1");
$stmt->execute([$usuario_id, $producto_id]);

echo json_encode(['status' => 'ok']);
?>