<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login_admin.php");
    exit;
}
include '../conexion.php';

// Obtener pedidos con información del usuario
$stmt = $pdo->query("
    SELECT p.id, p.subtotal, p.impuesto, p.total, p.fecha_pedido, p.estado, u.nombre as usuario
    FROM pedidos p
    JOIN usuarios u ON p.usuario_id = u.id
    ORDER BY p.fecha_pedido DESC
");
$pedidos = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Gestionar Pedidos - Admin</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../styles.css?v=<?= time(); ?>">
    <style>
        /* Estilos específicos para pedidos */
        .orders-admin-header {
            background: linear-gradient(135deg, #0d1b2a, #1f2937);
            color: white;
            padding: 2rem;
            border-radius: 16px;
            margin-bottom: 2rem;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }
        
        .orders-admin-header h1 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            color: #ff6b6b;
        }
        
        .admin-section {
            background: white;
            padding: 2rem;
            border-radius: 16px;
            margin-bottom: 2rem;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
        }
        
        .admin-section h2 {
            color: #0d1b2a;
            margin-bottom: 1.5rem;
            font-size: 1.8rem;
            text-align: center;
        }
        
        /* Tabla de pedidos */
        .orders-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 2rem;
        }
        
        .orders-table th {
            background: #0d1b2a;
            color: white;
            padding: 1rem;
            text-align: left;
            font-weight: 600;
        }
        
        .orders-table td {
            padding: 1rem;
            border-bottom: 1px solid #f0f0f0;
            vertical-align: middle;
        }
        
        .orders-table tr:hover {
            background: #f8f9fa;
        }
        
        .user-name {
            font-weight: 600;
            color: #0d1b2a;
        }
        
        .order-price {
            color: #e94560;
            font-weight: 700;
            font-size: 1.1rem;
        }
        
        .order-status {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 500;
            text-align: center;
        }
        
        .status-pendiente {
            background: #fff3cd;
            color: #856404;
        }
        
        .status-completado {
            background: #d4edda;
            color: #155724;
        }
        
        .status-cancelado {
            background: #f8d7da;
            color: #721c24;
        }
        
        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }
        
        .btn-action {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 6px;
            font-size: 0.9rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        
        .btn-view {
            background: #0d6efd;
            color: white;
        }
        
        .btn-view:hover {
            background: #0b5ed7;
        }
        
        .btn-delete {
            background: #dc3545;
            color: white;
        }
        
        .btn-delete:hover {
            background: #bb2d3b;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="header-container">
            <div class="logo">
                <img src="../imagenes/zona_gamer_logo.jpg" alt="Zona Gamer PTY">
            </div>
            <nav class="nav-menu">
                <ul>
                    <li><a href="panel.php">Inicio</a></li>
                    <li><a href="productos.php">Productos</a></li>
                    <li><a href="pedidos.php">Pedidos</a></li>
                    <li><a href="usuarios.php">Usuarios</a></li>
                    <li><a href="../index.php" class="back-to-store">← Volver a Tienda</a></li>
                    <li><a href="logout.php">Salir</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <div class="admin-container">
            <div class="orders-admin-header">
                <h1>Gestionar Pedidos</h1>
                <p>Administra y sigue el estado de todos los pedidos de tus clientes</p>
            </div>
            
            <div class="admin-section">
                <h2>Pedidos Recientes (<?= count($pedidos); ?>)</h2>
                
                <?php if (empty($pedidos)): ?>
                    <p style="text-align: center; color: #6c757d; margin: 2rem 0;">No hay pedidos registrados.</p>
                <?php else: ?>
                    <div style="overflow-x: auto;">
                        <table class="orders-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Usuario</th>
                                    <th>Subtotal</th>
                                    <th>Impuesto</th>
                                    <th>Total</th>
                                    <th>Fecha</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($pedidos as $pedido): ?>
                                <tr>
                                    <td><strong>#<?= $pedido['id']; ?></strong></td>
                                    <td class="user-name"><?= htmlspecialchars($pedido['usuario']); ?></td>
                                    <td class="order-price">$<?= number_format($pedido['subtotal'], 2); ?></td>
                                    <td class="order-price">$<?= number_format($pedido['impuesto'], 2); ?></td>
                                    <td class="order-price">$<?= number_format($pedido['total'], 2); ?></td>
                                    <td><?= date('d/m/Y H:i', strtotime($pedido['fecha_pedido'])); ?></td>
                                    <td>
                                        <span class="order-status status-<?= $pedido['estado']; ?>">
                                            <?= ucfirst($pedido['estado']); ?>
                                        </span>
                                    </td>
                                    <td class="action-buttons">
                                        <select class="btn-action" onchange="cambiarEstadoPedido(<?= $pedido['id']; ?>, this.value)" style="background: <?= $pedido['estado'] === 'pendiente' ? '#fff3cd' : ($pedido['estado'] === 'completado' ? '#d4edda' : '#f8d7da'); ?>; color: <?= $pedido['estado'] === 'pendiente' ? '#856404' : ($pedido['estado'] === 'completado' ? '#155724' : '#721c24'); ?>;">
    <option value="pendiente" <?= $pedido['estado'] === 'pendiente' ? 'selected' : ''; ?>>Pendiente</option>
    <option value="completado" <?= $pedido['estado'] === 'completado' ? 'selected' : ''; ?>>Completado</option>
    <option value="cancelado" <?= $pedido['estado'] === 'cancelado' ? 'selected' : ''; ?>>Cancelado</option>
</select>
                                        <form method="POST" style="display: inline;" onsubmit="return confirm('¿Estás seguro de eliminar este pedido?');">
                                            <input type="hidden" name="accion" value="eliminar">
                                            <input type="hidden" name="id" value="<?= $pedido['id']; ?>">
                                            <button type="submit" class="btn-action btn-delete">Eliminar</button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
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
function cambiarEstadoPedido(pedidoId, nuevoEstado) {
    if (confirm('¿Estás seguro de cambiar el estado del pedido #' + pedidoId + ' a ' + nuevoEstado + '?')) {
        fetch('cambiar_estado_pedido.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ id: pedidoId, estado: nuevoEstado })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Error al actualizar el estado.');
            }
        })
        .catch(error => {
            alert('Error de conexión.');
        });
    }
}
</script>
</body>
</html>