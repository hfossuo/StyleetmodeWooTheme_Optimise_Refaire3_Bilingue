<?php
/**
 * The Template for displaying product archives, including the main shop page which is a post type archive
 *
 * @package StyleetModeEnhanced
 */

defined('ABSPATH') || exit;

get_header('shop');

/**
 * Hook: woocommerce_before_main_content.
 */
do_action('woocommerce_before_main_content');
?>

<div class="shop-container">
    <div class="container">
        
        <?php if (apply_filters('woocommerce_show_page_title', true)) : ?>
            <div class="shop-header">
                <h1 class="woocommerce-products-header__title page-title">
                    <?php woocommerce_page_title(); ?>
                </h1>
                
                <?php
                /**
                 * Hook: woocommerce_archive_description.
                 */
                do_action('woocommerce_archive_description');
                ?>
            </div>
        <?php endif; ?>

        <?php if (woocommerce_product_loop()) : ?>
            
            <!-- Shop Toolbar -->
            <div class="shop-toolbar">
                <div class="toolbar-left">
                    <button class="filter-toggle" id="filter-toggle">
                        <i class="fas fa-filter" aria-hidden="true"></i>
                        <?php echo esc_html(styleetmode_multilingual_text(array(
                            'fr' => 'Filtres',
                            'en' => 'Filters'
                        ))); ?>
                    </button>
                    
                    <?php
                    /**
                     * Hook: woocommerce_before_shop_loop.
                     */
                    do_action('woocommerce_before_shop_loop');
                    ?>
                    
                    <div class="woocommerce-result-count-wrapper">
                        <?php woocommerce_result_count(); ?>
                    </div>
                </div>
                
                <div class="toolbar-right">
                    <div class="woocommerce-ordering-wrapper">
                        <?php woocommerce_catalog_ordering(); ?>
                    </div>
                    
                    <div class="view-toggle">
                        <button class="view-btn active" data-view="grid" aria-label="<?php esc_attr_e('Grid view', 'styleetmode-enhanced'); ?>">
                            <i class="fas fa-th" aria-hidden="true"></i>
                        </button>
                        <button class="view-btn" data-view="list" aria-label="<?php esc_attr_e('List view', 'styleetmode-enhanced'); ?>">
                            <i class="fas fa-list" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div class="shop-content">
                <!-- Filters Sidebar -->
                <aside class="shop-sidebar" id="shop-sidebar">
                    <div class="sidebar-header">
                        <h3><?php echo esc_html(styleetmode_multilingual_text(array(
                            'fr' => 'Filtrer par',
                            'en' => 'Filter by'
                        ))); ?></h3>
                        <button class="sidebar-close" id="sidebar-close">
                            <i class="fas fa-times" aria-hidden="true"></i>
                        </button>
                    </div>
                    
                    <?php if (is_active_sidebar('shop-sidebar')) : ?>
                        <?php dynamic_sidebar('shop-sidebar'); ?>
                    <?php else : ?>
                        <!-- Default filters -->
                        <div class="widget">
                            <h4><?php echo esc_html(styleetmode_multilingual_text(array(
                                'fr' => 'Catégories',
                                'en' => 'Categories'
                            ))); ?></h4>
                            <?php
                            wp_list_categories(array(
                                'taxonomy' => 'product_cat',
                                'hide_empty' => 1,
                                'title_li' => '',
                                'walker' => null,
                            ));
                            ?>
                        </div>
                        
                        <div class="widget">
                            <h4><?php echo esc_html(styleetmode_multilingual_text(array(
                                'fr' => 'Prix',
                                'en' => 'Price'
                            ))); ?></h4>
                            <?php the_widget('WC_Widget_Price_Filter'); ?>
                        </div>
                    <?php endif; ?>
                </aside>

                <!-- Products Grid -->
                <main class="shop-main">
                    <div class="products-container" id="products-container">
                        <?php
                        woocommerce_product_loop_start();

                        if (wc_get_loop_prop('is_shortcode')) {
                            $columns = absint(wc_get_loop_prop('columns'));
                        }

                        while (have_posts()) {
                            the_post();

                            /**
                             * Hook: woocommerce_shop_loop.
                             */
                            do_action('woocommerce_shop_loop');

                            wc_get_template_part('content', 'product');
                        }

                        woocommerce_product_loop_end();
                        ?>
                    </div>

                    <?php
                    /**
                     * Hook: woocommerce_after_shop_loop.
                     */
                    do_action('woocommerce_after_shop_loop');
                    ?>
                </main>
            </div>

        <?php else : ?>
            <?php
            /**
             * Hook: woocommerce_no_products_found.
             */
            do_action('woocommerce_no_products_found');
            ?>
        <?php endif; ?>
    </div>
</div>

<?php
/**
 * Hook: woocommerce_after_main_content.
 */
do_action('woocommerce_after_main_content');

get_footer('shop');