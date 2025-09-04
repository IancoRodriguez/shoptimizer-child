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
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/gallery/foto1.jpg" alt="Trabajo 1">
            <div class="gallery-overlay">Messengers</div>
        </div>
        <div class="gallery-item">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/gallery/foto2.jpg" alt="Trabajo 2">
            <div class="gallery-overlay">Travel & Luggage</div>
        </div>
        <div class="gallery-item">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/gallery/foto3.jpg" alt="Trabajo 3">
            <div class="gallery-overlay">Laptop Bags</div>
        </div>
        <div class="gallery-item">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/gallery/foto4.jpg" alt="Trabajo 4">
            <div class="gallery-overlay">Backpack</div>
        </div>
        <div class="gallery-item">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/gallery/foto5.jpg" alt="Trabajo 5">
            <div class="gallery-overlay">Custom Items</div>
        </div>
        <div class="gallery-item">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/gallery/foto6.jpg" alt="Trabajo 6">
            <div class="gallery-overlay">Accessories</div>
        </div>
    </div>
</section>

<!-- Benefits Section FUERA para full width -->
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

<?php get_footer(); ?>