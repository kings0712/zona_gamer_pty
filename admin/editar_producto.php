<?php
session_start();
if (!isset($_SESSION['admin'])) {
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit;
}
include '../conexion.php';

if ($_POST && isset($_POST['accion']) && $_POST['accion'] === 'editar') {
    try {
        $id = $_POST['id'];
        $nombre = trim($_POST['nombre']);
        $descripcion = trim($_POST['descripcion']);
        $precio = $_POST['precio'];
        $stock = $_POST['stock'];
        $categoria = $_POST['categoria'];
        
        // Validaciones
        if (empty($nombre) || empty($descripcion) || empty($precio) || empty($stock) || empty($categoria)) {
            throw new Exception("Todos los campos son obligatorios.");
        }
        
        if (!is_numeric($precio) || $precio <= 0) {
            throw new Exception("El precio debe ser un número válido mayor que 0.");
        }
        
        if (!is_numeric($stock) || $stock < 0) {
            throw new Exception("El stock debe ser un número no negativo.");
        }
        
        // Actualizar producto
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
                $stmt = $pdo->prepare("UPDATE productos SET nombre=?, descripcion=?, precio=?, imagen=?, categoria=?, stock=? WHERE id=?");
                $stmt->execute([$nombre, $descripcion, $precio, 'imagenes/' . $nombreImagen, $categoria, $stock, $id]);
            }
        } else {
            $stmt = $pdo->prepare("UPDATE productos SET nombre=?, descripcion=?, precio=?, categoria=?, stock=? WHERE id=?");
            $stmt->execute([$nombre, $descripcion, $precio, $categoria, $stock, $id]);
        }
        
        echo json_encode(['success' => true, 'message' => 'Producto actualizado correctamente.']);
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Acción no válida.']);
}
?>