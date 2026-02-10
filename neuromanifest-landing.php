<?php
/**
 * Plugin Name: NeuroManifest Landing Page
 * Description: Landing page personalizada para NeuroManifest Box
 * Version: 1.1
 * Author: NeuroManifest Team
 */

// Evitar acceso directo
if (!defined('ABSPATH')) {
    exit;
}

// Encolar estilos y scripts
function neuromanifest_enqueue_assets() {
    $plugin_dir = plugin_dir_path(__FILE__);
    $landing_css_path = $plugin_dir . 'neuromanifest-landing.css';
    $landing_css_ver = file_exists($landing_css_path) ? filemtime($landing_css_path) : '2.6.8';
    wp_enqueue_style('neuromanifest-landing-css', plugins_url('neuromanifest-landing.css', __FILE__), array(), $landing_css_ver);

    $cart_css_path = $plugin_dir . 'neuromanifest-cart.css';
    $cart_css_ver = file_exists($cart_css_path) ? filemtime($cart_css_path) : '1.1.0';
    wp_enqueue_style('neuromanifest-cart-css', plugins_url('neuromanifest-cart.css', __FILE__), array('neuromanifest-landing-css'), $cart_css_ver);

    $landing_js_path = $plugin_dir . 'neuromanifest-landing.js';
    $landing_js_ver = file_exists($landing_js_path) ? filemtime($landing_js_path) : '2.1.0';
    wp_enqueue_script('neuromanifest-landing-js', plugins_url('neuromanifest-landing.js', __FILE__), array('jquery'), $landing_js_ver, true);
    
    // Localizar script para AJAX
    wp_localize_script('neuromanifest-landing-js', 'neuromanifest_ajax', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('neuromanifest_nonce'),
        'cart_url' => function_exists('wc_get_cart_url') ? wc_get_cart_url() : home_url('/cart/')
    ));
    
    // Cargar estilos de WooCommerce personalizados
        if (class_exists('WooCommerce')) {
            $wc_css_path = plugin_dir_path(__FILE__) . 'neuromanifest-woocommerce.css';
            if ( file_exists( $wc_css_path ) ) {
                wp_enqueue_style('neuromanifest-woocommerce-css', plugins_url('neuromanifest-woocommerce.css', __FILE__), array(), '1.0.1');
            } else {
                // Fallback: añadir estilos inline mínimos para asegurar visibilidad del CTA y botones
                $fallback_css = "\n.prolend-products-cta{ text-align:center; margin-top:18px; }\n.prolend-products-cta a{ display:inline-block; background:#0a74da; color:#fff; padding:12px 18px; border-radius:6px; text-decoration:none; font-weight:600; }\n.prolend-products-cta a:hover{ background:#065fa8; }\n";
                wp_add_inline_style('neuromanifest-landing-css', $fallback_css);
            }

            // Estilos adicionales para páginas de producto individual (solo si existe el archivo)
            $single_css_path = plugin_dir_path(__FILE__) . 'neuromanifest-single-product.css';
            if ( is_product() && file_exists( $single_css_path ) ) {
                wp_enqueue_style('neuromanifest-single-product-css', plugins_url('neuromanifest-single-product.css', __FILE__), array(), '1.0.0');
            }

            // (Checkout styles are now managed por separado; no encolamos aquí)
        }
}

    // Encolar SDK de MercadoPago y exponer Public Key para inicialización en frontend
    if ( class_exists('WooCommerce') && function_exists('is_checkout') && is_checkout() ) {
        // Load MercadoPago Bricks/SDK in head (some flows require early load)
        wp_enqueue_script('mercadopago-sdk', 'https://sdk.mercadopago.com/js/v2', array(), null, false);

        // Expose public key to our frontend script. Prefer defined constant if available.
        $mp_public = defined('MP_PUBLIC_KEY') ? MP_PUBLIC_KEY : 'TEST-284931e8-d828-4932-ab55-54e298a5e781';
        wp_localize_script('neuromanifest-landing-js', 'neuromanifest_mp', array(
            'public_key' => $mp_public,
            'sandbox' => true,
            'sdk_url' => 'https://sdk.mercadopago.com/js/v2'
        ));
    }
add_action('wp_enqueue_scripts', 'neuromanifest_enqueue_assets');

// Registrar el shortcode
function neuromanifest_landing_shortcode($atts) {
    ob_start();
    ?>
    
    <div class="prolend-landing-wrapper">
        
        <!-- Navbar -->
        <nav class="neuromanifest-navbar">
            <div class="prolend-container">
                <div class="navbar-content">
                    <div class="navbar-logo">
                        <a href="<?php echo esc_url( home_url('/') ); ?>" aria-label="Ir al inicio">
                            <img src="<?php echo plugins_url('assets/img/Logos/Mapis negativo.png', __FILE__); ?>" alt="Mapis Carvajal">
                        </a>
                    </div>
                    <ul class="navbar-menu">
                        <li><a href="#products" class="navbar-link">Ver Boxes</a></li>
                        <li><a href="#features" class="navbar-link">Cómo Funciona</a></li>
                        <li><a href="https://api.whatsapp.com/send/?phone=573172289838&text&type=phone_number&app_absent=0" class="navbar-link navbar-link-cta" target="_blank" aria-label="WhatsApp" rel="noopener">Contáctanos</a></li>
                    </ul>
                    <button class="navbar-toggle" aria-label="Menu">
                        <span></span>
                        <span></span>
                        <span></span>
                    </button>
                </div>
            </div>
        </nav>
        
        <!-- Hero Section -->
        <section class="prolend-hero">
            <div class="prolend-hero-bg" style="background-image: url('<?php echo plugins_url('assets/img/Producto/Mapis.png', __FILE__); ?>');"></div>
            <!-- Hero banner inline style ensures absolute URL -->
            <div class="prolend-container">
                <div class="prolend-hero-content">
                    <div class="prolend-hero-text">
                        <p class="prolend-subtitle">Neurociencia aplicada para crear tu mejor versión</p>
                        <h1 class="prolend-title">
                            <span class="prolend-highlight">Herramientas</span> para reprogramar tu mente y crear tu realidad
                        </h1>
                        <p class="prolend-description">
                            Herramientas basadas en neurociencia para potenciar tu vida personal y profesional.
                            Neurociencia, intención y acción consciente aplicadas a tu vida diaria.
                        </p>
                        <div class="prolend-hero-buttons">
                            <div class="prolend-hero-buttons-row">
                                <a href="#products" class="prolend-btn prolend-btn-primary">VER BOXES</a>
                                <a href="#features" class="prolend-btn prolend-btn-secondary">CÓMO FUNCIONA</a>
                            </div>
                            <div class="prolend-hero-buttons-row prolend-hero-buttons-bottom">
                                    <a href="https://api.whatsapp.com/send/?phone=573172289838&text&type=phone_number&app_absent=0" class="prolend-btn prolend-btn-contact" target="_blank" rel="noopener">CONTÁCTANOS</a>
                            </div>
                        </div>
                    </div>
                    <div class="prolend-hero-image">
                        <!-- Hero banner moved to .prolend-hero-bg as background-image -->
                    </div>
                </div>
            </div>
        </section>

        <!-- Products Grid Section -->
        <section class="prolend-products" id="products">
            <div class="prolend-container">
                <div class="prolend-products-grid">
                    
                    <?php
                    // Mostrar 3 productos específicos por ID: nuevos productos y el original (19)
                    // Aseguramos que el producto ID 19 aparezca en la mitad (índice 1)
                    // Order: put the desired featured product (NeuroReset - 9336) in the middle
                    $home_product_ids = array(19, 9336, 9337);

                    // Enlaces personalizados para el botón "VER MÁS DETALLES"
                    $custom_product_links = array(
                        19 => 'https://mapiscarvajal.com/neuromanifest-boxesencial/',
                        9336 => 'https://mapiscarvajal.com/neuroreset/',
                        9337 => 'https://mapiscarvajal.com/neuroaccion/',
                        // Si necesitas añadir más mapeos, agrégalos aquí
                    );
                    if ( function_exists('wc_get_product') ) {
                        foreach ( $home_product_ids as $idx => $pid ) {
                            $product = wc_get_product( $pid );
                            if ( ! $product ) continue;
                            $is_featured = ( $idx === 1 );
                            $product_name = $product->get_name();
                            $product_price_html = $product->get_price_html();
                            // Usa enlace personalizado si existe, si no usa el permalink del producto
                            $product_permalink = isset( $custom_product_links[ $pid ] ) ? $custom_product_links[ $pid ] : get_permalink( $pid );
                            $product_thumbnail = $product->get_image('medium');
                            $product_short_desc = wp_strip_all_tags( $product->get_short_description() ?: $product->get_description() );
                    ?>
                            <div class="prolend-product-card <?php echo $is_featured ? 'prolend-featured' : ''; ?>" data-permalink="<?php echo esc_url( $product_permalink ); ?>">
                                <?php if ( $is_featured ) : ?>
                                    <div class="prolend-featured-badge">MÁS POPULAR</div>
                                <?php endif; ?>

                                <div class="prolend-product-icon">
                                    <img src="<?php echo plugins_url('assets/img/icons/Diamante.png', __FILE__); ?>" alt="Icono">
                                </div>

                                <div class="prolend-product-image">
                                    <?php echo $product_thumbnail; ?>
                                </div>

                                <div class="prolend-product-info">
                                    <div class="prolend-product-header">
                                        <h3><?php echo esc_html( $product_name ); ?></h3>
                                        <div class="prolend-product-price"><?php echo $product_price_html; ?></div>
                                    </div>

                                    <?php if ( $product_short_desc ) : ?>
                                        <p class="prolend-product-desc"><?php echo esc_html( $product_short_desc ); ?></p>
                                    <?php endif; ?>

                                    <a href="?add-to-cart=<?php echo esc_attr( $pid ); ?>" class="prolend-product-btn" data-product-id="<?php echo esc_attr( $pid ); ?>">AGREGAR AL CARRITO</a>
                                    <a href="<?php echo esc_url( $product_permalink ); ?>" class="prolend-product-details">VER MÁS DETALLES</a>
                                </div>
                            </div>
                    <?php
                        }
                    }
                    ?>

                </div>
                    <div class="prolend-products-cta" style="text-align:center; margin-top:2rem; display:none;">
                        <?php
                        // Prefer a dedicated 'productos' page if it exists (where the all-products shortcode can be placed).
                        $products_page = get_page_by_path('productos');
                        if ( $products_page ) {
                            $target_url = get_permalink( $products_page );
                        } else {
                            $target_url = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/tienda/');
                        }
                        ?>
                        <a href="<?php echo esc_url( $target_url ); ?>" class="prolend-btn prolend-btn-primary">VER TODOS LOS PRODUCTOS</a>
                    </div>
                </div>
        </section>

        <!-- Features Section -->
        <section class="prolend-features" id="features">
            <div class="prolend-container">
                <div class="prolend-features-content">
                    <div class="prolend-features-text">
                        <h2 class="prolend-features-title">
                            Qué incluye tu<br>
                            <span class="prolend-highlight">NeuroManifest</span> Box
                        </h2>
                        <ul class="prolend-features-list">
                            <li>
                                <span class="prolend-check"></span>
                                <p>Vela Neural: activa enfoque y presencia desde lo sensorial.</p>
                            </li>
                            <li>
                                <span class="prolend-check"></span>
                                <p>NeuroMap Book: ordena tu mente y define tu intención.</p>
                            </li>
                            <li>
                                <span class="prolend-check"></span>
                                <p>Guía Vision Board: convierte visualización en dirección mental.</p>
                            </li>
                            <li>
                                <span class="prolend-check"></span>
                                <p>Checklist Vision Board: mantiene tu visión viva y en revisión.</p>
                            </li>
                            <li>
                                <span class="prolend-check"></span>
                                <p>Stickers aesthetic: refuerzos visuales para sostener el enfoque.</p>
                            </li>
                            <li>
                                <span class="prolend-check"></span>
                                <p>Lapicero dorado: escribe con intención y compromiso.</p>
                            </li>
                            <li>
                                <span class="prolend-check"></span>
                                <p>MindShift Board (borrable): transforma pensamientos limitantes.</p>
                            </li>
                            <li>
                                <span class="prolend-check"></span>
                                <p>NeuroFlash: entiende la ciencia detrás de cada práctica.</p>
                            </li>
                        </ul>
                        <!-- Ver más' detalles' removed as requested -->
                    </div>
                    <div class="prolend-features-image">
                        <img src="<?php echo plugins_url('assets/img/Producto/Banner.jpeg', __FILE__); ?>" alt="NeuroManifest Box">
                    </div>
                </div>
            </div>
        </section>
        <!-- Footer present in landing only. Removed from cart to avoid duplication. -->

    </div>

        <footer class="neuromanifest-footer">
            <div class="prolend-container">
                <div class="footer-content">
                    <div class="footer-logo-col">
                        <div class="footer-logo">
                            <img src="<?php echo plugins_url('assets/img/Logos/Mapis negativo.png', __FILE__); ?>" alt="Mapis Carvajal">
                        </div>
                    </div>

                    <div class="footer-social-col">
                        <div class="footer-social" aria-hidden="false">
                            <a href="https://www.instagram.com/mapiscarvajal_/" target="_blank" rel="noopener" class="footer-social-link" aria-label="Instagram">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <rect x="3" y="3" width="18" height="18" rx="5" stroke="currentColor" stroke-width="1.4" fill="none" />
                                    <circle cx="12" cy="12" r="3.2" stroke="currentColor" stroke-width="1.4" fill="none" />
                                    <circle cx="17.5" cy="6.5" r="0.8" fill="currentColor" />
                                </svg>
                                <span class="social-label">Instagram</span>
                            </a>
                            <a href="https://www.tiktok.com/@mapiscarvajal" target="_blank" rel="noopener" class="footer-social-link" aria-label="TikTok">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <path d="M12 3v10.55A4 4 0 1 0 14 17V7h4V3h-6z" fill="currentColor" />
                                </svg>
                                <span class="social-label">TikTok</span>
                            </a>
                        </div>
                    </div>

                    <div class="footer-contact-col">
                        <a href="https://wa.me/573172289838" class="footer-whatsapp">WhatsApp: +57 317 2289838</a>
                    </div>

                    <div class="footer-policies-col footer-links">
                        <a href="https://mapiscarvajal.com/privacy-policy/" target="_blank" rel="noopener" class="footer-link">Políticas de Privacidad</a>
                        <a href="https://mapiscarvajal.com/reembolso_devoluciones/" target="_blank" rel="noopener" class="footer-link">Políticas de envío y Reembolso</a>
                    </div>
                </div>

                <div class="footer-bottom">
                    <small>© <?php echo date('Y'); ?> Mapis Carvajal. Todos los derechos reservados.</small>
                </div>
            </div>
        </footer>

    <?php
    return ob_get_clean();
}
add_shortcode('neuromanifest_all_products', 'neuromanifest_all_products_shortcode');
add_shortcode('neuromanifest_landing', 'neuromanifest_landing_shortcode');

