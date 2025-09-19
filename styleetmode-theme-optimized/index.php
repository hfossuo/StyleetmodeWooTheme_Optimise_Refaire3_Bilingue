<?php
/**
 * The main template file - Optimized Version
 * 
 * @package StyleetModeOptimized
 */

get_header(); ?>

<main class="site-main" role="main">
    <?php if (is_front_page()) : ?>
        <!-- Enhanced Hero Section -->
        <section class="hero-section">
            <div class="container">
                <div class="hero-content">
                    <div class="hero-text">
                        <div class="hero-badge" role="text">
                            <i class="fas fa-star" aria-hidden="true"></i>
                            <?php esc_html_e('Collection Exclusive', 'styleetmode'); ?>
                        </div>
                        
                        <h1 class="hero-title">
                            <?php echo esc_html(get_theme_mod('hero_title', __('Vêtements de luxe pour femmes et hommes', 'styleetmode'))); ?>
                        </h1>
                        
                        <p class="hero-subtitle">
                            <?php echo esc_html(get_theme_mod('hero_subtitle', __('Découvrez notre collection exclusive de vêtements de luxe avec une sélection raffinée de créateurs. Élégance et style garantis pour tous.', 'styleetmode'))); ?>
                        </p>
                        
                        <div class="promotion-box">
                            <div class="promotion-content">
                                <span class="promotion-icon" role="img" aria-label="<?php esc_attr_e('Célébration', 'styleetmode'); ?>">🎉</span>
                                <div class="promotion-text">
                                    <h4><?php esc_html_e('Jusqu\'à 30% de réduction !', 'styleetmode'); ?></h4>
                                    <p><?php esc_html_e('Vente flash - dépêchez-vous!', 'styleetmode'); ?></p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="hero-buttons">
                            <?php if (class_exists('WooCommerce')) : ?>
                            <a href="<?php echo esc_url(get_permalink(wc_get_page_id('shop'))); ?>" class="btn btn-primary">
                                <i class="fas fa-shopping-bag" aria-hidden="true"></i>
                                <?php esc_html_e('Voir la collection', 'styleetmode'); ?>
                            </a>
                            <a href="<?php echo esc_url(add_query_arg('on_sale', '1', get_permalink(wc_get_page_id('shop')))); ?>" class="btn btn-outline">
                                <i class="fas fa-tags" aria-hidden="true"></i>
                                <?php esc_html_e('Voir les promotions', 'styleetmode'); ?>
                            </a>
                            <?php else : ?>
                            <a href="<?php echo esc_url(home_url('/about')); ?>" class="btn btn-primary">
                                <?php esc_html_e('En savoir plus', 'styleetmode'); ?>
                            </a>
                            <a href="<?php echo esc_url(home_url('/contact')); ?>" class="btn btn-outline">
                                <?php esc_html_e('Nous contacter', 'styleetmode'); ?>
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="hero-images">
                        <?php
                        // Enhanced hero images with better fallbacks
                        if (class_exists('WooCommerce')) {
                            $featured_products = wc_get_featured_product_ids();
                            if (!empty($featured_products)) {
                                $hero_products = array_slice($featured_products, 0, 2);
                                $badges = [
                                    __('PROMO !', 'styleetmode'), 
                                    __('NOUVEAU', 'styleetmode')
                                ];
                                $badge_classes = ['promo', 'new'];
                                
                                foreach ($hero_products as $index => $product_id) {
                                    $product = wc_get_product($product_id);
                                    if ($product) {
                                        $image_id = $product->get_image_id();
                                        $image_url = $image_id ? wp_get_attachment_image_url($image_id, 'hero-image') : '';
                                        $image_alt = $image_id ? get_post_meta($image_id, '_wp_attachment_image_alt', true) : $product->get_name();
                                        
                                        echo '<div class="hero-image-card">';
                                        if ($image_url) {
                                            echo '<img src="' . esc_url($image_url) . '" alt="' . esc_attr($image_alt ?: $product->get_name()) . '" loading="' . ($index === 0 ? 'eager' : 'lazy') . '">';
                                        } else {
                                            // Fallback placeholder
                                            echo '<div class="image-placeholder">';
                                            echo '<i class="fas fa-image" aria-hidden="true"></i>';
                                            echo '<span>' . esc_html($product->get_name()) . '</span>';
                                            echo '</div>';
                                        }
                                        echo '<div class="hero-badge-overlay ' . esc_attr($badge_classes[$index]) . '">' . esc_html($badges[$index]) . '</div>';
                                        echo '</div>';
                                    }
                                }
                            } else {
                                // Fallback when no featured products
                                styleetmode_render_hero_fallback_images();
                            }
                        } else {
                            // Fallback for non-WooCommerce sites
                            styleetmode_render_hero_fallback_images();
                        }
                        ?>
                    </div>
                </div>
            </div>
        </section>

        <?php if (class_exists('WooCommerce')) : ?>
        <!-- Enhanced Tendances Section -->
        <section class="product-section" aria-labelledby="trends-title">
            <div class="container">
                <div class="section-header">
                    <div class="section-title-wrapper">
                        <h2 id="trends-title" class="section-title"><?php esc_html_e('Tendances', 'styleetmode'); ?></h2>
                        <p class="section-subtitle"><?php esc_html_e('Découvrez les articles les plus populaires du moment', 'styleetmode'); ?></p>
                    </div>
                    <a href="<?php echo esc_url(get_permalink(wc_get_page_id('shop'))); ?>" class="btn btn-outline">
                        <?php esc_html_e('Voir tout', 'styleetmode'); ?>
                        <i class="fas fa-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>
                
                <?php echo do_shortcode('[products limit="8" columns="4" orderby="popularity" order="desc"]'); ?>
            </div>
        </section>

        <!-- Enhanced Category Showcase -->
        <section class="product-section alt-bg" aria-labelledby="category-title">
            <div class="container">
                <div class="section-header">
                    <div class="section-title-wrapper">
                        <h2 id="category-title" class="section-title"><?php esc_html_e('Nos Catégories', 'styleetmode'); ?></h2>
                        <p class="section-subtitle"><?php esc_html_e('Explorez notre sélection par catégorie', 'styleetmode'); ?></p>
                    </div>
                </div>
                
                <div class="category-showcase">
                    <?php
                    // Display product categories
                    $categories = get_terms(array(
                        'taxonomy' => 'product_cat',
                        'hide_empty' => true,
                        'number' => 6,
                        'exclude' => array(get_option('default_product_cat')),
                    ));
                    
                    if (!empty($categories) && !is_wp_error($categories)) {
                        foreach ($categories as $category) {
                            $thumbnail_id = get_term_meta($category->term_id, 'thumbnail_id', true);
                            $image_url = $thumbnail_id ? wp_get_attachment_image_url($thumbnail_id, 'medium') : '';
                            
                            echo '<div class="category-card">';
                            echo '<a href="' . esc_url(get_term_link($category)) . '" class="category-link">';
                            
                            if ($image_url) {
                                echo '<div class="category-image">';
                                echo '<img src="' . esc_url($image_url) . '" alt="' . esc_attr($category->name) . '" loading="lazy">';
                                echo '</div>';
                            } else {
                                echo '<div class="category-image category-placeholder">';
                                echo '<i class="fas fa-tags" aria-hidden="true"></i>';
                                echo '</div>';
                            }
                            
                            echo '<div class="category-info">';
                            echo '<h3 class="category-name">' . esc_html($category->name) . '</h3>';
                            echo '<p class="category-count">' . sprintf(_n('%d produit', '%d produits', $category->count, 'styleetmode'), $category->count) . '</p>';
                            echo '</div>';
                            
                            echo '</a>';
                            echo '</div>';
                        }
                    }
                    ?>
                </div>
            </div>
        </section>

        <!-- Enhanced Special Offers Section -->
        <section class="product-section" aria-labelledby="offers-title">
            <div class="container">
                <div class="section-header">
                    <div class="section-title-wrapper">
                        <h2 id="offers-title" class="section-title"><?php esc_html_e('Offres spéciales de la semaine', 'styleetmode'); ?></h2>
                        <div class="countdown-timer" role="timer" aria-live="off">
                            <span class="label"><?php esc_html_e('Temps restant:', 'styleetmode'); ?></span>
                            <div class="countdown-display" id="countdown-timer" aria-label="<?php esc_attr_e('Temps restant pour les offres spéciales', 'styleetmode'); ?>">12:08:30</div>
                        </div>
                    </div>
                    <a href="<?php echo esc_url(add_query_arg('on_sale', '1', get_permalink(wc_get_page_id('shop')))); ?>" class="btn btn-outline">
                        <?php esc_html_e('Voir toutes les offres', 'styleetmode'); ?>
                        <i class="fas fa-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>
                
                <?php echo do_shortcode('[sale_products limit="6" columns="3"]'); ?>
            </div>
        </section>

        <!-- Enhanced Nouveautés Section -->
        <section class="product-section alt-bg" aria-labelledby="new-title">
            <div class="container">
                <div class="section-header">
                    <div class="section-title-wrapper">
                        <h2 id="new-title" class="section-title"><?php esc_html_e('Nouveautés', 'styleetmode'); ?></h2>
                        <p class="section-subtitle"><?php esc_html_e('Les derniers arrivages de notre collection', 'styleetmode'); ?></p>
                    </div>
                    <a href="<?php echo esc_url(add_query_arg('orderby', 'date', get_permalink(wc_get_page_id('shop')))); ?>" class="btn btn-outline">
                        <?php esc_html_e('Voir toutes les nouveautés', 'styleetmode'); ?>
                        <i class="fas fa-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>
                
                <?php echo do_shortcode('[recent_products limit="4" columns="4"]'); ?>
            </div>
        </section>
        <?php endif; ?>

        <!-- Enhanced Services Section -->
        <section class="services-section" aria-labelledby="services-title">
            <div class="container">
                <div class="section-header">
                    <div class="section-title-wrapper">
                        <h2 id="services-title" class="section-title"><?php esc_html_e('Nos Services', 'styleetmode'); ?></h2>
                        <p class="section-subtitle"><?php esc_html_e('Une expérience d\'achat exceptionnelle', 'styleetmode'); ?></p>
                    </div>
                </div>
                
                <div class="services-grid">
                    <div class="service-item">
                        <div class="service-icon">
                            <i class="fas fa-credit-card" aria-hidden="true"></i>
                        </div>
                        <h3><?php esc_html_e('Paiements flexibles', 'styleetmode'); ?></h3>
                        <p><?php esc_html_e('Profitez de la flexibilité des paiements en plusieurs fois pour vos achats avec nos solutions de paiement échelonné.', 'styleetmode'); ?></p>
                    </div>
                    
                    <div class="service-item">
                        <div class="service-icon">
                            <i class="fas fa-shipping-fast" aria-hidden="true"></i>
                        </div>
                        <h3><?php esc_html_e('Livraison gratuite !', 'styleetmode'); ?></h3>
                        <p><?php esc_html_e('Profitez de la livraison gratuite dès 75$ d\'achat avec notre service de livraison rapide et sécurisé.', 'styleetmode'); ?></p>
                    </div>
                    
                    <div class="service-item">
                        <div class="service-icon">
                            <i class="fas fa-shield-alt" aria-hidden="true"></i>
                        </div>
                        <h3><?php esc_html_e('Achat sécurisé', 'styleetmode'); ?></h3>
                        <p><?php esc_html_e('Effectuez vos achats en toute sécurité avec notre système de paiement sécurisé et nos garanties d\'achat.', 'styleetmode'); ?></p>
                    </div>
                    
                    <div class="service-item">
                        <div class="service-icon">
                            <i class="fas fa-headset" aria-hidden="true"></i>
                        </div>
                        <h3><?php esc_html_e('Support client dédié', 'styleetmode'); ?></h3>
                        <p><?php esc_html_e('Bénéficiez d\'aide d\'équipe dédiée de conseillers disponibles tous les jours pour répondre à toutes vos questions.', 'styleetmode'); ?></p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Newsletter Signup Section -->
        <section class="newsletter-section">
            <div class="container">
                <div class="newsletter-content">
                    <div class="newsletter-text">
                        <h2><?php esc_html_e('Restez informé de nos nouveautés', 'styleetmode'); ?></h2>
                        <p><?php esc_html_e('Inscrivez-vous à notre newsletter et soyez les premiers à découvrir nos nouvelles collections et offres exclusives.', 'styleetmode'); ?></p>
                    </div>
                    <div class="newsletter-signup">
                        <form class="newsletter-form newsletter-form-inline" id="newsletter-form-hero" novalidate>
                            <div class="newsletter-input-wrapper">
                                <label for="newsletter-email-hero" class="screen-reader-text"><?php esc_html_e('Adresse email', 'styleetmode'); ?></label>
                                <input 
                                    type="email" 
                                    id="newsletter-email-hero"
                                    name="newsletter_email" 
                                    placeholder="<?php esc_attr_e('Entrez votre email', 'styleetmode'); ?>"
                                    required 
                                    autocomplete="email"
                                >
                                <button type="submit">
                                    <i class="fas fa-paper-plane" aria-hidden="true"></i>
                                    <span><?php esc_html_e('S\'abonner', 'styleetmode'); ?></span>
                                </button>
                            </div>
                            <p class="newsletter-disclaimer">
                                <?php esc_html_e('En vous abonnant, vous acceptez de recevoir nos communications marketing.', 'styleetmode'); ?>
                            </p>
                        </form>
                    </div>
                </div>
            </div>
        </section>

    <?php else : ?>
        <!-- Default content for other pages -->
        <div class="container">
            <div class="content-area">
                <?php
                if (have_posts()) :
                    while (have_posts()) :
                        the_post();
                        ?>
                        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                            <header class="entry-header">
                                <?php
                                if (is_singular()) :
                                    the_title('<h1 class="entry-title">', '</h1>');
                                else :
                                    the_title('<h2 class="entry-title"><a href="' . esc_url(get_permalink()) . '" rel="bookmark">', '</a></h2>');
                                endif;
                                ?>
                            </header>

                            <div class="entry-content">
                                <?php
                                if (is_singular()) {
                                    the_content();
                                } else {
                                    the_excerpt();
                                }
                                
                                wp_link_pages(array(
                                    'before' => '<div class="page-links">' . esc_html__('Pages:', 'styleetmode'),
                                    'after'  => '</div>',
                                ));
                                ?>
                            </div>

                            <?php if (!is_singular()) : ?>
                            <footer class="entry-footer">
                                <a href="<?php echo esc_url(get_permalink()); ?>" class="read-more">
                                    <?php esc_html_e('Lire la suite', 'styleetmode'); ?>
                                    <i class="fas fa-arrow-right" aria-hidden="true"></i>
                                </a>
                            </footer>
                            <?php endif; ?>
                        </article>
                        <?php
                    endwhile;

                    // Pagination
                    the_posts_navigation(array(
                        'prev_text' => '<i class="fas fa-arrow-left" aria-hidden="true"></i> ' . __('Articles précédents', 'styleetmode'),
                        'next_text' => __('Articles suivants', 'styleetmode') . ' <i class="fas fa-arrow-right" aria-hidden="true"></i>',
                    ));

                else :
                    ?>
                    <section class="no-results not-found">
                        <header class="page-header">
                            <h1 class="page-title"><?php esc_html_e('Aucun contenu trouvé', 'styleetmode'); ?></h1>
                        </header>

                        <div class="page-content">
                            <p><?php esc_html_e('Il semble qu\'aucun contenu n\'ait été trouvé à cette adresse.', 'styleetmode'); ?></p>
                            
                            <?php if (class_exists('WooCommerce')) : ?>
                            <div class="no-results-actions">
                                <a href="<?php echo esc_url(get_permalink(wc_get_page_id('shop'))); ?>" class="btn btn-primary">
                                    <i class="fas fa-shopping-bag" aria-hidden="true"></i>
                                    <?php esc_html_e('Visitez notre boutique', 'styleetmode'); ?>
                                </a>
                                <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-outline">
                                    <i class="fas fa-home" aria-hidden="true"></i>
                                    <?php esc_html_e('Retour à l\'accueil', 'styleetmode'); ?>
                                </a>
                            </div>
                            <?php endif; ?>
                        </div>
                    </section>
                    <?php
                endif;
                ?>
            </div>
        </div>
    <?php endif; ?>
