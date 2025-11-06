<?php
/**
 * Configuración de MercadoPago
 */

// Credenciales de MercadoPago (deben estar en variables de entorno o base de datos)
define('MP_PUBLIC_KEY', getSetting('mercadopago_public_key', ''));
define('MP_ACCESS_TOKEN', getSetting('mercadopago_access_token', ''));

// URLs de notificación
define('MP_NOTIFICATION_URL', SITE_URL . '/payment-webhook.php');
define('MP_SUCCESS_URL', SITE_URL . '/payment-success.php');
define('MP_FAILURE_URL', SITE_URL . '/payment-failure.php');
define('MP_PENDING_URL', SITE_URL . '/payment-pending.php');

/**
 * Crear preferencia de pago en MercadoPago
 */
function createMercadoPagoPreference($orderData) {
    $accessToken = MP_ACCESS_TOKEN;
    
    if (empty($accessToken)) {
        throw new Exception('MercadoPago no está configurado');
    }
    
    // Preparar items
    $items = [];
    foreach ($orderData['items'] as $item) {
        $items[] = [
            'title' => $item['name'],
            'quantity' => (int)$item['quantity'],
            'unit_price' => (float)$item['price'],
            'currency_id' => 'ARS'
        ];
    }
    
    // Crear preferencia
    $preference = [
        'items' => $items,
        'payer' => [
            'name' => $orderData['customer_name'],
            'email' => $orderData['customer_email'],
            'phone' => [
                'number' => $orderData['customer_phone']
            ]
        ],
        'back_urls' => [
            'success' => MP_SUCCESS_URL,
            'failure' => MP_FAILURE_URL,
            'pending' => MP_PENDING_URL
        ],
        'auto_return' => 'approved',
        'external_reference' => $orderData['order_number'],
        'notification_url' => MP_NOTIFICATION_URL,
        'statement_descriptor' => SITE_NAME,
        'payment_methods' => [
            'installments' => 12 // Máximo 12 cuotas
        ]
    ];
    
    // Hacer request a MercadoPago
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'https://api.mercadopago.com/checkout/preferences');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($preference));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Authorization: Bearer ' . $accessToken,
        'Content-Type: application/json'
    ]);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode !== 201) {
        error_log("Error creando preferencia MP: " . $response);
        throw new Exception('Error al crear preferencia de pago');
    }
    
    $data = json_decode($response, true);
    
    return [
        'preference_id' => $data['id'],
        'init_point' => $data['init_point'], // Para web
        'sandbox_init_point' => $data['sandbox_init_point'] // Para testing
    ];
}