// Shortcode para la página de tienda personalizada
function neuromanifest_shop_shortcode($atts) {
    if (!class_exists('WooCommerce')) {
        return '<p>WooCommerce no está instalado.</p>';
    }
    
    $args = array(
        'post_type' => 'product',
        'posts_per_page' => -1,
        'orderby' => 'menu_order',
        'order' => 'ASC',
        'post_status' => 'publish'
    );
    
    $products = new WP_Query($args);
    
    ob_start();
    ?>
    
    <div class="neuromanifest-shop-wrapper">
        <div class="prolend-container">
            <div class="shop-header">
                <h1 class="shop-title">Nuestros <span class="prolend-highlight">NeuroManifest</span> Boxes</h1>
                <p class="shop-subtitle">Elige el ritual que se alinea con tu intención</p>
            </div>
            
            <?php if ($products->have_posts()) : ?>
                <div class="prolend-products-grid">
                    <?php 
                    $product_icons = array(
                        'esencial' => 'Lápiz_1.png',
                        'doble' => 'Diamante.png',
                        'triple' => 'Cohete.png'
                    );
                    $product_images = array(
                        'esencial' => 'Sencilla.jpeg',
                        'doble' => 'Doble.jpeg',
                        'triple' => 'Triple.jpeg'
                    );
                    $counter = 0;
                    
                    while ($products->have_posts()) : $products->the_post();
                        global $product;
                        $product_id = get_the_ID();
                        $title = get_the_title();
                        $price = $product->get_price_html();
                        $description = $product->get_short_description();
                        $permalink = get_permalink();
                        
                        // Determinar qué icono e imagen usar
                        $icon_key = ($counter == 0) ? 'esencial' : (($counter == 1) ? 'doble' : 'triple');
                        $is_featured = ($counter == 1);
                        $counter++;
                    ?>
                        
                        <div class="prolend-product-card <?php echo $is_featured ? 'prolend-featured' : ''; ?>">
                            <?php if ($is_featured) : ?>
                                <div class="prolend-featured-badge">MÁS POPULAR</div>
                            <?php endif; ?>
                            
                            <div class="prolend-product-icon">
                                <img src="<?php echo plugins_url('assets/img/icons/' . $product_icons[$icon_key], __FILE__); ?>" alt="Icono">
                            </div>
                            
                            <div class="prolend-product-image">
                                <?php if (has_post_thumbnail()) : ?>
                                    <?php the_post_thumbnail('medium'); ?>
                                <?php else : ?>
                                    <img src="<?php echo plugins_url('assets/img/Producto/' . $product_images[$icon_key], __FILE__); ?>" alt="<?php echo esc_attr($title); ?>">
                                <?php endif; ?>
                            </div>
                            
                            <div class="prolend-product-info">
                                <div class="prolend-product-header">
                                    <h3><?php echo esc_html($title); ?></h3>
                                    <div class="prolend-product-price"><?php echo $price; ?></div>
                                </div>
                                
                                <?php if ($description) : ?>
                                    <p class="prolend-product-desc"><?php echo wp_strip_all_tags($description); ?></p>
                                <?php endif; ?>
                                
                                <a href="<?php echo esc_url($permalink); ?>" class="prolend-product-btn">VER DETALLES</a>
                                <a href="?add-to-cart=<?php echo $product_id; ?>" class="prolend-product-btn prolend-product-btn-secondary" data-product-id="<?php echo $product_id; ?>">AGREGAR AL CARRITO</a>
                            </div>
                        </div>
                        
                    <?php endwhile; ?>
                </div>
            <?php else : ?>
                <p class="no-products">No hay productos disponibles en este momento.</p>
            <?php endif; ?>
            
            <?php wp_reset_postdata(); ?>
        </div>
    </div>
    
    <?php
    return ob_get_clean();
}
add_shortcode('neuromanifest_shop', 'neuromanifest_shop_shortcode');

