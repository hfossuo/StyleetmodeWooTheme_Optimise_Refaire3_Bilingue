<?php
/**
 * The Template for displaying product archives - Optimized Version
 *
 * @package StyleetModeOptimized
 */

defined('ABSPATH') || exit;

get_header('shop'); ?>

<div class="woocommerce-products-header">
    <div class="container">
        <?php if (apply_filters('woocommerce_show_page_title', true)) : ?>
            <h1 class="woocommerce-products-header__title page-title">
                <?php woocommerce_page_title(); ?>
            </h1>
        <?php endif; ?>

        <?php
        /**
         * Hook: woocommerce_archive_description.
         *
         * @hooked woocommerce_taxonomy_archive_description - 10
         * @hooked woocommerce_product_archive_description - 10
         */
        do_action('woocommerce_archive_description');
        ?>
        
        <!-- Breadcrumb -->
        <nav class="shop-breadcrumb" aria-label="<?php esc_attr_e('Fil d\'ariane', 'styleetmode'); ?>">
            <?php
            if (function_exists('woocommerce_breadcrumb')) {
                woocommerce_breadcrumb();
            }
            ?>
        </nav>
    </div>
</div>

<div class="container">
    <div class="shop-content">
        <?php if (woocommerce_product_loop()) : ?>
            
            <!-- Shop Header with Filters and Sorting -->
            <div class="shop-header">
                <div class="shop-results">
                    <?php
                    /**
                     * Hook: woocommerce_before_shop_loop.
                     *
                     * @hooked woocommerce_output_all_notices - 10
                     * @hooked woocommerce_result_count - 20
                     * @hooked woocommerce_catalog_ordering - 30
                     */
                    do_action('woocommerce_before_shop_loop');
                    ?>
                </div>
                
                <!-- View Toggle -->
                <div class="shop-view-toggle">
                    <button class="view-toggle active" data-view="grid" aria-label="<?php esc_attr_e('Vue grille', 'styleetmode'); ?>">
                        <i class="fas fa-th" aria-hidden="true"></i>
                    </button>
                    <button class="view-toggle" data-view="list" aria-label="<?php esc_attr_e('Vue liste', 'styleetmode'); ?>">
                        <i class="fas fa-list" aria-hidden="true"></i>
                    </button>
                </div>
            </div>

            <!-- Filters Sidebar (Mobile Toggle) -->
            <div class="shop-filters-toggle">
                <button class="filters-toggle-btn" id="filters-toggle">
                    <i class="fas fa-filter" aria-hidden="true"></i>
                    <span><?php esc_html_e('Filtres', 'styleetmode'); ?></span>
                </button>
            </div>

            <div class="shop-main">
                <!-- Sidebar with Filters -->
                <aside class="shop-sidebar" id="shop-sidebar">
                    <div class="sidebar-header">
                        <h3><?php esc_html_e('Filtrer les produits', 'styleetmode'); ?></h3>
                        <button class="sidebar-close" id="sidebar-close">
                            <i class="fas fa-times" aria-hidden="true"></i>
                        </button>
                    </div>
                    
                    <div class="sidebar-content">
                        <?php if (is_active_sidebar('shop-sidebar')) : ?>
                            <?php dynamic_sidebar('shop-sidebar'); ?>
                        <?php else : ?>
                            <!-- Default filters if no widgets -->
                            <div class="widget">
                                <h4><?php esc_html_e('Catégories', 'styleetmode'); ?></h4>
                                <?php
                                $categories = get_terms(array(
                                    'taxonomy' => 'product_cat',
                                    'hide_empty' => true,
                                ));
                                if (!empty($categories)) {
                                    echo '<ul class="filter-list">';
                                    foreach ($categories as $category) {
                                        echo '<li><a href="' . esc_url(get_term_link($category)) . '">' . esc_html($category->name) . ' (' . $category->count . ')</a></li>';
                                    }
                                    echo '</ul>';
                                }
                                ?>
                            </div>
                            
                            <div class="widget">
                                <h4><?php esc_html_e('Prix', 'styleetmode'); ?></h4>
                                <?php if (class_exists('WC_Widget_Price_Filter')) {
                                    the_widget('WC_Widget_Price_Filter');
                                } ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </aside>

                <!-- Products Grid -->
                <div class="products-area">
                    <div class="products-grid" data-view="grid">
                        <?php
                        woocommerce_product_loop_start();

                        if (wc_get_loop_prop('is_shortcode')) {
                            $columns = absint(wc_get_loop_prop('columns'));
                        } else {
                            $columns = wc_get_default_products_per_row();
                        }

                        while (have_posts()) :
                            the_post();

                            /**
                             * Hook: woocommerce_shop_loop.
                             */
                            do_action('woocommerce_shop_loop');

                            wc_get_template_part('content', 'product');
                        endwhile;

                        woocommerce_product_loop_end();
                        ?>
                    </div>

                    <?php
                    /**
                     * Hook: woocommerce_after_shop_loop.
                     *
                     * @hooked woocommerce_pagination - 10
                     */
                    do_action('woocommerce_after_shop_loop');
                    ?>
                </div>
            </div>

        <?php else : ?>

            <div class="no-products-found">
                <?php
                /**
                 * Hook: woocommerce_no_products_found.
                 *
                 * @hooked wc_no_products_found - 10
                 */
                do_action('woocommerce_no_products_found');
                ?>
            </div>

        <?php endif; ?>
    </div>
