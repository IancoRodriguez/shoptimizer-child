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
        <div class="gallery-item">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/gallery/foto7.webp" alt="Trabajo 7">
            <div class="gallery-overlay">Texto</div>
        </div>
        <div class="gallery-item">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/gallery/foto7.webp" alt="Trabajo 7">
            <div class="gallery-overlay">Texto</div>
        </div>
    </div>
</section>

<!-- Sección Soluciones Corporativas -->
<section class="solutions-section">
    <div class="solutions-container">
        
        <div class="solutions-header">
            <h2>Regalos personalizados para cada necesidad</h2>
            <p class="solutions-subtitle">Elegí la opción que mejor se adapte a vos</p>
        </div>

        <!-- Tabs -->
        <div class="solutions-tabs">
            <button class="solution-tab active" data-tab="benefits-tab1">Por menor</button>
            <button class="solution-tab" data-tab="benefits-tab2">Empresas</button>
        </div>

        <!-- Tab 1 Content - Por menor -->
        <div id="benefits-tab1" class="solution-content active">
            <div class="solution-grid">
                <div class="solution-text">
                    <h3>Regalos que comunican intención</h3>
                    <p>Los regalos personalizados permiten transmitir cercanía, cuidado y significado. Son piezas pensadas para acompañar momentos importantes y generar un recuerdo duradero.</p>
                    
                    <div class="solution-items">
                        <div class="solution-item">
                            <span>Diseño personalizado según cada ocasión</span>
                        </div>
                        <div class="solution-item">
                            <span>Ideal para cumpleaños, aniversarios y celebraciones especiales</span>
                        </div>
                        <div class="solution-item">
                            <span>Posibilidad de grabado con nombres, fechas o mensajes</span>
                        </div>
                        <div class="solution-item">
                            <span>Piezas únicas, no seriadas</span>
                        </div>
                        <div class="solution-item">
                            <span>Producción cuidada y materiales seleccionados</span>
                        </div>
                        <div class="solution-item">
                            <span>Presentación lista para regalar</span>
                        </div>
                    </div>
                </div>
                
                <div class="solution-image">
                    <svg width="400" height="400" viewBox="0 0 400 400" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <!-- Ilustración: Regalo con corazón -->
                        <ellipse cx="200" cy="350" rx="150" ry="20" fill="#e8e8e8" opacity="0.5"/>
                        
                        <!-- Caja de regalo -->
                        <rect x="140" y="180" width="120" height="120" rx="10" fill="#0E5084"/>
                        <rect x="140" y="180" width="120" height="30" fill="#1D2327"/>
                        
                        <!-- Moño -->
                        <rect x="195" y="140" width="10" height="60" fill="#DC9814"/>
                        <path d="M160 170 Q150 150 170 140 L180 150 L170 160 Z" fill="#DC9814"/>
                        <path d="M240 170 Q250 150 230 140 L220 150 L230 160 Z" fill="#DC9814"/>
                        <circle cx="200" cy="170" r="15" fill="#DC9814"/>
                        
                        <!-- Corazón flotante -->
                        <path d="M200 240 L185 255 Q175 265 175 275 Q175 290 190 300 L200 310 L210 300 Q225 290 225 275 Q225 265 215 255 Z" fill="#DC9814" opacity="0.3"/>
                        
                        <!-- Estrellas decorativas -->
                        <circle cx="120" cy="160" r="6" fill="#DC9814" opacity="0.6"/>
                        <circle cx="280" cy="170" r="8" fill="#DC9814" opacity="0.6"/>
                        <circle cx="110" cy="220" r="5" fill="#0E5084" opacity="0.6"/>
                        <circle cx="290" cy="230" r="7" fill="#0E5084" opacity="0.6"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Tab 2 Content - Empresas -->
        <div id="benefits-tab2" class="solution-content">
            <div class="solution-grid reverse">
                <div class="solution-image">
                    <svg width="400" height="400" viewBox="0 0 400 400" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <!-- Ilustración: Maletín corporativo -->
                        <ellipse cx="200" cy="350" rx="140" ry="18" fill="#e8e8e8" opacity="0.5"/>
                        
                        <!-- Maletín -->
                        <rect x="130" y="200" width="140" height="100" rx="10" fill="#1D2327"/>
                        <rect x="130" y="200" width="140" height="20" fill="#0E5084"/>
                        <rect x="185" y="180" width="30" height="25" rx="5" fill="#1D2327"/>
                        
                        <!-- Cierre dorado -->
                        <circle cx="200" cy="250" r="12" fill="#DC9814"/>
                        <rect x="198" y="245" width="4" height="15" fill="#1D2327"/>
                        
                        <!-- Logo placeholder en maletín -->
                        <circle cx="200" cy="230" r="20" fill="#0E5084" opacity="0.3"/>
                        <path d="M190 230 L195 240 L205 220 L210 230" stroke="#DC9814" stroke-width="3" fill="none"/>
                        
                        <!-- Documentos saliendo -->
                        <rect x="240" y="160" width="50" height="70" rx="5" fill="white" stroke="#0E5084" stroke-width="2"/>
                        <line x1="250" y1="175" x2="280" y2="175" stroke="#0E5084" stroke-width="2"/>
                        <line x1="250" y1="190" x2="280" y2="190" stroke="#0E5084" stroke-width="2"/>
                        <line x1="250" y1="205" x2="275" y2="205" stroke="#0E5084" stroke-width="2"/>
                        
                        <!-- Gráfico de crecimiento -->
                        <path d="M110 240 L125 230 L140 220 L155 210" stroke="#DC9814" stroke-width="3" fill="none"/>
                        <circle cx="110" cy="240" r="4" fill="#DC9814"/>
                        <circle cx="155" cy="210" r="4" fill="#DC9814"/>
                    </svg>
                </div>
                
                <div class="solution-text">
                    <h3>Regalos corporativos que refuerzan marca</h3>
                    <p>El regalo corporativo personalizado es una herramienta estratégica para fortalecer vínculos, comunicar valores y mejorar la recordación de marca.</p>
                    
                    <div class="solution-items">
                        <div class="solution-item">
                            <span>Refuerzan la identidad corporativa</span>
                        </div>
                        <div class="solution-item">
                            <span>Aportan valor a acciones comerciales y de fidelización</span>
                        </div>
                        <div class="solution-item">
                            <span>Personalización con logo, mensaje o campaña</span>
                        </div>
                        <div class="solution-item">
                            <span>Mayor impacto frente a regalos estándar</span>
                        </div>
                        <div class="solution-item">
                            <span>Soluciones alineadas a objetivos de marca</span>
                        </div>
                        <div class="solution-item">
                            <span>Imagen profesional y coherente</span>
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


<!-- Sección Clientes 
<section class="clients-section">
    <div class="clients-container">
        <div class="clients-header">
            <h2>Confían en nosotros</h2>
        </div>
        <div class="clients-image">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/clientes-banner.webp" 
                alt="Nuestros Clientes">
        </div>
    </div>
</section>
-->

<!-- Sección Clientes -->
<section class="clients-banner">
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