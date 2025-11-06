<?php
require_once 'config/config.php';
$pageTitle = 'Capacitaciones';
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
        .training-hero {
            background: linear-gradient(135deg, #6b46c1 0%, #9333ea 100%);
            color: white;
            padding: 80px 20px;
            text-align: center;
        }
        .training-hero h1 {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 1rem;
        }
        .training-hero p {
            font-size: 1.25rem;
            max-width: 700px;
            margin: 0 auto;
            opacity: 0.95;
        }
        .training-section {
            max-width: 1200px;
            margin: 0 auto;
            padding: 60px 20px;
        }
        .training-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }
        .training-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            border: 1px solid #e5e7eb;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .training-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1);
        }
        .training-card-image {
            width: 100%;
            height: 250px;
            background: linear-gradient(135deg, #6b46c1 0%, #9333ea 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4rem;
        }
        .training-card-content {
            padding: 32px;
        }
        .training-card-badge {
            display: inline-block;
            background: #dbeafe;
            color: #1e40af;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 16px;
        }
        .training-card h3 {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 12px;
            color: #111827;
        }
        .training-card p {
            color: #6b7280;
            line-height: 1.6;
            margin-bottom: 20px;
        }
        .training-card-features {
            list-style: none;
            padding: 0;
            margin: 20px 0;
        }
        .training-card-features li {
            padding: 8px 0;
            color: #374151;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .training-card-features li::before {
            content: "✓";
            color: #16a34a;
            font-weight: 700;
            font-size: 1.25rem;
        }
        .training-card-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
        }
        .training-price {
            font-size: 2rem;
            font-weight: 800;
            color: #6b46c1;
        }
        .cta-box {
            background: #f9fafb;
            border-radius: 16px;
            padding: 40px;
            text-align: center;
            margin-top: 60px;
        }
        .cta-box h2 {
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 16px;
        }
        .cta-box p {
            color: #6b7280;
            font-size: 1.125rem;
            margin-bottom: 24px;
        }
        @media (max-width: 768px) {
            .training-hero h1 {
                font-size: 2rem;
            }
            .training-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="training-hero">
        <h1>Capacitaciones Profesionales</h1>
        <p>Formación de calidad para artistas del tatuaje. Aprendé técnicas, seguridad y manejo profesional de equipos.</p>
    </div>
    
    <section class="training-section">
        <h2 style="font-size: 2.5rem; font-weight: 800; text-align: center; margin-bottom: 20px;">Nuestros Cursos</h2>
        <p style="text-align: center; color: #6b7280; font-size: 1.125rem; max-width: 800px; margin: 0 auto;">
            Ofrecemos capacitaciones diseñadas por profesionales con años de experiencia en la industria del tatuaje.
        </p>
        
        <div class="training-grid">
            <div class="training-card">
                <div class="training-card-image">🎨</div>
                <div class="training-card-content">
                    <span class="training-card-badge">Principiante</span>
                    <h3>Introducción al Tatuaje</h3>
                    <p>Curso básico para quienes están comenzando en el mundo del tatuaje. Aprenderás fundamentos, técnicas básicas y seguridad.</p>
                    
                    <ul class="training-card-features">
                        <li>Duración: 4 semanas</li>
                        <li>Modalidad: Presencial</li>
                        <li>Certificado incluido</li>
                        <li>Material de práctica</li>
                    </ul>
                    
                    <div class="training-card-footer">
                        <div class="training-price">Consultar</div>
                        <a href="https://wa.me/5411<?php echo str_replace(['+', ' ', '-'], '', '44453299'); ?>" 
                           class="btn btn-primary" target="_blank">
                            Consultar
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="training-card">
                <div class="training-card-image">⚡</div>
                <div class="training-card-content">
                    <span class="training-card-badge">Intermedio</span>
                    <h3>Técnicas Avanzadas</h3>
                    <p>Perfeccioná tus habilidades con técnicas avanzadas de sombreado, color y realismo.</p>
                    
                    <ul class="training-card-features">
                        <li>Duración: 6 semanas</li>
                        <li>Modalidad: Presencial</li>
                        <li>Certificado incluido</li>
                        <li>Práctica en piel sintética</li>
                    </ul>
                    
                    <div class="training-card-footer">
                        <div class="training-price">Consultar</div>
                        <a href="https://wa.me/5411<?php echo str_replace(['+', ' ', '-'], '', '44453299'); ?>" 
                           class="btn btn-primary" target="_blank">
                            Consultar
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="training-card">
                <div class="training-card-image">🔬</div>
                <div class="training-card-content">
                    <span class="training-card-badge">Especialización</span>
                    <h3>Bioseguridad y Esterilización</h3>
                    <p>Curso especializado en protocolos de bioseguridad, esterilización y manejo seguro de equipos.</p>
                    
                    <ul class="training-card-features">
                        <li>Duración: 2 semanas</li>
                        <li>Modalidad: Presencial</li>
                        <li>Certificado oficial</li>
                        <li>Normativas vigentes</li>
                    </ul>
                    
                    <div class="training-card-footer">
                        <div class="training-price">Consultar</div>
                        <a href="https://wa.me/5411<?php echo str_replace(['+', ' ', '-'], '', '44453299'); ?>" 
                           class="btn btn-primary" target="_blank">
                            Consultar
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="training-card">
                <div class="training-card-image">🖊️</div>
                <div class="training-card-content">
                    <span class="training-card-badge">Especialización</span>
                    <h3>Manejo de Máquinas</h3>
                    <p>Aprendé a configurar, mantener y optimizar el rendimiento de tus máquinas de tatuar.</p>
                    
                    <ul class="training-card-features">
                        <li>Duración: 3 semanas</li>
                        <li>Modalidad: Presencial</li>
                        <li>Certificado incluido</li>
                        <li>Práctica con equipos</li>
                    </ul>
                    
                    <div class="training-card-footer">
                        <div class="training-price">Consultar</div>
                        <a href="https://wa.me/5411<?php echo str_replace(['+', ' ', '-'], '', '44453299'); ?>" 
                           class="btn btn-primary" target="_blank">
                            Consultar
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="training-card">
                <div class="training-card-image">🎭</div>
                <div class="training-card-content">
                    <span class="training-card-badge">Avanzado</span>
                    <h3>Realismo y Retrato</h3>
                    <p>Dominá las técnicas de realismo fotográfico y retrato en tatuaje.</p>
                    
                    <ul class="training-card-features">
                        <li>Duración: 8 semanas</li>
                        <li>Modalidad: Presencial</li>
                        <li>Certificado incluido</li>
                        <li>Portfolio profesional</li>
                    </ul>
                    
                    <div class="training-card-footer">
                        <div class="training-price">Consultar</div>
                        <a href="https://wa.me/5411<?php echo str_replace(['+', ' ', '-'], '', '44453299'); ?>" 
                           class="btn btn-primary" target="_blank">
                            Consultar
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="training-card">
                <div class="training-card-image">💼</div>
                <div class="training-card-content">
                    <span class="training-card-badge">Gestión</span>
                    <h3>Gestión de Estudio</h3>
                    <p>Aprendé a administrar tu estudio de tatuajes de forma profesional y rentable.</p>
                    
                    <ul class="training-card-features">
                        <li>Duración: 4 semanas</li>
                        <li>Modalidad: Online</li>
                        <li>Certificado incluido</li>
                        <li>Herramientas de gestión</li>
                    </ul>
                    
                    <div class="training-card-footer">
                        <div class="training-price">Consultar</div>
                        <a href="https://wa.me/5411<?php echo str_replace(['+', ' ', '-'], '', '44453299'); ?>" 
                           class="btn btn-primary" target="_blank">
                            Consultar
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="cta-box">
            <h2>¿Querés más información?</h2>
            <p>Contactanos por WhatsApp y te asesoramos sobre el curso ideal para vos</p>
            <a href="https://wa.me/5411<?php echo str_replace(['+', ' ', '-'], '', '44453299'); ?>" 
               class="btn btn-primary btn-lg" target="_blank">
                Consultar por WhatsApp
            </a>
        </div>
    </section>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>