// Shortcode: Políticas (texto sencillo y tipografía clara)
function neuromanifest_policies_shortcode($atts) {
    ob_start();




    ?>
    <div class="neuromanifest-policies">
        <h1 class="policies-title">Políticas de Mapis Carvajal</h1>

        <h2 class="policies-section-title">Política de Envíos</h2>
        <p>En Mapis Carvajal trabajamos para que tu experiencia sea clara desde el momento en que realizas tu compra hasta que recibes tu producto.</p>
        <ul>
            <li><strong>Cobertura de envíos:</strong> Realizamos envíos a todo el territorio colombiano.</li>
            <li><strong>Tiempos de procesamiento:</strong> Una vez confirmado el pago, tu pedido será procesado en un plazo de 1 a 3 días hábiles.</li>
            <li><strong>Tiempos de entrega (estimados):</strong>
                <ul>
                    <li>Ciudades principales: 3 a 5 días hábiles</li>
                    <li>En Bogotá: 1 a 3 días hábiles</li>
                </ul>
            </li>
            <li><strong>Costo de envío:</strong> Será calculado automáticamente al momento del checkout y dependerá de la ciudad de destino.</li>
            <li><strong>Seguimiento:</strong> Recibirás la información de seguimiento por correo o WhatsApp cuando el pedido sea despachado.</li>
        </ul>

        <h2 class="policies-section-title">Política de Cambios y Devoluciones</h2>
        <p>Nuestros productos están diseñados como experiencias cuidadas y personalizadas. Aplican las siguientes condiciones:</p>
        <ul>
            <li><strong>Cambios:</strong> Solo se aceptan cambios si el producto llega con defectos de fábrica, es incorrecto o incompleto. Debes reportar la novedad dentro de las 48 horas siguientes a la recepción, con evidencia fotográfica.</li>
            <li><strong>Devoluciones:</strong> No se aceptan devoluciones por cambio de opinión, uso incorrecto o expectativas personales (higiene y personalización).</li>
        </ul>

        <h2 class="policies-section-title">Política de Reembolsos</h2>
        <p>Los reembolsos aplican únicamente en caso de producto defectuoso o error comprobable en el envío por parte de Mapis Carvajal. Una vez aprobado, el reembolso se realiza por el mismo medio de pago en 5 a 10 días hábiles aprox. Los costos de envío no son reembolsables.</p>

        <h2 class="policies-section-title">Política de Privacidad</h2>
        <p>Respetamos y protegemos tus datos personales. Los usamos únicamente para procesar pedidos, enviar información relacionada y compartir contenido con tu consentimiento. No vendemos datos a terceros. El tratamiento se realiza conforme a la Ley 1581 de 2012.</p>

        <h2 class="policies-section-title">Términos y Condiciones</h2>
        <p>Al utilizar este sitio y realizar una compra aceptas que los productos no sustituyen tratamientos médicos ni terapias profesionales; el contenido tiene fines educativos y los resultados varían. Todo el material es propiedad intelectual de Mapis Carvajal.</p>

        <h2 class="policies-section-title">Aviso Importante</h2>
        <p>Los productos son herramientas de acompañamiento personal y no reemplazan diagnósticos ni tratamientos médicos. Ante cualquier condición de salud, consulta un profesional.</p>

        <h2 class="policies-section-title">Contacto</h2>
        <p>Para inquietudes relacionadas con pedidos, envíos o información general, contáctanos por WhatsApp, correo electrónico o redes sociales oficiales. Horario de atención: lunes a viernes en horario laboral.</p>

    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('neuromanifest_policies', 'neuromanifest_policies_shortcode');

// Shortcode: Mostrar todos los productos (simple, estético, reutilizable)
function neuromanifest_all_products_shortcode($atts) {
    if ( ! class_exists('WooCommerce') ) {
        return '<p>WooCommerce no está disponible.</p>';
    }

    $products = wc_get_products(array(
        'limit' => -1,
        'status' => 'publish',
        'orderby' => 'date',
        'order' => 'ASC',
    ));

    ob_start();
    ?>
    <div class="prolend-products">
        <div class="prolend-container">
            <div class="prolend-products-grid">
                <?php foreach ( $products as $product ) :
                    $is_featured = $product->is_featured();
                    ?>
                    <div class="prolend-product-card <?php echo $is_featured ? 'prolend-featured' : ''; ?>">
                        <?php if ( $is_featured ) : ?>
                            <div class="prolend-featured-badge">MÁS POPULAR</div>
                        <?php endif; ?>

                        <div class="prolend-product-icon">
                            <img src="<?php echo plugins_url('assets/img/icons/Diamante.png', __FILE__); ?>" alt="Icono">
                        </div>

                        <div class="prolend-product-image">
                            <?php echo $product->get_image('medium'); ?>
                        </div>

                        <div class="prolend-product-info">
                            <div class="prolend-product-header">
                                <h3><?php echo esc_html( $product->get_name() ); ?></h3>
                                <div class="prolend-product-price"><?php echo $product->get_price_html(); ?></div>
                            </div>

                            <?php if ( $desc = $product->get_short_description() ) : ?>
                                <p class="prolend-product-desc"><?php echo esc_html( wp_strip_all_tags( $desc ) ); ?></p>
                            <?php endif; ?>

                            <a href="?add-to-cart=<?php echo esc_attr( $product->get_id() ); ?>" class="prolend-product-btn" data-product-id="<?php echo esc_attr( $product->get_id() ); ?>">AGREGAR AL CARRITO</a>
                            <a href="<?php echo esc_url( get_permalink( $product->get_id() ) ); ?>" class="prolend-product-details">VER MÁS DETALLES</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <?php
    return ob_get_clean();
}

add_shortcode('neuromanifest_all_products', 'neuromanifest_all_products_shortcode');

/**
 * Personalizaciones ligeras del checkout: etiquetas, país por defecto y campos requeridos
 */
add_filter('woocommerce_checkout_fields', 'nm_customize_checkout_fields', 20, 1);
function nm_customize_checkout_fields($fields){
    // Forzar país por defecto y ocultarlo (solo Colombia)
    if (isset($fields['billing']['billing_country'])) {
        $fields['billing']['billing_country']['default'] = 'CO';
        $fields['billing']['billing_country']['type'] = 'hidden';
        $fields['billing']['billing_country']['priority'] = 30;
    }
    if (isset($fields['shipping']['shipping_country'])) {
        $fields['shipping']['shipping_country']['default'] = 'CO';
        $fields['shipping']['shipping_country']['type'] = 'hidden';
    }

    // Etiquetas y orden (prioridades)
    if (isset($fields['billing']['billing_first_name'])) {
        $fields['billing']['billing_first_name']['label'] = 'Primer Nombre';
        $fields['billing']['billing_first_name']['priority'] = 10;
    }
    if (isset($fields['billing']['billing_last_name'])) {
        $fields['billing']['billing_last_name']['label'] = 'Apellido';
        $fields['billing']['billing_last_name']['priority'] = 20;
    }
    // Campos de documento: tipo y número (se muestran entre apellido y departamento)
    $fields['billing']['billing_doc_type'] = array(
        'type' => 'select',
        'label' => 'Tipo de documento',
        'required' => true,
        'class' => array('form-row-first'),
        'options' => array(
            '' => 'Seleccionar...',
            'CC' => 'Cédula de Ciudadanía (CC)',
            'NIT' => 'NIT',
            'PASAPORTE' => 'Pasaporte',
            'CE' => 'Cédula de Extranjería (CE)'
        ),
        'priority' => 25
    );
    $fields['billing']['billing_doc_number'] = array(
        'type' => 'text',
        'label' => 'Número de documento',
        'required' => true,
        'class' => array('form-row-last'),
        'priority' => 35
    );
    if (isset($fields['billing']['billing_state'])) {
        $fields['billing']['billing_state']['label'] = 'Departamento';
        $fields['billing']['billing_state']['priority'] = 40;
    }
    if (isset($fields['billing']['billing_city'])) {
        $fields['billing']['billing_city']['label'] = 'Ciudad';
        $fields['billing']['billing_city']['priority'] = 45;
    }
    if (isset($fields['billing']['billing_address_1'])) {
        $fields['billing']['billing_address_1']['label'] = 'Dirección de calle';
        $fields['billing']['billing_address_1']['priority'] = 50;
    }
    if (isset($fields['billing']['billing_phone'])) {
        $fields['billing']['billing_phone']['required'] = true;
        $fields['billing']['billing_phone']['label'] = 'Celular';
        $fields['billing']['billing_phone']['priority'] = 60;
    }
    if (isset($fields['billing']['billing_email'])) {
        $fields['billing']['billing_email']['priority'] = 70;
    }

    // Campos de documento para envío (cuando la dirección de envío es distinta)
    $fields['shipping']['shipping_doc_type'] = array(
        'type' => 'select',
        'label' => 'Tipo de documento (envío)',
        'required' => false,
        'class' => array('form-row-first'),
        'options' => array(
            '' => 'Seleccionar...',
            'CC' => 'Cédula de Ciudadanía (CC)',
            'NIT' => 'NIT',
            'PASAPORTE' => 'Pasaporte',
            'CE' => 'Cédula de Extranjería (CE)'
        ),
        'priority' => 25
    );
    $fields['shipping']['shipping_doc_number'] = array(
        'type' => 'text',
        'label' => 'Número de documento (envío)',
        'required' => false,
        'class' => array('form-row-last'),
        'priority' => 35
    );

    // Etiquetas y orden para campos de envío: Departamento luego Ciudad
    if (isset($fields['shipping']['shipping_state'])) {
        $fields['shipping']['shipping_state']['label'] = 'Departamento';
        $fields['shipping']['shipping_state']['priority'] = 40;
    }
    if (isset($fields['shipping']['shipping_city'])) {
        $fields['shipping']['shipping_city']['label'] = 'Ciudad';
        $fields['shipping']['shipping_city']['priority'] = 45;
    }

    // Remover campos que no quieres mostrar
    if (isset($fields['billing']['billing_address_2'])) {
        unset($fields['billing']['billing_address_2']);
    }
    if (isset($fields['billing']['billing_postcode'])) {
        unset($fields['billing']['billing_postcode']);
    }
    // Nota: no eliminamos `billing_city` para asegurar compatibilidad
    // con el widget de checkout (Elementor) que renderiza los campos nativos.

    return $fields;
}

/**
 * Traducciones puntuales para cadenas del checkout
 */
add_filter('gettext', 'nm_translate_checkout_strings', 20, 3);
function nm_translate_checkout_strings($translated_text, $text, $domain){
    // Solo intervenir cadenas de WooCommerce / front-end
    $needle = trim($text);
    if(in_array($domain, array('woocommerce','default','woocommerce-admin','woocommerce-core'))){
        if(strcasecmp($needle, 'Billing Details') === 0 || strcasecmp($needle, 'Billing details') === 0){
            return 'Detalles de facturación';
        }
        if($needle === 'Ship to a different address?'){
            return '¿La dirección de envío es distinta a la de facturación?';
        }
    }
    return $translated_text;
}

// -- Mejoras y fallback: asegurar país por defecto y lista de departamentos para CO
add_filter('default_checkout_billing_country', function($country){ return 'CO'; });
add_filter('default_checkout_shipping_country', function($country){ return 'CO'; });

// Asegurar que WC Customer tenga país por defecto (fallback)
add_action('template_redirect', function(){
    if(function_exists('is_checkout') && is_checkout() && class_exists('WC')){
        $customer = WC()->customer;
        if($customer && empty($customer->get_billing_country())){
            $customer->set_billing_country('CO');
        }
        if($customer && empty($customer->get_shipping_country())){
            $customer->set_shipping_country('CO');
        }
    }
});

// Registrar los departamentos (estados) de Colombia para WooCommerce
add_filter('woocommerce_states', 'nm_woocommerce_states_co', 1);
function nm_woocommerce_states_co($states){
    $states['CO'] = array(
        // Use a single canonical key for Bogotá
        'DC' => 'Bogotá D.C.',
        'Amazonas' => 'Amazonas',
        'Antioquia' => 'Antioquia',
        'Arauca' => 'Arauca',
        'Atlántico' => 'Atlántico',
        'Bolívar' => 'Bolívar',
        'Boyacá' => 'Boyacá',
        'Caldas' => 'Caldas',
        'Caquetá' => 'Caquetá',
        'Casanare' => 'Casanare',
        'Cauca' => 'Cauca',
        'Cesar' => 'Cesar',
        'Chocó' => 'Chocó',
        'Córdoba' => 'Córdoba',
        'Cundinamarca' => 'Cundinamarca',
        'Guainía' => 'Guainía',
        'Guaviare' => 'Guaviare',
        'Huila' => 'Huila',
        'La Guajira' => 'La Guajira',
        'Magdalena' => 'Magdalena',
        'Meta' => 'Meta',
        'Nariño' => 'Nariño',
        'Norte de Santander' => 'Norte de Santander',
        'Putumayo' => 'Putumayo',
        'Quindío' => 'Quindío',
        'Risaralda' => 'Risaralda',
        'San Andrés y Providencia' => 'San Andrés y Providencia',
        'Santander' => 'Santander',
        'Sucre' => 'Sucre',
        'Tolima' => 'Tolima',
        'Valle del Cauca' => 'Valle del Cauca',
        'Vaupés' => 'Vaupés',
        'Vichada' => 'Vichada'
    );
    return $states;
}

// Mejorar traducción de cadenas clave soportando variaciones y mayúsculas/minúsculas
add_filter('gettext', 'nm_translate_checkout_strings_more', 30, 3);
function nm_translate_checkout_strings_more($translated_text, $text, $domain){
    $needle = trim($text);
    // Lista de reemplazos simples
    $replacements = array(
        'Billing details' => 'Detalles de facturación',
        'Billing Details' => 'Detalles de facturación',
        'Billing' => 'Facturación',
        'Ship to a different address?' => '¿La dirección de envío es distinta a la de facturación?',
        'Ship to a different address' => '¿La dirección de envío es distinta a la de facturación?'
    );

    foreach($replacements as $from => $to){
        if(strcasecmp($needle, $from) === 0){
            return $to;
        }
    }

    return $translated_text;
}

// Validar campos de documento en el proceso de checkout
add_action('woocommerce_checkout_process', 'nm_validate_document_fields');
// Ensure the validation function exists — provide a safe fallback if it's missing.
if ( ! function_exists('nm_validate_document_fields') ) {
    function nm_validate_document_fields() {
        // Basic safe stub: if you have custom billing/shipping document fields
        // add validation here. Keep silent if fields are not present so checkout
        // doesn't break. Example:
        if ( isset( $_POST['billing_doc_number'] ) ) {
            $doc = trim( sanitize_text_field( wp_unslash( $_POST['billing_doc_number'] ) ) );
            if ( $doc === '' ) {
                // Optionally require the field: uncomment next line to enforce
                // wc_add_notice( __( 'Por favor ingresa tu número de documento.', 'neuromanifest' ), 'error' );
            }
        }
    }
}

/**
 * Log limited, non-sensitive checkout/payment POST info to help debug tokenization issues.
 * Only runs when WP_DEBUG is enabled to avoid logging in production unexpectedly.
 */
add_action('woocommerce_checkout_process', 'nm_log_mercadopago_checkout_info', 5);
function nm_log_mercadopago_checkout_info() {
    if ( ! ( defined('WP_DEBUG') && WP_DEBUG ) ) {
        return;
    }

    if ( ! function_exists('wc_get_logger') ) {
        return;
    }

    $logger = wc_get_logger();
    $context = array( 'source' => 'neuromanifest-mercadopago' );

    $post = isset($_POST) && is_array($_POST) ? $_POST : array();

    // Keys we care about (tokens and card-related). We WILL NOT log raw PAN or CVV; only presence and masked last4.
    $keys = array(
        'payment_method', 'token', 'card_token', 'mp_card_token', 'cardNumber', 'cardnumber', 'card[number]',
        'expirationMonth', 'expirationMonth', 'expirationYear', 'securityCode', 'security_code', 'cardholderName',
        'identificationType', 'identificationType', 'identification', 'installments'
    );

    $report = array();
    $report['payment_method'] = isset($post['payment_method']) ? sanitize_text_field($post['payment_method']) : '(none)';

    foreach ( $keys as $k ) {
        if ( isset( $post[ $k ] ) ) {
            $val = $post[ $k ];
            // If it looks like a full card number (digits longer than 6), never log full value — mask to last4
            if ( is_string($val) && preg_match('/^[0-9 \-]+$/', $val) && strlen( preg_replace('/[^0-9]/','',$val) ) >= 4 ) {
                $digits = preg_replace('/[^0-9]/','',$val);
                $last4 = substr($digits, -4);
                $report[ $k ] = array('present' => true, 'masked' => '**** **** **** ' . $last4, 'length' => strlen($digits));
            } else {
                // For other values, just log presence and non-empty status and length
                $report[ $k ] = array('present' => true, 'empty' => ( trim((string)$val) === '' ), 'length' => is_scalar($val) ? strlen((string)$val) : null);
            }
        } else {
            $report[ $k ] = array('present' => false);
        }
    }

    // Additional helpful flags
    $report['has_any_token'] = (!empty($post['token']) || !empty($post['card_token']) || !empty($post['mp_card_token']));

    // Send to WooCommerce logger as debug JSON
    $logger->debug('Checkout POST snapshot: ' . wp_json_encode($report), $context);
}
// Upsell removed: function neuromanifest_cart_upsell and its hook have been disabled.

// Incluir campos de documento en los emails de WooCommerce
add_filter('woocommerce_email_order_meta_fields', 'nm_add_document_to_email', 10, 3);
function nm_add_document_to_email($fields, $sent_to_admin, $order){
    $doc_type = get_post_meta($order->get_id(), '_billing_doc_type', true);
    $doc_number = get_post_meta($order->get_id(), '_billing_doc_number', true);
    if ( $doc_type ) {
        $fields['billing_doc_type'] = array(
            'label' => 'Tipo de documento',
            'value' => $doc_type
        );
    }
    if ( $doc_number ) {
        $fields['billing_doc_number'] = array(
            'label' => 'Número de documento',
            'value' => $doc_number
        );
    }
    // Añadir campos de envío si existen
    $s_doc_type = get_post_meta($order->get_id(), '_shipping_doc_type', true);
    $s_doc_number = get_post_meta($order->get_id(), '_shipping_doc_number', true);
    if ( $s_doc_type ) {
        $fields['shipping_doc_type'] = array(
            'label' => 'Tipo de documento (envío)',
            'value' => $s_doc_type
        );
    }
    if ( $s_doc_number ) {
        $fields['shipping_doc_number'] = array(
            'label' => 'Número de documento (envío)',
            'value' => $s_doc_number
        );
    }
    return $fields;
}

// Agregar productos sugeridos al final del carrito
function neuromanifest_cart_upsell() {
    if (!class_exists('WooCommerce')) {
        return;
    }
    
    // Obtener IDs de productos en el carrito
    $cart_product_ids = array();
    foreach (WC()->cart->get_cart() as $cart_item) {
        $cart_product_ids[] = $cart_item['product_id'];
    }
    
    // Obtener todos los productos
    $args = array(
        'post_type' => 'product',
        'posts_per_page' => 3,
        'post__not_in' => $cart_product_ids,
        'orderby' => 'menu_order',
        'order' => 'ASC'
    );
    
    $products = new WP_Query($args);
    
    if (!$products->have_posts()) {
        return;
    }
    
    $product_icons = array('Lápiz_1.png', 'Diamante.png', 'Cohete.png');
    $product_images = array('Sencilla.jpeg', 'Doble.jpeg', 'Triple.jpeg');
    ?>
    
    <div class="neuromanifest-cart-upsell">
        <div class="prolend-container">
            <h3 class="upsell-title">¿Te faltó algo? <span class="prolend-highlight">Completa tu ritual</span></h3>
            <div class="upsell-products-grid">
                <?php 
                $counter = 0;
                while ($products->have_posts()) : $products->the_post();
                    global $product;
                    $product_id = get_the_ID();
                    $title = get_the_title();
                    $price = $product->get_price_html();
                ?>
                    <div class="upsell-product-card">
                        <div class="prolend-product-icon">
                            <img src="<?php echo plugins_url('assets/img/icons/' . $product_icons[$counter], __FILE__); ?>" alt="Icono">
                        </div>
                        <div class="upsell-product-image">
                            <img src="<?php echo plugins_url('assets/img/Producto/' . $product_images[$counter], __FILE__); ?>" alt="<?php echo esc_attr($title); ?>">
                        </div>
                        <h4 class="upsell-product-title"><?php echo esc_html($title); ?></h4>
                        <div class="upsell-product-price"><?php echo $price; ?></div>
                        <a href="?add-to-cart=<?php echo $product_id; ?>" class="upsell-add-btn" data-product-id="<?php echo $product_id; ?>">+ AGREGAR</a>
                    </div>
                <?php 
                    $counter++;
                endwhile; 
                wp_reset_postdata();
                ?>
            </div>
        </div>
    </div>
    
    <?php
}
// remove upsell: add_action('woocommerce_after_cart_table', 'neuromanifest_cart_upsell');

// Redireccionar al carrito después de agregar producto
add_filter('woocommerce_add_to_cart_redirect', 'neuromanifest_redirect_to_cart');
function neuromanifest_redirect_to_cart() {
    return wc_get_cart_url();
}

// AJAX handler para actualizar cantidad de carrito
add_action('wp_ajax_neuromanifest_update_qty', 'neuromanifest_update_qty');
add_action('wp_ajax_nopriv_neuromanifest_update_qty', 'neuromanifest_update_qty');
function neuromanifest_update_qty() {
    check_ajax_referer('neuromanifest_nonce', 'nonce');

    if (!class_exists('WooCommerce')) {
        wp_send_json_error('WooCommerce no disponible');
    }

    $cart_item_key = isset($_POST['cart_item_key']) ? sanitize_text_field($_POST['cart_item_key']) : '';
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;

    if (empty($cart_item_key)) {
        wp_send_json_error('Clave de carrito inválida');
    }

    // Actualizar cantidad (true recalcula los totales)
    WC()->cart->set_quantity($cart_item_key, $quantity, true);

    // Obtener subtotal del ítem actualizado
    $item_subtotal = '';
    foreach (WC()->cart->get_cart() as $key => $cart_item) {
        if ($key === $cart_item_key) {
            $product = $cart_item['data'];
            $item_subtotal = WC()->cart->get_product_subtotal($product, $cart_item['quantity']);
            break;
        }
    }

    $cart_subtotal = WC()->cart->get_cart_subtotal();
    $cart_total = WC()->cart->get_total();

    wp_send_json_success(array(
        'item_subtotal_html' => $item_subtotal,
        'cart_subtotal_html' => $cart_subtotal,
        'cart_total_html' => $cart_total
    ));
}

// Shortcode para checkout/finalizar compra personalizado
function neuromanifest_checkout_shortcode($atts) {
    if (!class_exists('WooCommerce')) {
        return '<p>WooCommerce no está instalado.</p>';
    }
    
    if (WC()->cart->is_empty()) {
        return '<div class="checkout-empty"><p>Tu carrito está vacío. <a href="/">Ir a la tienda</a></p></div>';
    }
    
    ob_start();
    ?>
    
    <div class="neuromanifest-checkout-wrapper">
        <div class="prolend-container">
            
            <h1 class="checkout-title">Finalizar <span class="prolend-highlight">Compra</span></h1>
            
            <div class="checkout-grid">
                
                <!-- Formulario de checkout -->
                <div class="checkout-form">
                    
                    <form id="nm-checkout-form" name="checkout" method="post" class="nm-checkout-form checkout woocommerce-checkout" action="<?php echo esc_url(wc_get_checkout_url()); ?>" enctype="multipart/form-data">
                        
                        <!-- Reordenado: Primer Nombre, Apellido, País (oculto = CO), Departamento, Dirección, Celular, Correo -->
                        <div class="checkout-section">
                            <div class="form-row-group">
                                <div class="form-row half-width">
                                    <label for="billing_first_name">Primer Nombre *</label>
                                    <input type="text" id="billing_first_name" name="billing_first_name" required
                                           value="<?php echo esc_attr(WC()->checkout->get_value('billing_first_name')); ?>">
                                </div>
                                <div class="form-row half-width">
                                    <label for="billing_last_name">Apellido *</label>
                                    <input type="text" id="billing_last_name" name="billing_last_name" required
                                           value="<?php echo esc_attr(WC()->checkout->get_value('billing_last_name')); ?>">
                                </div>
                            </div>

                            <!-- Documento: tipo y número (después de nombre y apellido) -->
                            <div class="form-row-group">
                                <div class="form-row half-width">
                                    <label for="billing_doc_type">Tipo de documento *</label>
                                    <select id="billing_doc_type" name="billing_doc_type" required>
                                        <option value="">Seleccionar...</option>
                                        <option value="CC">Cédula de Ciudadanía (CC)</option>
                                        <option value="NIT">NIT</option>
                                        <option value="PASAPORTE">Pasaporte</option>
                                        <option value="CE">Cédula de Extranjería (CE)</option>
                                    </select>
                                </div>
                                <div class="form-row half-width">
                                    <label for="billing_doc_number">Número de documento *</label>
                                    <input type="text" id="billing_doc_number" name="billing_doc_number" required
                                           value="<?php echo esc_attr(WC()->checkout->get_value('billing_doc_number')); ?>">
                                </div>
                            </div>

                            <!-- País fijo (no seleccionable) -->
                            <input type="hidden" id="billing_country" name="billing_country" value="CO">

                            <div class="form-row-group">
                                <div class="form-row half-width">
                                    <label for="billing_state">Departamento *</label>
                                    <select id="billing_state" name="billing_state" required>
                                        <option value="">Seleccionar...</option>
                                        <?php
                                        if ( function_exists('WC') ) {
                                            $co_states = WC()->countries->get_states( 'CO' );
                                            foreach ( $co_states as $state_key => $state_label ) {
                                                // Ensure we output the label and keep the key as value so WC validation matches
                                                $selected = ( isset( $_POST['billing_state'] ) && $_POST['billing_state'] === $state_key ) ? ' selected' : '';
                                                echo '<option value="' . esc_attr( $state_key ) . '"' . $selected . '>' . esc_html( $state_label ) . '</option>';
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>

                                <div class="form-row half-width">
                                    <label for="billing_city">Ciudad *</label>
                                    <input type="text" id="billing_city" name="billing_city" required
                                           value="<?php echo esc_attr(WC()->checkout->get_value('billing_city')); ?>">
                                </div>
                            </div>

                            <div class="form-row-group">
                                <div class="form-row half-width">
                                    <label for="billing_address_1">Dirección de calle *</label>
                                    <input type="text" id="billing_address_1" name="billing_address_1" required
                                           placeholder="Calle, Carrera, Número..."
                                           value="<?php echo esc_attr(WC()->checkout->get_value('billing_address_1')); ?>">
                                </div>
                            </div>

                            <div class="form-row full-width">
                                <label for="billing_phone">Celular *</label>
                                <input type="tel" id="billing_phone" name="billing_phone" required
                                       value="<?php echo esc_attr(WC()->checkout->get_value('billing_phone')); ?>">
                            </div>

                            <div class="form-row full-width">
                                <label for="billing_email">Correo electrónico *</label>
                                <input type="email" id="billing_email" name="billing_email" required 
                                       value="<?php echo esc_attr(WC()->checkout->get_value('billing_email')); ?>">
                            </div>
                        </div>
                        
                        <!-- Dirección de envío -->
                        <div class="checkout-section">
                            <h2 class="section-title">Dirección de Envío</h2>

                            <div class="form-row full-width">
                                <label for="shipping_address_1">Dirección *</label>
                                <input type="text" id="shipping_address_1" name="shipping_address_1" 
                                       placeholder="Calle, Carrera, Número..." required
                                       value="<?php echo esc_attr(WC()->checkout->get_value('shipping_address_1')); ?>">
                            </div>

                            <div class="form-row full-width">
                                <label for="shipping_address_2">Apartamento, suite, etc. (opcional)</label>
                                <input type="text" id="shipping_address_2" name="shipping_address_2"
                                       value="<?php echo esc_attr(WC()->checkout->get_value('shipping_address_2')); ?>">
                            </div>

                            <div class="form-row-group">
                                <div class="form-row half-width">
                                    <label for="shipping_state">Departamento *</label>
                                    <select id="shipping_state" name="shipping_state" required>
                                        <option value="">Seleccionar...</option>
                                        <?php
                                        if ( function_exists('WC') ) {
                                            $co_states = WC()->countries->get_states( 'CO' );
                                            foreach ( $co_states as $state_key => $state_label ) {
                                                $selected = ( isset( $_POST['shipping_state'] ) && $_POST['shipping_state'] === $state_key ) ? ' selected' : '';
                                                echo '<option value="' . esc_attr( $state_key ) . '"' . $selected . '>' . esc_html( $state_label ) . '</option>';
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>

                                <div class="form-row half-width">
                                    <label for="shipping_city">Ciudad *</label>
                                    <input type="text" id="shipping_city" name="shipping_city" required
                                           value="<?php echo esc_attr(WC()->checkout->get_value('shipping_city')); ?>">
                                </div>
                            </div>

                            <div class="form-row-group">
                                <div class="form-row half-width">
                                    <label for="shipping_postcode">Código Postal (opcional)</label>
                                    <input type="text" id="shipping_postcode" name="shipping_postcode"
                                           value="<?php echo esc_attr(WC()->checkout->get_value('shipping_postcode')); ?>">
                                </div>
                            </div>

                            <input type="hidden" name="shipping_country" value="CO">
                        </div>
                        
                        <!-- Notas adicionales -->
                        <div class="checkout-section">
                            <h2 class="section-title">Información Adicional (opcional)</h2>
                            
                            <div class="form-row full-width">
                                <label for="order_comments">Notas del pedido</label>
                                <textarea id="order_comments" name="order_comments" rows="4"
                                          placeholder="Indicaciones especiales para la entrega..."><?php echo esc_textarea(WC()->checkout->get_value('order_comments')); ?></textarea>
                            </div>
                        </div>
                        
                        <?php /* mantengo el formulario abierto para incluir el área de pago dentro de la UX */ ?>
                    
                </div>
                
                <!-- Resumen del pedido -->
                <div class="checkout-summary">
                    <h2 class="summary-title">Resumen del <span class="prolend-highlight">Pedido</span></h2>
                    
                    <div class="summary-products">
                        <?php 
                        // Forzar moneda COP temporalmente para la renderización de este checkout
                        add_filter('woocommerce_currency', 'nm_force_currency_cop');
                        // Log de depuración del carrito (server-side)
                        nm_log_cart_debug('checkout_summary');

                        foreach (WC()->cart->get_cart() as $cart_item) :
                            $_product = $cart_item['data'];
                            $product_name = $_product->get_name();
                            $quantity = $cart_item['quantity'];
                            $subtotal = WC()->cart->get_product_subtotal($_product, $quantity);
                        ?>
                            <div class="summary-product-item">
                                <div class="product-info">
                                    <span class="product-name"><?php echo esc_html($product_name); ?></span>
                                    <span class="product-qty">x <?php echo $quantity; ?></span>
                                </div>
                                <span class="product-price"><?php echo $subtotal; ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="summary-totals">
                        <?php
                            $products_total = (float) WC()->cart->get_cart_contents_total();
                                $shipping_total = (float) WC()->cart->get_shipping_total();
                                $cart_count = (int) WC()->cart->get_cart_contents_count();
                        ?>
                        <div class="total-row">
                            <span>Subtotal:</span>
                            <span><?php echo wc_price($products_total); ?></span>
                        </div>

                        <?php if ( $shipping_total > 0 ) : ?>
                            <div class="total-row">
                                <span>Envío:</span>
                                <span><?php echo wc_price($shipping_total); ?></span>
                            </div>
                        <?php endif; ?>

                        <div class="total-row total-final">
                            <span>Total:</span>
                            <span><?php echo WC()->cart->get_total(); ?></span>
                        </div>
                    <?php
                    // Quitar el filtro de moneda forzada para no afectar el resto
                    remove_filter('woocommerce_currency', 'nm_force_currency_cop');
                    ?>
                    </div>
                    
                    <div class="payment-section">
                        <h3 class="payment-title">Método de Pago</h3>

                        <div class="terms-checkbox">
                            <label>
                                <input type="checkbox" id="terms" name="terms" required>
                                <span>He leído y acepto los <a href="/terminos" target="_blank">términos y condiciones</a></span>
                            </label>
                        </div>

                        <?php wp_nonce_field('woocommerce-process_checkout', 'woocommerce-process-checkout-nonce'); ?>
                        <input type="hidden" name="action" value="woocommerce_checkout">

                        <?php if ( WC()->cart->needs_payment() ) : ?>
                            <div id="payment" class="woocommerce-checkout-payment">
                                <?php
                                // Forzar contexto de checkout para que gateways se inicialicen correctamente
                                add_filter('woocommerce_is_checkout', '__return_true');

                                // Encolar scripts de checkout si están registrados
                                if ( wp_script_is('wc-checkout', 'registered') ) {
                                    wp_enqueue_script('wc-checkout');
                                }
                                if ( wp_script_is('wc-payment', 'registered') ) {
                                    wp_enqueue_script('wc-payment');
                                }
                                if ( wp_script_is('jquery-blockui', 'registered') ) {
                                    wp_enqueue_script('jquery-blockui');
                                }

                                // Obtener gateways disponibles para debug
                                $available_gateways = array();
                                if ( function_exists('WC') && method_exists(WC(), 'payment_gateways') ) {
                                    try {
                                        $available_gateways = WC()->payment_gateways()->get_available_payment_gateways();
                                    } catch (Exception $e) {
                                        $available_gateways = array('error' => $e->getMessage());
                                    }
                                }

                                // Renderizar métodos de pago (permite que los gateways inyecten scripts/HTML)
                                ob_start();
                                do_action('woocommerce_review_order_before_payment');
                                if ( function_exists('woocommerce_checkout_payment') ) {
                                    woocommerce_checkout_payment();
                                } else {
                                    wc_get_template( 'checkout/payment.php' );
                                }
                                do_action('woocommerce_review_order_after_payment');
                                $payment_html = ob_get_clean();

                                // Log en debug.log
                                if ( function_exists('error_log') ) {
                                    $gateway_keys = is_array($available_gateways) ? array_keys($available_gateways) : array();
                                    error_log('neuromanifest: available_payment_gateways => ' . print_r($gateway_keys, true));
                                    $sanitized = preg_replace('/\s+/', ' ', strip_tags($payment_html));
                                    error_log('neuromanifest: payment_html_preview => ' . substr($sanitized, 0, 2000));
                                }

                                // Imprimir HTML generado
                                echo $payment_html;

                                // Log rápido en consola del navegador
                                echo '<script>console.log("neuromanifest: available_gateways", ' . json_encode(is_array($available_gateways) ? array_keys($available_gateways) : $available_gateways) . ');</script>';

                                // Quitar filtro temporal
                                remove_filter('woocommerce_is_checkout', '__return_true');
                                ?>
                            </div>
                        <?php else : ?>
                            <p><?php esc_html_e('No hay métodos de pago disponibles. Por favor revisa la configuración de WooCommerce.', 'neuromanifest'); ?></p>
                        <?php endif; ?>

                    </div>

                    </form>
                </div>
                
            </div>
            
        </div>
    </div>
    
    <?php
    return ob_get_clean();
}
// Registrar shortcode personalizado de checkout para usar en páginas/Elementor
add_shortcode('neuromanifest_checkout', 'neuromanifest_checkout_shortcode');

// Funciones auxiliares para forzar moneda COP temporalmente en renderizado
function nm_force_currency_cop() {
    return 'COP';
}

function nm_log_cart_debug($context = '') {
    if (!function_exists('WC')) return;
    $cart = WC()->cart;
    if (!$cart) return;
    $items = $cart->get_cart();
    $log = array();
    foreach ($items as $key => $item) {
        $product = $item['data'];
        $log[] = array(
            'key' => $key,
            'product_id' => $item['product_id'],
            'name' => $product ? $product->get_name() : '',
            'price_raw' => $product ? $product->get_price() : '',
            // line totals stored by WC are numeric (floats) — log both raw and formatted
            'line_total_raw' => isset($item['line_total']) ? (float) $item['line_total'] : null,
            'line_subtotal_raw' => isset($item['line_subtotal']) ? (float) $item['line_subtotal'] : null,
            'price_formatted' => $product ? wc_price($product->get_price()) : '',
            'quantity' => $item['quantity'],
            'line_total' => isset($item['line_total']) ? $item['line_total'] : '',
            'line_subtotal' => isset($item['line_subtotal']) ? $item['line_subtotal'] : ''
        );
    }
    // Valores numéricos crudos desde el objeto WC_Cart
    $cart_total_raw = isset($cart->total) ? (float) $cart->total : null; // raw total (float)
    $cart_subtotal_raw = isset($cart->subtotal) ? (float) $cart->subtotal : null; // raw subtotal (float)
    $cart_shipping_raw = (float) $cart->get_shipping_total();
    $symbol = get_woocommerce_currency_symbol();
    if (is_null($symbol)) {
        $symbol = '';
    }
    $summary = array(
        'cart_contents_total' => $cart->get_cart_contents_total(),
        'cart_subtotal_raw' => $cart_subtotal_raw,
        'cart_shipping_raw' => $cart_shipping_raw,
        'cart_total_raw' => $cart_total_raw,
        'cart_total_formatted' => $cart->get_total(),
        'currency' => get_woocommerce_currency(),
        'currency_symbol' => html_entity_decode($symbol)
    );
    if (function_exists('error_log')) {
        error_log("[neuromanifest-debug] $context cart_items: " . print_r($log, true));
        error_log("[neuromanifest-debug] $context summary: " . print_r($summary, true));
    }
}

/**
 * Parse a localized numeric price string into a float.
 * Handles formats like "335.000" (thousands separator) and "1.234,56".
 */
function nm_parse_localized_price($price_string) {
    if ($price_string === null || $price_string === '') return null;
    // Keep digits, dot and comma
    $s = preg_replace('/[^0-9\.,]/', '', (string) $price_string);
    if ($s === '') return null;
    // If contains comma, assume comma is decimal separator and dots are thousands
    if (strpos($s, ',') !== false) {
        $s = str_replace('.', '', $s); // remove thousands
        $s = str_replace(',', '.', $s); // decimal to dot
    } else {
        // No comma: remove all dots (they are thousands separators)
        $s = str_replace('.', '', $s);
    }
    // Final cast
    return is_numeric($s) ? (float) $s : null;
}

/**
 * Normalize product prices in the cart before totals are calculated.
 * This guards against prices stored with thousands separators like "335.000".
 */
function nm_normalize_cart_item_prices( WC_Cart $cart ) {
    if ( did_action('woocommerce_before_calculate_totals') && ! defined('NM_NORMALIZED_PRICES') ) {
        // run only once per request
        define('NM_NORMALIZED_PRICES', true);
    }
    if ( ! $cart ) return;
    foreach ( $cart->get_cart() as $cart_item_key => $cart_item ) {
        $product = $cart_item['data'];
        if ( ! $product ) continue;
        $raw_price = $product->get_price();
        $normalized = nm_parse_localized_price($raw_price);
        if ( $normalized !== null ) {
            // If normalized differs significantly from current numeric value, set it
            $current = (float) $product->get_price();
            if ( abs($current - $normalized) > 0.0001 ) {
                $product->set_price($normalized);
            }
        }
    }
}
add_action('woocommerce_before_calculate_totals', 'nm_normalize_cart_item_prices', 5);

/**
 * Admin trigger: scan postmeta and fix localized price strings stored with thousands separators.
 * - Adds a backup into option 'nm_price_fix_backup' with meta_id => old_value
 * - Only accessible to users with 'manage_options' and must use a nonce link from admin notice
 */
function nm_do_fix_prices_from_admin() {
    if ( ! is_admin() || ! current_user_can('manage_options') ) return;

    if ( empty($_GET['nm_fix_prices']) ) return;

    if ( empty($_GET['_wpnonce']) || ! wp_verify_nonce($_GET['_wpnonce'], 'nm_fix_prices_action') ) {
        wp_die('Nonce inválido para la operación de corrección de precios.');
    }

    global $wpdb;
    $meta_table = $wpdb->postmeta;
    $keys = array('_price','_regular_price','_sale_price');
    $placeholders = implode(',', array_fill(0, count($keys), '%s'));

    // Buscar meta_values que contengan punto o coma (posible formato localizado)
    $sql = $wpdb->prepare("SELECT meta_id, post_id, meta_key, meta_value FROM {$meta_table} WHERE meta_key IN ($placeholders) AND (meta_value LIKE '%.%' OR meta_value LIKE '%,%')", $keys);
    $rows = $wpdb->get_results($sql);

    if ( ! $rows ) {
        add_action('admin_notices', function(){ echo '<div class="notice notice-success"><p>NeuroManifest: No se encontraron precios localizados para corregir.</p></div>'; });
        return;
    }

    $backup = get_option('nm_price_fix_backup', array());
    $updated = 0;

    foreach ( $rows as $row ) {
        $old = $row->meta_value;
        $normalized = nm_parse_localized_price($old);
        if ( $normalized === null ) continue;
        // Format according to WooCommerce decimals
        $decimals = function_exists('wc_get_price_decimals') ? wc_get_price_decimals() : intval(get_option('woocommerce_price_num_decimals', 2));
        $new_value = number_format($normalized, $decimals, '.', '');

        if ( $new_value === $old ) continue;

        $result = $wpdb->update($meta_table, array('meta_value' => $new_value), array('meta_id' => $row->meta_id), array('%s'), array('%d'));
        if ( $result !== false ) {
            $backup[ $row->meta_id ] = array('post_id' => $row->post_id, 'meta_key' => $row->meta_key, 'old_value' => $old, 'new_value' => $new_value);
            $updated++;
        }
    }

    update_option('nm_price_fix_backup', $backup);

    // Redirect back to admin without parameters to avoid re-running on refresh
    $redirect = remove_query_arg(array('nm_fix_prices','_wpnonce'), wp_get_referer() ?: admin_url());
    $redirect = add_query_arg('nm_fix_done', $updated, $redirect);
    wp_safe_redirect($redirect);
    exit;
}
add_action('admin_init', 'nm_do_fix_prices_from_admin');

// Admin notice with secure link to run the fixer
function nm_price_fix_admin_notice() {
    if ( ! current_user_can('manage_options') ) return;
    // Only show if not already running the fix
    if ( isset($_GET['nm_fix_done']) ) {
        $count = intval($_GET['nm_fix_done']);
        echo '<div class="notice notice-success"><p>NeuroManifest: Corrección de precios completada. Meta actualizados: ' . esc_html($count) . '.</p></div>';
        return;
    }
    $fix_url = add_query_arg(array('nm_fix_prices' => 1, '_wpnonce' => wp_create_nonce('nm_fix_prices_action')), admin_url());
    echo '<div class="notice notice-warning"><p><strong>NeuroManifest:</strong> Detecté valores de precio almacenados con separadores locales (por ejemplo "335.000"). Esto puede producir errores en los totales. <a href="' . esc_url($fix_url) . '">Haga clic aquí para corregir los precios en la base de datos</a>. Se generará una copia de seguridad en la opción <code>nm_price_fix_backup</code>. Asegúrate de tener respaldo antes de proceder.</p></div>';
}
add_action('admin_notices', 'nm_price_fix_admin_notice');

/**
 * Admin revert: restaura valores desde la opción 'nm_price_fix_backup'
 */
function nm_do_revert_prices_from_admin() {
    if ( ! is_admin() || ! current_user_can('manage_options') ) return;

    if ( empty($_GET['nm_revert_prices']) ) return;

    if ( empty($_GET['_wpnonce']) || ! wp_verify_nonce($_GET['_wpnonce'], 'nm_revert_prices_action') ) {
        wp_die('Nonce inválido para la operación de reversión de precios.');
    }

    global $wpdb;
    $meta_table = $wpdb->postmeta;

    $backup = get_option('nm_price_fix_backup', array());
    if ( empty($backup) || ! is_array($backup) ) {
        add_action('admin_notices', function(){ echo '<div class="notice notice-info"><p>NeuroManifest: No hay backup disponible para revertir.</p></div>'; });
        return;
    }

    $restored = 0;
    foreach ( $backup as $meta_id => $entry ) {
        if ( ! isset($entry['old_value']) ) continue;
        $old = $entry['old_value'];
        $result = $wpdb->update($meta_table, array('meta_value' => $old), array('meta_id' => (int) $meta_id), array('%s'), array('%d'));
        if ( $result !== false ) {
            $restored++;
            // remove from backup after restore
            unset($backup[$meta_id]);
        }
    }

    // Save remaining backup (if any)
    update_option('nm_price_fix_backup', $backup);

    // Redirect back to admin with result
    $redirect = remove_query_arg(array('nm_revert_prices','_wpnonce'), wp_get_referer() ?: admin_url());
    $redirect = add_query_arg('nm_revert_done', $restored, $redirect);
    wp_safe_redirect($redirect);
    exit;
}
add_action('admin_init', 'nm_do_revert_prices_from_admin');

// Mostrar enlace de revert en el admin si existe backup
function nm_price_revert_admin_notice() {
    if ( ! current_user_can('manage_options') ) return;
    $backup = get_option('nm_price_fix_backup', array());
    if ( empty($backup) || ! is_array($backup) ) return;
    if ( isset($_GET['nm_revert_done']) ) {
        $count = intval($_GET['nm_revert_done']);
        echo '<div class="notice notice-success"><p>NeuroManifest: Reversión completada. Metadatos restaurados: ' . esc_html($count) . '.</p></div>';
        return;
    }
    $revert_url = add_query_arg(array('nm_revert_prices' => 1, '_wpnonce' => wp_create_nonce('nm_revert_prices_action')), admin_url());
    echo '<div class="notice notice-warning"><p><strong>NeuroManifest:</strong> Existe una copia de seguridad de precios corregidos. <a href="' . esc_url($revert_url) . '">Haga clic aquí para restaurar los valores originales</a> si necesita revertir la corrección.</p></div>';
}
add_action('admin_notices', 'nm_price_revert_admin_notice');

// Nota: Checkout personalizado permanece en este plugin. Si quieres eliminarlo, borra la línea de arriba.

// Shortcode para carrito personalizado
function neuromanifest_cart_shortcode($atts) {
    if (!class_exists('WooCommerce')) {
        return '<p>WooCommerce no está instalado.</p>';
    }
    
    ob_start();
    ?>

    <div class="prolend-landing-wrapper">

        <!-- Navbar (shared) -->
        <nav class="neuromanifest-navbar">
            <div class="prolend-container">
                <div class="navbar-content">
                    <div class="navbar-logo">
                        <a href="<?php echo esc_url( home_url('/') ); ?>" aria-label="Ir al inicio">
                            <img src="<?php echo plugins_url('assets/img/Logos/Mapis negativo.png', __FILE__); ?>" alt="Mapis Carvajal">
                        </a>
                    </div>
                    <ul class="navbar-menu">
                        <li><a href="/" class="navbar-link">Ver Boxes</a></li>
                        <li><a href="/" class="navbar-link">Cómo Funciona</a></li>
                        <li><a href="https://api.whatsapp.com/send/?phone=573172289838&text&type=phone_number&app_absent=0" class="navbar-link navbar-link-cta" target="_blank" rel="noopener">Contáctanos</a></li>
                    </ul>
                    <button class="navbar-toggle" aria-label="Menu">
                        <span></span>
                        <span></span>
                        <span></span>
                    </button>
                </div>
            </div>
        </nav>

    <div class="neuromanifest-cart-wrapper">
        <div class="prolend-container">
            
            <h1 class="cart-title">Tu <span class="prolend-highlight">Carrito</span> de Compras</h1>
            
            <?php if (WC()->cart->is_empty()) : ?>
                
                <div class="cart-empty">
                    <img src="<?php echo plugins_url('assets/img/icons/Cohete.png', __FILE__); ?>" alt="Carrito vacío" class="empty-icon">
                    <h2>Tu carrito está vacío</h2>
                    <p>Aún no has agregado ningún producto a tu carrito</p>
                    <a href="/" class="prolend-btn prolend-btn-primary">VER PRODUCTOS</a>
                </div>
                
            <?php else : ?>
                
                <div class="cart-content-grid">
                    
                    <!-- Tabla de productos -->
                    <div class="cart-items">
                        <?php 
                        // Forzar moneda COP temporalmente durante renderizado del carrito
                        add_filter('woocommerce_currency', 'nm_force_currency_cop');
                        nm_log_cart_debug('cart_page');

                        foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) :
                            $_product = apply_filters('woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key);
                            $product_id = $cart_item['product_id'];
                            $product_name = $_product->get_name();
                            $thumbnail = $_product->get_image('thumbnail');
                            $product_price = WC()->cart->get_product_price($_product);
                            $product_subtotal = WC()->cart->get_product_subtotal($_product, $cart_item['quantity']);
                        ?>
                            
                            <div class="cart-item">
                                <div class="cart-item-image">
                                    <?php echo $thumbnail; ?>
                                </div>
                                
                                <div class="cart-item-details">
                                    <h3 class="cart-item-name"><?php echo esc_html($product_name); ?></h3>
                                    <p class="cart-item-price"><?php echo $product_price; ?></p>
                                </div>
                                
                                <div class="cart-item-quantity">
                                    <label>Cantidad:</label>
                                    <input type="number" 
                                           class="qty-input" 
                                           value="<?php echo esc_attr($cart_item['quantity']); ?>"
                                           min="1"
                                           data-cart-item-key="<?php echo esc_attr($cart_item_key); ?>">
                                </div>
                                
                                <div class="cart-item-subtotal">
                                    <span class="subtotal-label">Subtotal:</span>
                                    <span class="subtotal-amount"><?php echo $product_subtotal; ?></span>
                                </div>
                                
                                <a href="<?php echo esc_url(wc_get_cart_remove_url($cart_item_key)); ?>" 
                                   class="cart-item-remove" 
                                   title="Eliminar">×</a>
                            </div>
                            
                        <?php endforeach; ?>
                    </div>
                    
                    <!-- Totales del carrito -->
                    <div class="cart-totals">
                        <h2 class="cart-totals-title">Resumen del <span class="prolend-highlight">Pedido</span></h2>
                        
                        <?php
                            $products_total = (float) WC()->cart->get_cart_contents_total();
                            $shipping_total = (float) WC()->cart->get_shipping_total();
                            $cart_count = (int) WC()->cart->get_cart_contents_count();
                        ?>
                        <div class="cart-totals-row">
                            <span class="row-label">Subtotal:</span>
                            <span class="row-value"><?php echo wc_price($products_total); ?></span>
                        </div>

                        <?php if ( $shipping_total > 0 ) : ?>
                            <div class="cart-totals-row shipping-row">
                                <span class="row-label">Envío:</span>
                                <span class="row-value"><?php echo wc_price($shipping_total); ?></span>
                            </div>
                        <?php else : ?>
                            <?php if ( $cart_count >= 2 || $shipping_total === 0.0 ) : ?>
                                <div class="cart-totals-row shipping-row">
                                    <span class="row-label">Envío gratis</span>
                                    <span class="row-value">Gratis</span>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>
                        
                        <?php if (WC()->cart->get_cart_discount_total() > 0) : ?>
                            <div class="cart-totals-row discount">
                                <span class="row-label">Descuento:</span>
                                <span class="row-value">-<?php echo wc_price(WC()->cart->get_cart_discount_total()); ?></span>
                            </div>
                        <?php endif; ?>
                        
                        <div class="cart-totals-row total">
                            <span class="row-label">Total:</span>
                            <span class="row-value"><?php echo WC()->cart->get_total(); ?></span>
                        </div>

                        <?php
                        // Quitar filtro de moneda forzada
                        remove_filter('woocommerce_currency', 'nm_force_currency_cop');
                        // Mostrar badge de envío gratis según cantidad de productos
                        if ( isset($cart_count) ) {
                            if ( $cart_count >= 2 ) {
                                echo '<div class="free-shipping-badge">Envío gratis activo</div>';
                            } elseif ( $cart_count > 0 ) {
                                $needed = max(0, 2 - $cart_count);
                                if ( $needed > 0 ) {
                                    $plural = $needed === 1 ? 'producto' : 'productos';
                                    echo '<div class="free-shipping-progress">Agrega ' . esc_html($needed) . ' ' . esc_html($plural) . ' más y obtén <strong>Envío gratis</strong></div>';
                                }
                            }
                        }
                        ?>
                        
                        <a href="<?php echo esc_url(wc_get_checkout_url()); ?>" class="checkout-btn">
                            PROCEDER AL PAGO
                        </a>
                        
                        <a href="/" class="continue-shopping">← Seguir comprando</a>
                    </div>
                    
                </div>
                
                <?php // upsell removed: neuromanifest_cart_upsell_inline(); ?>
                
            <?php endif; ?>
                <?php if ( ! WC()->cart->is_empty() ) : ?>
                    <script>
                        (function(){
                            const inputs = document.querySelectorAll('.qty-input[data-cart-item-key]');
                            if (!inputs.length) return;
                            let timer = null;
                            inputs.forEach(function(inp){
                                inp.addEventListener('change', function(e){
                                    const key = inp.getAttribute('data-cart-item-key');
                                    let qty = parseInt(inp.value, 10) || 0;
                                    if (qty < 1) qty = 1;
                                    // debounce rapid changes
                                    if (timer) clearTimeout(timer);
                                    timer = setTimeout(function(){
                                        inp.disabled = true;
                                        const data = new FormData();
                                        data.append('action','nm_update_cart_qty');
                                        data.append('cart_item_key', key);
                                        data.append('qty', qty);
                                        fetch('<?php echo esc_url(admin_url('admin-ajax.php')); ?>', {
                                            method: 'POST',
                                            credentials: 'same-origin',
                                            body: data
                                        }).then(function(res){ return res.json(); })
                                        .then(function(json){
                                            // reload to refresh totals and shipping rates
                                            window.location.reload();
                                        }).catch(function(){
                                            inp.disabled = false;
                                        });
                                    }, 350);
                                });
                            });
                        })();
                    </script>
                <?php endif; ?>
            
        </div>
    </div>
    
    <?php
    return ob_get_clean();
}
add_shortcode('neuromanifest_cart', 'neuromanifest_cart_shortcode');

// Función para productos sugeridos en el shortcode de carrito
// upsell removed: neuromanifest_cart_upsell_inline function disabled

// Shortcode para página de producto individual
function neuromanifest_product_detail_shortcode($atts) {
    $atts = shortcode_atts(array(
        'id' => 0
    ), $atts);
    
    $product_id = intval($atts['id']);
    
    if (!class_exists('WooCommerce') || $product_id <= 0) {
        return '<p>Producto no encontrado.</p>';
    }
    
    $product = wc_get_product($product_id);
    
    if (!$product) {
        return '<p>Producto no encontrado.</p>';
    }
    
    ob_start();
    ?>
    
    <nav class="neuromanifest-navbar">
        <div class="prolend-container">
            <div class="navbar-content">
                <div class="navbar-logo">
                    <a href="<?php echo esc_url( home_url('/') ); ?>" aria-label="Ir al inicio">
                        <img src="<?php echo plugins_url('assets/img/Logos/Mapis negativo.png', __FILE__); ?>" alt="Mapis Carvajal">
                    </a>
                </div>
                <ul class="navbar-menu">
                    <li><a href="/" class="navbar-link">Inicio</a></li>
                    <li><a href="/tienda/" class="navbar-link">Tienda</a></li>
                    <li><a href="https://api.whatsapp.com/send/?phone=573172289838&text&type=phone_number&app_absent=0" class="navbar-link navbar-link-cta" target="_blank" rel="noopener">Contáctanos</a></li>
                </ul>
                <button class="navbar-toggle" aria-label="Menu">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </div>
    </nav>

    <div class="neuromanifest-product-detail-wrapper">
        <div class="prolend-container">
            
            <div class="product-detail-grid">
                
                <!-- Galería de imágenes -->
                <div class="product-gallery">
                    <div class="main-image">
                        <?php echo $product->get_image('large'); ?>
                    </div>
                </div>
                
                <!-- Información del producto -->
                <div class="product-info-detail">
                    <h1 class="product-title"><?php echo $product->get_name(); ?></h1>
                    
                    <div class="product-price-detail">
                        <?php echo $product->get_price_html(); ?>
                    </div>
                    
                    <div class="product-short-description">
                        <?php echo wpautop($product->get_description()); ?>
                    </div>
                    
                    <form class="product-add-to-cart-form" method="post">
                        <div class="quantity-selector">
                            <label for="quantity">Cantidad:</label>
                            <input type="number" id="quantity" name="quantity" value="1" min="1" class="qty-input">
                        </div>
                        
                        <a href="?add-to-cart=<?php echo $product_id; ?>" class="product-add-to-cart-btn prolend-product-btn" data-product-id="<?php echo $product_id; ?>">
                            AGREGAR AL CARRITO
                        </a>
                    </form>
                    
                    <div class="product-meta">
                        <?php if ($product->get_categories()) : ?>
                            <span class="categories"><strong>Categoría:</strong> <?php echo strip_tags($product->get_categories(', ')); ?></span>
                        <?php endif; ?>
                    </div>
                </div>
                
            </div>
            
            
        </div>
    </div>

    <?php
    return ob_get_clean();
}
add_shortcode('neuromanifest_product', 'neuromanifest_product_detail_shortcode');

/**
 * Make shipping free when cart contains two or more items.
 * Applies to all shipping rates shown in cart/checkout by setting cost to 0
 * and updating labels to "Envío gratis". Runs only on frontend requests.
 */
function nm_free_shipping_for_two_items( $rates, $package ) {
    // Do not run in admin (unless via AJAX)
    if ( is_admin() && ! defined('DOING_AJAX') ) {
        return $rates;
    }

    if ( ! function_exists('WC') || ! WC()->cart ) {
        return $rates;
    }

    // total quantity across all cart lines
    $total_qty = 0;
    foreach ( WC()->cart->get_cart() as $ci ) {
        $total_qty += (int) ( isset($ci['quantity']) ? $ci['quantity'] : 0 );
    }
    // number of distinct cart lines
    $distinct_count = count( (array) WC()->cart->get_cart() );

    if ( $total_qty >= 2 || $distinct_count >= 2 ) {
        foreach ( $rates as $rate_id => $rate ) {
            // Set shipping cost to zero
            $rates[ $rate_id ]->cost = 0;

            // Zero out any taxes associated with the rate (preserve array shape)
            if ( isset( $rates[ $rate_id ]->taxes ) && is_array( $rates[ $rate_id ]->taxes ) ) {
                $rates[ $rate_id ]->taxes = array_map( function( $t ) { return 0; }, $rates[ $rate_id ]->taxes );
            }

            // Update label to indicate free shipping
            if ( property_exists( $rates[ $rate_id ], 'label' ) ) {
                $rates[ $rate_id ]->label = __( 'Envío gratis', 'neuromanifest' );
            }
        }
    }

    return $rates;
}
add_filter( 'woocommerce_package_rates', 'nm_free_shipping_for_two_items', 10, 2 );

/**
 * AJAX handler to update cart item quantity from the custom cart shortcode.
 * Expects POST params: cart_item_key, qty
 */
function nm_ajax_update_cart_qty() {
    if ( ! function_exists('WC') || ! WC()->cart ) {
        wp_send_json_error(array('message' => 'No cart'));
    }

    $cart_item_key = isset($_POST['cart_item_key']) ? sanitize_text_field($_POST['cart_item_key']) : '';
    $qty = isset($_POST['qty']) ? intval($_POST['qty']) : 0;

    if ( $cart_item_key === '' || $qty < 0 ) {
        wp_send_json_error(array('message' => 'Invalid params'));
    }

    $updated = WC()->cart->set_quantity( $cart_item_key, $qty, true );

    if ( $updated ) {
        // Ensure totals are recalculated
        WC()->cart->calculate_totals();
        wp_send_json_success(array('message' => 'updated'));
    } else {
        wp_send_json_error(array('message' => 'update_failed'));
    }
}
add_action('wp_ajax_nm_update_cart_qty', 'nm_ajax_update_cart_qty');
add_action('wp_ajax_nopriv_nm_update_cart_qty', 'nm_ajax_update_cart_qty');
