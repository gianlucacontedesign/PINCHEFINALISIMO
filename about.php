<?php
require_once 'config/config.php';
$pageTitle = 'Sobre Nosotros';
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
        .about-hero {
            background: linear-gradient(135deg, #6b46c1 0%, #9333ea 100%);
            color: white;
            padding: 80px 20px;
            text-align: center;
        }
        .about-hero h1 {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 1rem;
        }
        .about-hero p {
            font-size: 1.25rem;
            max-width: 700px;
            margin: 0 auto;
            opacity: 0.95;
        }
        .about-section {
            max-width: 1200px;
            margin: 0 auto;
            padding: 60px 20px;
        }
        .about-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 40px;
            margin-top: 40px;
        }
        .about-card {
            background: white;
            border-radius: 16px;
            padding: 32px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            border: 1px solid #e5e7eb;
        }
        .about-card-icon {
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
        .about-card h3 {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 12px;
            color: #111827;
        }
        .about-card p {
            color: #6b7280;
            line-height: 1.6;
        }
        .stats-section {
            background: #f9fafb;
            padding: 60px 20px;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 40px;
            max-width: 1200px;
            margin: 0 auto;
            text-align: center;
        }
        .stat-item h2 {
            font-size: 3rem;
            font-weight: 800;
            color: #6b46c1;
            margin-bottom: 8px;
        }
        .stat-item p {
            color: #6b7280;
            font-size: 1.125rem;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="about-hero">
        <h1>Sobre Pinche Supplies</h1>
        <p>Tu proveedor de confianza en insumos profesionales para tatuajes. Calidad, experiencia y compromiso con tu arte.</p>
    </div>
    
    <section class="about-section">
        <h2 style="font-size: 2.5rem; font-weight: 800; text-align: center; margin-bottom: 20px;">¿Quiénes Somos?</h2>
        <p style="text-align: center; color: #6b7280; font-size: 1.125rem; max-width: 800px; margin: 0 auto 60px;">
            Somos una empresa dedicada a proveer los mejores insumos y equipamiento para profesionales del tatuaje. 
            Con años de experiencia en el rubro, entendemos las necesidades de los artistas y ofrecemos productos de la más alta calidad.
        </p>
        
        <div class="about-grid">
            <div class="about-card">
                <div class="about-card-icon">🎯</div>
                <h3>Nuestra Misión</h3>
                <p>Proveer a los artistas del tatuaje con los mejores insumos y equipamiento, garantizando calidad, seguridad y confiabilidad en cada producto que ofrecemos.</p>
            </div>
            
            <div class="about-card">
                <div class="about-card-icon">👁️</div>
                <h3>Nuestra Visión</h3>
                <p>Ser el proveedor líder en Argentina, reconocidos por nuestra excelencia en servicio, variedad de productos y compromiso con la comunidad del tatuaje.</p>
            </div>
            
            <div class="about-card">
                <div class="about-card-icon">💎</div>
                <h3>Nuestros Valores</h3>
                <p>Calidad sin compromisos, atención personalizada, precios justos y un compromiso genuino con el crecimiento y éxito de nuestros clientes.</p>
            </div>
        </div>
    </section>
    
    <section class="stats-section">
        <div class="stats-grid">
            <div class="stat-item">
                <h2>5+</h2>
                <p>Años de Experiencia</p>
            </div>
            <div class="stat-item">
                <h2>500+</h2>
                <p>Productos Disponibles</p>
            </div>
            <div class="stat-item">
                <h2>1000+</h2>
                <p>Clientes Satisfechos</p>
            </div>
            <div class="stat-item">
                <h2>24/7</h2>
                <p>Atención al Cliente</p>
            </div>
        </div>
    </section>
    
    <section class="about-section">
        <h2 style="font-size: 2.5rem; font-weight: 800; text-align: center; margin-bottom: 40px;">¿Por Qué Elegirnos?</h2>
        
        <div class="about-grid">
            <div class="about-card">
                <div class="about-card-icon">✅</div>
                <h3>Productos Certificados</h3>
                <p>Todos nuestros productos cumplen con las normativas sanitarias y de seguridad más exigentes del mercado.</p>
            </div>
            
            <div class="about-card">
                <div class="about-card-icon">🚚</div>
                <h3>Envíos a Todo el País</h3>
                <p>Llegamos a todos los rincones de Argentina con envíos rápidos y seguros. Tu pedido en tus manos en tiempo récord.</p>
            </div>
            
            <div class="about-card">
                <div class="about-card-icon">💳</div>
                <h3>Múltiples Formas de Pago</h3>
                <p>Aceptamos todas las tarjetas y transferencias bancarias para que puedas equiparte sin preocupaciones.</p>
            </div>
            
            <div class="about-card">
                <div class="about-card-icon">🎓</div>
                <h3>Asesoramiento Profesional</h3>
                <p>Nuestro equipo está capacitado para ayudarte a elegir los productos ideales según tus necesidades específicas.</p>
            </div>
            
            <div class="about-card">
                <div class="about-card-icon">🔄</div>
                <h3>Garantía de Satisfacción</h3>
                <p>Si no estás conforme con tu compra, te ofrecemos cambios y devoluciones sin complicaciones.</p>
            </div>
            
            <div class="about-card">
                <div class="about-card-icon">📱</div>
                <h3>Atención Personalizada</h3>
                <p>Contactanos por WhatsApp, email o teléfono. Estamos para ayudarte en lo que necesites.</p>
            </div>
        </div>
    </section>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>
