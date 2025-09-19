<?php
/**
 * The main template file
 *
 * @package StyleetModeEnhanced
 */

get_header(); ?>

<main id="primary" class="site-main">
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="hero-content">
                <div class="hero-text">
                    <div class="hero-badge">
                        <?php echo esc_html(styleetmode_multilingual_text(array(
                            'fr' => 'Collection Automne 2024',
                            'en' => 'Fall 2024 Collection'
                        ))); ?>
                    </div>
                    
                    <h1 class="hero-title">
                        <?php echo esc_html(get_theme_mod('hero_title', styleetmode_multilingual_text(array(
                            'fr' => 'Vêtements de luxe pour femmes et hommes',
                            'en' => 'Luxury clothing for women and men'
                        )))); ?>
                    </h1>
                    
                    <p class="hero-subtitle">
                        <?php echo esc_html(get_theme_mod('hero_subtitle', styleetmode_multilingual_text(array(
                            'fr' => 'Découvrez notre sélection exclusive de vêtements de créateurs, accessoires et plus encore. Élégance et tendance à portée de main.',
                            'en' => 'Discover our exclusive selection of designer clothing, accessories and more. Elegance and trends at your fingertips.'
                        )))); ?>
                    </p>
                    
                    <div class="promotion-box">
                        <div class="promotion-content">
                            <div class="promotion-icon">
                                <i class="fas fa-truck" aria-hidden="true"></i>
                            </div>
                            <div class="promotion-text">
                                <h4><?php echo esc_html(styleetmode_multilingual_text(array(
                                    'fr' => 'Livraison GRATUITE',
                                    'en' => 'FREE Delivery'
                                ))); ?></h4>
                                <p><?php echo esc_html(styleetmode_multilingual_text(array(
                                    'fr' => 'dès 75$ d\'achat',
                                    'en' => 'on orders over $75'
                                ))); ?></p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="hero-buttons">
                        <?php if (class_exists('WooCommerce')) : ?>
                            <a href="<?php echo esc_url(get_permalink(wc_get_page_id('shop'))); ?>" class="btn btn-primary">
                                <?php echo esc_html(styleetmode_multilingual_text(array(
                                    'fr' => 'Découvrir la collection',
                                    'en' => 'Discover Collection'
                                ))); ?>
                                <i class="fas fa-arrow-right" aria-hidden="true"></i>
                            </a>
                            <a href="<?php echo esc_url(add_query_arg('on_sale', '1', get_permalink(wc_get_page_id('shop')))); ?>" class="btn btn-outline">
                                <?php echo esc_html(styleetmode_multilingual_text(array(
                                    'fr' => 'Voir les promotions',
                                    'en' => 'View Promotions'
                                ))); ?>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="hero-images">
                    <div class="hero-image-card">
                        <img src="<?php echo esc_url(STYLEETMODE_THEME_URL . '/assets/images/hero-1.jpg'); ?>" 
                             alt="<?php echo esc_attr(styleetmode_multilingual_text(array(
                                'fr' => 'Mode féminine élégante',
                                'en' => 'Elegant women\'s fashion'
                             ))); ?>" />
                        <div class="hero-badge-overlay promo">
                            <?php echo esc_html(styleetmode_multilingual_text(array('fr' => 'PROMO', 'en' => 'SALE'))); ?>
                        </div>
                    </div>
                    <div class="hero-image-card">
                        <img src="<?php echo esc_url(STYLEETMODE_THEME_URL . '/assets/images/hero-2.jpg'); ?>" 
                             alt="<?php echo esc_attr(styleetmode_multilingual_text(array(
                                'fr' => 'Accessoires de luxe',
                                'en' => 'Luxury accessories'
                             ))); ?>" />
                        <div class="hero-badge-overlay new">
                            <?php echo esc_html(styleetmode_multilingual_text(array('fr' => 'NOUVEAU', 'en' => 'NEW'))); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php if (class_exists('WooCommerce')) : ?>
        <!-- Categories Section -->
        <section class="categories-section">
            <div class="container">
                <div class="section-header">
                    <h2 class="section-title">
                        <?php echo esc_html(styleetmode_multilingual_text(array(
                            'fr' => 'Nos Catégories',
                            'en' => 'Our Categories'
                        ))); ?>
                    </h2>
                </div>
                
                <div class="categories-grid">
                    <?php
                    $product_categories = get_terms(array(
                        'taxonomy' => 'product_cat',
                        'hide_empty' => false,
                        'number' => 6,
                        'exclude' => array(get_option('default_product_cat'))
                    ));
                    
                    if (!empty($product_categories) && !is_wp_error($product_categories)) :
                        foreach ($product_categories as $category) :
                            $thumbnail_id = get_term_meta($category->term_id, 'thumbnail_id', true);
                            $image_url = $thumbnail_id ? wp_get_attachment_url($thumbnail_id) : wc_placeholder_img_src();
                            ?>
                            <a href="<?php echo esc_url(get_term_link($category)); ?>" class="category-card">
                                <div class="category-image">
                                    <img src="<?php echo esc_url($image_url); ?>" 
                                         alt="<?php echo esc_attr($category->name); ?>" />
                                </div>
                                <div class="category-info">
                                    <h3><?php echo esc_html($category->name); ?></h3>
                                    <p><?php echo esc_html($category->description); ?></p>
                                </div>
                            </a>
                            <?php
                        endforeach;
                    endif;
                    ?>
                </div>
            </div>
        </section>

        <!-- Featured Products -->
        <section class="product-section">
            <div class="container">
                <div class="section-header">
                    <h2 class="section-title">
                        <?php echo esc_html(styleetmode_multilingual_text(array(
                            'fr' => 'Tendances',
                            'en' => 'Trending'
                        ))); ?>
                    </h2>
                    <a href="<?php echo esc_url(get_permalink(wc_get_page_id('shop'))); ?>" class="view-all-link">
                        <?php echo esc_html(styleetmode_multilingual_text(array(
                            'fr' => 'Voir tout',
                            'en' => 'View All'
                        ))); ?>
                        <i class="fas fa-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>
                
                <?php
                echo do_shortcode('[products limit="4" columns="4" orderby="popularity" class="products-grid"]');
                ?>
            </div>
        </section>

        <!-- Sale Products -->
        <section class="product-section alt-bg">
            <div class="container">
                <div class="section-header">
                    <div>
                        <h2 class="section-title">
                            <?php echo esc_html(styleetmode_multilingual_text(array(
                                'fr' => 'Offres spéciales de la semaine',
                                'en' => 'Weekly Special Offers'
                            ))); ?>
                        </h2>
                        <div class="countdown-timer">
                            <span class="label">
                                <?php echo esc_html(styleetmode_multilingual_text(array(
                                    'fr' => 'Se termine dans:',
                                    'en' => 'Ends in:'
                                ))); ?>
                            </span>
                            <div class="countdown-display">2J 14H 32M</div>
                        </div>
                    </div>
                    <a href="<?php echo esc_url(add_query_arg('on_sale', '1', get_permalink(wc_get_page_id('shop')))); ?>" class="view-all-link">
                        <?php echo esc_html(styleetmode_multilingual_text(array(
                            'fr' => 'Toutes les offres',
                            'en' => 'All Offers'
                        ))); ?>
                        <i class="fas fa-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>
                
                <?php
                echo do_shortcode('[sale_products limit="5" columns="5" class="products-grid"]');
                ?>
            </div>
        </section>

        <!-- New Products -->
        <section class="product-section">
            <div class="container">
                <div class="section-header">
                    <h2 class="section-title">
                        <?php echo esc_html(styleetmode_multilingual_text(array(
                            'fr' => 'Nouveautés',
                            'en' => 'New Arrivals'
                        ))); ?>
                    </h2>
                    <a href="<?php echo esc_url(add_query_arg('orderby', 'date', get_permalink(wc_get_page_id('shop')))); ?>" class="view-all-link">
                        <?php echo esc_html(styleetmode_multilingual_text(array(
                            'fr' => 'Voir tout',
                            'en' => 'View All'
                        ))); ?>
                        <i class="fas fa-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>
                
                <?php
                echo do_shortcode('[recent_products limit="3" columns="3" class="products-grid"]');
                ?>
            </div>
        </section>
    <?php endif; ?>

    <!-- Services Section -->
    <section class="services-section">
        <div class="container">
            <div class="services-grid">
                <div class="service-item">
                    <div class="service-icon">
                        <i class="fas fa-truck" aria-hidden="true"></i>
                    </div>
                    <h3><?php echo esc_html(styleetmode_multilingual_text(array(
                        'fr' => 'Livraison gratuite',
                        'en' => 'Free shipping'
                    ))); ?></h3>
                    <p><?php echo esc_html(styleetmode_multilingual_text(array(
                        'fr' => 'Livraison gratuite dès 75$ d\'achat',
                        'en' => 'Free shipping on orders over $75'
                    ))); ?></p>
                </div>
                
                <div class="service-item">
                    <div class="service-icon">
                        <i class="fas fa-shield-alt" aria-hidden="true"></i>
                    </div>
                    <h3><?php echo esc_html(styleetmode_multilingual_text(array(
                        'fr' => 'Paiements sécurisés',
                        'en' => 'Secure payments'
                    ))); ?></h3>
                    <p><?php echo esc_html(styleetmode_multilingual_text(array(
                        'fr' => 'Vos données sont protégées',
                        'en' => 'Your data is protected'
                    ))); ?></p>
                </div>
                
                <div class="service-item">
                    <div class="service-icon">
                        <i class="fas fa-undo" aria-hidden="true"></i>
                    </div>
                    <h3><?php echo esc_html(styleetmode_multilingual_text(array(
                        'fr' => 'Retours gratuits',
                        'en' => 'Free returns'
                    ))); ?></h3>
                    <p><?php echo esc_html(styleetmode_multilingual_text(array(
                        'fr' => 'Retours sous 30 jours',
                        'en' => '30-day returns'
                    ))); ?></p>
                </div>
                
                <div class="service-item">
                    <div class="service-icon">
                        <i class="fas fa-gem" aria-hidden="true"></i>
                    </div>
                    <h3><?php echo esc_html(styleetmode_multilingual_text(array(
                        'fr' => 'Qualité premium',
                        'en' => 'Premium quality'
                    ))); ?></h3>
                    <p><?php echo esc_html(styleetmode_multilingual_text(array(
                        'fr' => 'Matériaux de première qualité',
                        'en' => 'First-class materials'
                    ))); ?></p>
                </div>
            </div>
        </div>
    </section>

    <?php
    // Blog posts if no WooCommerce
    if (!class_exists('WooCommerce') && have_posts()) :
        ?>
        <section class="blog-section">
            <div class="container">
                <h2 class="section-title">
                    <?php echo esc_html(styleetmode_multilingual_text(array(
                        'fr' => 'Derniers Articles',
                        'en' => 'Latest Posts'
                    ))); ?>
                </h2>
                
                <div class="posts-grid">
                    <?php
                    while (have_posts()) :
                        the_post();
                        get_template_part('template-parts/content', get_post_type());
                    endwhile;
                    ?>
                </div>
                
                <?php
                the_posts_navigation();
                ?>
            </div>
        </section>
        <?php
    endif;
    ?>
</main>

<?php
get_footer();