</div>

<style>
/* Enhanced Shop Archive Styles */
.woocommerce-products-header {
    background: var(--bg-gradient);
    padding: 60px 0 40px;
    margin-bottom: 0;
    position: relative;
}

.woocommerce-products-header::before {
    content: '';
    position: absolute;
    top: 0;
    right: -20%;
    width: 40%;
    height: 100%;
    background: radial-gradient(circle, rgba(236, 72, 153, 0.1) 0%, transparent 70%);
    z-index: 0;
}

.woocommerce-products-header .container {
    position: relative;
    z-index: 1;
}

.woocommerce-products-header__title {
    font-size: clamp(32px, 5vw, 48px);
    font-weight: 700;
    color: var(--secondary-color);
    margin: 0 0 16px 0;
    text-align: center;
}

.shop-breadcrumb {
    text-align: center;
    margin-top: 20px;
}

.shop-breadcrumb .woocommerce-breadcrumb {
    font-size: 14px;
    color: var(--text-light);
}

.shop-breadcrumb .woocommerce-breadcrumb a {
    color: var(--text-light);
    text-decoration: none;
    transition: var(--transition);
}

.shop-breadcrumb .woocommerce-breadcrumb a:hover {
    color: var(--primary-color);
}

.shop-content {
    padding: 40px 0;
}

.shop-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
    margin-bottom: 30px;
    padding: 20px;
    background: white;
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-sm);
    border: 1px solid var(--border-color);
}

.shop-results {
    display: flex;
    gap: 20px;
    align-items: center;
    flex-wrap: wrap;
}

.woocommerce-result-count {
    color: var(--text-light);
    font-size: 16px;
    margin: 0;
}

.woocommerce-ordering {
    margin: 0;
}

.woocommerce-ordering select {
    padding: 10px 16px;
    border: 1px solid var(--border-color);
    border-radius: var(--radius-md);
    background: white;
    font-size: 14px;
    cursor: pointer;
    transition: var(--transition);
    min-width: 180px;
}

.woocommerce-ordering select:focus {
    outline: none;
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(236, 72, 153, 0.1);
}

.shop-view-toggle {
    display: flex;
    gap: 4px;
    background: var(--bg-light);
    padding: 4px;
    border-radius: var(--radius-md);
}

.view-toggle {
    background: none;
    border: none;
    padding: 8px 12px;
    border-radius: var(--radius-sm);
    cursor: pointer;
    color: var(--text-light);
    transition: var(--transition);
}

.view-toggle.active,
.view-toggle:hover {
    background: white;
    color: var(--primary-color);
    box-shadow: var(--shadow-sm);
}

.shop-filters-toggle {
    display: none;
    margin-bottom: 20px;
}

.filters-toggle-btn {
    background: var(--primary-color);
    color: white;
    border: none;
    padding: 12px 24px;
    border-radius: var(--radius-md);
    cursor: pointer;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: var(--transition);
    width: 100%;
    justify-content: center;
}

.filters-toggle-btn:hover {
    background: var(--primary-dark);
}

.shop-main {
    display: grid;
    grid-template-columns: 280px 1fr;
    gap: 40px;
}

.shop-sidebar {
    background: white;
    border-radius: var(--radius-lg);
    padding: 24px;
    height: fit-content;
    position: sticky;
    top: 100px;
    border: 1px solid var(--border-color);
    box-shadow: var(--shadow-sm);
}

.sidebar-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
    padding-bottom: 16px;
    border-bottom: 1px solid var(--border-color);
}

.sidebar-header h3 {
    margin: 0;
    font-size: 18px;
    font-weight: 600;
    color: var(--secondary-color);
}

.sidebar-close {
    display: none;
    background: none;
    border: none;
    cursor: pointer;
    color: var(--text-light);
    padding: 4px;
    border-radius: var(--radius-sm);
    transition: var(--transition);
}

.sidebar-close:hover {
    background: var(--bg-light);
    color: var(--text-color);
}

.sidebar-content .widget {
    margin-bottom: 32px;
}

.sidebar-content .widget:last-child {
    margin-bottom: 0;
}

.sidebar-content .widget h4 {
    font-size: 16px;
    font-weight: 600;
    color: var(--secondary-color);
    margin-bottom: 16px;
}

.filter-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.filter-list li {
    margin-bottom: 8px;
}

.filter-list a {
    color: var(--text-color);
    text-decoration: none;
    padding: 6px 0;
    display: block;
    transition: var(--transition);
    border-radius: var(--radius-sm);
}

