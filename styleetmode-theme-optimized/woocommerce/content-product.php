<?php
/**
 * The template for displaying product content within loops - Optimized
 *
 * @package StyleetModeOptimized
 */

defined('ABSPATH') || exit;

global $product;

// Ensure visibility.
if (empty($product) || !$product->is_visible()) {
    return;
}

// Get product data for enhanced display
$product_id = $product->get_id();
$product_permalink = apply_filters('woocommerce_loop_product_link', get_the_permalink(), $product);
$product_name = $product->get_name();
$product_image_id = $product->get_image_id();
$product_gallery_ids = $product->get_gallery_image_ids();

// Check if product has multiple images for hover effect
$has_gallery = !empty($product_gallery_ids);
$hover_image_id = $has_gallery ? $product_gallery_ids[0] : null;
?>

<li <?php wc_product_class('product-item', $product); ?> data-product-id="<?php echo esc_attr($product_id); ?>">
    <div class="product-inner">
        <?php
        /**
         * Hook: woocommerce_before_shop_loop_item.
         *
         * @hooked woocommerce_template_loop_product_link_open - 10
         */
        do_action('woocommerce_before_shop_loop_item');
        ?>

        <div class="product-image-wrapper">
            <div class="product-image">
                <?php
                // Main product image
                if ($product_image_id) {
                    $image_url = wp_get_attachment_image_url($product_image_id, 'woocommerce_thumbnail');
                    $image_alt = get_post_meta($product_image_id, '_wp_attachment_image_alt', true) ?: $product_name;
                    
                    echo '<img class="primary-image" src="' . esc_url($image_url) . '" alt="' . esc_attr($image_alt) . '" loading="lazy">';
                    
                    // Hover image if available
                    if ($hover_image_id) {
                        $hover_image_url = wp_get_attachment_image_url($hover_image_id, 'woocommerce_thumbnail');
                        $hover_image_alt = get_post_meta($hover_image_id, '_wp_attachment_image_alt', true) ?: $product_name;
                        
                        echo '<img class="hover-image" src="' . esc_url($hover_image_url) . '" alt="' . esc_attr($hover_image_alt) . '" loading="lazy">';
                    }
                } else {
                    // Fallback placeholder
                    echo '<div class="product-image-placeholder">';
                    echo '<i class="fas fa-image" aria-hidden="true"></i>';
                    echo '<span class="sr-only">' . esc_html__('Image non disponible', 'styleetmode') . '</span>';
                    echo '</div>';
                }
                ?>
                
                <?php
                /**
                 * Hook: woocommerce_before_shop_loop_item_title.
                 *
                 * @hooked woocommerce_show_product_loop_sale_flash - 10
                 * @hooked woocommerce_template_loop_product_thumbnail - 10
                 */
                do_action('woocommerce_before_shop_loop_item_title');
                ?>
            </div>
            
            <!-- Enhanced Product Actions -->
            <div class="product-actions">
                <button class="product-action-btn wishlist-btn" 
                        data-product-id="<?php echo esc_attr($product_id); ?>" 
                        title="<?php esc_attr_e('Ajouter à la liste de souhaits', 'styleetmode'); ?>"
                        aria-label="<?php esc_attr_e('Ajouter à la liste de souhaits', 'styleetmode'); ?>">
                    <i class="far fa-heart" aria-hidden="true"></i>
                </button>
                
                <button class="product-action-btn quick-view-btn" 
                        data-product-id="<?php echo esc_attr($product_id); ?>" 
                        title="<?php esc_attr_e('Aperçu rapide', 'styleetmode'); ?>"
                        aria-label="<?php esc_attr_e('Aperçu rapide', 'styleetmode'); ?>">
                    <i class="far fa-eye" aria-hidden="true"></i>
                </button>
                
                <?php if ($product->is_type('simple') && $product->is_purchasable() && $product->is_in_stock()) : ?>
                <button class="product-action-btn add-to-cart-btn" 
                        data-product-id="<?php echo esc_attr($product_id); ?>" 
                        title="<?php esc_attr_e('Ajouter au panier', 'styleetmode'); ?>"
                        aria-label="<?php esc_attr_e('Ajouter au panier', 'styleetmode'); ?>">
                    <i class="fas fa-shopping-cart" aria-hidden="true"></i>
                </button>
                <?php endif; ?>
            </div>
        </div>

        <div class="product-info">
            <?php
            /**
             * Hook: woocommerce_shop_loop_item_title.
             *
             * @hooked woocommerce_template_loop_product_title - 10
             */
            do_action('woocommerce_shop_loop_item_title');
            ?>

            <!-- Enhanced Product Rating -->
            <?php if (wc_review_ratings_enabled()) : ?>
                <div class="product-rating">
                    <?php
                    $rating_count = $product->get_rating_count();
                    $review_count = $product->get_review_count();
                    $average = $product->get_average_rating();
                    
                    if ($rating_count > 0) : ?>
                        <div class="star-rating" role="img" aria-label="<?php printf(esc_attr__('Note %s sur 5', 'styleetmode'), $average); ?>">
                            <?php
                            for ($i = 1; $i <= 5; $i++) {
                                if ($i <= floor($average)) {
                                    echo '<i class="fas fa-star filled" aria-hidden="true"></i>';
                                } elseif ($i <= ceil($average)) {
                                    echo '<i class="fas fa-star-half-alt half-filled" aria-hidden="true"></i>';
                                } else {
                                    echo '<i class="far fa-star" aria-hidden="true"></i>';
                                }
                            }
                            ?>
                        </div>
                        <span class="rating-count">
                            <?php printf(_n('(%d avis)', '(%d avis)', $review_count, 'styleetmode'), $review_count); ?>
                        </span>
                    <?php else : ?>
                        <div class="no-rating">
                            <span><?php esc_html_e('Pas encore d\'avis', 'styleetmode'); ?></span>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <?php
            /**
             * Hook: woocommerce_after_shop_loop_item_title.
             *
             * @hooked woocommerce_template_loop_rating - 5
             * @hooked woocommerce_template_loop_price - 10
             */
            do_action('woocommerce_after_shop_loop_item_title');
            ?>

            <!-- Enhanced Stock Status -->
            <?php if (!$product->is_in_stock()) : ?>
                <div class="stock-status out-of-stock">
                    <i class="fas fa-times-circle" aria-hidden="true"></i>
                    <span><?php esc_html_e('Rupture de stock', 'styleetmode'); ?></span>
                </div>
            <?php elseif ($product->get_stock_quantity() && $product->get_stock_quantity() <= 5) : ?>
                <div class="stock-status low-stock">
                    <i class="fas fa-exclamation-triangle" aria-hidden="true"></i>
                    <span><?php printf(esc_html__('Plus que %d en stock', 'styleetmode'), $product->get_stock_quantity()); ?></span>
                </div>
            <?php endif; ?>

            <!-- Product Variants Info -->
            <?php if ($product->is_type('variable')) : ?>
                <div class="product-variants">
                    <?php
                    $available_variations = $product->get_available_variations();
                    $variation_count = count($available_variations);
                    
                    if ($variation_count > 0) {
                        echo '<span class="variants-count">';
                        printf(_n('%d option disponible', '%d options disponibles', $variation_count, 'styleetmode'), $variation_count);
                        echo '</span>';
                        
                        // Show color swatches if available
                        $attributes = $product->get_variation_attributes();
                        if (isset($attributes['pa_color']) || isset($attributes['color'])) {
                            echo '<div class="color-swatches">';
                            $colors = isset($attributes['pa_color']) ? $attributes['pa_color'] : $attributes['color'];
                            $color_count = 0;
                            foreach (array_slice($colors, 0, 4) as $color) {
                                $color_term = get_term_by('slug', $color, 'pa_color');
                                $color_name = $color_term ? $color_term->name : $color;
                                echo '<span class="color-swatch" style="background-color: ' . esc_attr($color) . '" title="' . esc_attr($color_name) . '"></span>';
                                $color_count++;
                            }
                            if (count($colors) > 4) {
                                echo '<span class="more-colors">+' . (count($colors) - 4) . '</span>';
                            }
                            echo '</div>';
                        }
                    }
                    ?>
                </div>
            <?php endif; ?>

            <?php
            /**
             * Hook: woocommerce_after_shop_loop_item.
             *
             * @hooked woocommerce_template_loop_product_link_close - 5
             * @hooked woocommerce_template_loop_add_to_cart - 10
             */
            do_action('woocommerce_after_shop_loop_item');
            ?>
        </div>
    </div>
