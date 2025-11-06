<?php
/**
 * Procesador de Notificaciones de Pago MercadoPago
 * 
 * Maneja las notificaciones de pago y actualiza los estados en la base de datos
 * Compatible con la estructura de save-order-fixed.php
 */

// Configuración de base de datos (misma que save-order-fixed.php)
define('DB_HOST', 'localhost');
define('DB_NAME', 'pinche_supplies');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

define('LOG_FILE', __DIR__ . '/payment_notifications.log');

/**
 * Clase para procesar notificaciones de pago
 */
class PaymentNotificationProcessor {
    
    private $accessToken;
    private $pdo;
    
    public function __construct($accessToken) {
        $this->accessToken = $accessToken;
        $this->pdo = $this->getDbConnection();
    }
    
    /**
     * Procesar notificación de pago
     */
    public function processPaymentNotification($paymentId) {
        try {
            $this->log("Procesando pago: {$paymentId}", 'INFO');
            
            // Obtener datos del pago desde MercadoPago
            $paymentData = $this->getPaymentFromMercadoPago($paymentId);
            
            if (!$paymentData) {
                $this->log("No se pudieron obtener datos del pago: {$paymentId}", 'ERROR');
                return false;
            }
            
            $this->log("Datos del pago obtenidos", 'DEBUG', $paymentData);
            
            // Buscar la orden correspondiente usando external_reference
            $order = $this->findOrderByPaymentId($paymentId, $paymentData['external_reference']);
            
            if (!$order) {
                $this->log("Orden no encontrada para pago: {$paymentId}", 'WARNING');
                return false;
            }
            
            $this->log("Orden encontrada: " . json_encode($order), 'INFO');
            
            // Actualizar estado de la orden
            $updateResult = $this->updateOrderStatus($order, $paymentData);
            
            if ($updateResult) {
                $this->log("Orden actualizada exitosamente", 'SUCCESS');
                
                // Enviar notificación adicional si es necesario
                $this->sendOrderNotification($order, $paymentData);
                
                return true;
            } else {
                $this->log("Error actualizando orden", 'ERROR');
                return false;
            }
            
        } catch (Exception $e) {
            $this->log("Error procesando notificación: " . $e->getMessage(), 'ERROR', [
                'payment_id' => $paymentId,
                'trace' => $e->getTraceAsString()
            ]);
            return false;
        }
    }
    
    /**
     * Obtener datos del pago desde MercadoPago API
     */
    private function getPaymentFromMercadoPago($paymentId) {
        try {
            $url = "https://api.mercadopago.com/v1/payments/{$paymentId}";
            
            $context = stream_context_create([
                'http' => [
                    'method' => 'GET',
                    'header' => [
                        'Authorization: Bearer ' . $this->accessToken,
                        'Content-Type: application/json'
                    ],
                    'timeout' => 10
                ]
            ]);
            
            $response = file_get_contents($url, false, $context);
            
            if ($response === false) {
                $this->log("Error conectando con API de MercadoPago", 'ERROR');
                return null;
            }
            
            $data = json_decode($response, true);
            
            if (isset($data['error'])) {
                $this->log("Error en API de MercadoPago: " . json_encode($data['error']), 'ERROR');
                return null;
            }
            
            return $data;
            
        } catch (Exception $e) {
            $this->log("Excepción obteniendo pago de MercadoPago: " . $e->getMessage(), 'ERROR');
            return null;
        }
    }
    
    /**
     * Buscar orden en base de datos
     */
    private function findOrderByPaymentId($paymentId, $externalReference) {
        try {
            // Buscar por payment_transaction_id o order_number (external_reference)
            $sql = "
                SELECT * FROM orders 
                WHERE payment_transaction_id = :payment_id 
                OR order_number = :external_ref
                LIMIT 1
            ";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                ':payment_id' => $paymentId,
                ':external_ref' => $externalReference
            ]);
            
            $order = $stmt->fetch();
            
            if ($order && empty($order['payment_transaction_id'])) {
                // Actualizar payment_transaction_id si no está establecido
                $this->updatePaymentTransactionId($order['id'], $paymentId);
                $order['payment_transaction_id'] = $paymentId;
            }
            
