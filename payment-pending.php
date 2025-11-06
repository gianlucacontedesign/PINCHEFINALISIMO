<?php
require_once __DIR__ . '/config/config.php';

$externalReference = $_GET['external_reference'] ?? null;
$pageTitle = 'Pago Pendiente';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="<?php echo ASSETS_URL; ?>/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <section class="section">
        <div class="container" style="max-width: 600px; text-align: center; padding: 4rem 2rem;">
            <div style="width: 100px; height: 100px; background: #f59e0b; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 2rem; font-size: 3rem; color: white;">
                ⏱
            </div>
            
            <h1 style="font-size: 2rem; font-weight: 800; color: #111827; margin-bottom: 1rem;">
                Pago Pendiente
            </h1>
            
            <p style="color: #6b7280; font-size: 1.125rem; margin-bottom: 2rem;">
                Tu pago está siendo procesado. Te notificaremos por email cuando se confirme.
            </p>
            
            <?php if ($externalReference): ?>
            <div style="background: #f9fafb; border-radius: 12px; padding: 1.5rem; margin-bottom: 2rem;">
                <p style="color: #6b7280; font-size: 0.875rem; margin-bottom: 0.5rem;">Número de Orden</p>
                <p style="font-size: 1.5rem; font-weight: 700; color: #6b46c1;"><?php echo e($externalReference); ?></p>
            </div>
            <?php endif; ?>
            
            <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                <a href="<?php echo SITE_URL; ?>/account.php?tab=orders" class="btn btn-primary btn-lg">
                    Ver Mis Pedidos
                </a>
                <a href="<?php echo SITE_URL; ?>" class="btn btn-outline btn-lg">
                    Volver al Inicio
                </a>
            </div>
        </div>
    </section>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>
