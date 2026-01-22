<?php
/**
 * Template Name: Home Page Custom
 * Template personalizado para la página de inicio
 */

get_header(); ?>

<!-- Hero Banner FUERA de cualquier contenedor -->
<section class="hero-banner">
    <div class="hero-content">
        <!-- <div class="hero-text">
            <span class="hero-badge">OFERTA ESPECIAL</span>
            <h1 class="hero-title">Merchandising<br>Personalizado</h1>
            <p class="hero-subtitle">Hasta -25% con el código: <strong>PROMO2024</strong></p>
            <a href="#productos" class="hero-btn">Ver Productos</a>
        </div>
        <div class="hero-image">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/hero-banner-talagorra.jpg"
                alt="Merchandising Personalizado"
                onerror="this.style.display='none';">
        </div> -->
    </div>
</section>

<!-- USAR LA ESTRUCTURA NORMAL DE SHOPTIMIZER -->
<div id="primary" class="content-area">
    <main id="main" class="site-main">

        <!-- Productos por Categoría -->
        <section class="products-section" id="productos">

            <!-- Productos Destacados -->
            <div class="category-section">
                <div class="category-header">
                    <h2>Productos Destacados</h2>
                    <?php if (function_exists('wc_get_page_id')): ?>
                        <a href="<?php echo get_permalink(wc_get_page_id('shop')); ?>" class="view-all">
                            Ver Todos →
                        </a>
                    <?php endif; ?>
                </div>
                <?php echo do_shortcode('[products limit="8" columns="4" featured="true"]'); ?>
            </div>

            <!-- Merchandising -->
            <?php
            $merchandising_term = get_term_by('slug', 'merchandising', 'product_cat');
            if ($merchandising_term): ?>
                <div class="category-section">
                    <div class="category-header">
                        <h2>Merchandising</h2>
                        <a href="<?php echo get_term_link($merchandising_term); ?>" class="view-all">
                            Ver Todos →
                        </a>
                    </div>
                    <?php echo do_shortcode('[productos_carousel categoria="merchandising" limite="8" columns="4"]'); ?>
                </div>
            <?php endif; ?>

            <!-- Ropa -->
            <?php
            $ropa_term = get_term_by('slug', 'ropa', 'product_cat');
            if ($ropa_term): ?>
                <div class="category-section">
                    <div class="category-header">
                        <h2>Ropa</h2>
                        <a href="<?php echo get_term_link($ropa_term); ?>" class="view-all">
                            Ver Todos →
                        </a>
                    </div>
                    <?php echo do_shortcode('[productos_carousel categoria="ropa" limite="8" columns="4"]'); ?>
                </div>
            <?php endif; ?>

            <!-- Uniformes -->
            <?php
            $uniformes_term = get_term_by('slug', 'uniformes-personalizados', 'product_cat');
            if ($uniformes_term): ?>
                <div class="category-section">
                    <div class="category-header">
                        <h2>Uniformes</h2>
                        <a href="<?php echo get_term_link($uniformes_term); ?>" class="view-all">
                            Ver Todos →
                        </a>
                    </div>
                    <?php echo do_shortcode('[productos_carousel categoria="uniformes-personalizados" limite="6" columns="4"]'); ?>
                </div>
            <?php endif; ?>

            <!-- Si no hay categorías, mostrar productos recientes -->
            <?php if (!$merchandising_term && !$ropa_term && !$uniformes_term): ?>
                <div class="category-section">
                    <div class="category-header">
                        <h2>Productos Recientes</h2>
                    </div>
                    <?php echo do_shortcode('[recent_products limit="8" columns="4"]'); ?>
                </div>
            <?php endif; ?>

        </section>

    </main>
</div>

<!-- Galería de Trabajos -->
<section class="gallery-section">
    <div class="gallery-header">
        <h2>Nuestros Trabajos</h2>
    </div>
    <div class="gallery-grid">
        <div class="gallery-item">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/gallery/foto1.webp" alt="Trabajo 1">
            <div class="gallery-overlay">Texto</div>
        </div>
        <div class="gallery-item">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/gallery/foto2.webp" alt="Trabajo 2">
            <div class="gallery-overlay">Texto</div>
        </div>
        <div class="gallery-item">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/gallery/foto3.webp" alt="Trabajo 3">
            <div class="gallery-overlay">Texto</div>
        </div>
        <div class="gallery-item">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/gallery/foto4.webp" alt="Trabajo 4">
            <div class="gallery-overlay">Texto</div>
        </div>
        <div class="gallery-item">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/gallery/foto5.webp" alt="Trabajo 5">
            <div class="gallery-overlay">Texto</div>
        </div>
        <div class="gallery-item">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/gallery/foto6.webp" alt="Trabajo 6">
            <div class="gallery-overlay">Texto</div>
        </div>
    </div>
