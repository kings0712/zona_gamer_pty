<?php
session_start();
include 'conexion.php';

// Obtener categoría si viene en URL
$categoria = $_GET['categoria'] ?? null;

if ($categoria) {
    $stmt = $pdo->prepare("SELECT * FROM productos WHERE categoria = ? ORDER BY nombre");
    $stmt->execute([$categoria]);
} else {
    $stmt = $pdo->query("SELECT * FROM productos ORDER BY nombre");
}

$productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Productos - Zona Gamer PTY</title>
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
    <!-- Banner de categoría -->
    <section class="category-banner">
      <h1>Productos</h1>
      <p>Explora nuestra selección de videojuegos, consolas y accesorios.</p>
      <?php if ($categoria): ?>
        <div class="category-tag">
          Categoría: <?= htmlspecialchars($categoria); ?>
        </div>
      <?php endif; ?>
    </section>

    <!-- Filtros -->
    <section class="filters">
      <h3>Filtrar por:</h3>
      <div class="filter-buttons">
        <a href="productos.php" class="btn-filter <?= !$categoria ? 'active' : '' ?>">Todos</a>
        <a href="productos.php?categoria=Videojuegos" class="btn-filter <?= $categoria === 'Videojuegos' ? 'active' : '' ?>">Videojuegos</a>
        <a href="productos.php?categoria=Consolas" class="btn-filter <?= $categoria === 'Consolas' ? 'active' : '' ?>">Consolas</a>
        <a href="productos.php?categoria=Accesorios" class="btn-filter <?= $categoria === 'Accesorios' ? 'active' : '' ?>">Accesorios</a>
      </div>
    </section>

    <!-- Productos -->
    <section class="products-grid">
      <?php if (empty($productos)): ?>
        <p>No hay productos disponibles en esta categoría.</p>
      <?php else: ?>
        <?php foreach ($productos as $producto): ?>
          <div class="product-card">
            <img src="<?= $producto['imagen']; ?>" alt="<?= htmlspecialchars($producto['nombre']); ?>">
            <h3><?= htmlspecialchars($producto['nombre']); ?></h3>
            <p class="price">$<?= number_format($producto['precio'], 2); ?></p>
            <div class="product-actions">
              <button class="btn add-to-cart-btn" onclick="agregarAlCarrito(<?= $producto['id']; ?>, <?= json_encode($producto['nombre']); ?>, <?= $producto['precio']; ?>)">
                Agregar al Carrito
              </button>
              <a href="detalles.php?id=<?= $producto['id']; ?>" class="btn btn-secondary">Ver Producto</a>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </section>
  </main>

  <!-- Footer -->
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