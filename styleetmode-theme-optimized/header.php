<?php
/**
 * The header for our theme - Optimized Version
 * 
 * @package StyleetModeOptimized
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="format-detection" content="telephone=no">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    
    <!-- Preload critical resources for performance -->
    <link rel="preload" href="<?php echo get_stylesheet_uri(); ?>" as="style">
    <link rel="preload" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" as="style">
    
    <!-- DNS prefetch for external resources -->
    <link rel="dns-prefetch" href="//fonts.googleapis.com">
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link rel="dns-prefetch" href="//cdnjs.cloudflare.com">
    
    <!-- Preconnect to critical third-party origins -->
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    
    <?php if (is_front_page()) : ?>
    <!-- Schema markup for organization -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Organization",
        "name": "StyleetMode",
        "url": "<?php echo home_url(); ?>",
        "logo": "<?php echo get_template_directory_uri(); ?>/assets/images/logo.png",
        "description": "<?php bloginfo('description'); ?>",
        "sameAs": [
            "https://www.facebook.com/styleetmode",
            "https://www.instagram.com/styleetmode",
            "https://twitter.com/styleetmode"
        ]
    }
    </script>
    <?php endif; ?>

    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site">
    <a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e('Skip to content', 'styleetmode'); ?></a>
    
    <header id="masthead" class="site-header" role="banner">
        <!-- Header Top Bar -->
        <div class="header-top">
            <div class="container">
                <div class="header-top-left">
                    <span><i class="fas fa-truck" aria-hidden="true"></i> <?php esc_html_e('Livraison gratuite dès 75$', 'styleetmode'); ?></span>
                </div>
                <div class="header-top-right">
                    <span><?php esc_html_e('FR', 'styleetmode'); ?></span>
                    <span aria-hidden="true">|</span>
                    <a href="<?php echo get_permalink(get_page_by_path('contact')); ?>" class="header-top-link">
                        <i class="fas fa-phone" aria-hidden="true"></i>
                        <?php esc_html_e('Service client', 'styleetmode'); ?>
                    </a>
                </div>
            </div>
        </div>

        <!-- Main Header -->
        <div class="header-main">
            <div class="container">
                <div class="header-content">
                    <!-- Logo/Brand -->
                    <div class="site-branding">
                        <?php if (has_custom_logo()) : ?>
                            <?php the_custom_logo(); ?>
                        <?php else : ?>
                            <a href="<?php echo esc_url(home_url('/')); ?>" class="site-logo" rel="home" aria-label="<?php bloginfo('name'); ?> - <?php esc_attr_e('Accueil', 'styleetmode'); ?>">
                                <?php bloginfo('name'); ?><span class="highlight">etmode</span>
                            </a>
                        <?php endif; ?>
                    </div>

                    <!-- Main Navigation -->
                    <nav id="site-navigation" class="main-navigation" role="navigation" aria-label="<?php esc_attr_e('Navigation principale', 'styleetmode'); ?>">
                        <?php
                        wp_nav_menu(array(
                            'theme_location' => 'primary',
                            'menu_id'        => 'primary-menu',
                            'menu_class'     => 'nav-menu',
                            'container'      => false,
                            'fallback_cb'    => 'styleetmode_default_menu',
                        ));
                        ?>
                    </nav>

                    <!-- Header Actions -->
                    <div class="header-actions">
                        <!-- Search Toggle -->
                        <button class="header-action search-toggle" id="search-toggle" aria-label="<?php esc_attr_e('Ouvrir la recherche', 'styleetmode'); ?>" aria-expanded="false">
                            <i class="fas fa-search" aria-hidden="true"></i>
                        </button>

                        <!-- Wishlist -->
                        <button class="header-action wishlist-toggle" aria-label="<?php esc_attr_e('Liste de souhaits', 'styleetmode'); ?>">
                            <i class="far fa-heart" aria-hidden="true"></i>
                            <?php
                            $wishlist_count = 0;
                            if (is_user_logged_in()) {
                                $wishlist = get_user_meta(get_current_user_id(), '_wishlist', true);
                                $wishlist_count = is_array($wishlist) ? count($wishlist) : 0;
                            } elseif (class_exists('WC_Session_Handler')) {
                                $wishlist = WC()->session->get('wishlist', array());
                                $wishlist_count = is_array($wishlist) ? count($wishlist) : 0;
                            }
                            if ($wishlist_count > 0) : ?>
                                <span class="wishlist-count"><?php echo $wishlist_count; ?></span>
                            <?php endif; ?>
                        </button>

                        <!-- User Account -->
                        <a href="<?php echo esc_url(get_permalink(get_option('woocommerce_myaccount_page_id'))); ?>" class="header-action account-link" aria-label="<?php esc_attr_e('Mon compte', 'styleetmode'); ?>">
                            <i class="far fa-user" aria-hidden="true"></i>
                        </a>

                        <!-- Shopping Cart -->
                        <?php if (class_exists('WooCommerce')) : ?>
                        <a href="<?php echo esc_url(wc_get_cart_url()); ?>" class="header-action cart-link" aria-label="<?php esc_attr_e('Panier', 'styleetmode'); ?>">
                            <i class="fas fa-shopping-bag" aria-hidden="true"></i>
                            <?php $cart_count = WC()->cart->get_cart_contents_count(); ?>
                            <?php if ($cart_count > 0) : ?>
                                <span class="cart-count" aria-label="<?php echo sprintf(_n('%d article', '%d articles', $cart_count, 'styleetmode'), $cart_count); ?>"><?php echo $cart_count; ?></span>
                            <?php endif; ?>
                        </a>
                        <?php endif; ?>

                        <!-- Mobile Menu Toggle -->
                        <button class="mobile-menu-toggle" id="mobile-menu-toggle" aria-label="<?php esc_attr_e('Menu mobile', 'styleetmode'); ?>" aria-expanded="false">
                            <i class="fas fa-bars" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>

                <!-- Mobile Menu -->
                <div class="mobile-menu" id="mobile-menu" role="navigation" aria-label="<?php esc_attr_e('Navigation mobile', 'styleetmode'); ?>">
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'primary',
                        'menu_id'        => 'mobile-primary-menu',
                        'menu_class'     => 'nav-menu',
                        'container'      => false,
                        'fallback_cb'    => 'styleetmode_default_menu',
                    ));
                    ?>
                </div>
            </div>
        </div>

        <!-- Enhanced Search Overlay -->
        <div class="search-overlay" id="search-overlay" role="dialog" aria-modal="true" aria-labelledby="search-title" aria-hidden="true">
            <div class="search-overlay-content">
                <button class="search-close" id="search-close" aria-label="<?php esc_attr_e('Fermer la recherche', 'styleetmode'); ?>">
                    <i class="fas fa-times" aria-hidden="true"></i>
                </button>
                <div class="search-overlay-inner">
                    <h2 id="search-title" class="search-title"><?php esc_html_e('Rechercher des produits', 'styleetmode'); ?></h2>
                    <div class="search-form-wrapper">
                        <?php if (class_exists('WooCommerce')) : ?>
                            <?php get_product_search_form(); ?>
                        <?php else : ?>
                            <?php get_search_form(); ?>
                        <?php endif; ?>
                    </div>
                    <div class="search-suggestions">
                        <p class="search-suggestions-title"><?php esc_html_e('Suggestions populaires:', 'styleetmode'); ?></p>
                        <div class="search-tags">
                            <a href="<?php echo esc_url(add_query_arg('s', 'robe', get_permalink(wc_get_page_id('shop')))); ?>" class="search-tag"><?php esc_html_e('Robes', 'styleetmode'); ?></a>
                            <a href="<?php echo esc_url(add_query_arg('s', 'sac', get_permalink(wc_get_page_id('shop')))); ?>" class="search-tag"><?php esc_html_e('Sacs', 'styleetmode'); ?></a>
                            <a href="<?php echo esc_url(add_query_arg('s', 'chaussures', get_permalink(wc_get_page_id('shop')))); ?>" class="search-tag"><?php esc_html_e('Chaussures', 'styleetmode'); ?></a>
                            <a href="<?php echo esc_url(get_permalink(wc_get_page_id('shop')) . '?on_sale=1'); ?>" class="search-tag"><?php esc_html_e('Promotions', 'styleetmode'); ?></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

<?php
// Enhanced default menu fallback
function styleetmode_default_menu() {
    if (class_exists('WooCommerce')) {
        echo '<ul class="nav-menu">';
        
        // Shop link
        echo '<li><a href="' . esc_url(get_permalink(wc_get_page_id('shop'))) . '">' . esc_html__('Boutique', 'styleetmode') . '</a></li>';
        
        // Product categories
        $categories = get_terms(array(
            'taxonomy' => 'product_cat',
            'hide_empty' => true,
            'number' => 6,
            'exclude' => array(get_option('default_product_cat')), // Exclude uncategorized
        ));
        
        if (!empty($categories) && !is_wp_error($categories)) {
            foreach ($categories as $category) {
                echo '<li><a href="' . esc_url(get_term_link($category)) . '">' . esc_html($category->name) . '</a></li>';
            }
        }
        
        // Special pages
        echo '<li><a href="' . esc_url(add_query_arg('on_sale', '1', get_permalink(wc_get_page_id('shop')))) . '">' . esc_html__('Promotions', 'styleetmode') . '</a></li>';
        echo '<li><a href="' . esc_url(add_query_arg('orderby', 'date', get_permalink(wc_get_page_id('shop')))) . '">' . esc_html__('Nouveautés', 'styleetmode') . '</a></li>';
        
        echo '</ul>';
    } else {
        // Fallback for non-WooCommerce sites
        echo '<ul class="nav-menu">';
        echo '<li><a href="' . esc_url(home_url('/')) . '">' . esc_html__('Accueil', 'styleetmode') . '</a></li>';
        echo '<li><a href="' . esc_url(home_url('/about')) . '">' . esc_html__('À propos', 'styleetmode') . '</a></li>';
        echo '<li><a href="' . esc_url(home_url('/contact')) . '">' . esc_html__('Contact', 'styleetmode') . '</a></li>';
        echo '</ul>';
    }
}
?>