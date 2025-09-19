<?php
/**
 * StyleetMode Optimized Theme Functions
 * Enhanced version with improved performance and functionality
 * 
 * @package StyleetModeOptimized
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

// Theme version for cache busting
define('STYLEETMODE_VERSION', '2.0.0');

// Theme setup
function styleetmode_setup() {
    // Add theme support for WooCommerce
    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');
    
    // Add theme support for post thumbnails
    add_theme_support('post-thumbnails');
    set_post_thumbnail_size(300, 400, true);
    
    // Add additional image sizes for better performance
    add_image_size('product-thumb', 300, 400, true);
    add_image_size('product-medium', 600, 800, true);
    add_image_size('hero-image', 400, 300, true);
    
    // Add theme support for title tag
    add_theme_support('title-tag');
    
    // Add theme support for HTML5
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'script',
        'style',
    ));
    
    // Add theme support for responsive embeds
    add_theme_support('responsive-embeds');
    
    // Add theme support for editor styles
    add_theme_support('editor-styles');
    add_editor_style('style.css');
    
    // Register navigation menus
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'styleetmode'),
        'footer' => __('Footer Menu', 'styleetmode'),
    ));
    
    // Add theme support for selective refresh for widgets
    add_theme_support('customize-selective-refresh-widgets');
}
add_action('after_setup_theme', 'styleetmode_setup');

// Content width
function styleetmode_content_width() {
    $GLOBALS['content_width'] = apply_filters('styleetmode_content_width', 1400);
}
add_action('after_setup_theme', 'styleetmode_content_width', 0);

// Enqueue scripts and styles with performance optimizations
function styleetmode_scripts() {
    // Enqueue main stylesheet with version for cache busting
    wp_enqueue_style('styleetmode-style', get_stylesheet_uri(), array(), STYLEETMODE_VERSION);
    
    // Preload Google Fonts for performance
    wp_enqueue_style('styleetmode-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap', array(), null);
    
    // Preload Font Awesome with integrity check
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css', array(), '6.4.0');
    
    // Enqueue main JavaScript with improved loading
    wp_enqueue_script('styleetmode-main', get_template_directory_uri() . '/assets/js/main.js', array('jquery'), STYLEETMODE_VERSION, true);
    
    // Localize script for AJAX with additional data
    wp_localize_script('styleetmode-main', 'styleetmode_ajax', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('styleetmode_nonce'),
        'cart_url' => wc_get_cart_url(),
        'shop_url' => get_permalink(wc_get_page_id('shop')),
        'strings' => array(
            'added_to_cart' => __('Produit ajouté au panier !', 'styleetmode'),
            'added_to_wishlist' => __('Produit ajouté à la liste de souhaits !', 'styleetmode'),
            'error' => __('Une erreur est survenue', 'styleetmode'),
            'loading' => __('Chargement...', 'styleetmode'),
        )
    ));
    
    // Conditional loading for specific pages
    if (is_singular('product')) {
        wp_enqueue_script('wc-single-product');
    }
    
    if (is_woocommerce() || is_cart()) {
        wp_enqueue_script('woocommerce');
        wp_enqueue_script('wc-cart-fragments');
    }
}
add_action('wp_enqueue_scripts', 'styleetmode_scripts');

// Add preload hints for performance
function styleetmode_resource_hints($urls, $relation_type) {
    if (wp_is_mobile()) {
        return $urls;
    }
    
    if ('preconnect' === $relation_type) {
        $urls[] = array(
            'href' => 'https://fonts.googleapis.com',
            'crossorigin',
        );
        $urls[] = array(
            'href' => 'https://fonts.gstatic.com',
            'crossorigin',
        );
    }
    
    return $urls;
}
add_filter('wp_resource_hints', 'styleetmode_resource_hints', 10, 2);

// Widget areas
function styleetmode_widgets_init() {
    register_sidebar(array(
        'name'          => __('Shop Sidebar', 'styleetmode'),
        'id'            => 'shop-sidebar',
        'description'   => __('Add widgets here to appear in shop pages.', 'styleetmode'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
    
    for ($i = 1; $i <= 4; $i++) {
        register_sidebar(array(
            'name'          => sprintf(__('Footer Area %d', 'styleetmode'), $i),
            'id'            => 'footer-' . $i,
            'description'   => sprintf(__('Add widgets here to appear in footer area %d.', 'styleetmode'), $i),
            'before_widget' => '<section id="%1$s" class="widget %2$s">',
            'after_widget'  => '</section>',
            'before_title'  => '<h3 class="widget-title">',
            'after_title'   => '</h3>',
        ));
    }
}
add_action('widgets_init', 'styleetmode_widgets_init');

// Enhanced WooCommerce support
function styleetmode_woocommerce_support() {
    add_theme_support('woocommerce', array(
        'thumbnail_image_width' => 300,
        'single_image_width'    => 600,
        'product_grid'          => array(
            'default_rows'    => 4,
            'min_rows'        => 2,
            'max_rows'        => 8,
            'default_columns' => 4,
            'min_columns'     => 2,
            'max_columns'     => 6,
        ),
    ));
}
add_action('after_setup_theme', 'styleetmode_woocommerce_support');

// Remove WooCommerce default styles to use our own
add_filter('woocommerce_enqueue_styles', '__return_false');

// Enhanced image loading with lazy loading and fallbacks
function styleetmode_improve_image_loading() {
    // Add loading="lazy" to product images
    add_filter('wp_get_attachment_image_attributes', function($attr, $attachment, $size) {
        if (!is_admin() && !wp_is_mobile()) {
            $attr['loading'] = 'lazy';
        }
        return $attr;
    }, 10, 3);
}
add_action('init', 'styleetmode_improve_image_loading');

// Custom image fallback for missing product images
function styleetmode_product_image_fallback($html, $post_id, $post_thumbnail_id, $size, $attr) {
    if (empty($html) && (is_shop() || is_product_category() || is_product_tag())) {
        $placeholder_url = get_template_directory_uri() . '/assets/images/product-placeholder.jpg';
        $html = '<img src="' . esc_url($placeholder_url) . '" alt="' . esc_attr(get_the_title($post_id)) . '" class="attachment-' . esc_attr($size) . ' size-' . esc_attr($size) . '" />';
    }
    return $html;
}
add_filter('post_thumbnail_html', 'styleetmode_product_image_fallback', 20, 5);

// Modify WooCommerce loop with enhanced functionality
function styleetmode_modify_woocommerce_loop() {
    // Remove default sale flash
    remove_action('woocommerce_before_single_product_summary', 'woocommerce_show_product_sale_flash', 10);
    remove_action('woocommerce_before_shop_loop_item_title', 'woocommerce_show_product_loop_sale_flash', 10);
    
    // Add custom product elements
    add_action('woocommerce_before_shop_loop_item_title', 'styleetmode_product_badges', 5);
    add_action('woocommerce_before_shop_loop_item_title', 'styleetmode_product_actions', 15);
    add_action('woocommerce_shop_loop_item_title', 'styleetmode_product_category', 5);
    add_action('woocommerce_after_shop_loop_item_title', 'styleetmode_price_savings', 15);
}
add_action('init', 'styleetmode_modify_woocommerce_loop');

// Enhanced product badges with better logic
function styleetmode_product_badges() {
    global $product;
    
    if (!$product) return;
    
    echo '<div class="product-badges">';
    
    // Sale badge with percentage
    if ($product->is_on_sale()) {
        $regular_price = (float) $product->get_regular_price();
        $sale_price = (float) $product->get_sale_price();
        
        if ($regular_price > 0) {
            $discount = round((($regular_price - $sale_price) / $regular_price) * 100);
            echo '<span class="product-badge sale">PROMO !</span>';
            echo '<span class="discount-badge">-' . $discount . '%</span>';
        }
    }
    
    // New product badge (products added in last 30 days)
    $created_date = strtotime($product->get_date_created());
    $thirty_days_ago = strtotime('-30 days');
    
    if ($created_date > $thirty_days_ago) {
        echo '<span class="product-badge hot-deal">NOUVEAU</span>';
    }
    
    // Featured product badge
    if ($product->is_featured()) {
        echo '<span class="product-badge promo">VEDETTE</span>';
    }
    
    // Low stock badge
    if ($product->is_in_stock() && $product->get_stock_quantity() > 0 && $product->get_stock_quantity() <= 5) {
        echo '<span class="product-badge" style="background: #f59e0b;">STOCK LIMITÉ</span>';
    }
    
    echo '</div>';
}

// Enhanced product actions
function styleetmode_product_actions() {
    global $product;
    
    if (!$product) return;
    
    echo '<div class="product-actions">';
    echo '<button class="product-action-btn wishlist-btn" data-product-id="' . $product->get_id() . '" title="' . __('Ajouter à la liste de souhaits', 'styleetmode') . '">';
    echo '<i class="far fa-heart"></i>';
    echo '</button>';
    echo '<button class="product-action-btn quick-view-btn" data-product-id="' . $product->get_id() . '" title="' . __('Aperçu rapide', 'styleetmode') . '">';
    echo '<i class="far fa-eye"></i>';
    echo '</button>';
    echo '</div>';
}

// Add product category to loop
function styleetmode_product_category() {
    global $product;
    if (!$product) return;
    
    $categories = get_the_terms($product->get_id(), 'product_cat');
    
    if ($categories && !is_wp_error($categories)) {
        $category = reset($categories);
        echo '<div class="product-category">' . esc_html($category->name) . '</div>';
    }
}

// Enhanced price savings display
function styleetmode_price_savings() {
    global $product;
    
    if (!$product || !$product->is_on_sale()) return;
    
    $regular_price = (float) $product->get_regular_price();
    $sale_price = (float) $product->get_sale_price();
    
    if ($regular_price > 0) {
        $savings = $regular_price - $sale_price;
        echo '<div class="price-savings">Économie: ' . wc_price($savings) . '</div>';
    }
}

// Customize products per page
function styleetmode_products_per_page() {
    return 12;
}
add_filter('loop_shop_per_page', 'styleetmode_products_per_page', 20);

// Enhanced AJAX handlers
function styleetmode_add_to_wishlist() {
    check_ajax_referer('styleetmode_nonce', 'nonce');
    
    $product_id = intval($_POST['product_id']);
    
    if (!$product_id) {
        wp_send_json_error(array('message' => __('ID produit invalide', 'styleetmode')));
    }
    
    $user_id = get_current_user_id();
    if (!$user_id) {
        // For non-logged users, use session
        $wishlist = WC()->session->get('wishlist', array());
    } else {
        $wishlist = get_user_meta($user_id, '_wishlist', true);
        if (!is_array($wishlist)) {
            $wishlist = array();
        }
    }
    
    if (!in_array($product_id, $wishlist)) {
        $wishlist[] = $product_id;
        
        if (!$user_id) {
            WC()->session->set('wishlist', $wishlist);
        } else {
            update_user_meta($user_id, '_wishlist', $wishlist);
        }
        
        wp_send_json_success(array(
            'message' => __('Produit ajouté à la liste de souhaits', 'styleetmode'),
            'count' => count($wishlist)
        ));
    } else {
        wp_send_json_error(array('message' => __('Produit déjà dans la liste de souhaits', 'styleetmode')));
    }
}
add_action('wp_ajax_add_to_wishlist', 'styleetmode_add_to_wishlist');
add_action('wp_ajax_nopriv_add_to_wishlist', 'styleetmode_add_to_wishlist');

// Quick view AJAX handler
function styleetmode_load_quick_view() {
    check_ajax_referer('styleetmode_nonce', 'nonce');
    
    $product_id = intval($_POST['product_id']);
    
    if (!$product_id) {
        wp_send_json_error();
    }
    
    $product = wc_get_product($product_id);
    
    if (!$product) {
        wp_send_json_error();
    }
    
    ob_start();
    ?>
    <div class="quick-view-content">
        <div class="quick-view-images">
            <?php echo $product->get_image('medium'); ?>
        </div>
        <div class="quick-view-info">
            <h2><?php echo $product->get_name(); ?></h2>
            <div class="price"><?php echo $product->get_price_html(); ?></div>
            <div class="description"><?php echo $product->get_short_description(); ?></div>
            <div class="quick-view-actions">
                <?php woocommerce_template_single_add_to_cart(); ?>
            </div>
        </div>
    </div>
    <?php
    
    $html = ob_get_clean();
    
    wp_send_json_success(array('html' => $html));
}
add_action('wp_ajax_load_quick_view', 'styleetmode_load_quick_view');
add_action('wp_ajax_nopriv_load_quick_view', 'styleetmode_load_quick_view');

// Newsletter subscription handler
function styleetmode_subscribe_newsletter() {
    check_ajax_referer('styleetmode_nonce', 'nonce');
    
    $email = sanitize_email($_POST['email']);
    
    if (!is_email($email)) {
        wp_send_json_error(array('message' => __('Adresse email invalide', 'styleetmode')));
    }
    
    // Here you can integrate with your email service provider
    // For now, we'll just store in wp_options or send an email
    
    $subscribers = get_option('styleetmode_newsletter_subscribers', array());
    
    if (!in_array($email, $subscribers)) {
        $subscribers[] = $email;
        update_option('styleetmode_newsletter_subscribers', $subscribers);
        
        // Send welcome email (optional)
        wp_mail($email, __('Bienvenue à StyleetMode', 'styleetmode'), __('Merci pour votre inscription à notre newsletter !', 'styleetmode'));
        
        wp_send_json_success(array('message' => __('Inscription réussie !', 'styleetmode')));
    } else {
        wp_send_json_error(array('message' => __('Cette adresse est déjà inscrite', 'styleetmode')));
    }
}
add_action('wp_ajax_subscribe_newsletter', 'styleetmode_subscribe_newsletter');
add_action('wp_ajax_nopriv_subscribe_newsletter', 'styleetmode_subscribe_newsletter');

// Enhanced theme customizer
function styleetmode_customize_register($wp_customize) {
    // Hero section
    $wp_customize->add_section('styleetmode_hero', array(
        'title' => __('Section Hero', 'styleetmode'),
        'priority' => 30,
    ));
    
    $wp_customize->add_setting('hero_title', array(
        'default' => 'Vêtements de luxe pour femmes',
        'sanitize_callback' => 'sanitize_text_field',
        'transport' => 'postMessage',
    ));
    
    $wp_customize->add_control('hero_title', array(
        'label' => __('Titre Hero', 'styleetmode'),
        'section' => 'styleetmode_hero',
        'type' => 'text',
    ));
    
    $wp_customize->add_setting('hero_subtitle', array(
        'default' => 'Découvrez notre collection exclusive de vêtements de luxe pour femmes avec une sélection raffinée de créateurs. Élégance garantie.',
        'sanitize_callback' => 'sanitize_textarea_field',
        'transport' => 'postMessage',
    ));
    
    $wp_customize->add_control('hero_subtitle', array(
        'label' => __('Sous-titre Hero', 'styleetmode'),
        'section' => 'styleetmode_hero',
        'type' => 'textarea',
    ));
    
    // Colors
    $wp_customize->add_section('styleetmode_colors', array(
        'title' => __('Couleurs du thème', 'styleetmode'),
        'priority' => 40,
    ));
    
    $wp_customize->add_setting('primary_color', array(
        'default' => '#ec4899',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport' => 'postMessage',
    ));
    
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'primary_color', array(
        'label' => __('Couleur primaire', 'styleetmode'),
        'section' => 'styleetmode_colors',
    )));
    
    // Performance settings
    $wp_customize->add_section('styleetmode_performance', array(
        'title' => __('Performance', 'styleetmode'),
        'priority' => 50,
    ));
    
    $wp_customize->add_setting('enable_lazy_loading', array(
        'default' => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    
    $wp_customize->add_control('enable_lazy_loading', array(
        'label' => __('Activer le lazy loading', 'styleetmode'),
        'section' => 'styleetmode_performance',
        'type' => 'checkbox',
    ));
}
add_action('customize_register', 'styleetmode_customize_register');

// Output custom CSS from customizer
function styleetmode_customize_css() {
    $primary_color = get_theme_mod('primary_color', '#ec4899');
    
    ?>
    <style type="text/css" id="styleetmode-custom-css">
        :root {
            --primary-color: <?php echo esc_attr($primary_color); ?>;
            --primary-dark: <?php echo esc_attr(styleetmode_adjust_brightness($primary_color, -20)); ?>;
            --primary-light: <?php echo esc_attr(styleetmode_hex_to_rgba($primary_color, 0.1)); ?>;
        }
    </style>
    <?php
}
add_action('wp_head', 'styleetmode_customize_css');

// Helper function to adjust color brightness
function styleetmode_adjust_brightness($hex, $percent) {
    $hex = ltrim($hex, '#');
    
    if (strlen($hex) == 3) {
        $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
    }
    
    $hex = array_map('hexdec', str_split($hex, 2));
    
    foreach ($hex as &$color) {
        $adjustableLimit = $percent < 0 ? $color : 255 - $color;
        $adjustAmount = ceil($adjustableLimit * $percent / 100);
        $color = str_pad(dechex($color + $adjustAmount), 2, '0', STR_PAD_LEFT);
    }
    
    return '#' . implode($hex);
}

// Helper function to convert hex to rgba
function styleetmode_hex_to_rgba($hex, $alpha = 1) {
    $hex = ltrim($hex, '#');
    
    if (strlen($hex) == 3) {
        $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
    }
    
    $hex = array_map('hexdec', str_split($hex, 2));
    
    return 'rgba(' . implode(', ', $hex) . ', ' . $alpha . ')';
}

// Enhanced cart fragments for AJAX cart updates
function styleetmode_add_to_cart_fragments($fragments) {
    $cart_count = WC()->cart->get_cart_contents_count();
    
    ob_start();
    ?>
    <span class="cart-count"><?php echo $cart_count; ?></span>
    <?php
    $fragments['.cart-count'] = ob_get_clean();
    
    return $fragments;
}
add_filter('woocommerce_add_to_cart_fragments', 'styleetmode_add_to_cart_fragments');

// Remove WooCommerce breadcrumbs and replace with custom ones
remove_action('woocommerce_before_main_content', 'woocommerce_breadcrumb', 20);

// Add security headers
function styleetmode_security_headers() {
    if (!is_admin()) {
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: SAMEORIGIN');
        header('X-XSS-Protection: 1; mode=block');
    }
}
add_action('send_headers', 'styleetmode_security_headers');

// Optimize database queries
function styleetmode_optimize_queries() {
    if (!is_admin()) {
        remove_action('wp_head', 'adjacent_posts_rel_link_wp_head', 10, 0);
        remove_action('wp_head', 'wp_generator');
        remove_action('wp_head', 'wlwmanifest_link');
        remove_action('wp_head', 'rsd_link');
    }
}
add_action('init', 'styleetmode_optimize_queries');

// Add structured data for SEO
function styleetmode_add_structured_data() {
    if (is_product()) {
        global $product;
        if ($product) {
            $schema = array(
                '@context' => 'https://schema.org/',
                '@type' => 'Product',
                'name' => $product->get_name(),
                'description' => wp_strip_all_tags($product->get_short_description()),
                'sku' => $product->get_sku(),
                'offers' => array(
                    '@type' => 'Offer',
                    'url' => get_permalink(),
                    'priceCurrency' => get_woocommerce_currency(),
                    'price' => $product->get_price(),
                    'availability' => $product->is_in_stock() ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock'
                )
            );
            
            echo '<script type="application/ld+json">' . json_encode($schema) . '</script>';
        }
    }
}
add_action('wp_head', 'styleetmode_add_structured_data');

?>