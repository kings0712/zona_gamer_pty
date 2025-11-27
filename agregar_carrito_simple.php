<?php
session_start();
include 'conexion.php';

if ($_POST) {
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $precio = $_POST['precio'];
    
    // Inicializar carrito si no existe
    if (!isset($_SESSION['carrito'])) {
        $_SESSION['carrito'] = [];
    }
    
    // Agregar producto al carrito
    $_SESSION['carrito'][] = [
        'id' => $id,
        'nombre' => $nombre,
        'precio' => $precio
    ];
    
    // Redirigir de vuelta al producto con mensaje
    header("Location: detalles.php?id=$id&mensaje=agregado");
    exit;
}
?>