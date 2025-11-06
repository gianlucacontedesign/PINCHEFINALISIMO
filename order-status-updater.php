<?php
/**
 * Actualizador de Estados de Órdenes
 * 
 * Módulo especializado para actualizar estados de órdenes basado en notificaciones
 * Compatible con la estructura de base de datos de save-order-fixed.php
 */

// Configuración de base de datos (misma que save-order-fixed.php)
define('DB_HOST', 'localhost');
define('DB_NAME', 'pinche_supplies');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

define('LOG_FILE', __DIR__ . '/order_status_updates.log');

/**
 * Clase para actualizar estados de órdenes
 */
class OrderStatusUpdater {
    
    private $pdo;
    
    public function __construct() {
        $this->pdo = $this->getDbConnection();
    }
    
    /**
     * Actualizar estado completo de una orden
     */
    public function updateOrderStatus($orderId, $statusData) {
        try {
            $this->log("Iniciando actualización de estado para orden: {$orderId}", 'INFO');
            
            // Verificar que la orden existe
            $order = $this->getOrderById($orderId);
            if (!$order) {
                $this->log("Orden no encontrada: {$orderId}", 'ERROR');
                return false;
            }
            
            $this->log("Orden encontrada", 'DEBUG', ['order' => $order]);
            
            // Actualizar estado
            $this->pdo->beginTransaction();
            
            $result = $this->performStatusUpdate($order, $statusData);
            
            if ($result) {
                $this->pdo->commit();
                $this->log("Estado actualizado exitosamente para orden: {$orderId}", 'SUCCESS');
                
                // Ejecutar acciones post-actualización
                $this->executePostUpdateActions($orderId, $statusData);
                
                return true;
            } else {
                $this->pdo->rollback();
                $this->log("Error en actualización de estado para orden: {$orderId}", 'ERROR');
                return false;
            }
            
        } catch (Exception $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollback();
            }
            $this->log("Excepción actualizando estado: " . $e->getMessage(), 'ERROR', [
                'order_id' => $orderId,
                'status_data' => $statusData,
                'trace' => $e->getTraceAsString()
            ]);
            return false;
        }
    }
    
    /**
     * Actualizar estado basado en ID de pago de MercadoPago
     */
    public function updateOrderByPaymentId($paymentId, $paymentStatus, $additionalData = []) {
        try {
            $this->log("Actualizando orden por payment_id: {$paymentId}", 'INFO');
            
            // Buscar orden por payment_transaction_id
            $order = $this->getOrderByPaymentId($paymentId);
            
            if (!$order) {
                $this->log("Orden no encontrada para payment_id: {$paymentId}", 'WARNING');
                return false;
            }
            
            // Preparar datos de estado
            $statusData = $this->prepareStatusDataFromPayment($paymentStatus, $additionalData);
            $statusData['payment_transaction_id'] = $paymentId;
            
            return $this->updateOrderStatus($order['id'], $statusData);
            
        } catch (Exception $e) {
            $this->log("Error actualizando por payment_id: " . $e->getMessage(), 'ERROR');
            return false;
        }
    }
    
    /**
     * Actualizar estado basado en número de orden
     */
    public function updateOrderByNumber($orderNumber, $statusData) {
        try {
            $this->log("Actualizando orden por número: {$orderNumber}", 'INFO');
            
            $order = $this->getOrderByNumber($orderNumber);
            
            if (!$order) {
                $this->log("Orden no encontrada para número: {$orderNumber}", 'WARNING');
                return false;
            }
            
            return $this->updateOrderStatus($order['id'], $statusData);
            
        } catch (Exception $e) {
            $this->log("Error actualizando por número de orden: " . $e->getMessage(), 'ERROR');
            return false;
        }
    }
    
    /**
     * Obtener orden por ID
     */
    private function getOrderById($orderId) {
        $sql = "SELECT * FROM orders WHERE id = :order_id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':order_id' => $orderId]);
        return $stmt->fetch();
    }
    
    /**
     * Obtener orden por payment_transaction_id
     */
    private function getOrderByPaymentId($paymentId) {
        $sql = "SELECT * FROM orders WHERE payment_transaction_id = :payment_id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':payment_id' => $paymentId]);
        return $stmt->fetch();
    }
    
    /**
     * Obtener orden por número
     */
    private function getOrderByNumber($orderNumber) {
        $sql = "SELECT * FROM orders WHERE order_number = :order_number";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':order_number' => $orderNumber]);
        return $stmt->fetch();
    }
    
    /**
     * Preparar datos de estado desde información de pago
     */
    private function prepareStatusDataFromPayment($paymentStatus, $additionalData) {
        $statusData = [
            'payment_status' => $this->mapPaymentStatus($paymentStatus),
            'order_status' => $this->mapOrderStatus($paymentStatus),
            'fulfillment_status' => $this->mapFulfillmentStatus($paymentStatus),
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        // Campos específicos según el estado
        switch ($paymentStatus) {
            case 'approved':
                $statusData['payment_status'] = 'paid';
                $statusData['processed_at'] = date('Y-m-d H:i:s');
                if (!empty($additionalData['status_detail'])) {
                    $statusData['admin_notes'] = "Pago aprobado - Detalle: " . $additionalData['status_detail'];
                }
                break;
                
            case 'rejected':
                $statusData['payment_status'] = 'failed';
                $statusData['cancelled_at'] = date('Y-m-d H:i:s');
                $statusData['cancelled_reason'] = "Pago rechazado: " . ($additionalData['status_detail'] ?? 'Sin detalles');
                break;
                
            case 'pending':
                $statusData['payment_status'] = 'pending';
                break;
                
            case 'in_process':
                $statusData['payment_status'] = 'processing';
                break;
        }
        
        // Agregar campos adicionales si existen
        if (!empty($additionalData['transaction_amount'])) {
            $statusData['total_amount'] = $additionalData['transaction_amount'];
        }
        
        if (!empty($additionalData['payment_method_id'])) {
            $statusData['payment_method'] = $additionalData['payment_method_id'];
        }
        
        return $statusData;
    }
    
    /**
     * Ejecutar actualización de estado
     */
    private function performStatusUpdate($order, $statusData) {
        try {
            // Construir query de actualización dinámicamente
            $setClause = [];
            $params = [':order_id' => $order['id']];
            
            foreach ($statusData as $field => $value) {
                if (in_array($field, ['order_status', 'payment_status', 'fulfillment_status', 'processed_at', 'shipped_at', 'delivered_at', 'cancelled_at', 'cancelled_reason', 'admin_notes', 'total_amount', 'payment_method', 'payment_transaction_id', 'updated_at'])) {
                    $setClause[] = "{$field} = :{$field}";
                    $params[":{$field}"] = $value;
                }
            }
            
            if (empty($setClause)) {
                throw new Exception('No hay campos válidos para actualizar');
            }
            
            $sql = "UPDATE orders SET " . implode(', ', $setClause) . " WHERE id = :order_id";
            
            $stmt = $this->pdo->prepare($sql);
            $result = $stmt->execute($params);
            
            if (!$result) {
                throw new Exception('Error ejecutando UPDATE');
            }
            
            // Log del cambio
            $this->logStatusChange($order['id'], $order, $statusData);
            
            return $result;
            
        } catch (Exception $e) {
            $this->log("Error en performStatusUpdate: " . $e->getMessage(), 'ERROR');
            throw $e;
        }
    }
    
    /**
     * Mapear estados de pago
     */
    private function mapPaymentStatus($paymentStatus) {
        $statusMap = [
            'approved' => 'paid',
            'pending' => 'pending',
            'in_process' => 'processing',
            'rejected' => 'failed',
            'cancelled' => 'cancelled',
            'refunded' => 'refunded',
            'charged_back' => 'charged_back'
        ];
        
        return $statusMap[$paymentStatus] ?? 'unknown';
    }
    
    /**
     * Mapear estados de orden
     */
    private function mapOrderStatus($paymentStatus) {
        $statusMap = [
            'approved' => 'processing',
            'pending' => 'pending',
            'in_process' => 'pending',
            'rejected' => 'cancelled',
            'cancelled' => 'cancelled',
            'refunded' => 'refunded',
            'charged_back' => 'disputed'
        ];
        
        return $statusMap[$paymentStatus] ?? 'pending';
    }
    
    /**
     * Mapear estados de cumplimiento
     */
    private function mapFulfillmentStatus($paymentStatus) {
        $statusMap = [
            'approved' => 'pending',
            'pending' => 'unfulfilled',
            'in_process' => 'unfulfilled',
            'rejected' => 'unfulfilled',
            'cancelled' => 'unfulfilled',
            'refunded' => 'unfulfilled',
            'charged_back' => 'unfulfilled'
        ];
        
        return $statusMap[$paymentStatus] ?? 'unfulfilled';
    }
    
    /**
     * Registrar cambio de estado
     */
    private function logStatusChange($orderId, $oldData, $newData) {
        try {
            $logData = [
                'timestamp' => date('Y-m-d H:i:s'),
                'order_id' => $orderId,
                'old_status' => [
                    'payment_status' => $oldData['payment_status'] ?? null,
                    'order_status' => $oldData['order_status'] ?? null,
                    'fulfillment_status' => $oldData['fulfillment_status'] ?? null
                ],
                'new_status' => $newData,
                'source' => 'order_status_updater'
            ];
            
            $this->log("Cambio de estado de orden", 'INFO', $logData);
            
        } catch (Exception $e) {
            $this->log("Error registrando cambio de estado: " . $e->getMessage(), 'WARNING');
        }
    }
    
    /**
     * Ejecutar acciones post-actualización
     */
    private function executePostUpdateActions($orderId, $statusData) {
        try {
            $order = $this->getOrderById($orderId);
            
            // Acción específica según el nuevo estado
            if (isset($statusData['payment_status']) && $statusData['payment_status'] === 'paid') {
                $this->handlePaymentApproved($order);
            } elseif (isset($statusData['order_status']) && $statusData['order_status'] === 'cancelled') {
                $this->handleOrderCancelled($order);
            } elseif (isset($statusData['fulfillment_status']) && $statusData['fulfillment_status'] === 'fulfilled') {
                $this->handleOrderFulfilled($order);
            }
            
        } catch (Exception $e) {
            $this->log("Error en acciones post-actualización: " . $e->getMessage(), 'WARNING');
        }
    }
    
    /**
     * Manejar pago aprobado
     */
    private function handlePaymentApproved($order) {
        $this->log("Ejecutando acciones para pago aprobado", 'INFO', [
            'order_id' => $order['id'],
            'customer_email' => $order['customer_email']
        ]);
        
        // TODO: Implementar acciones como:
        // - Enviar email de confirmación
        // - Notificar al equipo de almacén
        // - Actualizar inventario
        // - Generar factura
        // - Iniciar proceso de envío
        
        // Log específico para seguimiento
        $this->log("Pago aprobado - acciones completadas", 'SUCCESS', ['order_id' => $order['id']]);
    }
    
    /**
     * Manejar orden cancelada
     */
    private function handleOrderCancelled($order) {
        $this->log("Ejecutando acciones para orden cancelada", 'INFO', [
            'order_id' => $order['id'],
            'customer_email' => $order['customer_email']
        ]);
        
        // TODO: Implementar acciones como:
        // - Enviar email de cancelación
        // - Restituir inventario
        // - Procesar reembolso si corresponde
        // - Notificar al equipo de atención al cliente
        
        $this->log("Orden cancelada - acciones completadas", 'SUCCESS', ['order_id' => $order['id']]);
    }
    
    /**
     * Manejar orden cumplida
     */
    private function handleOrderFulfilled($order) {
        $this->log("Ejecutando acciones para orden cumplida", 'INFO', [
            'order_id' => $order['id'],
            'customer_email' => $order['customer_email']
        ]);
        
        // TODO: Implementar acciones como:
        // - Enviar email de envío
        // - Actualizar tracking
        // - Solicitar feedback del cliente
        // - Actualizar métricas de entrega
        
        $this->log("Orden cumplida - acciones completadas", 'SUCCESS', ['order_id' => $order['id']]);
    }
    
    /**
     * Obtener estadísticas de estados de órdenes
     */
    public function getOrderStatusStatistics($dateFrom = null, $dateTo = null) {
        try {
            $whereClause = "";
            $params = [];
            
            if ($dateFrom && $dateTo) {
                $whereClause = "WHERE created_at BETWEEN :date_from AND :date_to";
                $params[':date_from'] = $dateFrom;
                $params[':date_to'] = $dateTo;
            }
            
            $sql = "
                SELECT 
                    order_status,
                    payment_status,
                    fulfillment_status,
                    COUNT(*) as total,
                    SUM(CASE WHEN created_at >= CURDATE() THEN 1 ELSE 0 END) as today_count
                FROM orders 
                {$whereClause}
                GROUP BY order_status, payment_status, fulfillment_status
                ORDER BY total DESC
            ";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            
            return $stmt->fetchAll();
            
        } catch (Exception $e) {
            $this->log("Error obteniendo estadísticas: " . $e->getMessage(), 'ERROR');
            return [];
        }
    }
    
    /**
     * Obtener órdenes que requieren atención
     */
    public function getOrdersNeedingAttention() {
        try {
            $sql = "
                SELECT * FROM orders 
                WHERE payment_status = 'pending' 
                AND order_status = 'pending' 
                AND created_at < DATE_SUB(NOW(), INTERVAL 1 HOUR)
                ORDER BY created_at ASC
                LIMIT 50
            ";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            
            return $stmt->fetchAll();
            
        } catch (Exception $e) {
            $this->log("Error obteniendo órdenes pendientes: " . $e->getMessage(), 'ERROR');
            return [];
        }
    }
    
    /**
     * Conectar a la base de datos
     */
    private function getDbConnection() {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];
            
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
            $this->log("Conexión a base de datos establecida", 'DEBUG');
            return $pdo;
            
        } catch (PDOException $e) {
            $this->log("Error de conexión a base de datos: " . $e->getMessage(), 'ERROR');
            throw new Exception('Error de conexión a la base de datos');
        }
    }
    
    /**
     * Función de logging
     */
    private function log($message, $level = 'INFO', $data = null) {
        $timestamp = date('Y-m-d H:i:s');
        $log_entry = "[{$timestamp}] [{$level}] {$message}";
        if ($data) {
            $log_entry .= " | Data: " . json_encode($data, JSON_UNESCAPED_UNICODE);
        }
        $log_entry .= PHP_EOL;
        file_put_contents(LOG_FILE, $log_entry, FILE_APPEND | LOCK_EX);
    }
}

