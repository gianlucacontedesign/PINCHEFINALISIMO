<?php
require_once __DIR__ . '/config/config.php';

$categoryModel = new Category();
$productModel = new Product();
$cart = new Cart();

// Obtener productos destacados y nuevos
$featuredProducts = $productModel->getAll([
    'active_only' => true,
    'featured_only' => true,
    'limit' => 8
]);

$newProducts = $productModel->getAll([
    'active_only' => true,
    'new_only' => true,
    'limit' => 8
]);

// Obtener categorías principales
$categories = $categoryModel->getParentCategories();

$pageTitle = SITE_NAME . ' - Insumos Profesionales para Tatuajes';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($pageTitle); ?></title>
    <meta name="description" content="Pinche Supplies - Insumos profesionales para tatuajes. Los mejores productos al mejor precio con envíos a todo el país.">
    <link rel="stylesheet" href="<?php echo ASSETS_URL; ?>/css/style.css">
    <link rel="stylesheet" href="assets/css/carousel-optimizado.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <!-- Hero Carousel - Estilo Rosa Monkey -->
    <section class="hero-carousel">
        <div class="carousel-container">
            <!-- Slide 1 -->
            <div class="carousel-slide active">
                <div class="carousel-content">
                    <div class="container">
                        <div class="carousel-text">
                            <h1 class="carousel-title">Insumos Profesionales para Tatuajes</h1>
                            <p class="carousel-subtitle">Calidad, confianza y experiencia en cada producto</p>
                            <div class="carousel-actions">
                                <a href="<?php echo SITE_URL; ?>/category.php" class="btn btn-primary btn-lg">
                                    Ver Productos
                                </a>
                                <a href="<?php echo SITE_URL; ?>/about.php" class="btn btn-outline-white btn-lg">
                                    Conocer Más
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="carousel-bg">
                    <!-- Imagen optimizada con medidas exactas 1920x800px -->
                    <img src="assets/images/carrousel/carrousel.webp" 
                         alt="Insumos profesionales para tatuajes" 
                         width="1920" 
                         height="800"
                         loading="eager">
                    <div class="gradient-overlay"></div>
                </div>
            </div>
            
            <!-- Slide 3 -->
            <div class="carousel-slide">
                <div class="carousel-content">
                    <div class="container">
                        <div class="carousel-text">
                            <h1 class="carousel-title">Envíos a Todo el País</h1>
                            <p class="carousel-subtitle">Recibí tus productos en la puerta de tu casa</p>
                            <div class="carousel-actions">
                                <a href="<?php echo SITE_URL; ?>/shipping.php" class="btn btn-primary btn-lg">
                                    Ver Zonas de Envío
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="carousel-bg" style="background: linear-gradient(135deg, #6b46c1 0%, #8b5cf6 100%);"></div>
            </div>
        </div>
        
        <!-- Carousel Controls -->
        <button class="carousel-control prev" onclick="changeSlide(-1)">❮</button>
        <button class="carousel-control next" onclick="changeSlide(1)">❯</button>
        
        <!-- Carousel Indicators - Actualizado a 2 slides -->
        <div class="carousel-indicators">
            <button class="indicator active" onclick="goToSlide(0)"></button>
            <button class="indicator" onclick="goToSlide(1)"></button>
        </div>
    </section>
    
    <!-- Categorías con Imágenes -->
    <?php if (!empty($categories)): ?>
    <section class="section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Categorías Principales</h2>
                <p class="section-subtitle">Encontrá todo lo que necesitás organizado por categorías</p>
            </div>
            <div class="categories-grid">
                <?php foreach ($categories as $category): ?>
                <a href="<?php echo SITE_URL; ?>/category.php?slug=<?php echo e($category['slug']); ?>" class="category-card-modern">
                    <div class="category-image-wrapper">
                        <?php if (!empty($category['image'])): ?>
                            <!-- Imágenes de categoría optimizadas 400x400px -->
                            <img src="<?php echo SITE_URL; ?>/<?php echo e($category['image']); ?>" 
                                 alt="<?php echo e($category['name']); ?>"
                                 class="category-image"
                                 width="400"
                                 height="400"
                                 loading="lazy">
                        <?php else: ?>
                            <div class="category-placeholder" style="background-image: url('data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22400%22 height=%22400%22%3E%3Crect fill=%22%23f3f4f6%22 width=%22400%22 height=%22400%22/%3E%3C/svg%3E');">
                                <span class="category-icon">🏷️</span>
                            </div>
                        <?php endif; ?>
                        <div class="category-overlay">
                            <h3 class="category-name"><?php echo e($category['name']); ?></h3>
                            <?php if ($category['description']): ?>
                            <p class="category-desc"><?php echo e(substr($category['description'], 0, 60)); ?>...</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>
    
    <!-- Productos Destacados -->
    <?php if (!empty($featuredProducts)): ?>
    <section class="section section-gray">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Productos Destacados</h2>
                <p class="section-subtitle">Los productos más populares y preferidos por nuestros clientes</p>
            </div>
            <div class="products-grid">
                <?php foreach ($featuredProducts as $product): ?>
                    <?php include 'includes/product-card.php'; ?>
                <?php endforeach; ?>
            </div>
            <div class="section-footer">
                <a href="<?php echo SITE_URL; ?>/category.php" class="btn btn-outline-primary btn-lg">
                    Ver Todos los Productos
                </a>
            </div>
        </div>
    </section>
    <?php endif; ?>
    
    <!-- Beneficios - Removido beneficio de 6 cuotas -->
    <section class="section">
        <div class="container">
            <div class="benefits-grid">
                <div class="benefit-card">
                    <div class="benefit-icon">🚚</div>
                    <h3 class="benefit-title">Envíos a Todo el País</h3>
                    <p class="benefit-text">Llegamos a todo el territorio nacional</p>
                </div>
                <div class="benefit-card">
                    <div class="benefit-icon">💳</div>
                    <h3 class="benefit-title">Múltiples Medios de Pago</h3>
                    <p class="benefit-text">Aceptamos todas las tarjetas y transferencias</p>
                </div>
                <div class="benefit-card">
                    <div class="benefit-icon">🔒</div>
                    <h3 class="benefit-title">Compra Segura</h3>
                    <p class="benefit-text">Tus datos están protegidos</p>
                </div>
                <div class="benefit-card">
                    <div class="benefit-icon">📱</div>
                    <h3 class="benefit-title">Atención Personalizada</h3>
                    <p class="benefit-text">Estamos para ayudarte por WhatsApp</p>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Novedades -->
    <?php if (!empty($newProducts)): ?>
    <section class="section section-gray">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Novedades</h2>
                <p class="section-subtitle">Los últimos productos que llegaron a nuestro catálogo</p>
            </div>
            <div class="products-grid">
                <?php foreach ($newProducts as $product): ?>
                    <?php include 'includes/product-card.php'; ?>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>
    
    <!-- Call to Action -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-content">
                <h2 class="cta-title">¿Necesitás Ayuda o Asesoramiento?</h2>
                <p class="cta-text">Nuestro equipo está disponible para ayudarte en lo que necesites</p>
                <div class="cta-actions">
                    <a href="https://wa.me/<?php echo str_replace(['+', ' ', '-'], '', getSetting('site_phone', '')); ?>" 
                       class="btn btn-white btn-lg" target="_blank">
                        📱 Contactar por WhatsApp
                    </a>
                    <a href="tel:<?php echo e(getSetting('site_phone', '')); ?>" class="btn btn-outline-white btn-lg">
                        📞 Llamar Ahora
                    </a>
                </div>
            </div>
        </div>
    </section>
    
    <?php include 'includes/footer.php'; ?>
    
    <script src="<?php echo ASSETS_URL; ?>/js/carousel.js"></script>
    <?php include 'includes/scripts.php'; ?>
</body>
</html>
