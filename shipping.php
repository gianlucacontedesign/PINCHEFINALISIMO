<?php
require_once 'config/config.php';
$pageTitle = 'Envíos';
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
        .shipping-hero {
            background: linear-gradient(135deg, #6b46c1 0%, #9333ea 100%);
            color: white;
            padding: 80px 20px;
            text-align: center;
        }
        .shipping-hero h1 {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 1rem;
        }
        .shipping-hero p {
            font-size: 1.25rem;
            max-width: 700px;
            margin: 0 auto;
            opacity: 0.95;
        }
        .shipping-section {
            max-width: 1200px;
            margin: 0 auto;
            padding: 60px 20px;
        }
        .shipping-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }
        .shipping-card {
            background: white;
            border-radius: 16px;
            padding: 32px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            border: 2px solid #e5e7eb;
            transition: all 0.3s ease;
        }
        .shipping-card:hover {
            border-color: #6b46c1;
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1);
        }
        .shipping-card-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #6b46c1 0%, #9333ea 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            font-size: 28px;
        }
        .shipping-card h3 {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 12px;
            color: #111827;
        }
        .shipping-card p {
            color: #6b7280;
            line-height: 1.6;
            margin-bottom: 16px;
        }
        .shipping-card-detail {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-top: 1px solid #e5e7eb;
        }
        .shipping-card-detail-label {
            color: #6b7280;
            font-size: 0.875rem;
        }
        .shipping-card-detail-value {
            font-weight: 700;
            color: #111827;
        }
        .zones-table {
            width: 100%;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            margin-top: 40px;
        }
        .zones-table th {
            background: #f9fafb;
            padding: 16px;
            text-align: left;
            font-weight: 700;
            color: #111827;
            border-bottom: 2px solid #e5e7eb;
        }
        .zones-table td {
            padding: 16px;
            border-bottom: 1px solid #e5e7eb;
            color: #374151;
        }
        .zones-table tr:last-child td {
            border-bottom: none;
        }
        .info-box {
            background: #dbeafe;
            border-left: 4px solid #3b82f6;
            border-radius: 8px;
            padding: 20px;
            margin: 40px 0;
        }
        .info-box-title {
            font-weight: 700;
            color: #1e40af;
            margin-bottom: 8px;
        }
        .info-box-text {
            color: #1e3a8a;
            line-height: 1.6;
        }
        @media (max-width: 768px) {
            .shipping-hero h1 {
                font-size: 2rem;
            }
            .shipping-grid {
                grid-template-columns: 1fr;
            }
            .zones-table {
                font-size: 0.875rem;
            }
            .zones-table th,
            .zones-table td {
                padding: 12px 8px;
            }
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="shipping-hero">
        <h1>Envíos a Todo el País</h1>
        <p>Recibí tus productos en la puerta de tu casa de forma rápida y segura</p>
    </div>
    
    <section class="shipping-section">
        <h2 style="font-size: 2.5rem; font-weight: 800; text-align: center; margin-bottom: 20px;">Métodos de Envío</h2>
        <p style="text-align: center; color: #6b7280; font-size: 1.125rem; max-width: 800px; margin: 0 auto;">
            Trabajamos con los mejores correos para garantizar que tu pedido llegue en perfectas condiciones
        </p>
        
        <div class="shipping-grid">
            <div class="shipping-card">
                <div class="shipping-card-icon">🚚</div>
                <h3>Envío Estándar</h3>
                <p>Ideal para pedidos sin urgencia. Entrega en sucursal del correo o a domicilio.</p>
                <div class="shipping-card-detail">
                    <span class="shipping-card-detail-label">CABA y GBA</span>
                    <span class="shipping-card-detail-value">3-5 días</span>
                </div>
                <div class="shipping-card-detail">
                    <span class="shipping-card-detail-label">Interior</span>
                    <span class="shipping-card-detail-value">5-10 días</span>
                </div>
                <div class="shipping-card-detail">
                    <span class="shipping-card-detail-label">Costo</span>
                    <span class="shipping-card-detail-value">Desde $3.500</span>
                </div>
            </div>
            
            <div class="shipping-card">
                <div class="shipping-card-icon">⚡</div>
                <h3>Envío Express</h3>
                <p>Para cuando necesitás tu pedido urgente. Entrega prioritaria a domicilio.</p>
                <div class="shipping-card-detail">
                    <span class="shipping-card-detail-label">CABA y GBA</span>
                    <span class="shipping-card-detail-value">24-48hs</span>
                </div>
                <div class="shipping-card-detail">
                    <span class="shipping-card-detail-label">Interior</span>
                    <span class="shipping-card-detail-value">3-5 días</span>
                </div>
                <div class="shipping-card-detail">
                    <span class="shipping-card-detail-label">Costo</span>
                    <span class="shipping-card-detail-value">Desde $5.500</span>
                </div>
            </div>
            
            <div class="shipping-card">
                <div class="shipping-card-icon">🏪</div>
                <h3>Retiro en Local</h3>
                <p>Retirá tu pedido en nuestro local sin costo adicional. Coordiná previamente.</p>
                <div class="shipping-card-detail">
                    <span class="shipping-card-detail-label">Disponibilidad</span>
                    <span class="shipping-card-detail-value">24-48hs</span>
                </div>
                <div class="shipping-card-detail">
                    <span class="shipping-card-detail-label">Horario</span>
                    <span class="shipping-card-detail-value">Lun-Vie 9-18hs</span>
                </div>
                <div class="shipping-card-detail">
                    <span class="shipping-card-detail-label">Costo</span>
                    <span class="shipping-card-detail-value">GRATIS</span>
                </div>
            </div>
        </div>
        
        <div class="info-box">
            <div class="info-box-title">Envío Gratis</div>
            <div class="info-box-text">
                Disfrutá de envío gratis en compras superiores a $50.000 para CABA y GBA. 
                Para el interior del país, envío gratis en compras superiores a $80.000.
            </div>
        </div>
        
        <h2 style="font-size: 2.5rem; font-weight: 800; text-align: center; margin: 60px 0 20px;">Zonas de Cobertura</h2>
        
        <table class="zones-table">
            <thead>
                <tr>
                    <th>Zona</th>
                    <th>Tiempo de Entrega</th>
                    <th>Costo Aproximado</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>CABA</td>
                    <td>24-48 horas</td>
                    <td>$3.500 - $5.500</td>
                </tr>
                <tr>
                    <td>Gran Buenos Aires</td>
                    <td>2-3 días hábiles</td>
                    <td>$3.800 - $6.000</td>
                </tr>
                <tr>
                    <td>Buenos Aires Interior</td>
                    <td>3-5 días hábiles</td>
                    <td>$4.500 - $7.000</td>
                </tr>
                <tr>
                    <td>Córdoba, Santa Fe, Entre Ríos</td>
                    <td>4-6 días hábiles</td>
                    <td>$5.000 - $8.000</td>
                </tr>
                <tr>
                    <td>Mendoza, San Juan, San Luis</td>
                    <td>5-7 días hábiles</td>
                    <td>$5.500 - $9.000</td>
                </tr>
                <tr>
                    <td>Norte (Salta, Jujuy, Tucumán)</td>
                    <td>5-8 días hábiles</td>
                    <td>$6.000 - $10.000</td>
                </tr>
                <tr>
                    <td>Patagonia</td>
                    <td>7-10 días hábiles</td>
                    <td>$7.000 - $12.000</td>
                </tr>
            </tbody>
        </table>
        
        <div class="info-box" style="background: #fef3c7; border-left-color: #f59e0b; margin-top: 40px;">
            <div class="info-box-title" style="color: #92400e;">Importante</div>
            <div class="info-box-text" style="color: #78350f;">
                Los tiempos de entrega son estimados y pueden variar según la disponibilidad del correo y condiciones climáticas. 
                El costo final del envío se calcula automáticamente al finalizar la compra según tu código postal y el peso del paquete.
            </div>
        </div>
        
        <div style="background: #f9fafb; border-radius: 12px; padding: 40px; text-align: center; margin-top: 60px;">
            <h3 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 12px;">¿Tenés dudas sobre tu envío?</h3>
            <p style="color: #6b7280; margin-bottom: 24px;">Contactanos y te ayudamos a elegir la mejor opción para vos</p>
            <a href="https://wa.me/5411<?php echo str_replace(['+', ' ', '-'], '', '44453299'); ?>" 
               class="btn btn-primary btn-lg" target="_blank">
                Consultar por WhatsApp
            </a>
        </div>
    </section>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>
