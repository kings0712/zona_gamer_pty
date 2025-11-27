<?php
session_start();
include 'conexion.php';

if (!isset($_SESSION['ultimo_pedido'])) {
    header("Location: carrito.php");
    exit;
}

$pedido = $_SESSION['ultimo_pedido'];
$usuario_id = $pedido['usuario_id'];

// Obtener usuario
// Obtener usuario
$usuario_nombre = $_SESSION['usuario_nombre']; // ✅ Usamos directamente de la sesión
// Obtener productos del pedido
$stmt_productos = $pdo->prepare("
    SELECT pp.cantidad, pp.precio_unitario, p.nombre, p.imagen 
    FROM pedido_productos pp 
    JOIN productos p ON pp.producto_id = p.id 
    WHERE pp.pedido_id = ?
");
$stmt_productos->execute([$pedido['id']]);
$productos = $stmt_productos->fetchAll();

// Calcular totales
$subTotal = array_sum(array_column($productos, 'precio_unitario'));
$impuesto = $subTotal * 0.07;
$total = $subTotal + $impuesto;
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Confirmación de Pedido - Zona Gamer PTY</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="styles.css?v=<?= time(); ?>">
  <style>
    /* Estilos específicos para la confirmación */
    .success-header {
      background: linear-gradient(135deg, #0d1b2a, #1f2937);
      color: white;
      text-align: center;
      padding: 3rem 1.5rem;
      margin-bottom: 2rem;
    }
    
    .success-header h1 {
      font-size: 2.5rem;
      margin-bottom: 0.5rem;
      color: #ff6b6b;
    }
    
    .success-header p {
      font-size: 1.2rem;
      opacity: 0.9;
    }
    
    .order-summary {
      max-width: 1200px;
      margin: 0 auto;
      padding: 2rem;
      background: white;
      border-radius: 16px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }
    
    .order-title {
      color: #0d1b2a;
      font-size: 2rem;
      margin-bottom: 1.5rem;
      text-align: center;
    }
    
    .products-list {
      display: flex;
      flex-direction: column;
      gap: 1.5rem;
      margin-bottom: 2rem;
    }
    
    .product-item {
      display: flex;
      align-items: center;
      gap: 1.5rem;
      padding: 1.5rem;
      background: #f8f9fa;
      border-radius: 12px;
      border: 1px solid #e0e0e0;
    }
    
    .product-image {
      width: 80px;
      height: 80px;
      border-radius: 8px;
      overflow: hidden;
    }
    
    .product-image img {
      width: 100%;
      height: 100%;
      object-fit: contain;
    }
    
    .product-details {
      flex: 1;
    }
    
    .product-name {
      font-weight: 600;
      color: #0d1b2a;
      margin-bottom: 0.5rem;
    }
    
    .product-price {
      color: #e94560;
      font-weight: bold;
    }
    
    .summary-box {
      background: #f8f9fa;
      padding: 2rem;
      border-radius: 12px;
      margin-top: 2rem;
      border: 1px solid #e0e0e0;
    }
    
    .summary-row {
      display: flex;
      justify-content: space-between;
      padding: 0.8rem 0;
      border-bottom: 1px solid #ddd;
    }
    
    .summary-row:last-child {
      border-bottom: none;
      font-weight: bold;
      color: #e94560;
    }
    
    .summary-total {
      font-size: 1.3rem;
      font-weight: bold;
      color: #e94560;
    }
    
    .order-actions {
      display: flex;
      justify-content: center;
      gap: 1.5rem;
      margin-top: 2rem;
      flex-wrap: wrap;
    }
    
    .order-actions .btn {
      padding: 1rem 2rem;
      font-size: 1.1rem;
      font-weight: bold;
    }
    
    .order-actions .btn-secondary {
      background: transparent;
      border: 1px solid #e94560;
      color: #e94560;
    }
    
    .order-actions .btn-secondary:hover {
      background: #e94560;
      color: white;
    }
    
    .order-info {
      margin-top: 2rem;
      padding: 2rem;
      background: #f8f9fa;
      border-radius: 12px;
      border: 1px solid #e0e0e0;
    }
    
    .order-info ul {
      list-style: none;
      padding: 0;
      margin: 0;
    }
    
    .order-info li {
      margin-bottom: 1rem;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }
    
    .checkmark {
      color: #4CAF50;
      font-weight: bold;
    }
    
    .email-icon {
      color: #e94560;
      font-size: 1.2rem;
    }
    
    /* Confeti animado */
    .confetti-container {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      pointer-events: none;
      z-index: 1000;
    }
    
    .confetti {
      position: absolute;
      width: 10px;
      height: 10px;
      background: #e94560;
      animation: fall 3s ease-in-out;
    }
    
    @keyframes fall {
      0% {
        transform: translateY(-100vh) rotate(0deg);
        opacity: 1;
      }
      100% {
        transform: translateY(100vh) rotate(360deg);
        opacity: 0;
      }
    }
  </style>
</head>
<body>
  <!-- Header -->
  <header>
    <div class="header-container">
      <div class="logo">
        <img src="imagenes/zona_gamer_logo.jpg" alt="Zona Gamer PTY">
      </div>

      <nav class="nav-menu">
        <ul>
          <li><a href="index.php">Inicio</a></li>
          <li><a href="productos.php">Productos</a></li>
          <li><a href="carrito.php">Carrito</a></li>
          <?php if (isset($_SESSION['usuario_id'])): ?>
            <li><a href="cerrar_sesion.php">Cerrar sesión</a></li>
          <?php else: ?>
            <li><a href="login.php">Login</a></li>
          <?php endif; ?>
          <li><a href="admin/login_admin.php">Admin</a></li>
          <li><a href="contacto.php">Contacto</a></li>
        </ul>
      </nav>

      <div class="header-icons">
        <a href="carrito.php" class="cart-icon">🛒</a>
      </div>
    </div>
  </header>

  <main>
    <!-- Header de éxito -->
    <section class="success-header">
      <h1>🎉 ¡Tu pedido se ha procesado con éxito!</h1>
      <p>Gracias por tu compra, <?= htmlspecialchars($usuario_nombre); ?>.</p>
    </section>

    <!-- Resumen del pedido -->
    <section class="order-summary">
      <h2 class="order-title">Resumen del Pedido #<?= $pedido['id']; ?></h2>

      <!-- Productos -->
      <div class="products-list">
        <h3>Productos</h3>
        <?php foreach ($productos as $producto): ?>
          <div class="product-item">
            <div class="product-image">
              <img src="<?= $producto['imagen']; ?>" alt="<?= htmlspecialchars($producto['nombre']); ?>">
            </div>
            <div class="product-details">
              <div class="product-name"><?= htmlspecialchars($producto['nombre']); ?></div>
              <div class="product-price">$<?= number_format($producto['precio_unitario'], 2); ?></div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <!-- Resumen de precios -->
      <div class="summary-box">
        <div class="summary-row">
          <span>Subtotal:</span>
          <span>$<?= number_format($subTotal, 2); ?></span>
        </div>
        <div class="summary-row">
          <span>Impuesto (7% Panamá):</span>
          <span>+$<?= number_format($impuesto, 2); ?></span>
        </div>
        <div class="summary-row">
          <span class="summary-total">Total:</span>
          <span class="summary-total">$<?= number_format($total, 2); ?></span>
        </div>
      </div>

      <!-- Información del pedido -->
      <div class="order-info">
        <h3>Información del Pedido</h3>
        <ul>
          <li><span class="checkmark">✔️</span> Tu pedido será procesado en las próximas 24 horas.</li>
          <li><span class="email-icon">✉️</span> Recibirás un correo con tu factura y seguimiento.</li>
          <li><span class="checkmark">✔️</span> Puedes ver el estado de tu pedido en "Mis Pedidos".</li>
        </ul>
      </div>

      <!-- Acciones -->
      <div class="order-actions">
        <a href="generar_factura.php" class="btn">Descargar Factura PDF</a>
        <a href="index.php" class="btn btn-secondary">Volver a Tienda</a>
        <a href="pedidos.php" class="btn btn-outline">Ver Mis Pedidos</a>
      </div>
    </section>
  </main>

  <!-- Confeti animado -->
  <div class="confetti-container" id="confetti-container"></div>

  <footer>
  <div class="footer-container">
    <!-- Certificaciones de seguridad -->
    <div class="footer-section">
      <h4>Certificaciones de seguridad</h4>
      <div class="security-logos">
        <img src="imagenes/logos/3ds.png" alt="3D Secure">
        <img src="imagenes/logos/ssl.png" alt="SSL Encryption">
        <img src="imagenes/logos/pci.png" alt="PCI Compliance">
      </div>
    </div>

    <!-- Contacto -->
    <div class="footer-section">
      <h4>Contáctanos</h4>
      <ul>
        <li><a href="mailto:atencion@zonagamerpty.com">atencion@zonagamerpty.com</a></li>
        <li><a href="contacto.php">Servicio al cliente</a></li>
        <li><a href="faq.php">Preguntas frecuentes</a></li>
        <li><a href="legal.php">Legales promociones</a></li>
      </ul>
    </div>

    <!-- Políticas -->
    <div class="footer-section">
      <h4>Políticas</h4>
      <ul>
        <li><a href="privacidad.php">Política de privacidad</a></li>
        <li><a href="menores.php">Política dirigida a menores de edad</a></li>
        <li><a href="terminos.php">Términos & condiciones</a></li>
        <li><a href="guia_tallas.php">Guía de Tallas</a></li>
      </ul>
    </div>

    <!-- Seguimiento -->
    <div class="footer-section">
      <h4>Seguimiento</h4>
      <ul>
        <li><a href="pedidos.php">Seguimiento de pedidos</a></li>
        <li><a href="tiendas.php">Nuestras tiendas</a></li>
        <li><a href="cobertura.php">Áreas de cobertura</a></li>
        <li><a href="actualizar_datos.php">Actualiza tus datos</a></li>
        <li><a href="trabaja_con_nosotros.php">Trabaja con nosotros</a></li>
      </ul>
    </div>

    <!-- Aliados -->
    <div class="footer-section">
      <h4>Aliados</h4>
      <div class="partner-logos">
        <img src="imagenes/logos/cardinal.png" alt="Cardinal">
        <img src="imagenes/logos/cybersource.png" alt="CyberSource">
      </div>
    </div>

    <!-- Métodos de pago -->
    <div class="footer-section">
      <h4>Métodos de pago</h4>
      <div class="payment-logos">
        <img src="imagenes/logos/visa.png" alt="Visa">
        <img src="imagenes/logos/mastercard.png" alt="Mastercard">
        <img src="imagenes/logos/amex.png" alt="American Express">
        <img src="imagenes/logos/clave.png" alt="Clave">
        <img src="imagenes/logos/yappy.png" alt="Yappy">
      </div>
    </div>

    <!-- Redes sociales -->
    <div class="footer-section">
      <h4>Síguenos</h4>
      <div class="social-icons">
        <a href="https://instagram.com/zonagamerpty" target="_blank"><img src="imagenes/logos/instagram.png" alt="Instagram"></a>
        <a href="https://facebook.com/zonagamerpty" target="_blank"><img src="imagenes/logos/facebook.png" alt="Facebook"></a>
        <a href="https://youtube.com/@zonagamerpty" target="_blank"><img src="imagenes/logos/youtube.png" alt="YouTube"></a>
      </div>
      <p>¿Estás navegando en el país correcto?</p>
    </div>

    <!-- Logo y copyright -->
    <div class="footer-section">
      <div class="footer-logo">
        <img src="imagenes/zona_gamer_logo.jpg" alt="Zona Gamer PTY">
      </div>
      <p>&copy; 2025 Zona Gamer PTY. Todos los derechos reservados.</p>
    </div>
  </div>
</footer>

  <script>
    // Generar confeti animado
    function createConfetti() {
      const container = document.getElementById('confetti-container');
      for (let i = 0; i < 100; i++) {
        const confetti = document.createElement('div');
        confetti.classList.add('confetti');
        confetti.style.left = Math.random() * 100 + 'vw';
        confetti.style.animationDuration = (Math.random() * 3 + 2) + 's';
        confetti.style.backgroundColor = ['#e94560', '#ff6b6b', '#a8e6cf'][Math.floor(Math.random() * 3)];
        container.appendChild(confetti);
        
        // Eliminar confeti después de la animación
        setTimeout(() => {
          confetti.remove();
        }, 5000);
      }
    }

    // Ejecutar confeti al cargar la página
    window.addEventListener('load', createConfetti);
  </script>
</body>
</html>