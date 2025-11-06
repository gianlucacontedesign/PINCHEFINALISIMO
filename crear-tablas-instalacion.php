<?php
session_start();

// Configuración
define('DB_HOST', 'localhost');
define('DB_NAME', 'a0030995_pinche');
define('DB_USER', 'a0030995_pinche');
define('DB_PASS', 'vawuDU97zu');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $pdo = new PDO("mysql:host=" . DB_HOST . ";charset=utf8", DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Crear base de datos si no existe
        $pdo->exec("CREATE DATABASE IF NOT EXISTS " . DB_NAME);
        $pdo->exec("USE " . DB_NAME);
        
        // Tabla de productos
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS productos (
                id INT AUTO_INCREMENT PRIMARY KEY,
                nombre VARCHAR(255) NOT NULL,
                descripcion TEXT,
                precio DECIMAL(10,2) NOT NULL,
                imagen VARCHAR(255),
                stock INT DEFAULT 0,
                activo BOOLEAN DEFAULT TRUE,
                fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )
        ");
        
        // Tabla de pedidos
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS pedidos (
                id INT AUTO_INCREMENT PRIMARY KEY,
                fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                total DECIMAL(10,2) NOT NULL,
                cliente_nombre VARCHAR(255) NOT NULL,
                cliente_email VARCHAR(255) NOT NULL,
                cliente_telefono VARCHAR(50) NOT NULL,
                cliente_direccion TEXT,
                estado ENUM('pendiente', 'confirmado', 'enviado', 'entregado', 'cancelado') DEFAULT 'pendiente',
                metodo_pago VARCHAR(50) DEFAULT 'efectivo',
                observaciones TEXT,
                fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            )
        ");
        
        // Tabla de productos del pedido
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS pedido_productos (
                id INT AUTO_INCREMENT PRIMARY KEY,
                pedido_id INT NOT NULL,
                producto_id INT NOT NULL,
                cantidad INT NOT NULL DEFAULT 1,
                precio_unitario DECIMAL(10,2) NOT NULL,
                FOREIGN KEY (pedido_id) REFERENCES pedidos(id) ON DELETE CASCADE,
                FOREIGN KEY (producto_id) REFERENCES productos(id) ON DELETE RESTRICT
            )
        ");
        
        // Verificar si ya hay productos
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM productos");
        $count = $stmt->fetch()['count'];
        
        if ($count == 0) {
            // Insertar productos de ejemplo
            $productos_ejemplo = [
                ['nombre' => 'Minimix Ink', 'descripcion' => 'Tinta profesional para impresión', 'precio' => 2000.00, 'imagen' => '', 'stock' => 50],
                ['nombre' => 'Pedal Económico', 'descripcion' => 'Pedal de efectos básico', 'precio' => 10500.00, 'imagen' => '', 'stock' => 25],
                ['nombre' => 'Cable USB', 'descripcion' => 'Cable USB de alta calidad', 'precio' => 1500.00, 'imagen' => '', 'stock' => 100],
                ['nombre' => 'Adaptador Jack', 'descripcion' => 'Adaptador de jack profesional', 'precio' => 800.00, 'imagen' => '', 'stock' => 75],
                ['nombre' => 'Fuente de Poder', 'descripcion' => 'Fuente regulada 12V', 'precio' => 3500.00, 'imagen' => '', 'stock' => 30],
                ['nombre' => 'Guitarra Eléctrica', 'descripcion' => 'Guitarra de 6 cuerdas', 'precio' => 45000.00, 'imagen' => '', 'stock' => 5],
                ['nombre' => 'Micrófono USB', 'descripcion' => 'Micrófono profesional USB', 'precio' => 8500.00, 'imagen' => '', 'stock' => 15],
                ['nombre' => 'Amplificador', 'descripcion' => 'Amplificador de 50W', 'precio' => 35000.00, 'imagen' => '', 'stock' => 8],
                ['nombre' => 'Auriculares', 'descripcion' => 'Auriculares cerrados profesionales', 'precio' => 18000.00, 'imagen' => '', 'stock' => 20],
                ['nombre' => 'Interface de Audio', 'descripcion' => 'Interface USB 2 entradas', 'precio' => 22000.00, 'imagen' => '', 'stock' => 12]
            ];
            
            $stmt = $pdo->prepare("INSERT INTO productos (nombre, descripcion, precio, imagen, stock) VALUES (?, ?, ?, ?, ?)");
            foreach ($productos_ejemplo as $producto) {
                $stmt->execute(array_values($producto));
            }
            
            $mensaje = "¡Base de datos creada exitosamente! Se agregaron " . count($productos_ejemplo) . " productos de ejemplo.";
        } else {
            $mensaje = "¡Base de datos verificada! Ya existen $count productos.";
        }
        
    } catch (PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instalador de Base de Datos - Pinche Supplies</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .install-card {
            max-width: 600px;
            margin: 50px auto;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card install-card">
            <div class="card-header bg-primary text-white">
                <h3 class="mb-0">🔧 Instalador de Base de Datos</h3>
            </div>
            <div class="card-body">
                
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger">
                        <h5>❌ Error</h5>
                        <p><?= htmlspecialchars($error) ?></p>
                    </div>
                <?php elseif (isset($mensaje)): ?>
                    <div class="alert alert-success">
                        <h5>✅ Éxito</h5>
                        <p><?= htmlspecialchars($mensaje) ?></p>
                    </div>
                    
                    <div class="text-center mt-4">
                        <a href="carrito-instalacion-rapida.php" class="btn btn-success btn-lg">
                            🛒 Ir al Carrito de Compras
                        </a>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info">
                        <h5>🚀 Instalación del Sistema</h5>
                        <p>Este instalador creará las tablas necesarias para el carrito de compras:</p>
                        <ul>
                            <li><strong>productos</strong> - Catálogo de productos</li>
                            <li><strong>pedidos</strong> - Órdenes de compra</li>
                            <li><strong>pedido_productos</strong> - Productos por pedido</li>
                        </ul>
                        <p>También agregará productos de ejemplo incluyendo tus productos actuales.</p>
                    </div>
                    
                    <form method="POST">
                        <div class="text-center">
                            <button type="submit" class="btn btn-primary btn-lg">
                                🚀 Crear Base de Datos
                            </button>
                        </div>
                    </form>
                    
                    <hr>
                    <div class="text-center">
                        <small class="text-muted">
                            Configuración actual:<br>
                            Base de datos: <strong><?= DB_NAME ?></strong><br>
                            Usuario: <strong><?= DB_USER ?></strong><br>
                            Host: <strong><?= DB_HOST ?></strong>
                        </small>
                    </div>
                <?php endif; ?>
                
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
