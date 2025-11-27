<?php
session_start();
include 'conexion.php';

if (!isset($_SESSION['usuario_id']) || !isset($_POST['metodo_pago'])) {
    header("Location: carrito.php");
    exit;
}

$metodo_pago = $_POST['metodo_pago'];
$total = $_POST['total'];
$usuario_id = $_SESSION['usuario_id'];
$carrito = $_SESSION['carrito'] ?? [];

if (empty($carrito)) {
    header("Location: carrito.php");
    exit;
}

// Calcular totales
$subTotal = array_sum(array_column($carrito, 'precio'));
$impuesto = $subTotal * 0.07;

try {
    $pdo->beginTransaction();
    
    // Crear pedido
    $stmt = $pdo->prepare("INSERT INTO pedidos (usuario_id, subtotal, impuesto, total, estado, metodo_pago) VALUES (?, ?, ?, ?, 'completado', ?)");
    $stmt->execute([$usuario_id, $subTotal, $impuesto, $total, $metodo_pago]);
    $pedido_id = $pdo->lastInsertId();
    
    // Añadir productos al pedido
    foreach ($carrito as $item) {
        $stmt2 = $pdo->prepare("INSERT INTO pedido_productos (pedido_id, producto_id, cantidad, precio_unitario) VALUES (?, ?, 1, ?)");
        $stmt2->execute([$pedido_id, $item['id'], $item['precio']]);
    }
    
    $pdo->commit();
    
    // Limpiar carrito
    $_SESSION['carrito'] = [];
    
    // Guardar pedido en sesión para confirmación
    $_SESSION['ultimo_pedido'] = [
        'id' => $pedido_id,
        'usuario_id' => $usuario_id,
        'metodo_pago' => $metodo_pago,
        'subtotal' => $subTotal,
        'impuesto' => $impuesto,
        'total' => $total
    ];
    
    header("Location: confirmacion_pedido.php");
    exit;
    
} catch (Exception $e) {
    $pdo->rollback();
    die("Error al procesar el pago: " . $e->getMessage());
}
?>