</main>

<!-- Additional CSS for enhanced sections -->
<style>
/* Enhanced section styles */
.section-title-wrapper {
    text-align: left;
}

.section-subtitle {
    font-size: 16px;
    color: var(--text-light);
    margin-top: 8px;
    margin-bottom: 0;
}

.category-showcase {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 24px;
}

.category-card {
    background: white;
    border-radius: var(--radius-lg);
    overflow: hidden;
    transition: var(--transition);
    border: 1px solid var(--border-color);
}

.category-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-lg);
}

.category-link {
    display: block;
    text-decoration: none;
    color: inherit;
}

.category-image {
    aspect-ratio: 4/3;
    overflow: hidden;
    position: relative;
}

.category-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: var(--transition);
}

.category-card:hover .category-image img {
    transform: scale(1.05);
}

.category-placeholder {
    background: var(--bg-light);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 48px;
    color: var(--text-muted);
}

.category-info {
    padding: 20px;
    text-align: center;
}

.category-name {
    font-size: 18px;
    font-weight: 600;
    color: var(--secondary-color);
    margin-bottom: 4px;
}

.category-count {
    font-size: 14px;
    color: var(--text-light);
    margin: 0;
}

.newsletter-section {
    background: var(--bg-gradient);
    padding: 80px 0;
}

