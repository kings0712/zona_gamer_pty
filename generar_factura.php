<?php
session_start();
include 'conexion.php';

// Cargar DomPDF manualmente
if (!file_exists('dompdf/autoload.inc.php')) {
    die("❌ No se encuentra la carpeta 'dompdf'. Ruta buscada: dompdf/autoload.inc.php<br>");
}

require_once 'dompdf/autoload.inc.php';

use Dompdf\Dompdf;
use Dompdf\Options;

// Verificar que esté logueado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$usuario_id = $_SESSION['usuario_id'];

// Obtener el último pedido del usuario
$stmt = $pdo->prepare("SELECT * FROM pedidos WHERE usuario_id = ? ORDER BY fecha_pedido DESC LIMIT 1");
$stmt->execute([$usuario_id]);
$pedido = $stmt->fetch();

if (!$pedido) {
    die("❌ No hay pedidos para generar factura. Asegúrate de haber hecho una compra.");
}

// Obtener productos del pedido
$stmt2 = $pdo->prepare("SELECT pp.*, p.nombre FROM pedido_productos pp JOIN productos p ON pp.producto_id = p.id WHERE pp.pedido_id = ?");
$stmt2->execute([$pedido['id']]);
$productos = $stmt2->fetchAll();

if (empty($productos)) {
    die("❌ No hay productos en este pedido.");
}

// Crear HTML de la factura
$html = '
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Factura</title>
  <style>
    body { font-family: Arial, sans-serif; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
    th { background-color: #f2f2f2; }
  </style>
</head>
<body>
  <h1>Factura</h1>
  <p><strong>Usuario:</strong> ' . $_SESSION['usuario_nombre'] . '</p>
  <p><strong>Fecha:</strong> ' . $pedido['fecha_pedido'] . '</p>
  <p><strong>Total:</strong> $' . number_format($pedido['total'], 2) . '</p>
  <table>
    <tr><th>Producto</th><th>Cantidad</th><th>Precio</th></tr>';

foreach ($productos as $prod) {
    $html .= '<tr><td>' . $prod['nombre'] . '</td><td>1</td><td>$' . number_format($prod['precio_unitario'], 2) . '</td></tr>';
}

$html .= '
  </table>
</body>
</html>';

try {
    // Instanciar Dompdf
    $options = new Options();
    $options->set('defaultFont', 'Arial');
    $dompdf = new Dompdf($options);
    $dompdf->loadHtml($html);

    // (Opcional) Ajustar tamaño de papel
    $dompdf->setPaper('A4', 'portrait');

    // Renderizar
    $dompdf->render();

    // Salida
    $dompdf->stream('factura_' . $pedido['id'] . '.pdf', ['Attachment' => true]);
} catch (Exception $e) {
    echo "❌ Error al generar el PDF: " . $e->getMessage();
}
?>