<?php
require_once 'config/config.php';
require_once 'includes/class.auth.php';

$auth = new Auth();
$auth->requireCustomerLogin();

$orderId = $_GET['id'] ?? null;

if (!$orderId) {
    header('Location: ' . SITE_URL . '/account.php?tab=orders');
    exit;
}

$db = Database::getInstance()->getConnection();

// Obtener orden con verificación de propiedad
$stmt = $db->prepare("
    SELECT o.* 
    FROM orders o
    WHERE o.id = ? AND o.customer_id = ?
");
$stmt->execute([$orderId, $auth->getCustomerId()]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    setFlashMessage('Orden no encontrada', 'error');
    header('Location: ' . SITE_URL . '/account.php?tab=orders');
    exit;
}

// Obtener items de la orden
$stmt = $db->prepare("
    SELECT oi.*, p.image_url, p.slug
    FROM order_items oi
    LEFT JOIN products p ON oi.product_id = p.id
    WHERE oi.order_id = ?
");
$stmt->execute([$orderId]);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = 'Pedido #' . $order['order_number'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="<?php echo ASSETS_URL; ?>/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        .order-detail-page {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
        }
        .order-header {
            background: white;
            border-radius: 12px;
            padding: 32px;
            margin-bottom: 24px;
            border: 1px solid #e5e7eb;
        }
        .order-header-top {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 24px;
            flex-wrap: wrap;
            gap: 16px;
        }
        .order-number {
            font-size: 2rem;
            font-weight: 800;
            color: #111827;
            margin-bottom: 8px;
        }
        .order-date {
            color: #6b7280;
            font-size: 1rem;
        }
        .order-status-badge {
            padding: 12px 24px;
            border-radius: 24px;
            font-weight: 700;
            font-size: 1rem;
        }
        .status-pending { background: #fef3c7; color: #92400e; }
        .status-processing { background: #dbeafe; color: #1e40af; }
        .status-shipped { background: #e0e7ff; color: #3730a3; }
        .status-delivered { background: #d1fae5; color: #065f46; }
        .status-cancelled { background: #fee2e2; color: #991b1b; }
        
        .order-timeline {
            display: flex;
            justify-content: space-between;
            position: relative;
            margin: 32px 0;
        }
        .timeline-step {
            flex: 1;
            text-align: center;
            position: relative;
        }
        .timeline-step::before {
            content: '';
            position: absolute;
            top: 20px;
            left: 50%;
            right: -50%;
            height: 2px;
            background: #e5e7eb;
            z-index: 0;
        }
        .timeline-step:last-child::before {
            display: none;
        }
        .timeline-step.active::before {
            background: #6b46c1;
        }
        .timeline-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #f3f4f6;
            border: 2px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 12px;
            position: relative;
            z-index: 1;
        }
        .timeline-step.active .timeline-icon {
            background: #6b46c1;
            border-color: #6b46c1;
            color: white;
        }
        .timeline-step.completed .timeline-icon {
            background: #16a34a;
            border-color: #16a34a;
            color: white;
        }
        .timeline-label {
            font-size: 0.875rem;
            font-weight: 600;
            color: #6b7280;
        }
        .timeline-step.active .timeline-label,
        .timeline-step.completed .timeline-label {
            color: #111827;
        }
        
        .order-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 24px;
        }
        .order-section {
            background: white;
            border-radius: 12px;
            padding: 24px;
            border: 1px solid #e5e7eb;
        }
        .section-title {
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 20px;
            color: #111827;
        }
        .order-item {
            display: flex;
            gap: 16px;
            padding: 16px 0;
            border-bottom: 1px solid #e5e7eb;
        }
        .order-item:last-child {
            border-bottom: none;
        }
        .item-image {
            width: 80px;
            height: 80px;
            border-radius: 8px;
            object-fit: cover;
            background: #f3f4f6;
        }
        .item-details {
            flex: 1;
        }
        .item-name {
            font-weight: 600;
            color: #111827;
            margin-bottom: 4px;
        }
        .item-variant {
            font-size: 0.875rem;
            color: #6b7280;
            margin-bottom: 8px;
        }
        .item-quantity {
            font-size: 0.875rem;
            color: #6b7280;
        }
        .item-price {
            font-weight: 700;
            color: #111827;
            text-align: right;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #e5e7eb;
        }
        .info-row:last-child {
            border-bottom: none;
        }
        .info-label {
            color: #6b7280;
            font-size: 0.875rem;
        }
        .info-value {
            font-weight: 600;
            color: #111827;
        }
        .total-row {
            display: flex;
            justify-content: space-between;
            padding: 16px 0;
            margin-top: 16px;
            border-top: 2px solid #e5e7eb;
        }
        .total-label {
            font-size: 1.125rem;
            font-weight: 700;
        }
        .total-value {
            font-size: 1.5rem;
            font-weight: 800;
            color: #6b46c1;
        }
        
        @media (max-width: 768px) {
            .order-grid {
                grid-template-columns: 1fr;
            }
            .order-timeline {
                flex-direction: column;
                gap: 24px;
            }
            .timeline-step::before {
                display: none;
            }
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="order-detail-page">
        <div style="margin-bottom: 24px;">
            <a href="<?php echo SITE_URL; ?>/account.php?tab=orders" style="color: #6b46c1; text-decoration: none; font-weight: 600;">
                ← Volver a Mis Pedidos
            </a>
        </div>
        
        <div class="order-header">
            <div class="order-header-top">
                <div>
                    <h1 class="order-number">Pedido #<?php echo e($order['order_number']); ?></h1>
                    <p class="order-date">
                        Realizado el <?php echo date('d/m/Y', strtotime($order['created_at'])); ?> 
                        a las <?php echo date('H:i', strtotime($order['created_at'])); ?>
                    </p>
                </div>
                <div>
                    <?php
                    $statusClasses = [
                        'pending' => 'status-pending',
                        'processing' => 'status-processing',
                        'shipped' => 'status-shipped',
                        'delivered' => 'status-delivered',
                        'cancelled' => 'status-cancelled'
                    ];
                    $statusLabels = [
                        'pending' => 'Pendiente',
                        'processing' => 'Procesando',
                        'shipped' => 'Enviado',
                        'delivered' => 'Entregado',
                        'cancelled' => 'Cancelado'
                    ];
                    $statusClass = $statusClasses[$order['status']] ?? 'status-pending';
                    $statusLabel = $statusLabels[$order['status']] ?? $order['status'];
                    ?>
                    <div class="order-status-badge <?php echo $statusClass; ?>">
                        <?php echo $statusLabel; ?>
                    </div>
                </div>
            </div>
            
            <?php if ($order['status'] !== 'cancelled'): ?>
            <div class="order-timeline">
                <div class="timeline-step <?php echo in_array($order['status'], ['pending', 'processing', 'shipped', 'delivered']) ? 'completed' : ''; ?>">
                    <div class="timeline-icon">✓</div>
                    <div class="timeline-label">Pedido Recibido</div>
                </div>
                <div class="timeline-step <?php echo in_array($order['status'], ['processing', 'shipped', 'delivered']) ? 'completed' : ($order['status'] === 'pending' ? 'active' : ''); ?>">
                    <div class="timeline-icon">📦</div>
                    <div class="timeline-label">Procesando</div>
                </div>
                <div class="timeline-step <?php echo in_array($order['status'], ['shipped', 'delivered']) ? 'completed' : ($order['status'] === 'processing' ? 'active' : ''); ?>">
                    <div class="timeline-icon">🚚</div>
                    <div class="timeline-label">Enviado</div>
                </div>
                <div class="timeline-step <?php echo $order['status'] === 'delivered' ? 'completed' : ($order['status'] === 'shipped' ? 'active' : ''); ?>">
                    <div class="timeline-icon">✓</div>
                    <div class="timeline-label">Entregado</div>
                </div>
            </div>
            <?php endif; ?>
        </div>
        
        <div class="order-grid">
            <div>
                <div class="order-section">
                    <h2 class="section-title">Productos</h2>
                    <?php foreach ($items as $item): ?>
                    <div class="order-item">
                        <?php if ($item['image_url']): ?>
                        <img src="<?php echo e($item['image_url']); ?>" alt="<?php echo e($item['product_name']); ?>" class="item-image">
                        <?php else: ?>
                        <div class="item-image"></div>
                        <?php endif; ?>
                        
                        <div class="item-details">
                            <div class="item-name"><?php echo e($item['product_name']); ?></div>
                            <?php if ($item['variant_info']): ?>
                            <div class="item-variant"><?php echo e($item['variant_info']); ?></div>
                            <?php endif; ?>
                            <div class="item-quantity">Cantidad: <?php echo $item['quantity']; ?></div>
                        </div>
                        
                        <div class="item-price">
                            <?php echo formatPrice($item['subtotal']); ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <div>
                <div class="order-section" style="margin-bottom: 24px;">
                    <h2 class="section-title">Resumen</h2>
                    <div class="info-row">
                        <span class="info-label">Subtotal</span>
                        <span class="info-value"><?php echo formatPrice($order['subtotal']); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Envío</span>
                        <span class="info-value">
                            <?php echo $order['shipping_cost'] > 0 ? formatPrice($order['shipping_cost']) : 'Gratis'; ?>
                        </span>
                    </div>
                    <?php if ($order['tax'] > 0): ?>
                    <div class="info-row">
                        <span class="info-label">IVA</span>
                        <span class="info-value"><?php echo formatPrice($order['tax']); ?></span>
                    </div>
                    <?php endif; ?>
                    <div class="total-row">
                        <span class="total-label">Total</span>
                        <span class="total-value"><?php echo formatPrice($order['total']); ?></span>
                    </div>
                </div>
                
                <div class="order-section" style="margin-bottom: 24px;">
                    <h2 class="section-title">Información de Envío</h2>
                    <div class="info-row">
                        <span class="info-label">Dirección</span>
                        <span class="info-value" style="text-align: right;">
                            <?php echo nl2br(e($order['shipping_address'])); ?>
                        </span>
                    </div>
                    <?php if ($order['customer_phone']): ?>
                    <div class="info-row">
                        <span class="info-label">Teléfono</span>
                        <span class="info-value"><?php echo e($order['customer_phone']); ?></span>
                    </div>
                    <?php endif; ?>
                </div>
                
                <div class="order-section">
                    <h2 class="section-title">Método de Pago</h2>
                    <div class="info-row">
                        <span class="info-label">Método</span>
                        <span class="info-value">
                            <?php
                            $paymentMethods = [
                                'efectivo' => 'Efectivo',
                                'transferencia' => 'Transferencia',
                                'mercadopago' => 'MercadoPago'
                            ];
                            echo $paymentMethods[$order['payment_method']] ?? $order['payment_method'];
                            ?>
                        </span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Estado</span>
                        <span class="info-value">
                            <?php
                            $paymentStatuses = [
                                'pending' => 'Pendiente',
                                'paid' => 'Pagado',
                                'failed' => 'Fallido',
                                'processing' => 'Procesando'
                            ];
                            echo $paymentStatuses[$order['payment_status']] ?? $order['payment_status'];
                            ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>
