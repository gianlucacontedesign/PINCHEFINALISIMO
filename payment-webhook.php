<?php
/**
 * Webhook para recibir notificaciones de MercadoPago
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/mercadopago-config.php';

// Log de la notificación
$logFile = __DIR__ . '/logs/mercadopago-webhook.log';
$logData = [
    'timestamp' => date('Y-m-d H:i:s'),
    'method' => $_SERVER['REQUEST_METHOD'],
    'get' => $_GET,
    'post' => file_get_contents('php://input'),
    'headers' => getallheaders()
];
file_put_contents($logFile, json_encode($logData) . PHP_EOL, FILE_APPEND);

// Verificar que sea una notificación de MercadoPago
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(400);
    exit;
}

// Obtener datos de la notificación
$data = json_decode(file_get_contents('php://input'), true);

// Verificar tipo de notificación
if (!isset($data['type']) || $data['type'] !== 'payment') {
    http_response_code(200);
    exit;
}

// Obtener ID del pago
$paymentId = $data['data']['id'] ?? null;

if (!$paymentId) {
    http_response_code(400);
    exit;
}

try {
    // Obtener información del pago desde MercadoPago
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "https://api.mercadopago.com/v1/payments/{$paymentId}");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Authorization: Bearer ' . MP_ACCESS_TOKEN
    ]);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode !== 200) {
        throw new Exception('Error al obtener información del pago');
    }
    
    $payment = json_decode($response, true);
    
    // Buscar orden por external_reference (order_number)
    $orderNumber = $payment['external_reference'] ?? null;
    
    if (!$orderNumber) {
        throw new Exception('No se encontró external_reference');
    }
    
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("SELECT * FROM orders WHERE order_number = ?");
    $stmt->execute([$orderNumber]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$order) {
        throw new Exception('Orden no encontrada: ' . $orderNumber);
    }
    
    // Actualizar estado de la orden según el estado del pago
    $paymentStatus = $payment['status'];
    $orderStatus = 'pending';
    $paymentStatusDb = 'pending';
    
    switch ($paymentStatus) {
        case 'approved':
            $orderStatus = 'processing';
            $paymentStatusDb = 'paid';
            break;
        case 'rejected':
        case 'cancelled':
            $orderStatus = 'cancelled';
            $paymentStatusDb = 'failed';
            break;
        case 'in_process':
        case 'in_mediation':
            $orderStatus = 'pending';
            $paymentStatusDb = 'processing';
            break;
    }
    
    // Actualizar orden
    $updateStmt = $db->prepare("
        UPDATE orders 
        SET status = ?, 
            payment_status = ?,
            payment_transaction_id = ?,
            updated_at = NOW()
        WHERE id = ?
    ");
    
    $updateStmt->execute([
        $orderStatus,
        $paymentStatusDb,
        $paymentId,
        $order['id']
    ]);
    
    // Log exitoso
    file_put_contents($logFile, json_encode([
        'timestamp' => date('Y-m-d H:i:s'),
        'status' => 'success',
        'order_number' => $orderNumber,
        'payment_status' => $paymentStatus
    ]) . PHP_EOL, FILE_APPEND);
    
    http_response_code(200);
    
} catch (Exception $e) {
    error_log("Error en webhook MP: " . $e->getMessage());
    file_put_contents($logFile, json_encode([
        'timestamp' => date('Y-m-d H:i:s'),
        'status' => 'error',
        'message' => $e->getMessage()
    ]) . PHP_EOL, FILE_APPEND);
    
    http_response_code(500);
}