            return $order;
            
        } catch (Exception $e) {
            $this->log("Error buscando orden: " . $e->getMessage(), 'ERROR');
            return null;
        }
    }
    
    /**
     * Actualizar transaction_id del pago
     */
    private function updatePaymentTransactionId($orderId, $paymentId) {
        try {
            $sql = "UPDATE orders SET payment_transaction_id = :payment_id WHERE id = :order_id";
            $stmt = $this->pdo->prepare($sql);
            $result = $stmt->execute([
                ':payment_id' => $paymentId,
                ':order_id' => $orderId
            ]);
            
            if ($result) {
                $this->log("payment_transaction_id actualizado para orden {$orderId}", 'INFO');
            }
            
            return $result;
            
        } catch (Exception $e) {
            $this->log("Error actualizando payment_transaction_id: " . $e->getMessage(), 'ERROR');
            return false;
        }
    }
    
    /**
     * Actualizar estado de la orden
     */
    private function updateOrderStatus($order, $paymentData) {
        try {
            $this->pdo->beginTransaction();
            
            // Mapear estados de MercadoPago a estados internos
            $paymentStatus = $this->mapPaymentStatus($paymentData['status']);
            $orderStatus = $this->mapOrderStatus($paymentData['status']);
            $fulfillmentStatus = $this->mapFulfillmentStatus($paymentData['status']);
            
            // Preparar campos para actualización
            $updateFields = [
                'payment_status' => $paymentStatus,
                'order_status' => $orderStatus,
                'fulfillment_status' => $fulfillmentStatus,
                'updated_at' => date('Y-m-d H:i:s')
            ];
            
            // Campos adicionales según el estado
            if ($paymentData['status'] === 'approved') {
                $updateFields['payment_status'] = 'paid';
                $updateFields['processed_at'] = date('Y-m-d H:i:s');
                $updateFields['admin_notes'] = "Pago aprobado - ID MercadoPago: {$paymentData['id']}";
            } elseif ($paymentData['status'] === 'rejected') {
                $updateFields['payment_status'] = 'failed';
                $updateFields['cancelled_at'] = date('Y-m-d H:i:s');
                $updateFields['cancelled_reason'] = "Pago rechazado: " . ($paymentData['status_detail'] ?? 'Sin detalles');
            } elseif ($paymentData['status'] === 'pending') {
                $updateFields['payment_status'] = 'pending';
            } elseif ($paymentData['status'] === 'in_process') {
                $updateFields['payment_status'] = 'processing';
            }
            
            // Construir query de actualización
            $setClause = [];
            $params = [':order_id' => $order['id']];
            
            foreach ($updateFields as $field => $value) {
                $setClause[] = "{$field} = :{$field}";
                $params[":{$field}"] = $value;
            }
            
            $sql = "UPDATE orders SET " . implode(', ', $setClause) . " WHERE id = :order_id";
            
            $stmt = $this->pdo->prepare($sql);
            $result = $stmt->execute($params);
            
            if (!$result) {
                throw new Exception('Error ejecutando UPDATE en orders');
            }
            
            // Registrar en log de auditoría
            $this->logOrderStatusChange($order['id'], $updateFields, $paymentData);
            
            $this->pdo->commit();
            
            $this->log("Estado de orden actualizado exitosamente", 'SUCCESS', [
                'order_id' => $order['id'],
                'order_number' => $order['order_number'],
                'new_status' => $orderStatus,
                'payment_status' => $paymentStatus
            ]);
            
            return true;
            
        } catch (Exception $e) {
            $this->pdo->rollback();
            $this->log("Error actualizando estado de orden: " . $e->getMessage(), 'ERROR');
            return false;
        }
    }
    
    /**
     * Mapear estados de pago de MercadoPago a estados internos
     */
    private function mapPaymentStatus($mpStatus) {
        $statusMap = [
            'approved' => 'paid',
            'pending' => 'pending',
            'in_process' => 'processing',
            'rejected' => 'failed',
            'cancelled' => 'cancelled',
            'refunded' => 'refunded',
            'charged_back' => 'charged_back'
        ];
        
        return $statusMap[$mpStatus] ?? 'unknown';
    }
    
    /**
     * Mapear estados de MercadoPago a estados de orden
     */
    private function mapOrderStatus($mpStatus) {
        $statusMap = [
            'approved' => 'processing',
            'pending' => 'pending',
            'in_process' => 'pending',
            'rejected' => 'cancelled',
            'cancelled' => 'cancelled',
            'refunded' => 'refunded',
            'charged_back' => 'disputed'
        ];
        
        return $statusMap[$mpStatus] ?? 'pending';
    }
    
    /**
     * Mapear estados de MercadoPago a estados de cumplimiento
     */
    private function mapFulfillmentStatus($mpStatus) {
        $statusMap = [
            'approved' => 'pending',
            'pending' => 'unfulfilled',
            'in_process' => 'unfulfilled',
            'rejected' => 'unfulfilled',
            'cancelled' => 'unfulfilled',
            'refunded' => 'unfulfilled',
            'charged_back' => 'unfulfilled'
        ];
        
        return $statusMap[$mpStatus] ?? 'unfulfilled';
    }
    
    /**
     * Registrar cambio de estado en log de auditoría
     */
    private function logOrderStatusChange($orderId, $newFields, $paymentData) {
        try {
            $logData = [
                'timestamp' => date('Y-m-d H:i:s'),
                'order_id' => $orderId,
                'payment_id' => $paymentData['id'],
                'payment_status' => $paymentData['status'],
                'new_fields' => $newFields,
                'source' => 'webhook_mercadopago'
            ];
            
            $this->log("Cambio de estado de orden", 'INFO', $logData);
            
        } catch (Exception $e) {
            // No lanzar excepción para evitar interferir con la transacción principal
            $this->log("Error registrando cambio de estado: " . $e->getMessage(), 'WARNING');
        }
    }
    
    /**
     * Enviar notificaciones adicionales (email, SMS, etc.)
     */
    private function sendOrderNotification($order, $paymentData) {
        try {
            // Aquí se pueden agregar notificaciones adicionales:
            // - Email al cliente
            // - SMS al administrador
            // - Notificación push
            // - Webhook a otro sistema
            
            if ($paymentData['status'] === 'approved') {
                $this->log("Enviando notificación de pago aprobado", 'INFO', [
                    'order_id' => $order['id'],
                    'customer_email' => $order['customer_email']
                ]);
                
                // TODO: Implementar envío de email de confirmación
                // $this->sendConfirmationEmail($order, $paymentData);
            }
            
        } catch (Exception $e) {
            $this->log("Error enviando notificaciones: " . $e->getMessage(), 'WARNING');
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
 * Función standalone para testing
 */
if (basename(__FILE__) === basename($_SERVER['SCRIPT_NAME'])) {
    // Test si se ejecuta directamente
    if (isset($_GET['test']) && $_GET['test'] === '1') {
        echo "PaymentNotificationProcessor está cargado correctamente\n";
        
        // Ejemplo de uso
        try {
            $processor = new PaymentNotificationProcessor('test_access_token');
            echo "Clase instanciada correctamente\n";
        } catch (Exception $e) {
            echo "Error: " . $e->getMessage() . "\n";
        }
    }
}
?>
