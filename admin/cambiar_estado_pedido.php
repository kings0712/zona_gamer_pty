<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit;
}

include '../conexion.php';

$input = json_decode(file_get_contents('php://input'), true);
$pedidoId = $input['id'] ?? 0;
$nuevoEstado = $input['estado'] ?? '';

if ($pedidoId && in_array($nuevoEstado, ['pendiente', 'completado', 'cancelado'])) {
    $stmt = $pdo->prepare("UPDATE pedidos SET estado = ? WHERE id = ?");
    $stmt->execute([$nuevoEstado, $pedidoId]);
    
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Datos inválidos']);
}
?>