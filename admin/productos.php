<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login_admin.php");
    exit;
}
include '../conexion.php';

// Variables para mensajes
$mensaje = '';
$error = '';

// Manejar acciones
if ($_POST) {
    if (isset($_POST['accion'])) {
        if ($_POST['accion'] === 'agregar') {
            try {
                $nombre = trim($_POST['nombre']);
                $descripcion = trim($_POST['descripcion']);
                $precio = $_POST['precio'];
                $categoria = $_POST['categoria'];
                $stock = $_POST['stock'];
                
                // Validaciones
                if (empty($nombre) || empty($descripcion) || empty($precio) || empty($categoria) || empty($stock)) {
                    throw new Exception("Todos los campos son obligatorios.");
                }
                
                if (!is_numeric($precio) || $precio <= 0) {
                    throw new Exception("El precio debe ser un número válido mayor que 0.");
                }
                
                if (!is_numeric($stock) || $stock < 0) {
                    throw new Exception("El stock debe ser un número no negativo.");
                }
                
                // Manejo de imagen
                $imagen = '';
                if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === 0) {
                    $nombreImagen = $_FILES['imagen']['name'];
                    $tempImagen = $_FILES['imagen']['tmp_name'];
                    $destino = '../imagenes/' . $nombreImagen;
                    
                    // Validar tipo de imagen
                    $tiposPermitidos = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                    $tipo = $_FILES['imagen']['type'];
                    
                    if (!in_array($tipo, $tiposPermitidos)) {
                        throw new Exception("Solo se permiten imágenes JPEG, PNG, GIF o WebP.");
                    }
                    
                    if (move_uploaded_file($tempImagen, $destino)) {
                        $imagen = 'imagenes/' . $nombreImagen;
                    } else {
                        throw new Exception("Error al subir la imagen.");
                    }
                }
                
                // Insertar producto
                $stmt = $pdo->prepare("INSERT INTO productos (nombre, descripcion, precio, imagen, categoria, stock) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([$nombre, $descripcion, $precio, $imagen, $categoria, $stock]);
                $mensaje = "Producto agregado correctamente.";
                
            } catch (Exception $e) {
                $error = $e->getMessage();
            }
        }
    }
}

