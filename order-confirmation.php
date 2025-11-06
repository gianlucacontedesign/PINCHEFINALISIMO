<?php
require_once __DIR__ . '/config/config.php';

// Verificar que haya una orden reciente
if (!isset($_SESSION['last_order']) || !isset($_GET['order'])) {
    header('Location: ' . SITE_URL);
    exit;
}

$orderNumber = $_GET['order'];
$lastOrder = $_SESSION['last_order'];

// Verificar que el número de orden coincida
if ($lastOrder['order_number'] !== $orderNumber) {
    header('Location: ' . SITE_URL);
    exit;
}

// Obtener detalles completos de la orden
try {
    $db = Database::getInstance()->getConnection();
    
    $stmt = $db->prepare("
        SELECT * FROM orders 
        WHERE order_number = ?
    ");
    $stmt->execute([$orderNumber]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$order) {
        throw new Exception('Orden no encontrada');
    }
    
    // Obtener items de la orden
    $stmt = $db->prepare("
        SELECT * FROM order_items 
        WHERE order_id = ?
    ");
    $stmt->execute([$order['id']]);
    $orderItems = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (Exception $e) {
    error_log("Error cargando orden: " . $e->getMessage());
    header('Location: ' . SITE_URL);
    exit;
}

$pageTitle = 'Pedido Confirmado | ' . SITE_NAME;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($pageTitle); ?></title>
    <link rel="stylesheet" href="<?php echo ASSETS_URL; ?>/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        .success-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            animation: scaleIn 0.5s ease-out;
        }
        
        @keyframes scaleIn {
            from {
                transform: scale(0);
            }
            to {
                transform: scale(1);
            }
        }
        
        .checkmark {
            width: 40px;
            height: 40px;
            border: 4px solid white;
            border-radius: 50%;
            position: relative;
        }
        
        .checkmark::after {
            content: '';
            position: absolute;
            left: 8px;
            top: 3px;
            width: 12px;
            height: 20px;
            border: solid white;
            border-width: 0 4px 4px 0;
            transform: rotate(45deg);
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <section class="section">
        <div class="container" style="max-width: 900px;">
            <!-- Encabezado de éxito -->
            <div style="text-align: center; padding: 3rem 0 2rem;">
                <div class="success-icon">
                    <div class="checkmark"></div>
                </div>
                <h1 style="font-size: 2rem; font-weight: 800; margin-bottom: 0.5rem;">
                    ¡Pedido Confirmado!
                </h1>
                <p style="color: #737373; font-size: 1.125rem;">
                    Tu pedido ha sido procesado exitosamente
                </p>
                <p style="color: #404040; font-weight: 600; margin-top: 1rem;">
                    Número de orden: <span style="color: #6b46c1;"><?php echo e($order['order_number']); ?></span>
                </p>
            </div>
            
            <!-- Información del pedido -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 2rem;">
                <!-- Información del cliente -->
                <div style="background: white; border: 1px solid #d4d4d4; border-radius: 0.75rem; padding: 1.5rem;">
                    <h3 style="font-size: 1.125rem; font-weight: 700; margin-bottom: 1rem; display: flex; align-items: center;">
                        <span style="margin-right: 0.5rem;">👤</span> Información del Cliente
                    </h3>
                    <div style="color: #404040;">
                        <p style="margin-bottom: 0.5rem;"><strong>Nombre:</strong> <?php echo e($order['customer_name']); ?></p>
                        <p style="margin-bottom: 0.5rem;"><strong>Email:</strong> <?php echo e($order['customer_email']); ?></p>
                        <p style="margin-bottom: 0;"><strong>Teléfono:</strong> <?php echo e($order['customer_phone']); ?></p>
                    </div>
                </div>
                
                <!-- Dirección de envío -->
                <div style="background: white; border: 1px solid #d4d4d4; border-radius: 0.75rem; padding: 1.5rem;">
                    <h3 style="font-size: 1.125rem; font-weight: 700; margin-bottom: 1rem; display: flex; align-items: center;">
                        <span style="margin-right: 0.5rem;">📦</span> Dirección de Envío
                    </h3>
                    <p style="color: #404040; line-height: 1.6;">
                        <?php echo nl2br(e($order['shipping_address'])); ?>
                    </p>
                </div>
            </div>
            
            <!-- Productos del pedido -->
            <div style="background: white; border: 1px solid #d4d4d4; border-radius: 0.75rem; padding: 2rem; margin-bottom: 2rem;">
                <h3 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 1.5rem;">
                    Productos del Pedido
                </h3>
                
                <?php foreach ($orderItems as $item): ?>
                <div style="display: flex; justify-content: space-between; padding: 1rem 0; border-bottom: 1px solid #e5e5e5;">
                    <div style="flex: 1;">
                        <h4 style="font-weight: 600; margin-bottom: 0.25rem;">
                            <?php echo e($item['product_name']); ?>
                        </h4>
                        <?php if ($item['variant_info']): ?>
                        <p style="color: #737373; font-size: 0.875rem; margin-bottom: 0.25rem;">
                            <?php echo e($item['variant_info']); ?>
                        </p>
                        <?php endif; ?>
                        <p style="color: #737373; font-size: 0.875rem;">
                            Cantidad: <?php echo $item['quantity']; ?> x <?php echo formatPrice($item['price']); ?>
                        </p>
                    </div>
                    <div style="font-weight: 700; font-size: 1.125rem;">
                        <?php echo formatPrice($item['subtotal']); ?>
                    </div>
                </div>
                <?php endforeach; ?>
                
                <!-- Totales -->
                <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 2px solid #d4d4d4;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                        <span>Subtotal:</span>
                        <span style="font-weight: 600;"><?php echo formatPrice($order['subtotal']); ?></span>
                    </div>
                    
                    <?php if ($order['shipping_cost'] > 0): ?>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                        <span>Envío:</span>
                        <span style="font-weight: 600;"><?php echo formatPrice($order['shipping_cost']); ?></span>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($order['tax'] > 0): ?>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                        <span>IVA:</span>
                        <span style="font-weight: 600;"><?php echo formatPrice($order['tax']); ?></span>
                    </div>
                    <?php endif; ?>
                    
                    <div style="display: flex; justify-content: space-between; margin-top: 1rem; padding-top: 1rem; border-top: 1px solid #d4d4d4;">
                        <span style="font-size: 1.25rem; font-weight: 700;">Total:</span>
                        <span style="font-size: 1.5rem; font-weight: 800; color: #6b46c1;">
                            <?php echo formatPrice($order['total']); ?>
                        </span>
                    </div>
                </div>
            </div>
            
            <!-- Información adicional -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 2rem;">
                <!-- Método de pago -->
                <div style="background: white; border: 1px solid #d4d4d4; border-radius: 0.75rem; padding: 1.5rem;">
                    <h3 style="font-size: 1.125rem; font-weight: 700; margin-bottom: 1rem; display: flex; align-items: center;">
                        <span style="margin-right: 0.5rem;">💳</span> Método de Pago
                    </h3>
                    <p style="color: #404040;">
                        <?php
                        $paymentMethods = [
                            'efectivo' => 'Efectivo contra entrega',
                            'transferencia' => 'Transferencia bancaria',
                            'mercadopago' => 'MercadoPago'
                        ];
                        echo $paymentMethods[$order['payment_method']] ?? $order['payment_method'];
                        ?>
                    </p>
                </div>
                
                <!-- Estado del pedido -->
                <div style="background: white; border: 1px solid #d4d4d4; border-radius: 0.75rem; padding: 1.5rem;">
                    <h3 style="font-size: 1.125rem; font-weight: 700; margin-bottom: 1rem; display: flex; align-items: center;">
                        <span style="margin-right: 0.5rem;">📋</span> Estado del Pedido
                    </h3>
                    <p style="color: #404040;">
                        <span style="display: inline-block; padding: 0.25rem 0.75rem; background: #fef3c7; color: #92400e; border-radius: 0.375rem; font-weight: 600;">
                            Pendiente
                        </span>
                    </p>
                    <p style="color: #737373; font-size: 0.875rem; margin-top: 0.5rem;">
                        Fecha: <?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?>
                    </p>
                </div>
            </div>
            
            <!-- Próximos pasos -->
            <div style="background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 0.75rem; padding: 1.5rem; margin-bottom: 2rem;">
                <h3 style="font-size: 1.125rem; font-weight: 700; margin-bottom: 1rem; color: #1e40af;">
                    📌 Próximos Pasos
                </h3>
                <ul style="color: #1e40af; line-height: 1.8; margin: 0; padding-left: 1.5rem;">
                    <li>Recibirás un email de confirmación en tu correo electrónico</li>
                    <li>Nos pondremos en contacto contigo para coordinar el envío</li>
                    <li>El tiempo de preparación es de 24-48 horas hábiles</li>
                    <li>Para consultas puedes contactarnos por WhatsApp o email</li>
                </ul>
            </div>
            
            <!-- Botones de acción -->
            <div style="text-align: center; margin-bottom: 2rem;">
                <a href="<?php echo SITE_URL; ?>" class="btn btn-primary btn-lg" style="margin-right: 1rem;">
                    Volver al Inicio
                </a>
                <a href="<?php echo SITE_URL; ?>/category.php" class="btn btn-outline btn-lg">
                    Seguir Comprando
                </a>
            </div>
            
            <!-- Información de contacto -->
            <div style="background: #f5f5f5; border-radius: 0.75rem; padding: 2rem; text-align: center;">
                <h3 style="font-size: 1.125rem; font-weight: 700; margin-bottom: 1rem;">
                    ¿Necesitas ayuda?
                </h3>
                <p style="color: #737373; margin-bottom: 1rem;">
                    Contáctanos por cualquiera de estos medios:
                </p>
                <div style="display: flex; justify-content: center; gap: 2rem; flex-wrap: wrap;">
                    <a href="https://wa.me/<?php echo str_replace(['+', ' ', '-'], '', getSetting('site_phone', '541112345678')); ?>" 
                       style="color: #10b981; font-weight: 600; text-decoration: none;">
                        📱 WhatsApp
                    </a>
                    <a href="mailto:<?php echo getSetting('site_email', 'contacto@pinchesupplies.com'); ?>" 
                       style="color: #6b46c1; font-weight: 600; text-decoration: none;">
                        ✉️ Email
                    </a>
                    <a href="tel:<?php echo getSetting('site_phone', '+541112345678'); ?>" 
                       style="color: #404040; font-weight: 600; text-decoration: none;">
                        📞 Teléfono
                    </a>
                </div>
            </div>
        </div>
    </section>
    
    <?php include 'includes/footer.php'; ?>
    
    <script src="<?php echo ASSETS_URL; ?>/js/main.js"></script>
</body>
</html>
