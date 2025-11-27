<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login_admin.php");
    exit;
}
include '../conexion.php';

// Manejar mensajes
$mensaje = $_GET['mensaje'] ?? '';
$error = $_GET['error'] ?? '';

// Obtener usuarios
$stmt = $pdo->query("SELECT id, nombre, email, fecha_registro FROM usuarios ORDER BY fecha_registro DESC");
$usuarios = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Gestionar Usuarios - Admin</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../styles.css?v=<?= time(); ?>">
    <style>
        /* Estilos específicos para usuarios */
        .users-admin-header {
            background: linear-gradient(135deg, #0d1b2a, #1f2937);
            color: white;
            padding: 2rem;
            border-radius: 16px;
            margin-bottom: 2rem;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }
        
        .users-admin-header h1 {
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
        
        /* Tabla de usuarios */
        .users-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 2rem;
        }
        
        .users-table th {
            background: #0d1b2a;
            color: white;
            padding: 1rem;
            text-align: left;
            font-weight: 600;
        }
        
        .users-table td {
            padding: 1rem;
            border-bottom: 1px solid #f0f0f0;
            vertical-align: middle;
        }
        
        .users-table tr:hover {
            background: #f8f9fa;
        }
        
        .user-name {
            font-weight: 600;
            color: #0d1b2a;
        }
        
        .user-email {
            color: #6c757d;
            font-size: 0.9rem;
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
        
        .btn-edit {
            background: #198754;
            color: white;
        }
        
        .btn-edit:hover {
            background: #157347;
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

<?php if (!empty($mensaje) && $mensaje === 'actualizado'): ?>
    <div class="message message-success" style="text-align: center; padding: 1rem; margin: 1rem; background: #d4edda; color: #155724; border-radius: 8px;">
        Usuario actualizado correctamente.
    </div>
<?php endif; ?>

<?php if (!empty($error)): ?>
    <div class="message message-error" style="text-align: center; padding: 1rem; margin: 1rem; background: #f8d7da; color: #721c24; border-radius: 8px;">
        <?= htmlspecialchars($error); ?>
    </div>
<?php endif; ?>

<?php
$mensaje = $_GET['mensaje'] ?? '';
$error = $_GET['error'] ?? '';
?>

    <main>
        <div class="admin-container">
            <div class="users-admin-header">
                <h1>Gestionar Usuarios</h1>
                <p>Administra los usuarios registrados en tu tienda</p>
            </div>
            
            <div class="admin-section">
                <h2>Usuarios Registrados (<?= count($usuarios); ?>)</h2>
                
                <?php if (empty($usuarios)): ?>
                    <p style="text-align: center; color: #6c757d; margin: 2rem 0;">No hay usuarios registrados.</p>
                <?php else: ?>
                    <div style="overflow-x: auto;">
                        <table class="users-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nombre</th>
                                    <th>Correo Electrónico</th>
                                    <th>Fecha de Registro</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($usuarios as $usuario): ?>
                                <tr>
                                    <td><strong>#<?= $usuario['id']; ?></strong></td>
                                    <td class="user-name"><?= htmlspecialchars($usuario['nombre']); ?></td>
                                    <td class="user-email"><?= htmlspecialchars($usuario['email']); ?></td>
                                    <td><?= date('d/m/Y', strtotime($usuario['fecha_registro'])); ?></td>
                                    <td class="action-buttons">
                                       <button class="btn-action btn-edit" onclick="editarUsuario(
    <?= $usuario['id']; ?>,
    <?= json_encode($usuario['nombre']); ?>,
    <?= json_encode($usuario['email']); ?>
)">Editar</button>
                                        <form method="POST" style="display: inline;" onsubmit="return confirm('¿Estás seguro de eliminar este usuario? Los pedidos asociados también se eliminarán?');">
                                            <input type="hidden" name="accion" value="eliminar">
                                            <input type="hidden" name="id" value="<?= $usuario['id']; ?>">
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


<!-- Modal de edición de usuario -->
<div id="editUserModal" class="modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000;">
    <div style="background: white; padding: 2rem; border-radius: 16px; width: 90%; max-width: 500px; margin: 5% auto; position: relative;">
        <span onclick="cerrarUserModal()" style="position: absolute; top: 10px; right: 15px; font-size: 1.5rem; cursor: pointer; color: #dc3545;">✕</span>
        <h3 style="color: #0d1b2a; margin-bottom: 1.5rem;">Editar Usuario</h3>
        <form method="POST" action="editar_usuario.php">
            <input type="hidden" id="edit-user-id" name="id">
            
            <div class="form-group" style="margin-bottom: 1.5rem;">
                <label for="edit-user-nombre" style="display: block; margin-bottom: 0.5rem; color: #0d1b2a; font-weight: 600;">Nombre *</label>
                <input type="text" id="edit-user-nombre" name="nombre" style="width: 100%; padding: 0.8rem; border: 1px solid #ddd; border-radius: 8px;" required>
            </div>
            
            <div class="form-group" style="margin-bottom: 1.5rem;">
                <label for="edit-user-email" style="display: block; margin-bottom: 0.5rem; color: #0d1b2a; font-weight: 600;">Correo Electrónico *</label>
                <input type="email" id="edit-user-email" name="email" style="width: 100%; padding: 0.8rem; border: 1px solid #ddd; border-radius: 8px;" required>
            </div>
            
            <div class="form-group" style="margin-bottom: 1.5rem;">
                <label for="edit-user-password" style="display: block; margin-bottom: 0.5rem; color: #0d1b2a; font-weight: 600;">Nueva Contraseña (opcional)</label>
                <input type="password" id="edit-user-password" name="password" style="width: 100%; padding: 0.8rem; border: 1px solid #ddd; border-radius: 8px;">
            </div>
            
            <button type="submit" class="btn-submit" style="background: #e94560; color: white; padding: 1rem 2rem; border: none; border-radius: 8px; font-size: 1.1rem; font-weight: 600; cursor: pointer; width: 100%;">Actualizar Usuario</button>
        </form>
    </div>
</div>

<script>
function editarUsuario(id, nombre, email) {
    document.getElementById('edit-user-id').value = id;
    document.getElementById('edit-user-nombre').value = nombre;
    document.getElementById('edit-user-email').value = email;
    document.getElementById('editUserModal').style.display = 'block';
}

function cerrarUserModal() {
    document.getElementById('editUserModal').style.display = 'none';
}

window.onclick = function(event) {
    const modal = document.getElementById('editUserModal');
    if (event.target === modal) {
        cerrarUserModal();
    }
}
</script>
</body>
</html>