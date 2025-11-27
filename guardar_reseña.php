<?php
session_start();
include 'conexion.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$usuario_id = $_SESSION['usuario_id'];
$producto_id = $_POST['producto_id'];
$calificacion = $_POST['calificacion'];
$comentario = $_POST['comentario'];

$stmt = $pdo->prepare("INSERT INTO reseñas (usuario_id, producto_id, calificacion, comentario) VALUES (?, ?, ?, ?)");
$stmt->execute([$usuario_id, $producto_id, $calificacion, $comentario]);

header("Location: detalles.php?id=$producto_id");
?>