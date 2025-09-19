<?php
/**
 * The header for our theme
 *
 * @package StyleetModeEnhanced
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
    <link rel="preload" href="<?php echo esc_url(get_stylesheet_uri()); ?>" as="style">
    <link rel="preload" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" as="style">
    
    <!-- DNS prefetch for external resources -->
    <link rel="dns-prefetch" href="//fonts.googleapis.com">
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link rel="dns-prefetch" href="//cdnjs.cloudflare.com">
    
    <!-- Preconnect to critical third-party origins -->
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    
    <!-- SEO Meta Tags -->
    <?php if (is_front_page()) : ?>
    <meta name="description" content="<?php echo esc_attr(get_bloginfo('description')); ?>">
    <meta name="keywords" content="<?php echo esc_attr(styleetmode_multilingual_text(array(
        'fr' => 'mode, luxe, vêtements femmes, vêtements hommes, accessoires, StyleetMode',
        'en' => 'fashion, luxury, women clothing, men clothing, accessories, StyleetMode'
    ))); ?>">
    
    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="<?php echo esc_attr(get_bloginfo('name')); ?>">
    <meta property="og:description" content="<?php echo esc_attr(get_bloginfo('description')); ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo esc_url(home_url()); ?>">
    <meta property="og:site_name" content="<?php echo esc_attr(get_bloginfo('name')); ?>">
    
    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo esc_attr(get_bloginfo('name')); ?>">
    <meta name="twitter:description" content="<?php echo esc_attr(get_bloginfo('description')); ?>">
    
    <!-- Schema markup for organization -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Organization",
        "name": "<?php echo esc_js(get_bloginfo('name')); ?>",
        "url": "<?php echo esc_url(home_url()); ?>",
        "logo": "<?php echo esc_url(STYLEETMODE_THEME_URL . '/assets/images/logo.png'); ?>",
        "description": "<?php echo esc_js(get_bloginfo('description')); ?>",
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
    <a class="skip-link screen-reader-text" href="#primary">
        <?php esc_html_e('Skip to content', 'styleetmode-enhanced'); ?>
    </a>
    
    <header id="masthead" class="site-header" role="banner">
        <!-- Header Top Bar -->
        <div class="header-top">
            <div class="container">
                <div class="header-top-left">
                    <span>
                        <i class="fas fa-truck" aria-hidden="true"></i>
                        <?php echo esc_html(styleetmode_multilingual_text(array(
                            'fr' => 'Livraison gratuite dès 75$',
                            'en' => 'Free shipping over $75'
                        ))); ?>
                    </span>
                </div>
                <div class="header-top-right">
                    <!-- Language Selector -->
                    <?php if (function_exists('pll_the_languages')) : ?>
                        <div class="language-selector">
                            <?php
                            pll_the_languages(array(
                                'dropdown' => 1,
                                'show_names' => 1,
                                'show_flags' => 1,
                                'hide_current' => 0
                            ));
                            ?>
                        </div>
                        <span aria-hidden="true">|</span>
                    <?php endif; ?>
                    
                    <a href="<?php echo esc_url(get_permalink(get_page_by_path('contact'))); ?>" class="header-top-link">
                        <i class="fas fa-phone" aria-hidden="true"></i>
                        <?php echo esc_html(styleetmode_multilingual_text(array(
                            'fr' => 'Service client',
                            'en' => 'Customer Service'
                        ))); ?>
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
                            <a href="<?php echo esc_url(home_url('/')); ?>" class="site-logo" rel="home" 
                               aria-label="<?php echo esc_attr(get_bloginfo('name') . ' - ' . __('Home', 'styleetmode-enhanced')); ?>">
                                Style<span class="highlight">etmode</span>
                            </a>
                        <?php endif; ?>
                    </div>

                    <!-- Main Navigation -->
                    <nav id="site-navigation" class="main-navigation" role="navigation" 
                         aria-label="<?php esc_attr_e('Main Navigation', 'styleetmode-enhanced'); ?>">
                        <?php
                        if (has_nav_menu('primary')) {
                            wp_nav_menu(array(
                                'theme_location' => 'primary',
                                'menu_id'        => 'primary-menu',
                                'menu_class'     => 'nav-menu',
                                'container'      => false,
                                'fallback_cb'    => 'styleetmode_default_menu',
                            ));
                        } else {
                            styleetmode_default_menu();
                        }
                        ?>
                    </nav>

                    <!-- Header Actions -->
                    <div class="header-actions">
                        <!-- Search Toggle -->
                        <button class="header-action search-toggle" id="search-toggle" 
                                aria-label="<?php esc_attr_e('Open search', 'styleetmode-enhanced'); ?>" 
                                aria-expanded="false">
                            <i class="fas fa-search" aria-hidden="true"></i>
                        </button>

                        <!-- Wishlist -->
                        <button class="header-action wishlist-toggle" id="wishlist-toggle"
                                aria-label="<?php esc_attr_e('Wishlist', 'styleetmode-enhanced'); ?>">
                            <i class="far fa-heart" aria-hidden="true"></i>
                            <?php
                            $wishlist_count = styleetmode_get_wishlist_count();
                            if ($wishlist_count > 0) : ?>
                                <span class="wishlist-count"><?php echo esc_html($wishlist_count); ?></span>
                            <?php endif; ?>
                        </button>

                        <!-- User Account -->
                        <?php if (class_exists('WooCommerce')) : ?>
                            <a href="<?php echo esc_url(get_permalink(get_option('woocommerce_myaccount_page_id'))); ?>" 
                               class="header-action account-link" 
                               aria-label="<?php esc_attr_e('My Account', 'styleetmode-enhanced'); ?>">
                                <i class="far fa-user" aria-hidden="true"></i>
                            </a>
                        <?php endif; ?>

                        <!-- Shopping Cart -->
                        <?php if (class_exists('WooCommerce')) : ?>
                            <a href="<?php echo esc_url(wc_get_cart_url()); ?>" 
                               class="header-action cart-link" 
                               aria-label="<?php esc_attr_e('Shopping Cart', 'styleetmode-enhanced'); ?>">
                                <i class="fas fa-shopping-bag" aria-hidden="true"></i>
                                <?php $cart_count = WC()->cart->get_cart_contents_count(); ?>
                                <?php if ($cart_count > 0) : ?>
                                    <span class="cart-count" 
                                          aria-label="<?php echo esc_attr(sprintf(_n('%d item', '%d items', $cart_count, 'styleetmode-enhanced'), $cart_count)); ?>">
                                        <?php echo esc_html($cart_count); ?>
                                    </span>
                                <?php endif; ?>
                            </a>
                        <?php endif; ?>

                        <!-- Mobile Menu Toggle -->
                        <button class="mobile-menu-toggle" id="mobile-menu-toggle" 
                                aria-label="<?php esc_attr_e('Mobile Menu', 'styleetmode-enhanced'); ?>" 
                                aria-expanded="false">
                            <i class="fas fa-bars" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>

                <!-- Mobile Menu -->
                <div class="mobile-menu" id="mobile-menu" role="navigation" 
                     aria-label="<?php esc_attr_e('Mobile Navigation', 'styleetmode-enhanced'); ?>">
                    <?php
                    if (has_nav_menu('mobile')) {
                        wp_nav_menu(array(
                            'theme_location' => 'mobile',
                            'menu_id'        => 'mobile-primary-menu',
                            'menu_class'     => 'nav-menu',
                            'container'      => false,
                            'fallback_cb'    => 'styleetmode_default_menu',
                        ));
                    } else {
                        styleetmode_default_menu();
                    }
                    ?>
                </div>
            </div>
        </div>

        <!-- Enhanced Search Overlay -->
        <div class="search-overlay" id="search-overlay" role="dialog" aria-modal="true" 
             aria-labelledby="search-title" aria-hidden="true">
            <div class="search-overlay-content">
                <button class="search-close" id="search-close" 
                        aria-label="<?php esc_attr_e('Close search', 'styleetmode-enhanced'); ?>">
                    <i class="fas fa-times" aria-hidden="true"></i>
                </button>
                <div class="search-overlay-inner">
                    <h2 id="search-title" class="search-title">
                        <?php echo esc_html(styleetmode_multilingual_text(array(
                            'fr' => 'Rechercher des produits',
                            'en' => 'Search products'
                        ))); ?>
                    </h2>
                    <div class="search-form-wrapper">
                        <?php if (class_exists('WooCommerce')) : ?>
                            <?php get_product_search_form(); ?>
                        <?php else : ?>
                            <?php get_search_form(); ?>
                        <?php endif; ?>
                    </div>
                    <div class="search-suggestions">
                        <p class="search-suggestions-title">
                            <?php echo esc_html(styleetmode_multilingual_text(array(
                                'fr' => 'Suggestions populaires:',
                                'en' => 'Popular suggestions:'
                            ))); ?>
                        </p>
                        <div class="search-tags">
                            <?php
                            $search_tags = array(
                                'dresses'     => array('fr' => 'Robes', 'en' => 'Dresses'),
                                'bags'        => array('fr' => 'Sacs', 'en' => 'Bags'),
                                'shoes'       => array('fr' => 'Chaussures', 'en' => 'Shoes'),
                                'promotions'  => array('fr' => 'Promotions', 'en' => 'Sale'),
                            );
                            
                            foreach ($search_tags as $tag_key => $tag_names) :
                                $tag_name = styleetmode_multilingual_text($tag_names);
                                if ($tag_key === 'promotions') {
                                    $tag_url = class_exists('WooCommerce') 
                                        ? add_query_arg('on_sale', '1', get_permalink(wc_get_page_id('shop')))
                                        : '#';
                                } else {
                                    $tag_url = class_exists('WooCommerce') 
                                        ? add_query_arg('s', $tag_key, get_permalink(wc_get_page_id('shop')))
                                        : add_query_arg('s', $tag_key, home_url('/'));
                                }
                                ?>
                                <a href="<?php echo esc_url($tag_url); ?>" class="search-tag">
                                    <?php echo esc_html($tag_name); ?>
                                </a>
                                <?php
                            endforeach;
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <?php
    // Add breadcrumb for non-homepage
    if (!is_front_page() && function_exists('styleetmode_breadcrumb')) {
        echo '<div class="container">';
        styleetmode_breadcrumb();
        echo '</div>';
    }
    ?>