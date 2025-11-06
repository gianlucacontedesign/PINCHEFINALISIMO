<?php
require_once __DIR__ . '/config/config.php';

$cart = new Cart();
$cartItems = $cart->getItems();
$totals = $cart->getTotal();

$pageTitle = 'Checkout | ' . SITE_NAME;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($pageTitle); ?></title>
    <link rel="stylesheet" href="<?php echo ASSETS_URL; ?>/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <section class="section">
        <div class="container">
            <h1 class="section-title">Finalizar Compra</h1>
            
            <?php if (empty($cartItems)): ?>
                <div style="text-align: center; padding: 4rem 0;">
                    <div style="font-size: 4rem; margin-bottom: 1rem;">🛒</div>
                    <h2 style="font-size: 1.5rem; font-weight: 700; color: #404040; margin-bottom: 1rem;">
                        Tu carrito está vacío
                    </h2>
                    <p style="color: #737373; margin-bottom: 2rem;">
                        No puedes proceder al checkout sin productos en el carrito.
                    </p>
                    <a href="<?php echo SITE_URL; ?>/category.php" class="btn btn-primary btn-lg">
                        Ver Productos
                    </a>
                </div>
            <?php else: ?>
                <form method="POST" action="<?php echo SITE_URL; ?>/procesar-compra.php" id="checkout-form">
                    <!-- Agregando token CSRF -->
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                    
                    <div style="display: grid; grid-template-columns: 1fr 400px; gap: 2rem;">
                        <div>
                            <!-- Información del Cliente -->
                            <div style="background: white; border: 1px solid #d4d4d4; border-radius: 0.75rem; padding: 2rem; margin-bottom: 1.5rem;">
                                <h2 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 1.5rem;">Información Personal</h2>
                                
                                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                                    <div>
                                        <label for="nombre" style="display: block; font-weight: 600; margin-bottom: 0.5rem;">Nombre Completo *</label>
                                        <input type="text" 
                                               class="form-input" 
                                               id="nombre" 
                                               name="nombre" 
                                               required
                                               style="width: 100%; padding: 0.75rem; border: 1px solid #d4d4d4; border-radius: 0.5rem;">
                                    </div>
                                    <div>
                                        <label for="email" style="display: block; font-weight: 600; margin-bottom: 0.5rem;">Email *</label>
                                        <input type="email" 
                                               class="form-input" 
                                               id="email" 
                                               name="email" 
                                               required
                                               style="width: 100%; padding: 0.75rem; border: 1px solid #d4d4d4; border-radius: 0.5rem;">
                                    </div>
                                </div>
                                
                                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                                    <div>
                                        <label for="telefono" style="display: block; font-weight: 600; margin-bottom: 0.5rem;">Teléfono *</label>
                                        <input type="tel" 
                                               class="form-input" 
                                               id="telefono" 
                                               name="telefono" 
                                               required
                                               style="width: 100%; padding: 0.75rem; border: 1px solid #d4d4d4; border-radius: 0.5rem;">
                                    </div>
                                    <div>
                                        <label for="ciudad" style="display: block; font-weight: 600; margin-bottom: 0.5rem;">Ciudad *</label>
                                        <input type="text" 
                                               class="form-input" 
                                               id="ciudad" 
                                               name="ciudad" 
                                               required
                                               style="width: 100%; padding: 0.75rem; border: 1px solid #d4d4d4; border-radius: 0.5rem;">
                                    </div>
                                </div>
                                
                                <div>
                                    <label for="direccion" style="display: block; font-weight: 600; margin-bottom: 0.5rem;">Dirección de Envío *</label>
                                    <textarea class="form-input" 
                                              id="direccion" 
                                              name="direccion" 
                                              rows="3" 
                                              required
                                              style="width: 100%; padding: 0.75rem; border: 1px solid #d4d4d4; border-radius: 0.5rem;"></textarea>
                                </div>
                            </div>
                            
                            <!-- Método de Pago -->
                            <div style="background: white; border: 1px solid #d4d4d4; border-radius: 0.75rem; padding: 2rem;">
                                <h2 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 1.5rem;">Método de Pago</h2>
                                
                                <div style="margin-bottom: 1rem;">
                                    <label style="display: flex; align-items: center; padding: 1rem; border: 2px solid #d4d4d4; border-radius: 0.5rem; cursor: pointer;">
                                        <input type="radio" name="metodo_pago" value="efectivo" checked style="margin-right: 0.75rem;">
                                        <span style="font-weight: 600;">💵 Efectivo contra entrega</span>
                                    </label>
                                </div>
                                
                                <div style="margin-bottom: 1rem;">
                                    <label style="display: flex; align-items: center; padding: 1rem; border: 2px solid #d4d4d4; border-radius: 0.5rem; cursor: pointer;">
                                        <input type="radio" name="metodo_pago" value="transferencia" style="margin-right: 0.75rem;">
                                        <span style="font-weight: 600;">🏦 Transferencia bancaria</span>
                                    </label>
                                </div>
                                
                                <div>
                                    <label style="display: flex; align-items: center; padding: 1rem; border: 2px solid #d4d4d4; border-radius: 0.5rem; cursor: pointer;">
                                        <input type="radio" name="metodo_pago" value="mercadopago" style="margin-right: 0.75rem;">
                                        <span style="font-weight: 600;">💳 MercadoPago</span>
                                    </label>
                                </div>
                                
                                <div style="margin-top: 1rem;">
                                    <label for="notas" style="display: block; font-weight: 600; margin-bottom: 0.5rem;">Notas del pedido (opcional)</label>
                                    <textarea class="form-input" 
                                              id="notas" 
                                              name="notas" 
                                              rows="3" 
                                              placeholder="Instrucciones especiales para la entrega..."
                                              style="width: 100%; padding: 0.75rem; border: 1px solid #d4d4d4; border-radius: 0.5rem;"></textarea>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Resumen del Pedido -->
                        <div>
                            <div style="background: #f5f5f5; border-radius: 0.75rem; padding: 2rem; position: sticky; top: 100px;">
                                <h2 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 1.5rem;">Resumen del Pedido</h2>
                                
                                <div style="max-height: 300px; overflow-y: auto; margin-bottom: 1.5rem;">
                                    <?php foreach ($cartItems as $item): ?>
                                    <div style="display: flex; justify-content: space-between; margin-bottom: 1rem; padding-bottom: 1rem; border-bottom: 1px solid #d4d4d4;">
                                        <div style="flex: 1;">
                                            <p style="font-weight: 600; margin-bottom: 0.25rem;"><?php echo e($item['name']); ?></p>
                                            <p style="color: #737373; font-size: 0.875rem;">
                                                <?php echo $item['quantity']; ?> x <?php echo formatPrice($item['price']); ?>
                                            </p>
                                        </div>
                                        <div style="font-weight: 700;">
                                            <?php echo formatPrice($item['subtotal']); ?>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                                
                                <div style="border-top: 2px solid #d4d4d4; padding-top: 1rem; margin-bottom: 1rem;">
                                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                                        <span>Subtotal:</span>
                                        <span style="font-weight: 600;"><?php echo formatPrice($totals['subtotal']); ?></span>
                                    </div>
                                    
                                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                                        <span>Envío:</span>
                                        <span style="font-weight: 600;">
                                            <?php echo $totals['shipping'] > 0 ? formatPrice($totals['shipping']) : 'Gratis'; ?>
                                        </span>
                                    </div>
                                    
                                    <?php if ($totals['tax'] > 0): ?>
                                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                                        <span>IVA (<?php echo getSetting('tax_rate', 21); ?>%):</span>
                                        <span style="font-weight: 600;"><?php echo formatPrice($totals['tax']); ?></span>
                                    </div>
                                    <?php endif; ?>
                                </div>
                                
                                <div style="display: flex; justify-content: space-between; margin-bottom: 1.5rem; padding: 1rem; background: white; border-radius: 0.5rem;">
                                    <span style="font-size: 1.25rem; font-weight: 700;">Total:</span>
                                    <span style="font-size: 1.5rem; font-weight: 800; color: #6b46c1;">
                                        <?php echo formatPrice($totals['total']); ?>
                                    </span>
                                </div>
                                
                                <button type="submit" class="btn btn-primary btn-full btn-lg" style="margin-bottom: 1rem;">
                                    Confirmar Pedido
                                </button>
                                
                                <a href="<?php echo SITE_URL; ?>/cart.php" class="btn btn-outline btn-full">
                                    Volver al Carrito
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </section>
    
    <?php include 'includes/footer.php'; ?>
    
    <script src="<?php echo ASSETS_URL; ?>/js/main.js"></script>
</body>
</html>
