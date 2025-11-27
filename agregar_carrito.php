<?php
session_start();
header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);

// Verificar que los datos estén completos
if (!$input || !isset($input['id']) || !isset($input['nombre']) || !isset($input['precio'])) {
    echo json_encode(['success' => false, 'message' => 'Datos incompletos']);
    exit;
}

// Inicializar carrito si no existe
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

// Agregar producto al carrito
$_SESSION['carrito'][] = [
    'id' => $input['id'],
    'nombre' => $input['nombre'],
    'precio' => $input['precio']
];

// Responder con el formato que espera el JavaScript
echo json_encode(['success' => true, 'message' => 'Producto agregado']);
?>