<?php
/**
 * Shoptimizer Child Theme Functions
 */

// Cargar estilos del tema padre y child
function shoptimizer_child_enqueue_styles()
{
    // Cargar estilo del tema padre
    wp_enqueue_style('shoptimizer-parent-style', get_template_directory_uri() . '/style.css');

    // Cargar estilo del child theme
    wp_enqueue_style(
        'shoptimizer-child-style',
        get_stylesheet_directory_uri() . '/style.css',
        array('shoptimizer-parent-style'),
        wp_get_theme()->get('1.0.39')
    );
}
add_action('wp_enqueue_scripts', 'shoptimizer_child_enqueue_styles');

// SHORTCODE PARA PRODUCTOS (CORREGIDO)
function productos_carousel_shortcode($atts)
{
    $atts = shortcode_atts(array(
        'categoria' => '',
        'limite' => 8,
        'columns' => 4
    ), $atts);

    if (!function_exists('wc_get_products')) {
        return '<div class="error-message">WooCommerce no está activo.</div>';
    }

    // Construir el shortcode nativo de WooCommerce
    $shortcode = '[products';
    $shortcode .= ' limit="' . intval($atts['limite']) . '"';
    $shortcode .= ' columns="' . intval($atts['columns']) . '"';

    if (!empty($atts['categoria'])) {
        $shortcode .= ' category="' . esc_attr($atts['categoria']) . '"';
    }

    $shortcode .= ']';

    return do_shortcode($shortcode);
}
add_shortcode('productos_carousel', 'productos_carousel_shortcode');

// Forzar que WooCommerce se cargue en páginas con shortcodes
function force_woocommerce_on_shortcode_pages()
{
    global $post;

    if (is_object($post) && has_shortcode($post->post_content, 'productos_carousel')) {
        add_filter('woocommerce_is_woocommerce', '__return_true');
    }
}
add_action('wp', 'force_woocommerce_on_shortcode_pages');

// Asegurar que los assets de WooCommerce se carguen
function enqueue_woocommerce_assets()
{
    if (function_exists('wc_enqueue_js')) {
        wp_enqueue_style('woocommerce-general');
        wp_enqueue_style('woocommerce-layout');
        wp_enqueue_style('woocommerce-smallscreen');

        wp_enqueue_script('wc-add-to-cart');
        wp_enqueue_script('wc-cart-fragments');
        wp_enqueue_script('jquery');
    }
}
add_action('wp_enqueue_scripts', 'enqueue_woocommerce_assets');

// Cambiar textos del stepper de checkout a español
function cambiar_textos_checkout_pasos($translated, $text, $domain)
{
    if ($domain == 'woocommerce' || $domain == 'textdomain-del-tema') {
        switch ($text) {
            case 'Shopping Cart':
                return 'Carrito de Compras';
            case 'Shipping and Checkout':
                return 'Envío y Pago';
            case 'Confirmation':
                return 'Confirmación';
        }
    }
    return $translated;
}
add_filter('gettext', 'cambiar_textos_checkout_pasos', 20, 3);
add_filter('ngettext', 'cambiar_textos_checkout_pasos', 20, 3);


// JavaScript para los tabs de soluciones
function solutions_tabs_script() {
    // Solo cargar en la página home
    if (is_page_template('page-home.php')) {
        ?>
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            const tabs = document.querySelectorAll('.solution-tab');
            const contents = document.querySelectorAll('.solution-content');
            
            tabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    const targetTab = this.getAttribute('data-tab');
                    
                    // Remove active from all tabs and contents
                    tabs.forEach(t => t.classList.remove('active'));
                    contents.forEach(c => c.classList.remove('active'));
                    
                    // Add active to clicked tab and corresponding content
                    this.classList.add('active');
                    document.getElementById(targetTab).classList.add('active');
                });
            });
        });
        </script>
        <?php
    }
}
add_action('wp_footer', 'solutions_tabs_script');

?>