<?php
/**
 * StyleetMode Enhanced Theme Functions
 * 
 * @package StyleetModeEnhanced
 * @version 3.0.0
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

// Theme Constants
define('STYLEETMODE_VERSION', '3.0.0');
define('STYLEETMODE_THEME_DIR', get_template_directory());
define('STYLEETMODE_THEME_URL', get_template_directory_uri());

/**
 * Theme Setup
 */
function styleetmode_setup() {
    // Add theme support
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'script',
        'style'
    ));
    add_theme_support('customize-selective-refresh-widgets');
    add_theme_support('responsive-embeds');
    add_theme_support('align-wide');
    add_theme_support('wp-block-styles');
    add_theme_support('editor-styles');
    add_theme_support('custom-logo', array(
        'height'      => 100,
        'width'       => 300,
        'flex-width'  => true,
        'flex-height' => true,
    ));

    // WooCommerce support
    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');

    // Register navigation menus
    register_nav_menus(array(
        'primary'   => esc_html__('Primary Menu', 'styleetmode-enhanced'),
        'secondary' => esc_html__('Secondary Menu', 'styleetmode-enhanced'),
        'footer'    => esc_html__('Footer Menu', 'styleetmode-enhanced'),
        'mobile'    => esc_html__('Mobile Menu', 'styleetmode-enhanced'),
    ));

    // Add image sizes
    add_image_size('styleetmode-hero', 800, 600, true);
    add_image_size('styleetmode-product', 400, 400, true);
    add_image_size('styleetmode-category', 600, 400, true);
    add_image_size('styleetmode-thumbnail', 300, 300, true);
}
add_action('after_setup_theme', 'styleetmode_setup');

/**
 * Set content width
 */
function styleetmode_content_width() {
    $GLOBALS['content_width'] = apply_filters('styleetmode_content_width', 1200);
}
add_action('after_setup_theme', 'styleetmode_content_width', 0);

/**
 * Enqueue scripts and styles
 */
function styleetmode_scripts() {
    // Main theme stylesheet
    wp_enqueue_style('styleetmode-style', get_stylesheet_uri(), array(), STYLEETMODE_VERSION);
    
    // Google Fonts
    wp_enqueue_style('styleetmode-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap', array(), null);
    
    // Font Awesome
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css', array(), '6.4.0');
    
    // Main theme JavaScript
    wp_enqueue_script('styleetmode-main', STYLEETMODE_THEME_URL . '/assets/js/main.js', array('jquery'), STYLEETMODE_VERSION, true);
    
    // Localize script for AJAX
    wp_localize_script('styleetmode-main', 'styleetmode_ajax', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce'    => wp_create_nonce('styleetmode_nonce'),
        'strings'  => array(
            'added_to_cart'     => esc_html__('Added to cart!', 'styleetmode-enhanced'),
            'added_to_wishlist' => esc_html__('Added to wishlist!', 'styleetmode-enhanced'),
            'removed_from_wishlist' => esc_html__('Removed from wishlist!', 'styleetmode-enhanced'),
            'loading'          => esc_html__('Loading...', 'styleetmode-enhanced'),
            'error'            => esc_html__('An error occurred. Please try again.', 'styleetmode-enhanced'),
        )
    ));

    // Comment reply script
    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
}
add_action('wp_enqueue_scripts', 'styleetmode_scripts');

/**
 * Register Widget Areas
 */