.newsletter-content {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 60px;
    align-items: center;
}

.newsletter-text h2 {
    font-size: 36px;
    font-weight: 700;
    color: var(--secondary-color);
    margin-bottom: 16px;
}

.newsletter-text p {
    font-size: 18px;
    color: var(--text-light);
    line-height: 1.6;
}

.newsletter-form-inline .newsletter-input-wrapper {
    display: flex;
    border-radius: 50px;
    overflow: hidden;
    box-shadow: var(--shadow-lg);
    background: white;
}

.newsletter-form-inline input {
    flex: 1;
    padding: 16px 24px;
    border: none;
    background: transparent;
    font-size: 16px;
}

.newsletter-form-inline input:focus {
    outline: none;
}

.newsletter-form-inline button {
    background: var(--primary-color);
    color: white;
    border: none;
    padding: 16px 32px;
    cursor: pointer;
    transition: var(--transition);
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: 600;
    white-space: nowrap;
}

.newsletter-form-inline button:hover {
    background: var(--primary-dark);
}

.newsletter-disclaimer {
    font-size: 12px;
    color: var(--text-muted);
    margin-top: 8px;
    margin-bottom: 0;
}

.no-results-actions {
    display: flex;
    gap: 16px;
    margin-top: 32px;
    flex-wrap: wrap;
}

