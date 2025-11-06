<?php
session_start();

// Configuración simple de base de datos
define('DB_HOST', 'localhost');
define('DB_NAME', 'a0030995_pinche');
define('DB_USER', 'a0030995_pinche');
define('DB_PASS', 'vawuDU97zu');

/**
 * Conectar a la base de datos
 */
function getDB() {
    try {
        $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8", DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch(PDOException $e) {
        die("Error de conexión: " . $e->getMessage());
    }
}

/**
 * Obtener productos de la base de datos
 */
function obtenerProductos() {
    $pdo = getDB();
    $stmt = $pdo->prepare("SELECT id, nombre, descripcion, precio, imagen FROM productos ORDER BY id LIMIT 10");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Agregar producto al carrito
 */
function agregarAlCarrito($producto_id, $cantidad = 1) {
    $pdo = getDB();
    $stmt = $pdo->prepare("SELECT id, nombre, precio FROM productos WHERE id = ?");
    $stmt->execute([$producto_id]);
    $producto = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($producto) {
        // Inicializar carrito si no existe
        if (!isset($_SESSION['carrito'])) {
            $_SESSION['carrito'] = [];
        }
        
        // Verificar si el producto ya está en el carrito
        $encontrado = false;
        foreach ($_SESSION['carrito'] as &$item) {
            if ($item['id'] == $producto_id) {
                $item['cantidad'] += $cantidad;
                $encontrado = true;
                break;
            }
        }
        
        // Si no está, agregarlo
        if (!$encontrado) {
            $_SESSION['carrito'][] = [
                'id' => $producto['id'],
                'nombre' => $producto['nombre'],
                'precio' => $producto['precio'],
                'cantidad' => $cantidad
            ];
        }
        
        return true;
    }
    return false;
}

/**
 * Obtener contenido del carrito
 */
function obtenerCarrito() {
    return $_SESSION['carrito'] ?? [];
}

/**
 * Calcular total del carrito
 */
function calcularTotal() {
    $total = 0;
    foreach (obtenerCarrito() as $item) {
        $total += $item['precio'] * $item['cantidad'];
    }
    return $total;
}

/**
 * Eliminar producto del carrito
 */
function eliminarDelCarrito($producto_id) {
    if (isset($_SESSION['carrito'])) {
        foreach ($_SESSION['carrito'] as $key => $item) {
            if ($item['id'] == $producto_id) {
                unset($_SESSION['carrito'][$key]);
                $_SESSION['carrito'] = array_values($_SESSION['carrito']); // Reindexar
                return true;
            }
        }
    }
    return false;
}

/**
 * Actualizar cantidad del producto
 */
function actualizarCantidad($producto_id, $cantidad) {
    if (isset($_SESSION['carrito']) && $cantidad > 0) {
        foreach ($_SESSION['carrito'] as &$item) {
            if ($item['id'] == $producto_id) {
                $item['cantidad'] = $cantidad;
                return true;
            }
        }
    }
    return false;
}

/**
 * Procesar compras
 */
function procesarCompra($datos_cliente) {
    $pdo = getDB();
    $carrito = obtenerCarrito();
    
    if (empty($carrito)) {
        return ['success' => false, 'message' => 'El carrito está vacío'];
    }
    
    try {
        $pdo->beginTransaction();
        
        // Crear pedido
        $stmt = $pdo->prepare("INSERT INTO pedidos (fecha, total, cliente_nombre, cliente_email, cliente_telefono, estado) VALUES (NOW(), ?, ?, ?, ?, 'pendiente')");
        $total = calcularTotal();
        $stmt->execute([$total, $datos_cliente['nombre'], $datos_cliente['email'], $datos_cliente['telefono']]);
        
        $pedido_id = $pdo->lastInsertId();
        
        // Agregar productos del pedido
        $stmt = $pdo->prepare("INSERT INTO pedido_productos (pedido_id, producto_id, cantidad, precio_unitario) VALUES (?, ?, ?, ?)");
        foreach ($carrito as $item) {
            $stmt->execute([$pedido_id, $item['id'], $item['cantidad'], $item['precio']]);
        }
        
        $pdo->commit();
        
        // Limpiar carrito
        unset($_SESSION['carrito']);
        
        return ['success' => true, 'pedido_id' => $pedido_id];
        
    } catch (Exception $e) {
        $pdo->rollBack();
        return ['success' => false, 'message' => 'Error al procesar el pedido'];
    }
}
?>