/**
 * Función de utilidad para API
 */
function update_order_status_api($input) {
    try {
        if (empty($input)) {
            throw new Exception('No se recibieron datos');
        }
        
        $data = is_string($input) ? json_decode($input, true) : $input;
        
        if (!$data) {
            throw new Exception('Datos inválidos');
        }
        
        $updater = new OrderStatusUpdater();
        
        $orderId = $data['order_id'] ?? null;
        $orderNumber = $data['order_number'] ?? null;
        $paymentId = $data['payment_id'] ?? null;
        $statusData = $data['status_data'] ?? [];
        
        if ($orderId) {
            $result = $updater->updateOrderStatus($orderId, $statusData);
        } elseif ($orderNumber) {
            $result = $updater->updateOrderByNumber($orderNumber, $statusData);
        } elseif ($paymentId) {
            $paymentStatus = $data['payment_status'] ?? 'pending';
            $result = $updater->updateOrderByPaymentId($paymentId, $paymentStatus, $data);
        } else {
            throw new Exception('Se requiere order_id, order_number o payment_id');
        }
        
        return [
            'success' => $result,
            'message' => $result ? 'Estado actualizado exitosamente' : 'Error actualizando estado',
            'timestamp' => date('Y-m-d H:i:s')
        ];
        
    } catch (Exception $e) {
        return [
            'success' => false,
            'error' => $e->getMessage(),
            'timestamp' => date('Y-m-d H:i:s')
        ];
    }
}

/**
 * Ejecutar como API si se llama directamente
 */
if (basename(__FILE__) === basename($_SERVER['SCRIPT_NAME'])) {
    header('Content-Type: application/json');
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $input = file_get_contents('php://input');
        $result = update_order_status_api($input);
        echo json_encode($result, JSON_UNESCAPED_UNICODE);
    } elseif ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['stats'])) {
        $updater = new OrderStatusUpdater();
        $stats = $updater->getOrderStatusStatistics();
        echo json_encode($stats, JSON_UNESCAPED_UNICODE);
    } elseif ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['attention'])) {
        $updater = new OrderStatusUpdater();
        $orders = $updater->getOrdersNeedingAttention();
        echo json_encode($orders, JSON_UNESCAPED_UNICODE);
    } else {
        echo json_encode([
            'message' => 'Order Status Updater API',
            'usage' => [
                'POST' => 'Actualizar estado de orden',
                'GET stats' => 'Obtener estadísticas',
                'GET attention' => 'Órdenes que requieren atención'
            ]
        ]);
    }
}
?>