</section>

<!-- Sección Soluciones Corporativas -->
<section class="solutions-section">
    <div class="solutions-container">
        
        <div class="solutions-header">
            <h2>Título de la Sección</h2>
            <p class="solutions-subtitle">Subtítulo o descripción breve aquí</p>
        </div>

        <!-- Tabs -->
        <div class="solutions-tabs">
            <button class="solution-tab active" data-tab="tab1">Opción 1</button>
            <button class="solution-tab" data-tab="tab2">Opción 2</button>
        </div>

        <!-- Tab 1 Content -->
        <div id="tab1" class="solution-content active">
            <div class="solution-grid">
                <div class="solution-text">
                    <h3>Título de Opción 1</h3>
                    <p>Descripción o texto introductorio para esta opción.</p>
                    
                    <div class="solution-items">
                        <div class="solution-item">
                            <span>Beneficio o servicio 1</span>
                        </div>
                        <div class="solution-item">
                            <span>Beneficio o servicio 2</span>
                        </div>
                        <div class="solution-item">
                            <span>Beneficio o servicio 3</span>
                        </div>
                        <div class="solution-item">
                            <span>Beneficio o servicio 4</span>
                        </div>
                        <div class="solution-item">
                            <span>Beneficio o servicio 5</span>
                        </div>
                        <div class="solution-item">
                            <span>Beneficio o servicio 6</span>
                        </div>
                    </div>
                </div>
                
                <div class="solution-image">
                    <svg width="400" height="400" viewBox="0 0 400 400" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <!-- Ilustración 1: Personas celebrando -->
                        <ellipse cx="200" cy="350" rx="150" ry="20" fill="#e8e8e8" opacity="0.5"/>
                        
                        <!-- Persona 1 -->
                        <circle cx="150" cy="180" r="40" fill="#1D2327"/>
                        <path d="M150 220 Q140 250 130 300 L170 300 Q160 250 150 220 Z" fill="#0E5084"/>
                        <rect x="115" y="240" width="15" height="60" rx="7" fill="#1D2327"/>
                        <rect x="170" y="240" width="15" height="60" rx="7" fill="#1D2327"/>
                        <path d="M110 250 L100 280" stroke="#1D2327" stroke-width="8" stroke-linecap="round"/>
                        <path d="M190 250 L200 280" stroke="#1D2327" stroke-width="8" stroke-linecap="round"/>
                        
                        <!-- Persona 2 -->
                        <circle cx="250" cy="200" r="35" fill="#0E5084"/>
                        <path d="M250 235 Q245 260 240 300 L260 300 Q255 260 250 235 Z" fill="#1D2327"/>
                        <rect x="230" y="255" width="12" height="50" rx="6" fill="#0E5084"/>
                        <rect x="258" y="255" width="12" height="50" rx="6" fill="#0E5084"/>
                        <path d="M220 265 L205 290" stroke="#0E5084" stroke-width="7" stroke-linecap="round"/>
                        <path d="M280 265 L295 290" stroke="#0E5084" stroke-width="7" stroke-linecap="round"/>
                        
                        <!-- Elementos de celebración -->
                        <circle cx="180" cy="120" r="8" fill="#DC9814" opacity="0.7"/>
                        <circle cx="220" cy="110" r="6" fill="#0E5084" opacity="0.7"/>
                        <circle cx="160" cy="140" r="7" fill="#DC9814" opacity="0.7"/>
                        <circle cx="270" cy="150" r="8" fill="#0E5084" opacity="0.7"/>
                        <path d="M190 130 L195 145 L205 140" stroke="#DC9814" stroke-width="3" fill="none"/>
                        <path d="M240 135 L245 150 L255 145" stroke="#0E5084" stroke-width="3" fill="none"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Tab 2 Content -->
        <div id="tab2" class="solution-content">
            <div class="solution-grid reverse">
                <div class="solution-image">
                    <svg width="400" height="400" viewBox="0 0 400 400" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <!-- Ilustración 2: Persona con megáfono -->
                        <ellipse cx="200" cy="350" rx="140" ry="18" fill="#e8e8e8" opacity="0.5"/>
                        
                        <!-- Persona -->
                        <circle cx="200" cy="200" r="45" fill="#1D2327"/>
                        <path d="M200 245 Q190 280 180 330 L220 330 Q210 280 200 245 Z" fill="#0E5084"/>
                        <rect x="165" y="270" width="18" height="65" rx="9" fill="#1D2327"/>
                        <rect x="217" y="270" width="18" height="65" rx="9" fill="#1D2327"/>
                        
                        <!-- Brazos levantados -->
                        <path d="M160 260 Q140 240 130 210" stroke="#1D2327" stroke-width="12" stroke-linecap="round"/>
                        <path d="M240 260 Q260 240 270 210" stroke="#1D2327" stroke-width="12" stroke-linecap="round"/>
                        
                        <!-- Megáfono -->
                        <path d="M260 180 L310 160 L315 185 L265 205 Z" fill="#DC9814"/>
                        <ellipse cx="265" cy="192.5" rx="8" ry="15" fill="#1D2327"/>
                        <path d="M315 172.5 Q330 172.5 330 185" stroke="#DC9814" stroke-width="3" fill="none"/>
                        
                        <!-- Ondas de sonido -->
                        <path d="M320 165 Q335 165 340 160" stroke="#DC9814" stroke-width="3" stroke-linecap="round" fill="none"/>
                        <path d="M322 175 Q340 175 348 170" stroke="#DC9814" stroke-width="3" stroke-linecap="round" fill="none"/>
                        <path d="M320 185 Q335 185 340 190" stroke="#DC9814" stroke-width="3" stroke-linecap="round" fill="none"/>
                        
                        <!-- Gráficos flotantes -->
                        <rect x="110" y="140" width="50" height="70" rx="5" fill="white" stroke="#0E5084" stroke-width="2"/>
                        <rect x="120" y="180" width="8" height="20" fill="#DC9814"/>
                        <rect x="132" y="170" width="8" height="30" fill="#0E5084"/>
                        <rect x="144" y="160" width="8" height="40" fill="#DC9814"/>
                    </svg>
                </div>
                
                <div class="solution-text">
                    <h3>Título de Opción 2</h3>
                    <p>Descripción o texto introductorio para esta opción.</p>
                    
                    <div class="solution-items">
                        <div class="solution-item">
                            <span>Beneficio o servicio 1</span>
                        </div>
                        <div class="solution-item">
                            <span>Beneficio o servicio 2</span>
                        </div>
                        <div class="solution-item">
                            <span>Beneficio o servicio 3</span>
                        </div>
                        <div class="solution-item">
                            <span>Beneficio o servicio 4</span>
                        </div>
                        <div class="solution-item">
                            <span>Beneficio o servicio 5</span>
                        </div>
                        <div class="solution-item">
                            <span>Beneficio o servicio 6</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- CTA Button -->
        <div class="solutions-cta">
            <a href="#contacto" class="solutions-btn">Pedir presupuesto</a>
        </div>

    </div>
</section>


<!-- Benefits Section FUERA para full width
<section class="benefits-section">
    <div class="benefits-container">
        <div class="benefit-item">
            <div class="benefit-icon">🚚</div>
            <h3>Envío Gratis</h3>
            <p>En compras mayores a $50</p>
        </div>
        <div class="benefit-item">
            <div class="benefit-icon">🎨</div>
            <h3>Personalización</h3>
            <p>Diseños únicos para tu marca</p>
        </div>
        <div class="benefit-item">
            <div class="benefit-icon">⚡</div>
            <h3>Entrega Rápida</h3>
            <p>5-7 días hábiles</p>
        </div>
        <div class="benefit-item">
            <div class="benefit-icon">🏆</div>
            <h3>Calidad Premium</h3>
            <p>Productos de alta calidad</p>
        </div>
    </div>
</section>

-->
<?php get_footer(); ?>