<?php
session_start();

// Configuración de base de datos
require_once __DIR__ . '/../config.php';

// Headers para CORS
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Manejar preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Solo permitir GET
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Método no permitido'
    ]);
    exit();
}

// Función para conectar a la base de datos
function getDbConnection() {
    try {
        $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        return $pdo;
    } catch (PDOException $e) {
        log_activity("Database connection failed: " . $e->getMessage(), 'ERROR');
        return null;
    }
}

// Función para obtener pedidos desde la base de datos
function get_orders_for_admin($pdo) {
    try {
        // Consulta principal para obtener pedidos
        $sql = "SELECT 
                    o.id,
                    o.order_number,
                    o.customer_name,
                    o.customer_email,
                    o.customer_phone,
                    o.shipping_address,
                    o.billing_address,
                    o.subtotal,
                    o.shipping_cost,
                    o.tax,
                    o.total,
                    o.status,
                    o.payment_method,
                    o.payment_status,
                    o.notes,
                    o.created_at,
                    o.updated_at,
                    COUNT(oi.id) as items_count
                FROM orders o
                LEFT JOIN order_items oi ON o.id = oi.order_id
                GROUP BY o.id
                ORDER BY o.created_at DESC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        $orders = $stmt->fetchAll();
        
        // Para cada pedido, obtener los items
        foreach ($orders as &$order) {
            $sql_items = "SELECT 
                            oi.id,
                            oi.product_id,
                            oi.product_name,
                            oi.variant_info,
                            oi.quantity,
                            oi.price,
                            oi.subtotal
                          FROM order_items oi
                          WHERE oi.order_id = ?
                          ORDER BY oi.id";
            
            $stmt_items = $pdo->prepare($sql_items);
            $stmt_items->execute([$order['id']]);
            $order['items'] = $stmt_items->fetchAll();
        }
        
        return $orders;
    } catch (PDOException $e) {
        log_activity("Error fetching orders: " . $e->getMessage(), 'ERROR');
        return [];
    }
}

// Función para obtener estadísticas de pedidos
function get_order_statistics($pdo) {
    try {
        $stats = [
            'total_orders' => 0,
            'pending_orders' => 0,
            'processing_orders' => 0,
            'shipped_orders' => 0,
            'delivered_orders' => 0,
            'cancelled_orders' => 0,
            'total_revenue' => 0
        ];
        
        // Obtener estadísticas de pedidos
        $sql = "SELECT 
                    COUNT(*) as total_orders,
                    SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_orders,
                    SUM(CASE WHEN status = 'processing' THEN 1 ELSE 0 END) as processing_orders,
                    SUM(CASE WHEN status = 'shipped' THEN 1 ELSE 0 END) as shipped_orders,
                    SUM(CASE WHEN status = 'delivered' THEN 1 ELSE 0 END) as delivered_orders,
                    SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled_orders,
                    SUM(CASE WHEN status != 'cancelled' THEN total ELSE 0 END) as total_revenue
                FROM orders";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetch();
        
        if ($result) {
            $stats = array_merge($stats, $result);
        }
        
        return $stats;
    } catch (PDOException $e) {
        log_activity("Error fetching order statistics: " . $e->getMessage(), 'ERROR');
        return [
            'total_orders' => 0,
            'pending_orders' => 0,
            'processing_orders' => 0,
            'shipped_orders' => 0,
            'delivered_orders' => 0,
            'cancelled_orders' => 0,
            'total_revenue' => 0
        ];
    }
}

// Función para mapear estado a español
function map_status_to_spanish($status) {
    $status_map = [
        'pending' => 'Pendiente',
        'processing' => 'Procesando',
        'shipped' => 'Enviado',
        'delivered' => 'Entregado',
        'cancelled' => 'Cancelado'
    ];
    
    return $status_map[$status] ?? ucfirst($status);
}

// Función para mapear método de pago
function map_payment_method($method) {
    $payment_map = [
        'card' => 'Tarjeta de Crédito/Débito',
        'transfer' => 'Transferencia Bancaria',
        'cash' => 'Efectivo',
        'mercadopago' => 'MercadoPago'
    ];
    
    return $payment_map[$method] ?? $method;
}

// Obtener conexión a la base de datos
$pdo = getDbConnection();

if (!$pdo) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error de conexión a la base de datos'
    ]);
    exit();
}

// Obtener pedidos y estadísticas
$orders = get_orders_for_admin($pdo);
$stats = get_order_statistics($pdo);

// Transformar pedidos para el formato esperado por el frontend
$formatted_orders = [];
foreach ($orders as $order) {
    $formatted_order = [
        'id' => $order['id'],
        'order_number' => $order['order_number'],
        'customer_name' => $order['customer_name'],
        'customer_email' => $order['customer_email'],
        'customer_phone' => $order['customer_phone'],
        'total_amount' => floatval($order['total']),
        'status' => $order['status'],
        'status_spanish' => map_status_to_spanish($order['status']),
        'payment_method' => $order['payment_method'],
        'payment_method_spanish' => map_payment_method($order['payment_method']),
        'payment_status' => $order['payment_status'],
        'created_at' => $order['created_at'],
        'updated_at' => $order['updated_at'],
        'items_count' => intval($order['items_count']),
        'shipping_address' => $order['shipping_address'],
        'billing_address' => $order['billing_address'],
        'subtotal' => floatval($order['subtotal']),
        'shipping_cost' => floatval($order['shipping_cost']),
        'tax' => floatval($order['tax']),
        'notes' => $order['notes'],
        'items' => $order['items']
    ];
    
    $formatted_orders[] = $formatted_order;
}

// Respuesta para el panel de admin
echo json_encode([
    'success' => true,
    'data' => [
        'orders' => $formatted_orders,
        'statistics' => $stats,
        'recent_orders' => array_slice($formatted_orders, 0, 5), // Últimos 5 pedidos
        'period_info' => [
            'start_date' => date('Y-m-d', strtotime('-30 days')),
            'end_date' => date('Y-m-d'),
            'total_days' => 30
        ]
    ],
    'message' => 'Datos obtenidos correctamente desde la base de datos',
    'timestamp' => date('Y-m-d H:i:s')
]);
?>
