<?php
session_start();
include 'conexion.php';

if (!isset($_SESSION['usuario_id']) || !isset($_GET['pedido_id'])) {
    die("Error: No hay pedido válido");
}

$pedido_id = $_GET['pedido_id'];
$stmt = $pdo->prepare("SELECT total FROM pedidos WHERE id = ?");
$stmt->execute([$pedido_id]);
$pedido = $stmt->fetch();

if (!$pedido) {
    die("Pedido no encontrado");
}

$total = $pedido['total'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Pagar con PayPal</title>
</head>
<body>
    <h2>Procesar pago de $<?= number_format($total, 2); ?></h2>
    
    <!-- Formulario de PayPal Sandbox -->
    <form action="https://www.sandbox.paypal.com/cgi-bin/webscr" method="post">
        <input type="hidden" name="cmd" value="_xclick">
        <input type="hidden" name="business" value="tu-email-sandbox@business.example.com">
        <input type="hidden" name="item_name" value="Pedido Zona Gamer PTY #<?= $pedido_id; ?>">
        <input type="hidden" name="amount" value="<?= $total; ?>">
        <input type="hidden" name="currency_code" value="USD">
        <input type="hidden" name="return" value="http://localhost/Zona_Gamer_PTY/pago_exitoso.php?pedido_id=<?= $pedido_id; ?>">
        <input type="hidden" name="cancel_return" value="http://localhost/Zona_Gamer_PTY/carrito.php">
        <input type="image" src="https://www.paypalobjects.com/en_US/i/btn/btn_buynow_LG.gif" name="submit">
    </form>
</body>
</html>