function styleetmode_widgets_init() {
    register_sidebar(array(
        'name'          => esc_html__('Shop Sidebar', 'styleetmode-enhanced'),
        'id'            => 'shop-sidebar',
        'description'   => esc_html__('Add widgets here to appear in the shop sidebar.', 'styleetmode-enhanced'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));

    register_sidebar(array(
        'name'          => esc_html__('Footer Widget 1', 'styleetmode-enhanced'),
        'id'            => 'footer-1',
        'description'   => esc_html__('Add widgets here to appear in the footer.', 'styleetmode-enhanced'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ));

    register_sidebar(array(
        'name'          => esc_html__('Footer Widget 2', 'styleetmode-enhanced'),
        'id'            => 'footer-2',
        'description'   => esc_html__('Add widgets here to appear in the footer.', 'styleetmode-enhanced'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ));

    register_sidebar(array(
        'name'          => esc_html__('Footer Widget 3', 'styleetmode-enhanced'),
        'id'            => 'footer-3',
        'description'   => esc_html__('Add widgets here to appear in the footer.', 'styleetmode-enhanced'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ));

    register_sidebar(array(
        'name'          => esc_html__('Footer Widget 4', 'styleetmode-enhanced'),
        'id'            => 'footer-4',
        'description'   => esc_html__('Add widgets here to appear in the footer.', 'styleetmode-enhanced'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ));
}
add_action('widgets_init', 'styleetmode_widgets_init');

/**
 * Custom Customizer Settings
 */
function styleetmode_customize_register($wp_customize) {
    // Hero Section
    $wp_customize->add_section('styleetmode_hero', array(
        'title'    => esc_html__('Hero Section', 'styleetmode-enhanced'),
        'priority' => 30,
    ));

    // Hero Title
    $wp_customize->add_setting('hero_title', array(
        'default'           => esc_html__('Vêtements de luxe pour femmes et hommes', 'styleetmode-enhanced'),
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('hero_title', array(
        'label'   => esc_html__('Hero Title', 'styleetmode-enhanced'),
        'section' => 'styleetmode_hero',
        'type'    => 'text',
    ));

    // Hero Subtitle
    $wp_customize->add_setting('hero_subtitle', array(
        'default'           => esc_html__('Découvrez notre sélection exclusive de vêtements de créateurs, accessoires et plus encore.', 'styleetmode-enhanced'),
        'sanitize_callback' => 'sanitize_textarea_field',
    ));

    $wp_customize->add_control('hero_subtitle', array(
        'label'   => esc_html__('Hero Subtitle', 'styleetmode-enhanced'),
        'section' => 'styleetmode_hero',
        'type'    => 'textarea',
    ));

    // Colors Section
    $wp_customize->add_section('styleetmode_colors', array(
        'title'    => esc_html__('Colors', 'styleetmode-enhanced'),
        'priority' => 40,
    ));

    // Primary Color
    $wp_customize->add_setting('primary_color', array(
        'default'           => '#ec4899',
        'sanitize_callback' => 'sanitize_hex_color',
    ));

    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'primary_color', array(
        'label'   => esc_html__('Primary Color', 'styleetmode-enhanced'),
        'section' => 'styleetmode_colors',
    )));
}
add_action('customize_register', 'styleetmode_customize_register');

/**
 * Output Custom CSS from Customizer
 */
function styleetmode_customizer_css() {
    $primary_color = get_theme_mod('primary_color', '#ec4899');
    
    if ($primary_color !== '#ec4899') {
        echo '<style type="text/css">';
        echo ':root { --primary-color: ' . esc_attr($primary_color) . '; }';
        echo '</style>';
    }
}
add_action('wp_head', 'styleetmode_customizer_css');

/**
 * AJAX Handlers for Enhanced Features
 */

// Add to Wishlist
function styleetmode_add_to_wishlist() {
    check_ajax_referer('styleetmode_nonce', 'nonce');
    
    $product_id = intval($_POST['product_id']);
    $user_id = get_current_user_id();
    
    if (!$product_id) {
        wp_die();
    }
    
    $wishlist_key = $user_id ? '_wishlist_' . $user_id : '_guest_wishlist';
    $wishlist = get_option($wishlist_key, array());
    
    if (in_array($product_id, $wishlist)) {
        // Remove from wishlist
        $wishlist = array_diff($wishlist, array($product_id));
        $action = 'removed';
    } else {
        // Add to wishlist
        $wishlist[] = $product_id;
        $action = 'added';
    }
    
    update_option($wishlist_key, $wishlist);
    
    wp_send_json_success(array(
        'action' => $action,
        'count'  => count($wishlist)
    ));
}
add_action('wp_ajax_add_to_wishlist', 'styleetmode_add_to_wishlist');
add_action('wp_ajax_nopriv_add_to_wishlist', 'styleetmode_add_to_wishlist');

// Get Wishlist Count
function styleetmode_get_wishlist_count() {
    $user_id = get_current_user_id();
    $wishlist_key = $user_id ? '_wishlist_' . $user_id : '_guest_wishlist';
    $wishlist = get_option($wishlist_key, array());
    
    return count($wishlist);
}

// Newsletter Signup
function styleetmode_newsletter_signup() {
    check_ajax_referer('styleetmode_nonce', 'nonce');
    
    $email = sanitize_email($_POST['email']);
    
    if (!is_email($email)) {
        wp_send_json_error(array('message' => esc_html__('Please enter a valid email address.', 'styleetmode-enhanced')));
    }
    
    // Save to newsletter subscribers (you can integrate with MailChimp, etc.)
    $subscribers = get_option('styleetmode_newsletter_subscribers', array());
    
    if (!in_array($email, $subscribers)) {
        $subscribers[] = $email;
        update_option('styleetmode_newsletter_subscribers', $subscribers);
        
        wp_send_json_success(array('message' => esc_html__('Thank you for subscribing!', 'styleetmode-enhanced')));
    } else {
        wp_send_json_error(array('message' => esc_html__('You are already subscribed.', 'styleetmode-enhanced')));
    }
}
add_action('wp_ajax_newsletter_signup', 'styleetmode_newsletter_signup');
add_action('wp_ajax_nopriv_newsletter_signup', 'styleetmode_newsletter_signup');

/**
 * WooCommerce Customizations
 */

// Remove default WooCommerce styles
add_filter('woocommerce_enqueue_styles', '__return_empty_array');

// Custom product loop
function styleetmode_product_loop_start() {
    echo '<div class="products-grid">';
}

function styleetmode_product_loop_end() {
    echo '</div>';
}

// Modify WooCommerce hooks
remove_action('woocommerce_before_shop_loop', 'woocommerce_output_all_notices', 10);
remove_action('woocommerce_before_shop_loop', 'woocommerce_result_count', 20);
remove_action('woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30);

add_action('woocommerce_before_shop_loop', 'styleetmode_product_loop_start', 5);
add_action('woocommerce_after_shop_loop', 'styleetmode_product_loop_end', 25);

// Custom breadcrumb
function styleetmode_breadcrumb() {
    if (function_exists('woocommerce_breadcrumb')) {
        woocommerce_breadcrumb(array(
            'delimiter'   => ' / ',
            'wrap_before' => '<nav class="breadcrumb" aria-label="' . esc_attr__('Breadcrumb', 'styleetmode-enhanced') . '">',
            'wrap_after'  => '</nav>',
            'before'      => '<span>',
            'after'       => '</span>',
            'home'        => esc_html__('Home', 'styleetmode-enhanced'),
        ));
    }
}

/**
 * Performance Optimizations
 */

// Defer non-critical JavaScript
function styleetmode_defer_scripts($tag, $handle, $src) {
    $defer_scripts = array('styleetmode-main');
    
    if (in_array($handle, $defer_scripts)) {
        return str_replace('<script ', '<script defer ', $tag);
    }
    
    return $tag;
}
add_filter('script_loader_tag', 'styleetmode_defer_scripts', 10, 3);

// Preload critical resources
function styleetmode_preload_resources() {
    echo '<link rel="preload" href="' . esc_url(get_stylesheet_uri()) . '" as="style">';
    echo '<link rel="preload" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" as="style">';
}
add_action('wp_head', 'styleetmode_preload_resources', 1);

// Remove query strings from static resources
function styleetmode_remove_query_strings($src) {
    $output = preg_split("/(&ver|\?ver)/", $src);
    return $output[0];
}
add_filter('script_loader_src', 'styleetmode_remove_query_strings', 15);
add_filter('style_loader_src', 'styleetmode_remove_query_strings', 15);

/**
 * Security Enhancements
 */

// Remove WordPress version from head
remove_action('wp_head', 'wp_generator');

// Remove WooCommerce generator
function styleetmode_remove_wc_generator() {
    return '';
}
add_filter('woocommerce_generator_tag', 'styleetmode_remove_wc_generator');

// Disable XML-RPC
add_filter('xmlrpc_enabled', '__return_false');

/**
 * Multilingual Support Helpers
 */
function styleetmode_get_language() {
    if (function_exists('pll_current_language')) {
        return pll_current_language();
    }
    
    if (function_exists('qtranxf_getLanguage')) {
        return qtranxf_getLanguage();
    }
    
    return substr(get_locale(), 0, 2);
}

function styleetmode_multilingual_text($text_array, $default_lang = 'fr') {
    $current_lang = styleetmode_get_language();
    
    if (is_array($text_array) && isset($text_array[$current_lang])) {
        return $text_array[$current_lang];
    }
    
    if (is_array($text_array) && isset($text_array[$default_lang])) {
        return $text_array[$default_lang];
    }
    
    return is_array($text_array) ? reset($text_array) : $text_array;
}

/**
 * Default menu fallback
 */
function styleetmode_default_menu() {
    echo '<ul class="nav-menu">';
    
    if (class_exists('WooCommerce')) {
        // Categories
        $categories = array(
            'dresses'     => array('fr' => 'Robes', 'en' => 'Dresses'),
            'bags'        => array('fr' => 'Sacs', 'en' => 'Bags'),
            'tops'        => array('fr' => 'Hauts', 'en' => 'Tops'),
            'sunglasses'  => array('fr' => 'Lunettes de soleil', 'en' => 'Sunglasses'),
            'watches'     => array('fr' => 'Montres', 'en' => 'Watches'),
            'shoes'       => array('fr' => 'Chaussures', 'en' => 'Shoes'),
            'tracksuits'  => array('fr' => 'Survêtements', 'en' => 'Tracksuits'),
            'sweaters'    => array('fr' => 'Pulls', 'en' => 'Sweaters'),
            'belts'       => array('fr' => 'Ceintures', 'en' => 'Belts'),
        );
        
        foreach ($categories as $slug => $names) {
            $name = styleetmode_multilingual_text($names);
            echo '<li><a href="' . esc_url(get_permalink(wc_get_page_id('shop')) . '?product_cat=' . $slug) . '">' . esc_html($name) . '</a></li>';
        }
        
        // Promotions
        echo '<li><a href="' . esc_url(add_query_arg('on_sale', '1', get_permalink(wc_get_page_id('shop')))) . '">';
        echo esc_html(styleetmode_multilingual_text(array('fr' => 'Promotions', 'en' => 'Sale')));
        echo '</a></li>';
    }
    
    echo '</ul>';
}

/**
 * Body Classes
 */
function styleetmode_body_classes($classes) {
    // Add language class
    $classes[] = 'lang-' . styleetmode_get_language();
    
    // Add device class
    if (wp_is_mobile()) {
        $classes[] = 'is-mobile';
    }
    
    return $classes;
}
add_filter('body_class', 'styleetmode_body_classes');

/**
 * Theme activation hook
 */
function styleetmode_after_theme_activation() {
    // Flush rewrite rules
    flush_rewrite_rules();
    
    // Set default customizer values
    set_theme_mod('hero_title', esc_html__('Vêtements de luxe pour femmes et hommes', 'styleetmode-enhanced'));
    set_theme_mod('hero_subtitle', esc_html__('Découvrez notre sélection exclusive de vêtements de créateurs, accessoires et plus encore.', 'styleetmode-enhanced'));
}
add_action('after_switch_theme', 'styleetmode_after_theme_activation');