@media (max-width: 768px) {
    .newsletter-content {
        grid-template-columns: 1fr;
        gap: 40px;
        text-align: center;
    }
    
    .newsletter-text h2 {
        font-size: 28px;
    }
    
    .newsletter-form-inline .newsletter-input-wrapper {
        flex-direction: column;
        border-radius: var(--radius-lg);
    }
    
    .newsletter-form-inline button {
        justify-content: center;
        border-radius: 0;
    }
    
    .category-showcase {
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 16px;
    }
    
    .no-results-actions {
        flex-direction: column;
    }
}
</style>

<?php get_footer(); ?>

<?php
// Function to render fallback hero images
function styleetmode_render_hero_fallback_images() {
    $fallback_images = [
        [
            'title' => __('Sac de luxe', 'styleetmode'),
            'badge' => __('PROMO !', 'styleetmode'),
            'class' => 'promo'
        ],
        [
            'title' => __('Nouvelle collection', 'styleetmode'),
            'badge' => __('NOUVEAU', 'styleetmode'),
            'class' => 'new'
        ]
    ];
    
    foreach ($fallback_images as $index => $image) {
        echo '<div class="hero-image-card">';
        echo '<div class="image-placeholder">';
        echo '<i class="fas fa-shopping-bag" aria-hidden="true"></i>';
        echo '<span>' . esc_html($image['title']) . '</span>';
        echo '</div>';
        echo '<div class="hero-badge-overlay ' . esc_attr($image['class']) . '">' . esc_html($image['badge']) . '</div>';
        echo '</div>';
    }
}
?>