<?php
session_start();
include 'conexion.php';

if (isset($_GET['pedido_id'])) {
    $pedido_id = $_GET['pedido_id'];
    
    // Actualizar estado del pedido
    $stmt = $pdo->prepare("UPDATE pedidos SET estado = 'completado' WHERE id = ?");
    $stmt->execute([$pedido_id]);
    
    // Vaciar carrito
    unset($_SESSION['carrito']);
    
    header("Location: generar_factura.php");
    exit;
}
?>