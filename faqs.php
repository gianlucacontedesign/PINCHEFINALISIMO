<?php
require_once 'config/config.php';
$pageTitle = 'Preguntas Frecuentes';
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
        .faq-hero {
            background: linear-gradient(135deg, #6b46c1 0%, #9333ea 100%);
            color: white;
            padding: 80px 20px;
            text-align: center;
        }
        .faq-hero h1 {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 1rem;
        }
        .faq-hero p {
            font-size: 1.25rem;
            max-width: 700px;
            margin: 0 auto;
            opacity: 0.95;
        }
        .faq-section {
            max-width: 900px;
            margin: 0 auto;
            padding: 60px 20px;
        }
        .faq-categories {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 60px;
        }
        .faq-category-card {
            background: white;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            padding: 24px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .faq-category-card:hover {
            border-color: #6b46c1;
            transform: translateY(-4px);
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);
        }
        .faq-category-icon {
            font-size: 3rem;
            margin-bottom: 12px;
        }
        .faq-category-title {
            font-size: 1.125rem;
            font-weight: 700;
            color: #111827;
        }
        .faq-item {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            margin-bottom: 16px;
            overflow: hidden;
        }
        .faq-question {
            width: 100%;
            padding: 24px;
            background: none;
            border: none;
            text-align: left;
            font-size: 1.125rem;
            font-weight: 600;
            color: #111827;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: background 0.2s;
        }
        .faq-question:hover {
            background: #f9fafb;
        }
        .faq-question::after {
            content: "+";
            font-size: 1.5rem;
            font-weight: 700;
            color: #6b46c1;
            transition: transform 0.3s;
        }
        .faq-item.active .faq-question::after {
            transform: rotate(45deg);
        }
        .faq-answer {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
        }
        .faq-answer-content {
            padding: 0 24px 24px;
            color: #6b7280;
            line-height: 1.6;
        }
        .faq-item.active .faq-answer {
            max-height: 500px;
        }
        @media (max-width: 768px) {
            .faq-hero h1 {
                font-size: 2rem;
            }
            .faq-categories {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="faq-hero">
        <h1>Preguntas Frecuentes</h1>
        <p>Encontrá respuestas a las preguntas más comunes sobre nuestros productos y servicios</p>
    </div>
    
    <section class="faq-section">
        <div class="faq-categories">
            <div class="faq-category-card">
                <div class="faq-category-icon">📦</div>
                <div class="faq-category-title">Envíos</div>
            </div>
            <div class="faq-category-card">
                <div class="faq-category-icon">💳</div>
                <div class="faq-category-title">Pagos</div>
            </div>
            <div class="faq-category-card">
                <div class="faq-category-icon">🛍️</div>
                <div class="faq-category-title">Productos</div>
            </div>
        </div>
        
        <h2 style="font-size: 2rem; font-weight: 800; margin-bottom: 32px;">Envíos y Entregas</h2>
        
        <div class="faq-item">
            <button class="faq-question">
                ¿Hacen envíos a todo el país?
            </button>
            <div class="faq-answer">
                <div class="faq-answer-content">
                    Sí, realizamos envíos a todo el territorio argentino a través de correos confiables. Los tiempos de entrega varían según la zona: CABA y GBA 24-48hs, interior del país 3-7 días hábiles.
                </div>
            </div>
        </div>
        
        <div class="faq-item">
            <button class="faq-question">
                ¿Cuánto cuesta el envío?
            </button>
            <div class="faq-answer">
                <div class="faq-answer-content">
                    El costo de envío se calcula automáticamente según tu ubicación y el peso del pedido. Ofrecemos envío gratis en compras superiores a $50.000 en CABA y GBA.
                </div>
            </div>
        </div>
        
        <div class="faq-item">
            <button class="faq-question">
                ¿Puedo retirar mi pedido personalmente?
            </button>
            <div class="faq-answer">
                <div class="faq-answer-content">
                    Sí, podés retirar tu pedido en nuestro local sin cargo adicional. Coordiná previamente por WhatsApp para asegurarte de que tu pedido esté listo.
                </div>
            </div>
        </div>
        
        <h2 style="font-size: 2rem; font-weight: 800; margin: 48px 0 32px;">Pagos y Facturación</h2>
        
        <div class="faq-item">
            <button class="faq-question">
                ¿Qué medios de pago aceptan?
            </button>
            <div class="faq-answer">
                <div class="faq-answer-content">
                    Aceptamos todas las tarjetas de crédito y débito, transferencias bancarias y efectivo en retiros personales. También trabajamos con Mercado Pago para mayor seguridad.
                </div>
            </div>
        </div>
        
        <div class="faq-item">
            <button class="faq-question">
                ¿Puedo pagar en cuotas?
            </button>
            <div class="faq-answer">
                <div class="faq-answer-content">
                    Sí, aceptamos pagos en cuotas con tarjetas de crédito a través de Mercado Pago. Las cuotas disponibles dependen de tu banco emisor.
                </div>
            </div>
        </div>
        
        <div class="faq-item">
            <button class="faq-question">
                ¿Emiten factura?
            </button>
            <div class="faq-answer">
                <div class="faq-answer-content">
                    Sí, emitimos factura A o B según corresponda. Indicá tus datos de facturación al momento de realizar la compra.
                </div>
            </div>
        </div>
        
        <h2 style="font-size: 2rem; font-weight: 800; margin: 48px 0 32px;">Productos y Stock</h2>
        
        <div class="faq-item">
            <button class="faq-question">
                ¿Los productos son originales?
            </button>
            <div class="faq-answer">
                <div class="faq-answer-content">
                    Todos nuestros productos son 100% originales y certificados. Trabajamos directamente con distribuidores oficiales y marcas reconocidas internacionalmente.
                </div>
            </div>
        </div>
        
        <div class="faq-item">
            <button class="faq-question">
                ¿Qué hago si un producto no tiene stock?
            </button>
            <div class="faq-answer">
                <div class="faq-answer-content">
                    Podés contactarnos por WhatsApp para consultar cuándo volverá a estar disponible. En muchos casos podemos conseguir el producto en pocos días.
                </div>
            </div>
        </div>
        
        <div class="faq-item">
            <button class="faq-question">
                ¿Tienen garantía los productos?
            </button>
            <div class="faq-answer">
                <div class="faq-answer-content">
                    Sí, todos nuestros productos tienen garantía del fabricante. Los plazos varían según el tipo de producto. Consultanos para más detalles.
                </div>
            </div>
        </div>
        
        <div class="faq-item">
            <button class="faq-question">
                ¿Puedo cambiar o devolver un producto?
            </button>
            <div class="faq-answer">
                <div class="faq-answer-content">
                    Sí, aceptamos cambios y devoluciones dentro de los 10 días de recibido el producto, siempre que esté en su empaque original y sin uso. Los gastos de envío corren por cuenta del cliente.
                </div>
            </div>
        </div>
        
        <div style="background: #f9fafb; border-radius: 12px; padding: 32px; text-align: center; margin-top: 60px;">
            <h3 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 12px;">¿No encontraste tu respuesta?</h3>
            <p style="color: #6b7280; margin-bottom: 24px;">Contactanos y te ayudamos con lo que necesites</p>
            <a href="https://wa.me/5411<?php echo str_replace(['+', ' ', '-'], '', '44453299'); ?>" 
               class="btn btn-primary btn-lg" target="_blank">
                Contactar por WhatsApp
            </a>
        </div>
    </section>
    
    <?php include 'includes/footer.php'; ?>
    
    <script>
        document.querySelectorAll('.faq-question').forEach(button => {
            button.addEventListener('click', () => {
                const faqItem = button.parentElement;
                const isActive = faqItem.classList.contains('active');
                
                // Cerrar todos los items
                document.querySelectorAll('.faq-item').forEach(item => {
                    item.classList.remove('active');
                });
                
                // Abrir el clickeado si no estaba activo
                if (!isActive) {
                    faqItem.classList.add('active');
                }
            });
        });
    </script>
</body>
</html>
