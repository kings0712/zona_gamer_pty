<?php
session_start();
include 'conexion.php';

// Verificar que esté logueado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$usuario_id = $_SESSION['usuario_id'];
$carrito = $_SESSION['carrito'] ?? [];

if (empty($carrito)) {
    header("Location: carrito.php");
    exit;
}

// Calcular subtotal
$subTotal = array_sum(array_column($carrito, 'precio'));

// Calcular impuesto (7% de Panamá)
$impuesto = $subTotal * 0.07;

// Calcular total
$total = $subTotal + $impuesto;

try {
    // Iniciar transacción
    $pdo->beginTransaction();

    // Crear pedido
    $stmt = $pdo->prepare("INSERT INTO pedidos (usuario_id, subtotal, impuesto, total, estado) VALUES (?, ?, ?, ?, 'pendiente')");
    $stmt->execute([$usuario_id, $subTotal, $impuesto, $total]);
    $pedido_id = $pdo->lastInsertId();

    // Añadir productos al pedido
    foreach ($carrito as $item) {
        $stmt2 = $pdo->prepare("INSERT INTO pedido_productos (pedido_id, producto_id, cantidad, precio_unitario) VALUES (?, ?, 1, ?)");
        $stmt2->execute([$pedido_id, $item['id'], $item['precio']]);
    }

    // Confirmar transacción
    $pdo->commit();

    // Guardar el pedido en sesión para mostrar en confirmación
    $_SESSION['ultimo_pedido'] = [
        'id' => $pedido_id,
        'usuario_id' => $usuario_id, // ✅ Ahora incluimos el usuario_id
        'subtotal' => $subTotal,
        'impuesto' => $impuesto,
        'total' => $total,
        'productos' => $carrito
    ];

    // Vaciar carrito
    $_SESSION['carrito'] = [];

    // Redirigir a la página de confirmación
    header("Location: confirmacion_pedido.php");
    exit;

} catch (Exception $e) {
    // Revertir transacción en caso de error
    $pdo->rollback();
    die("❌ Error al procesar la compra: " . $e->getMessage());
}
?>