</li>

<style>
/* Enhanced Product Card Styles */
.woocommerce ul.products li.product-item {
    background: white;
    border-radius: var(--radius-lg);
    overflow: hidden;
    border: 1px solid var(--border-color);
    transition: var(--transition);
    position: relative;
    height: 100%;
    display: flex;
    flex-direction: column;
}

.woocommerce ul.products li.product-item:hover {
    transform: translateY(-8px);
    box-shadow: var(--shadow-xl);
    border-color: var(--primary-light);
}

/* Enhanced Image Container */
.product-image-wrapper {
    position: relative;
    overflow: hidden;
}

.product-image {
    position: relative;
    background: var(--bg-light);
    aspect-ratio: 4/5;
    overflow: hidden;
}

.product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: var(--transition);
}

.product-image .primary-image {
    position: relative;
    z-index: 1;
}

.product-image .hover-image {
    position: absolute;
    top: 0;
    left: 0;
    z-index: 2;
    opacity: 0;
}

.product-item:hover .product-image .hover-image {
    opacity: 1;
}

.product-item:hover .product-image .primary-image {
    transform: scale(1.05);
}

.product-image-placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    background: var(--bg-light);
    color: var(--text-muted);
    font-size: 48px;
}

/* Enhanced Product Actions */
.product-actions {
    position: absolute;
    top: 12px;
    right: 12px;
    display: flex;
    flex-direction: column;
    gap: 8px;
    opacity: 0;
    transform: translateX(10px);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    z-index: 10;
}

