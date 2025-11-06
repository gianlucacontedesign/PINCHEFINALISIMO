<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/mercadopago-config.php';

// Verificar que sea POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . SITE_URL . '/cart.php');
    exit;
}

// Verificar CSRF token
if (!isset($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
    setFlashMessage('Token de seguridad inválido. Por favor intenta nuevamente.', 'error');
    header('Location: ' . SITE_URL . '/checkout.php');
    exit;
}

// Obtener datos del formulario
$customerName = trim($_POST['nombre'] ?? '');
$customerEmail = trim($_POST['email'] ?? '');
$customerPhone = trim($_POST['telefono'] ?? '');
$ciudad = trim($_POST['ciudad'] ?? '');
$shippingAddress = trim($_POST['direccion'] ?? '');
$paymentMethod = $_POST['metodo_pago'] ?? 'efectivo';
$notes = trim($_POST['notas'] ?? '');

// Validaciones
$errors = [];

if (empty($customerName)) {
    $errors[] = 'El nombre es requerido';
}

if (empty($customerEmail) || !isValidEmail($customerEmail)) {
    $errors[] = 'Email inválido';
}

if (empty($customerPhone)) {
    $errors[] = 'El teléfono es requerido';
}

if (empty($ciudad)) {
    $errors[] = 'La ciudad es requerida';
}

if (empty($shippingAddress)) {
    $errors[] = 'La dirección de envío es requerida';
}

// Verificar carrito
$cart = new Cart();
$cartItems = $cart->getItems();

if (empty($cartItems)) {
    $errors[] = 'El carrito está vacío';
}

// Si hay errores, redirigir
if (!empty($errors)) {
    setFlashMessage(implode(', ', $errors), 'error');
    header('Location: ' . SITE_URL . '/checkout.php');
    exit;
}

// Procesar la orden
try {
    $db = Database::getInstance()->getConnection();
    $db->beginTransaction();
    
    // Calcular totales
    $totals = $cart->getTotal();
    
    // Generar número de orden
    $orderNumber = generateOrderNumber();
    
    $customerId = null;
    if (isset($_SESSION['customer_id'])) {
        $customerId = $_SESSION['customer_id'];
    }
    
    // Crear la orden
    $stmt = $db->prepare("
        INSERT INTO orders (
            order_number,
            customer_id,
            customer_name, 
            customer_email, 
            customer_phone, 
            shipping_address,
            billing_address,
            subtotal, 
            shipping_cost, 
            tax, 
            total, 
            status,
            payment_method,
            payment_status,
            notes,
            created_at
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', ?, 'pending', ?, NOW())
    ");
    
    $fullAddress = $shippingAddress . ', ' . $ciudad;
    
    $stmt->execute([
        $orderNumber,
        $customerId,
        $customerName,
        $customerEmail,
        $customerPhone,
        $fullAddress,
        $fullAddress,
        $totals['subtotal'],
        $totals['shipping'],
        $totals['tax'],
        $totals['total'],
        $paymentMethod,
        $notes
    ]);
    
    $orderId = $db->lastInsertId();
    
    // Insertar items de la orden
    $stmt = $db->prepare("
        INSERT INTO order_items (
            order_id, 
            product_id, 
            product_name, 
            variant_info,
            quantity, 
            price, 
            subtotal
        ) VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    
    foreach ($cartItems as $item) {
        $variantInfo = null;
        if (isset($item['variant']) && $item['variant']) {
            $variantInfo = $item['variant']['name'] . ': ' . $item['variant']['value'];
        }
        
        $stmt->execute([
            $orderId,
            $item['product_id'],
            $item['name'],
            $variantInfo,
            $item['quantity'],
            $item['price'],
            $item['subtotal']
        ]);
        
        // Actualizar stock del producto
        $updateStmt = $db->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
        $updateStmt->execute([$item['quantity'], $item['product_id']]);
    }
    
    $db->commit();
    
    if ($paymentMethod === 'mercadopago') {
        try {
            $orderData = [
                'order_number' => $orderNumber,
                'customer_name' => $customerName,
                'customer_email' => $customerEmail,
                'customer_phone' => $customerPhone,
                'items' => $cartItems,
                'total' => $totals['total']
            ];
            
            $mpPreference = createMercadoPagoPreference($orderData);
            
            // Guardar preference_id en la orden
            $updateStmt = $db->prepare("UPDATE orders SET payment_transaction_id = ? WHERE id = ?");
            $updateStmt->execute([$mpPreference['preference_id'], $orderId]);
            
            // Limpiar carrito
            $cart->clear();
            
            // Guardar información en sesión
            $_SESSION['last_order'] = [
                'order_id' => $orderId,
                'order_number' => $orderNumber,
                'customer_name' => $customerName,
                'customer_email' => $customerEmail,
                'total' => $totals['total'],
                'created_at' => date('Y-m-d H:i:s')
            ];
            
            // Redirigir a MercadoPago
            header('Location: ' . $mpPreference['init_point']);
            exit;
            
        } catch (Exception $e) {
            error_log("Error con MercadoPago: " . $e->getMessage());
            setFlashMessage('Error al procesar el pago con MercadoPago. Intenta con otro método.', 'error');
            header('Location: ' . SITE_URL . '/checkout.php');
            exit;
        }
    }
    
    // Limpiar carrito para otros métodos de pago
    $cart->clear();
    
    // Guardar información de la orden en sesión
    $_SESSION['last_order'] = [
        'order_id' => $orderId,
        'order_number' => $orderNumber,
        'customer_name' => $customerName,
        'customer_email' => $customerEmail,
        'total' => $totals['total'],
        'created_at' => date('Y-m-d H:i:s')
    ];
    
    // Redirigir a página de confirmación
    header('Location: ' . SITE_URL . '/order-confirmation.php?order=' . $orderNumber);
    exit;
    
} catch (Exception $e) {
    if ($db->inTransaction()) {
        $db->rollBack();
    }
    
    error_log("Error procesando orden: " . $e->getMessage());
    setFlashMessage('Error al procesar el pedido. Por favor intenta nuevamente.', 'error');
    header('Location: ' . SITE_URL . '/checkout.php');
    exit;
}