.filter-list a:hover {
    color: var(--primary-color);
    padding-left: 8px;
}

.products-area {
    min-width: 0; /* Prevent grid overflow */
}

.products-grid {
    display: grid;
    gap: 32px;
}

.products-grid[data-view="grid"] {
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
}

.products-grid[data-view="list"] {
    grid-template-columns: 1fr;
}

.no-products-found {
    text-align: center;
    padding: 60px 20px;
    background: white;
    border-radius: var(--radius-lg);
    border: 1px solid var(--border-color);
}

/* List view styles */
.products-grid[data-view="list"] .woocommerce ul.products li.product {
    display: grid;
    grid-template-columns: 200px 1fr auto;
    gap: 24px;
    align-items: center;
    padding: 24px;
}

.products-grid[data-view="list"] .product-image {
    aspect-ratio: 1;
    width: 200px;
}

.products-grid[data-view="list"] .product-info {
    padding: 0;
}

.products-grid[data-view="list"] .product-actions {
    position: static;
    opacity: 1;
    flex-direction: row;
}

/* Responsive Design */
@media (max-width: 1024px) {
    .shop-main {
        grid-template-columns: 1fr;
    }
    
    .shop-sidebar {
        position: fixed;
        top: 0;
        left: -100%;
        width: 100%;
        max-width: 400px;
        height: 100vh;
        z-index: 9999;
        transition: left 0.3s ease;
        border-radius: 0;
        overflow-y: auto;
    }
    
    .shop-sidebar.active {
        left: 0;
    }
    
    .shop-filters-toggle {
        display: block;
    }
    
    .sidebar-close {
        display: block;
    }
    
    .sidebar-header {
        background: var(--primary-color);
        color: white;
        margin: -24px -24px 24px -24px;
        padding: 20px 24px;
        border: none;
    }
    
    .sidebar-header h3 {
        color: white;
    }
    
    .sidebar-close {
        color: white;
    }
    
    .sidebar-close:hover {
        background: rgba(255,255,255,0.1);
        color: white;
    }
}

@media (max-width: 768px) {
    .woocommerce-products-header {
        padding: 40px 0 20px;
    }
    
    .woocommerce-products-header__title {
        font-size: 28px;
    }
    
    .shop-header {
        flex-direction: column;
        align-items: stretch;
        gap: 16px;
        padding: 16px;
    }
    
    .shop-results {
        justify-content: space-between;
    }
    
    .shop-view-toggle {
        order: -1;
        align-self: flex-end;
    }
    
    .products-grid {
        gap: 20px;
    }
    
    .products-grid[data-view="grid"] {
        grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
    }
    
    .products-grid[data-view="list"] .woocommerce ul.products li.product {
        grid-template-columns: 120px 1fr;
        gap: 16px;
    }
    
    .products-grid[data-view="list"] .product-image {
        width: 120px;
    }
    
    .products-grid[data-view="list"] .product-actions {
        grid-column: 1 / -1;
        justify-content: center;
        margin-top: 16px;
    }
}

/* Overlay for mobile sidebar */
.sidebar-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    z-index: 9998;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s ease;
}

.sidebar-overlay.active {
    opacity: 1;
    visibility: visible;
}

/* Custom scrollbar for sidebar */
.shop-sidebar::-webkit-scrollbar {
    width: 6px;
}

.shop-sidebar::-webkit-scrollbar-track {
    background: var(--bg-light);
    border-radius: 3px;
}

.shop-sidebar::-webkit-scrollbar-thumb {
    background: var(--primary-color);
    border-radius: 3px;
}

.shop-sidebar::-webkit-scrollbar-thumb:hover {
    background: var(--primary-dark);
}
</style>

<script>
jQuery(document).ready(function($) {
    // View toggle functionality
    $('.view-toggle').on('click', function() {
        const view = $(this).data('view');
        $('.view-toggle').removeClass('active');
        $(this).addClass('active');
        $('.products-grid').attr('data-view', view);
        
        // Store view preference
        localStorage.setItem('shop_view', view);
    });
    
    // Restore view preference
    const savedView = localStorage.getItem('shop_view');
    if (savedView) {
        $('.view-toggle[data-view="' + savedView + '"]').click();
    }
    
    // Mobile filters toggle
    $('#filters-toggle').on('click', function() {
        $('#shop-sidebar').addClass('active');
        $('body').append('<div class="sidebar-overlay active"></div>');
        $('body').addClass('sidebar-open');
    });
    
    // Close sidebar
    $(document).on('click', '#sidebar-close, .sidebar-overlay', function() {
        $('#shop-sidebar').removeClass('active');
        $('.sidebar-overlay').remove();
        $('body').removeClass('sidebar-open');
    });
    
    // Close on escape key
    $(document).on('keydown', function(e) {
        if (e.keyCode === 27 && $('#shop-sidebar').hasClass('active')) {
            $('#sidebar-close').click();
        }
    });
});
</script>

<?php get_footer('shop'); ?>