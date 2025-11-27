<?php
session_start();
include 'conexion.php';

$carrito = $_SESSION['carrito'] ?? [];

// Calcular subtotal
$subTotal = array_sum(array_column($carrito, 'precio'));

// Calcular impuesto (7% de Panamá)
$impuesto = $subTotal * 0.07;

// Calcular total
$total = $subTotal + $impuesto;
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Carrito - Zona Gamer PTY</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="styles.css?v=<?= time(); ?>">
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
    <section class="cart-section">
      <div class="cart-container">
        <h1>Carrito de Compras</h1>

        <?php if (empty($carrito)): ?>
          <div class="empty-cart">
            <div class="empty-cart-content">
              <h2> Tu carrito está vacío </h2>
              <p>Explora nuestros productos y encuentra lo que necesitas.</p>
              <a href="productos.php" class="btn">Explorar Productos</a>
            </div>
          </div>
        <?php else: ?>
          <div class="cart-layout">
            <!-- Productos en el carrito -->
            <div class="cart-items">
              <h2>Productos (<span id="cart-count"><?= count($carrito); ?></span>)</h2>
              <div class="cart-items-list">
                <?php foreach ($carrito as $index => $item): ?>
                  <div class="cart-item">
                    <div class="cart-item-image">
                      <img src="<?= $item['imagen'] ?? 'imagenes/' . str_replace(' ', '-', strtolower($item['nombre'])) . '.jpg'; ?>" alt="<?= htmlspecialchars($item['nombre']); ?>">
                    </div>
                    <div class="cart-item-details">
                      <h3><?= htmlspecialchars($item['nombre']); ?></h3>
                      <p class="item-price">$<?= number_format($item['precio'], 2); ?></p>
                    </div>
                    <div class="cart-item-actions">
                      <form method="POST" action="eliminar_item.php" style="display: inline;">
                        <input type="hidden" name="index" value="<?= $index; ?>">
                        <button type="submit" class="btn-remove" title="Eliminar">
                          <span>×</span>
                        </button>
                      </form>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>

            <!-- Resumen de compra -->
            <div class="cart-summary">
              <h2>Resumen de Compra</h2>
              <div class="summary-item">
                <span>Subtotal:</span>
                <span>$<?= number_format($subTotal, 2); ?></span>
              </div>
              <div class="summary-item">
                <span>Impuesto (7% Panamá):</span>
                <span>+$<?= number_format($impuesto, 2); ?></span>
              </div>
              <div class="summary-item total">
                <span><strong>Total:</strong></span>
                <span><strong>$<?= number_format($total, 2); ?></strong></span>
              </div>

              <div class="cart-actions">
                <a href="index.php" class="btn btn-secondary">Continuar Comprando</a>
                <?php if (isset($_SESSION['usuario_id'])): ?>
  <a href="metodos_pago.php" class="btn checkout-btn">Seleccionar Método de Pago</a>
<?php else: ?>
  <p><a href="login.php" class="btn">Inicia sesión para comprar</a></p>
<?php endif; ?>
                <form method="POST" action="vaciar_carrito.php" style="margin-top: 1rem;">
                  <button type="submit" class="btn btn-outline">Vaciar Carrito</button>
                </form>
              </div>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </section>
  </main>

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

  <script src="script.js"></script>
</body>
</html>