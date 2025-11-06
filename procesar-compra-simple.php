<?php
session_start();
require_once 'carrito-instalacion-rapida.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $datos_cliente = [
        'nombre' => trim($_POST['nombre'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'telefono' => trim($_POST['telefono'] ?? ''),
        'direccion' => trim($_POST['direccion'] ?? ''),
        'metodo_pago' => $_POST['metodo_pago'] ?? 'efectivo'
    ];
    
    // Validaciones básicas
    $errores = [];
    if (empty($datos_cliente['nombre'])) $errores[] = "El nombre es requerido";
    if (empty($datos_cliente['email'])) $errores[] = "El email es requerido";
    if (empty($datos_cliente['telefono'])) $errores[] = "El teléfono es requerido";
    if (empty($datos_cliente['direccion'])) $errores[] = "La dirección es requerida";
    
    if (empty($errores)) {
        $resultado = procesarCompra($datos_cliente);
        
        if ($resultado['success']) {
            echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                <h4>¡Pedido Confirmado!</h4>
                <p>Tu pedido #' . $resultado['pedido_id'] . ' ha sido procesado exitosamente.</p>
                <p>Recibirás un email de confirmación pronto.</p>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>';
        } else {
            echo '<div class="alert alert-danger">' . $resultado['message'] . '</div>';
        }
    } else {
        echo '<div class="alert alert-danger">' . implode(', ', $errores) . '</div>';
    }
} else {
    header('Location: carrito-instalacion-rapida.php');
    exit;
}
?>