// Obtener productos
$stmt = $pdo->query("SELECT * FROM productos ORDER BY categoria, nombre");
$productos = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Gestionar Productos - Admin</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../styles.css?v=<?= time(); ?>">
    <style>
        /* Estilos específicos para productos */
        .products-admin-header {
            background: linear-gradient(135deg, #0d1b2a, #1f2937);
            color: white;
            padding: 2rem;
            border-radius: 16px;
            margin-bottom: 2rem;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }
        
        .products-admin-header h1 {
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
        
        /* Formulario de producto */
        .product-form {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }
        
        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #0d1b2a;
            font-weight: 600;
            font-size: 1rem;
        }
        
        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }
        
        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: #e94560;
            box-shadow: 0 0 0 2px rgba(233, 69, 96, 0.2);
        }
        
        .form-group textarea {
            min-height: 120px;
            resize: vertical;
        }
        
        .btn-submit {
            background: #e94560;
            color: white;
            padding: 1rem 2rem;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s ease;
            width: 100%;
            max-width: 200px;
            margin: 0 auto;
            display: block;
        }
        
        .btn-submit:hover {
            background: #d83a54;
        }
        
        /* Tabla de productos */
        .products-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 2rem;
        }
        
        .products-table th {
            background: #0d1b2a;
            color: white;
            padding: 1rem;
            text-align: left;
            font-weight: 600;
        }
        
        .products-table td {
            padding: 1rem;
            border-bottom: 1px solid #f0f0f0;
            vertical-align: middle;
        }
        
        .products-table tr:hover {
            background: #f8f9fa;
        }
        
        .product-image-cell {
            width: 100px;
        }
        
        .product-image-cell img {
            width: 80px;
            height: 80px;
            object-fit: contain;
            border-radius: 8px;
            background: #f8f9fa;
            padding: 0.5rem;
        }
        
        .product-name {
            font-weight: 600;
            color: #0d1b2a;
            max-width: 200px;
            overflow: hidden;
            text-overflow: ellipsis;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
        }
        
        .product-price {
            color: #e94560;
            font-weight: 700;
            font-size: 1.1rem;
        }
        
        .product-category {
            display: inline-block;
            background: #e9f5ff;
            color: #0d6efd;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 500;
        }
        
        .stock-low {
            background: #fff3cd;
            color: #856404;
        }
        
        .stock-normal {
            background: #d4edda;
            color: #155724;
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
        
        /* Mensajes */
        .message {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            text-align: center;
            font-weight: 500;
        }
        
        .message-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .message-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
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
            <div class="products-admin-header">
                <h1>Gestionar Productos</h1>
                <p>Administra tu catálogo de videojuegos, consolas y accesorios</p>
            </div>
            
            <!-- Mensajes -->
            <?php if ($mensaje): ?>
                <div class="message message-success"><?= htmlspecialchars($mensaje); ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="message message-error"><?= htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <!-- Formulario para agregar producto -->
            <div class="admin-section">
                <h2>Agregar Nuevo Producto</h2>
                <form method="POST" enctype="multipart/form-data" class="product-form">
                    <input type="hidden" name="accion" value="agregar">
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="nombre">Nombre del Producto *</label>
                            <input type="text" id="nombre" name="nombre" placeholder="Ej: God of War: Ragnarök" required>
                        </div>
                        <div class="form-group">
                            <label for="categoria">Categoría *</label>
                            <select id="categoria" name="categoria" required>
                                <option value="">Seleccionar categoría</option>
                                <option value="Videojuegos">Videojuegos</option>
                                <option value="Consolas">Consolas</option>
                                <option value="Accesorios">Accesorios</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="descripcion">Descripción *</label>
                        <textarea id="descripcion" name="descripcion" placeholder="Describe las características del producto..." required></textarea>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="precio">Precio ($)*</label>
                            <input type="number" id="precio" name="precio" step="0.01" min="0.01" placeholder="59.99" required>
                        </div>
                        <div class="form-group">
                            <label for="stock">Stock *</label>
                            <input type="number" id="stock" name="stock" min="0" placeholder="10" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="imagen">Imagen del Producto *</label>
                        <input type="file" id="imagen" name="imagen" accept="image/*" required>
                        <small style="color: #6c757d; display: block; margin-top: 0.5rem;">Formatos aceptados: JPEG, PNG, GIF, WebP</small>
                    </div>
                    
                    <button type="submit" class="btn-submit">Agregar Producto</button>
                </form>
            </div>
            
            <!-- Lista de productos -->
            <div class="admin-section">
                <h2>Productos Existentes (<?= count($productos); ?>)</h2>
                
                <?php if (empty($productos)): ?>
                    <p style="text-align: center; color: #6c757d; margin: 2rem 0;">No hay productos registrados.</p>
                <?php else: ?>
                    <div style="overflow-x: auto;">
                        <table class="products-table">
                            <thead>
                                <tr>
                                    <th>Imagen</th>
                                    <th>Producto</th>
                                    <th>Categoría</th>
                                    <th>Precio</th>
                                    <th>Stock</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($productos as $producto): ?>
                                <tr>
                                    <td class="product-image-cell">
                                        <?php if ($producto['imagen']): ?>
                                            <img src="../<?= htmlspecialchars($producto['imagen']); ?>" alt="<?= htmlspecialchars($producto['nombre']); ?>">
                                        <?php else: ?>
                                            <div style="width: 80px; height: 80px; background: #e9ecef; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #6c757d;">
                                                Sin imagen
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="product-name"><?= htmlspecialchars($producto['nombre']); ?></div>
                                    </td>
                                    <td>
                                        <span class="product-category"><?= htmlspecialchars($producto['categoria']); ?></span>
                                    </td>
                                    <td class="product-price">$<?= number_format($producto['precio'], 2); ?></td>
                                    <td>
                                        <span class="<?= $producto['stock'] <= 5 ? 'stock-low' : 'stock-normal'; ?>">
                                            <?= $producto['stock']; ?> unidades
                                        </span>
                                    </td>
                                    <td class="action-buttons">
                                        <button class="btn-action btn-edit" onclick="editarProducto(
                                            <?= $producto['id']; ?>,
                                            <?= json_encode($producto['nombre']); ?>,
                                            <?= json_encode($producto['descripcion']); ?>,
                                            <?= $producto['precio']; ?>,
                                            <?= $producto['stock']; ?>,
                                            <?= json_encode($producto['categoria']); ?>
                                        )">Editar</button>
                                        <form method="POST" style="display: inline;" onsubmit="return confirm('¿Estás seguro de eliminar este producto?');">
                                            <input type="hidden" name="accion" value="eliminar">
                                            <input type="hidden" name="id" value="<?= $producto['id']; ?>">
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

    <!-- Modal de edición de producto -->
    <div id="editModal" class="modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000;">
        <div style="background: white; padding: 2rem; border-radius: 16px; width: 90%; max-width: 600px; margin: 5% auto; position: relative;">
            <span onclick="cerrarModal()" style="position: absolute; top: 10px; right: 15px; font-size: 1.5rem; cursor: pointer; color: #dc3545;">✕</span>
            <h3 style="color: #0d1b2a; margin-bottom: 1.5rem;">Editar Producto</h3>
            <form method="POST" enctype="multipart/form-data" id="editForm">
                <input type="hidden" name="accion" value="editar">
                <input type="hidden" id="edit-id" name="id">
                
                <div class="form-group">
                    <label for="edit-nombre">Nombre del Producto *</label>
                    <input type="text" id="edit-nombre" name="nombre" required>
                </div>
                
                <div class="form-group">
                    <label for="edit-descripcion">Descripción *</label>
                    <textarea id="edit-descripcion" name="descripcion" required></textarea>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="edit-precio">Precio ($)*</label>
                        <input type="number" id="edit-precio" name="precio" step="0.01" min="0.01" required>
                    </div>
                    <div class="form-group">
                        <label for="edit-stock">Stock *</label>
                        <input type="number" id="edit-stock" name="stock" min="0" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="edit-categoria">Categoría *</label>
                    <select id="edit-categoria" name="categoria" required>
                        <option value="Videojuegos">Videojuegos</option>
                        <option value="Consolas">Consolas</option>
                        <option value="Accesorios">Accesorios</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="edit-imagen">Nueva Imagen (opcional)</label>
                    <input type="file" id="edit-imagen" name="imagen" accept="image/*">
                </div>
                
                <button type="submit" class="btn-submit" style="width: 100%; max-width: none;">Actualizar Producto</button>
            </form>
        </div>
    </div>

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
    function editarProducto(id, nombre, descripcion, precio, stock, categoria) {
        document.getElementById('edit-id').value = id;
        document.getElementById('edit-nombre').value = nombre;
        document.getElementById('edit-descripcion').value = descripcion;
        document.getElementById('edit-precio').value = precio;
        document.getElementById('edit-stock').value = stock;
        document.getElementById('edit-categoria').value = categoria;
        document.getElementById('editModal').style.display = 'block';
    }

    function cerrarModal() {
        document.getElementById('editModal').style.display = 'none';
    }

    // Cerrar modal al hacer clic fuera
    window.onclick = function(event) {
        const modal = document.getElementById('editModal');
        if (event.target === modal) {
            cerrarModal();
        }
    }

    // Manejar envío del formulario de edición
    document.getElementById('editForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        fetch('editar_producto.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Producto actualizado correctamente.');
                location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            alert('Error al actualizar el producto.');
        });
    });
    </script>
</body>
</html>