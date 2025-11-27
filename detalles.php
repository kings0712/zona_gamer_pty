<?php
session_start();
include 'conexion.php';

// Mostrar mensaje si se agregó al carrito
$mensaje = $_GET['mensaje'] ?? '';

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM productos WHERE id = ?");
$stmt->execute([$id]);
$producto = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$producto) {
    header("Location: productos.php");
    exit;
}

// Obtener reseñas del producto
$stmt_reseñas = $pdo->prepare("
    SELECT r.calificacion, r.comentario, r.fecha, u.nombre 
    FROM reseñas r 
    JOIN usuarios u ON r.usuario_id = u.id 
    WHERE r.producto_id = ? 
    ORDER BY r.fecha DESC
");
$stmt_reseñas->execute([$id]);
$reseñas = $stmt_reseñas->fetchAll();

// Obtener promedio de calificación
$stmt_promedio = $pdo->prepare("SELECT AVG(calificacion) as promedio FROM reseñas WHERE producto_id = ?");
$stmt_promedio->execute([$id]);
$promedio = $stmt_promedio->fetch()['promedio'] ?? 0;
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($producto['nombre']); ?> - Zona Gamer PTY</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="styles.css?v=<?= time(); ?>">
</head>
<body>
  <!-- Mensaje toast si se agregó al carrito -->
  <?php if ($mensaje === 'agregado'): ?>
    <div class="toast" style="display: block; position: fixed; bottom: 30px; right: 30px; background: #e94560; color: white; padding: 1rem; border-radius: 8px; z-index: 1000; box-shadow: 0 4px 12px rgba(233, 69, 96, 0.3);">
      <?= htmlspecialchars($producto['nombre']); ?> agregado al carrito.
    </div>
    <script>
      setTimeout(() => {
        document.querySelector('.toast').style.display = 'none';
      }, 3000);
    </script>
  <?php endif; ?>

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
    <!-- Detalles del producto -->
    <section class="product-detail-section">
      <div class="product-detail-container">
        <!-- Imagen del producto -->
        <div class="product-image">
          <img src="<?= $producto['imagen']; ?>" alt="<?= htmlspecialchars($producto['nombre']); ?>">
        </div>

        <!-- Información del producto -->
        <div class="product-info">
          <h1><?= htmlspecialchars($producto['nombre']); ?></h1>
          <div class="product-category">
            <?= $producto['categoria']; ?>
          </div>
          <div class="product-rating">
            <?php 
            $stars = floor($promedio);
            for ($i = 1; $i <= 5; $i++) {
                echo $i <= $stars ? '⭐' : '☆';
            }
            ?>
            <span>(<?= count($reseñas); ?> reseñas)</span>
          </div>
          <div class="product-price">
            $<span class="price-number"><?= number_format($producto['precio'], 2); ?></span>
          </div>
          <div class="product-description">
            <?= nl2br(htmlspecialchars($producto['descripcion'])); ?>
          </div>
          <div class="product-actions">
            <!-- Formulario simple para agregar al carrito -->
            <form method="POST" action="agregar_carrito_simple.php" style="display: inline; width: auto;">
              <input type="hidden" name="id" value="<?= $producto['id']; ?>">
              <input type="hidden" name="nombre" value="<?= htmlspecialchars($producto['nombre']); ?>">
              <input type="hidden" name="precio" value="<?= $producto['precio']; ?>">
              <button type="submit" class="btn add-to-cart-btn">
                Agregar al Carrito
              </button>
            </form>
            <a href="carrito.php" class="btn btn-secondary">Ver Carrito</a>
          </div>
        </div>
      </div>
    </section>

    <!-- Reseñas -->
    <section class="product-reviews-section">
      <div class="reviews-container">
        <h2>Reseñas de Clientes</h2>
        <div class="reviews-header">
          <div class="average-rating">
            <span class="average-number"><?= number_format($promedio, 1); ?></span>
            <div class="stars">
              <?php 
              $stars = floor($promedio);
              for ($i = 1; $i <= 5; $i++) {
                  echo $i <= $stars ? '⭐' : '☆';
              }
              ?>
            </div>
            <span class="review-count">(<?= count($reseñas); ?> reseñas)</span>
          </div>

          <?php if (isset($_SESSION['usuario_id'])): ?>
            <button class="btn write-review-btn" onclick="toggleReviewForm()">
              Escribir Reseña
            </button>
          <?php else: ?>
            <p><a href="login.php">Inicia sesión para escribir una reseña</a></p>
          <?php endif; ?>
        </div>

        <!-- Formulario de reseña -->
        <div id="review-form" class="review-form" style="display: none;">
          <form method="POST" action="guardar_reseña.php">
            <input type="hidden" name="producto_id" value="<?= $id; ?>">
            <div class="form-group">
              <label>Calificación:</label>
              <div class="rating-input">
                <input type="radio" id="star5" name="calificacion" value="5" required>
                <label for="star5">⭐</label>
                <input type="radio" id="star4" name="calificacion" value="4">
                <label for="star4">⭐</label>
                <input type="radio" id="star3" name="calificacion" value="3">
                <label for="star3">⭐</label>
                <input type="radio" id="star2" name="calificacion" value="2">
                <label for="star2">⭐</label>
                <input type="radio" id="star1" name="calificacion" value="1">
                <label for="star1">⭐</label>
              </div>
            </div>
            <div class="form-group">
              <label for="comentario">Tu reseña:</label>
              <textarea name="comentario" id="comentario" placeholder="Comparte tu experiencia con este producto..." required></textarea>
            </div>
            <button type="submit" class="btn">Enviar Reseña</button>
          </form>
        </div>

        <!-- Lista de reseñas -->
        <div class="reviews-list">
          <?php if (empty($reseñas)): ?>
            <p>No hay reseñas para este producto.</p>
          <?php else: ?>
            <?php foreach ($reseñas as $reseña): ?>
              <div class="review-item">
                <div class="review-header">
                  <strong><?= htmlspecialchars($reseña['nombre']); ?></strong>
                  <div class="review-stars">
                    <?php 
                    for ($i = 1; $i <= 5; $i++) {
                        echo $i <= $reseña['calificacion'] ? '⭐' : '☆';
                    }
                    ?>
                  </div>
                </div>
                <p class="review-comment"><?= htmlspecialchars($reseña['comentario']); ?></p>
                <small class="review-date"><?= $reseña['fecha']; ?></small>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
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

  <script>
    function toggleReviewForm() {
      const form = document.getElementById('review-form');
      form.style.display = form.style.display === 'none' ? 'block' : 'none';
    }
  </script>
</body>
</html>