<?php
session_start();
include 'conexion.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$carrito = $_SESSION['carrito'] ?? [];

if (empty($carrito)) {
    header("Location: carrito.php");
    exit;
}

// Calcular totales
$subTotal = array_sum(array_column($carrito, 'precio'));
$impuesto = $subTotal * 0.07;
$total = $subTotal + $impuesto;
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Métodos de Pago - Zona Gamer PTY</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="styles.css?v=<?= time(); ?>">
  <style>
    .payment-container {
      max-width: 1200px;
      margin: 2rem auto;
      padding: 0 1.5rem;
    }
    
    .payment-section {
      background: white;
      padding: 2rem;
      border-radius: 16px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
      margin-bottom: 2rem;
    }
    
    .payment-section h2 {
      color: #0d1b2a;
      margin-bottom: 1.5rem;
      font-size: 1.8rem;
    }
    
    .payment-methods {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 2rem;
      margin-bottom: 2rem;
    }
    
    .payment-method {
      border: 2px solid #f0f0f0;
      border-radius: 12px;
      padding: 1.5rem;
      cursor: pointer;
      transition: all 0.3s ease;
    }
    
    .payment-method:hover,
    .payment-method.selected {
      border-color: #e94560;
      box-shadow: 0 8px 20px rgba(233, 69, 96, 0.2);
    }
    
    .payment-method h3 {
      color: #0d1b2a;
      margin-bottom: 1rem;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }
    
    .payment-method img {
      height: 24px;
      vertical-align: middle;
    }
    
    .payment-form {
      display: none;
    }
    
    .payment-form.active {
      display: block;
    }
    
    .form-group {
      margin-bottom: 1.5rem;
    }
    
    .form-group label {
      display: block;
      margin-bottom: 0.5rem;
      color: #0d1b2a;
      font-weight: 500;
    }
    
    .form-group input,
    .form-group select {
      width: 100%;
      padding: 0.8rem;
      border: 1px solid #ddd;
      border-radius: 8px;
      font-size: 1rem;
    }
    
    .card-icons {
      display: flex;
      gap: 0.5rem;
      margin-top: 0.5rem;
    }
    
    .card-icons img {
      height: 30px;
      filter: grayscale(100%) opacity(0.5);
    }
    
    .card-icons img.active {
      filter: grayscale(0%) opacity(1);
    }
    
    .summary-box {
      background: #f8f9fa;
      padding: 2rem;
      border-radius: 12px;
      margin-top: 2rem;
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
          <li><a href="logout.php">Cerrar sesión</a></li>
          <li><a href="contacto.php">Contacto</a></li>
        </ul>
      </nav>
      <div class="header-icons">
        <a href="carrito.php" class="cart-icon">🛒</a>
      </div>
    </div>
  </header>

  <main>
    <div class="payment-container">
      <h1>Métodos de Pago</h1>
      
      <!-- Resumen del pedido -->
      <div class="payment-section">
        <h2>Resumen del Pedido</h2>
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
            <span><strong>Total:</strong></span>
            <span><strong>$<?= number_format($total, 2); ?></strong></span>
          </div>
        </div>
      </div>

      <!-- Selección de método de pago -->
      <div class="payment-section">
        <h2>Selecciona tu método de pago</h2>
        
        <div class="payment-methods">
          <div class="payment-method" data-method="paypal">
            <h3>
              <img src="https://www.paypalobjects.com/webstatic/mktg/Logo/pp-logo-100px.png" alt="PayPal">
              PayPal
            </h3>
            <p>Paga de forma segura con tu cuenta PayPal</p>
          </div>
          
          <div class="payment-method" data-method="card">
            <h3>
              <img src="imagenes/logos/visalogo.png" alt="Visa" style="height: 16px; margin-right: 5px;">
              <img src="imagenes/logos/mastercardlogo.png" alt="Mastercard" style="height: 16px; margin-right: 5px;">
              Tarjeta de Crédito/Débito
            </h3>
            <p>Visa, Mastercard, American Express</p>
          </div>
        </div>
        
        <!-- Formulario PayPal -->
        <div id="paypal-form" class="payment-form active">
          <form action="procesar_pago.php" method="POST">
            <input type="hidden" name="metodo_pago" value="paypal">
            <input type="hidden" name="total" value="<?= $total; ?>">
            <button type="submit" class="btn" style="background: #003087; width: 100%; padding: 1rem;">
              <img src="https://www.paypalobjects.com/webstatic/mktg/Logo/pp-logo-100px.png" alt="PayPal" style="height: 24px; margin-right: 10px;">
              Pagar con PayPal
            </button>
          </form>
        </div>
        
        <!-- Formulario Tarjeta -->
        <div id="card-form" class="payment-form">
          <form action="procesar_pago.php" method="POST" id="card-payment-form">
            <input type="hidden" name="metodo_pago" value="tarjeta">
            <input type="hidden" name="total" value="<?= $total; ?>">
            
            <div class="form-group">
              <label for="card-number">Número de Tarjeta</label>
              <input type="text" id="card-number" name="numero_tarjeta" placeholder="1234 5678 9012 3456" required>
            </div>
            
            <div class="form-group">
              <label for="card-name">Nombre en la Tarjeta</label>
              <input type="text" id="card-name" name="nombre_tarjeta" placeholder="JUAN PEREZ" required>
            </div>
            
            <div class="form-group" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
              <div>
                <label for="card-expiry">Fecha de Expiración</label>
                <input type="text" id="card-expiry" name="fecha_expiracion" placeholder="MM/AA" required>
              </div>
              <div>
                <label for="card-cvv">CVV</label>
                <input type="text" id="card-cvv" name="cvv" placeholder="123" required>
              </div>
            </div>
            
            <!-- Logos de tarjetas (locales) -->
            <div class="card-icons">
              <img src="imagenes/logos/visalogo.png" alt="Visa" style="height: 30px; margin-right: 5px;">
              <img src="imagenes/logos/mastercardlogo.png" alt="Mastercard" style="height: 30px; margin-right: 5px;">
              <img src="imagenes/logos/amexlogo.png" alt="American Express" style="height: 30px;">
            </div>
            
            <button type="submit" class="btn" style="width: 100%; padding: 1rem;">Pagar Ahora</button>
          </form>
        </div>
      </div>
    </div>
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
    // Selección de método de pago
    document.querySelectorAll('.payment-method').forEach(method => {
      method.addEventListener('click', function() {
        // Remover selección de todos
        document.querySelectorAll('.payment-method').forEach(m => {
          m.classList.remove('selected');
        });
        document.querySelectorAll('.payment-form').forEach(f => {
          f.classList.remove('active');
        });
        
        // Agregar selección al actual
        this.classList.add('selected');
        const methodType = this.getAttribute('data-method');
        document.getElementById(methodType + '-form').classList.add('active');
      });
    });
    
    // Validación básica de tarjeta
    document.getElementById('card-payment-form')?.addEventListener('submit', function(e) {
      const cardNumber = document.getElementById('card-number').value.replace(/\s/g, '');
      if (cardNumber.length < 16) {
        e.preventDefault();
        alert('Por favor ingrese un número de tarjeta válido');
      }
    });
  </script>
</body>
</html>