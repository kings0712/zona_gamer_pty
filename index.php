<?php
session_start();
include 'conexion.php';

// Obtener productos destacados (8 productos aleatorios)
$stmt = $pdo->query("
    SELECT * FROM productos 
    WHERE categoria IN ('Videojuegos', 'Consolas') 
    ORDER BY RAND() 
    LIMIT 8
");
$destacados = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Zona Gamer PTY</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="styles.css?v=<?= time(); ?>">
</head>
<body>
  <!-- ... resto de tu header ... -->
 <header>
  <div class="header-container">
    <!-- Logo centrado -->
    <div class="logo">
      <img src="imagenes/zona_gamer_logo.jpg" alt="Zona Gamer PTY">
    </div>

    <!-- Menú principal -->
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

    <!-- Carrito -->
    <div class="header-icons">
      <a href="carrito.php" class="cart-icon">🛒</a>
    </div>
  </div>
</header>

  <main>
  <!-- Categorías -->
  <section class="categories">
    <h2>Categorías</h2>
    <div class="categories-grid">
      <a href="productos.php?categoria=Consolas" class="category-card">
        <h3>Consolas</h3>
      </a>
      <a href="productos.php?categoria=Videojuegos" class="category-card">
        <h3>Videojuegos</h3>
      </a>
      <a href="productos.php?categoria=Accesorios" class="category-card">
        <h3>Accesorios</h3>
      </a>
    </div>
  </section>

  <!-- Productos destacados -->
  <section class="featured-products">
    <h2>Productos Destacados</h2>
    <div class="products-grid">
      <?php foreach ($destacados as $producto): ?>
        <div class="product-card">
          <img src="<?= $producto['imagen']; ?>" alt="<?= htmlspecialchars($producto['nombre']); ?>">
          <h3><?= htmlspecialchars($producto['nombre']); ?></h3>
          <p class="price">$<?= number_format($producto['precio'], 2); ?></p>
          <a href="detalles.php?id=<?= $producto['id']; ?>" class="btn">Ver Producto</a>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

<!-- Reseñas reales -->
<section class="testimonials">
  <h2>Lo que dicen nuestros clientes</h2>
  <div class="testimonials-grid">
    <?php
    // Obtener las últimas 4 reseñas
    $stmt_testimonios = $pdo->query("
        SELECT r.calificacion, r.comentario, r.fecha, u.nombre 
        FROM reseñas r 
        JOIN usuarios u ON r.usuario_id = u.id 
        ORDER BY r.fecha DESC 
        LIMIT 4
    ");
    $testimonios = $stmt_testimonios->fetchAll();
    
    if (empty($testimonios)): ?>
      <div class="testimonial">
        <p>"¡Sé el primero en dejar una reseña!"</p>
        <strong>- Zona Gamer PTY</strong>
      </div>
    <?php else: ?>
      <?php foreach ($testimonios as $testimonio): ?>
        <div class="testimonial">
          <div class="testimonial-rating">
            <?php for ($i = 1; $i <= 5; $i++): ?>
              <?php if ($i <= $testimonio['calificacion']): ?>
                <span>⭐</span>
              <?php else: ?>
                <span>☆</span>
              <?php endif; ?>
            <?php endfor; ?>
          </div>
          <p>"<?= htmlspecialchars($testimonio['comentario']); ?>"</p>
          <strong>- <?= htmlspecialchars($testimonio['nombre']); ?></strong>
          <small><?= date('M Y', strtotime($testimonio['fecha'])); ?></small>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</section>

  <!-- Newsletter -->
  <section class="newsletter">
    <h2>¡Recibe ofertas exclusivas!</h2>
    <form class="newsletter-form">
      <input type="email" placeholder="Tu correo electrónico" required>
      <button type="submit" class="btn">Suscribirse</button>
    </form>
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