.product-item:hover .product-actions {
    opacity: 1;
    transform: translateX(0);
}

.product-action-btn {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background: rgba(255,255,255,0.95);
    border: 1px solid var(--border-color);
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: var(--transition);
    color: var(--text-light);
    box-shadow: var(--shadow-sm);
    backdrop-filter: blur(10px);
}

.product-action-btn:hover {
    background: white;
    border-color: var(--primary-color);
    color: var(--primary-color);
    transform: scale(1.1);
    box-shadow: var(--shadow-md);
}

.product-action-btn.added {
    background: var(--primary-color);
    color: white;
    border-color: var(--primary-color);
}

.product-action-btn.loading {
    pointer-events: none;
}

.product-action-btn.loading i {
    animation: spin 1s linear infinite;
}

@keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

/* Enhanced Product Info */
.product-info {
    padding: 24px;
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.product-info h2,
.product-info h3 {
    font-size: 16px;
    font-weight: 600;
    color: var(--secondary-color);
    margin: 0;
    line-height: 1.4;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.product-item:hover .product-info h2,
.product-item:hover .product-info h3 {
    color: var(--primary-color);
}

/* Enhanced Rating Display */
.product-rating {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 14px;
}

.star-rating {
    display: flex;
    gap: 2px;
    color: #fbbf24;
}

.star-rating .filled {
    color: #f59e0b;
}

.star-rating .half-filled {
    color: #f59e0b;
}

.star-rating .far {
    color: #d1d5db;
}

.rating-count {
    color: var(--text-muted);
    font-size: 13px;
}

.no-rating span {
    color: var(--text-muted);
    font-size: 13px;
}

/* Enhanced Price Display */
.price {
    display: flex;
    align-items: center;
    gap: 12px;
    margin: 8px 0;
    flex-wrap: wrap;
}

.price .amount {
    font-size: 20px;
    font-weight: 700;
    color: var(--primary-color);
}

.price del {
    color: var(--text-muted);
    font-size: 16px;
}

.price ins {
    text-decoration: none;
}

/* Stock Status */
.stock-status {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 13px;
    font-weight: 500;
    margin: 4px 0;
}

.stock-status.out-of-stock {
    color: #dc2626;
}

.stock-status.low-stock {
    color: #f59e0b;
}

/* Product Variants */
.product-variants {
    margin-top: 8px;
}

.variants-count {
    font-size: 13px;
    color: var(--text-light);
}

.color-swatches {
    display: flex;
    align-items: center;
    gap: 6px;
    margin-top: 8px;
}

.color-swatch {
    width: 24px;
    height: 24px;
    border-radius: 50%;
    border: 2px solid white;
    box-shadow: 0 0 0 1px var(--border-color);
    cursor: pointer;
    transition: var(--transition);
}

.color-swatch:hover {
    transform: scale(1.1);
    box-shadow: 0 0 0 2px var(--primary-color);
}

.more-colors {
    font-size: 12px;
    color: var(--text-muted);
    background: var(--bg-light);
    padding: 2px 6px;
    border-radius: 10px;
}

/* Enhanced Add to Cart Button */
.woocommerce ul.products li.product .button {
    width: 100%;
    background: var(--primary-color);
    color: white;
    border: none;
    padding: 14px;
    border-radius: var(--radius-md);
    font-weight: 600;
    cursor: pointer;
    transition: var(--transition);
    font-size: 14px;
    text-transform: none;
    letter-spacing: 0;
    margin-top: auto;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

.woocommerce ul.products li.product .button:hover {
    background: var(--primary-dark);
    transform: translateY(-2px);
    box-shadow: var(--shadow-lg);
}

.woocommerce ul.products li.product .button.loading {
    pointer-events: none;
    opacity: 0.7;
}

.woocommerce ul.products li.product .button.added {
    background: #10b981;
}

.woocommerce ul.products li.product .button.added::after {
    content: ' ✓';
}

/* List View Specific Styles */
.products-grid[data-view="list"] .product-item {
    display: grid;
    grid-template-columns: 200px 1fr auto;
    gap: 24px;
    align-items: start;
    padding: 24px;
    border-radius: var(--radius-lg);
}

.products-grid[data-view="list"] .product-image-wrapper {
    grid-row: 1 / 3;
}

.products-grid[data-view="list"] .product-image {
    aspect-ratio: 1;
    width: 200px;
    border-radius: var(--radius-md);
    overflow: hidden;
}

.products-grid[data-view="list"] .product-info {
    padding: 0;
    grid-column: 2;
}

.products-grid[data-view="list"] .product-actions {
    position: static;
    opacity: 1;
    transform: none;
    flex-direction: row;
    grid-column: 3;
    grid-row: 1;
}

.products-grid[data-view="list"] .product-info h2,
.products-grid[data-view="list"] .product-info h3 {
    font-size: 18px;
    -webkit-line-clamp: 1;
}

/* Mobile Responsive */
@media (max-width: 768px) {
    .product-info {
        padding: 16px;
        gap: 8px;
    }
    
    .product-actions {
        top: 8px;
        right: 8px;
        gap: 6px;
    }
    
    .product-action-btn {
        width: 36px;
        height: 36px;
    }
    
    .products-grid[data-view="list"] .product-item {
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

/* Screen reader text */
.sr-only {
    position: absolute;
    width: 1px;
    height: 1px;
    padding: 0;
    margin: -1px;
    overflow: hidden;
    clip: rect(0, 0, 0, 0);
    white-space: nowrap;
    border: 0;
}

/* Focus styles for accessibility */
.product-action-btn:focus {
    outline: 2px solid var(--primary-color);
    outline-offset: 2px;
}
</style>