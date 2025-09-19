<?php
/**
 * The template for displaying product content within loops
 *
 * @package StyleetModeEnhanced
 */

defined('ABSPATH') || exit;

global $product;

// Ensure visibility.
if (empty($product) || !$product->is_visible()) {
    return;
}

$product_id = $product->get_id();
$product_permalink = apply_filters('woocommerce_loop_product_link', get_the_permalink(), $product);
?>

<li <?php wc_product_class('product-card', $product); ?>>
    <div class="product-inner">
        
        <!-- Product Image -->
        <div class="product-image-wrapper">
            <a href="<?php echo esc_url($product_permalink); ?>" class="product-image-link" tabindex="-1">
                <div class="product-image">
                    <?php
                    /**
                     * Hook: woocommerce_before_shop_loop_item_title.
                     *
                     * @hooked woocommerce_show_product_loop_sale_flash - 10
                     * @hooked woocommerce_template_loop_product_thumbnail - 10
                     */
                    do_action('woocommerce_before_shop_loop_item_title');
                    ?>
                    
                    <!-- Hover Image -->
                    <?php
                    $attachment_ids = $product->get_gallery_image_ids();
                    if (!empty($attachment_ids)) {
                        $hover_image = wp_get_attachment_image($attachment_ids[0], 'woocommerce_thumbnail', false, array(
                            'class' => 'product-hover-image',
                            'alt' => esc_attr(get_the_title()),
                            'loading' => 'lazy'
                        ));
                        echo $hover_image;
                    }
                    ?>
                </div>
            </a>

            <!-- Product Badges -->
            <div class="product-badges">
                <?php if ($product->is_on_sale()) : ?>
                    <span class="product-badge sale">
                        <?php echo esc_html(styleetmode_multilingual_text(array(
                            'fr' => 'PROMO',
                            'en' => 'SALE'
                        ))); ?>
                    </span>
                <?php endif; ?>

                <?php if ($product->is_featured()) : ?>
                    <span class="product-badge featured">
                        <?php echo esc_html(styleetmode_multilingual_text(array(
                            'fr' => 'VEDETTE',
                            'en' => 'FEATURED'
                        ))); ?>
                    </span>
                <?php endif; ?>

                <?php
                // New product badge (products created in last 30 days)
                $created_date = get_the_date('U');
                $days_ago = (time() - $created_date) / (60 * 60 * 24);
                if ($days_ago <= 30) :
                ?>
                    <span class="product-badge new">
                        <?php echo esc_html(styleetmode_multilingual_text(array(
                            'fr' => 'NOUVEAU',
                            'en' => 'NEW'
                        ))); ?>
                    </span>
                <?php endif; ?>
            </div>

            <!-- Discount Percentage -->
            <?php if ($product->is_on_sale() && $product->get_regular_price()) : ?>
                <?php
                $regular_price = (float) $product->get_regular_price();
                $sale_price = (float) $product->get_sale_price();
                $discount_percentage = round((($regular_price - $sale_price) / $regular_price) * 100);
                ?>
                <div class="discount-badge">
                    -<?php echo esc_html($discount_percentage); ?>%
                </div>
            <?php endif; ?>

            <!-- Product Actions -->
            <div class="product-actions">
                <!-- Wishlist -->
                <button class="product-action-btn wishlist-btn" 
                        data-product-id="<?php echo esc_attr($product_id); ?>"
                        aria-label="<?php echo esc_attr(styleetmode_multilingual_text(array(
                            'fr' => 'Ajouter aux favoris',
                            'en' => 'Add to wishlist'
                        ))); ?>">
                    <i class="far fa-heart" aria-hidden="true"></i>
                </button>

                <!-- Quick View -->
                <button class="product-action-btn quick-view-btn" 
                        data-product-id="<?php echo esc_attr($product_id); ?>"
                        aria-label="<?php echo esc_attr(styleetmode_multilingual_text(array(
                            'fr' => 'Aperçu rapide',
                            'en' => 'Quick view'
                        ))); ?>">
                    <i class="fas fa-eye" aria-hidden="true"></i>
                </button>

                <!-- Compare (if plugin available) -->
                <?php if (class_exists('YITH_Woocompare')) : ?>
                    <button class="product-action-btn compare-btn" 
                            data-product-id="<?php echo esc_attr($product_id); ?>"
                            aria-label="<?php echo esc_attr(styleetmode_multilingual_text(array(
                                'fr' => 'Comparer',
                                'en' => 'Compare'
                            ))); ?>">
                        <i class="fas fa-balance-scale" aria-hidden="true"></i>
                    </button>
                <?php endif; ?>
            </div>
        </div>

        <!-- Product Info -->
        <div class="product-info">
            <!-- Product Category -->
            <?php
            $categories = get_the_terms($product_id, 'product_cat');
            if ($categories && !is_wp_error($categories)) {
                $category = reset($categories);
                echo '<div class="product-category">' . esc_html($category->name) . '</div>';
            }
            ?>

            <!-- Product Title -->
            <h2 class="woocommerce-loop-product__title">
                <a href="<?php echo esc_url($product_permalink); ?>">
                    <?php
                    /**
                     * Hook: woocommerce_shop_loop_item_title.
                     *
                     * @hooked woocommerce_template_loop_product_title - 10
                     */
                    do_action('woocommerce_shop_loop_item_title');
                    ?>
                </a>
            </h2>

            <!-- Product Rating -->
            <?php if (wc_review_ratings_enabled()) : ?>
                <div class="product-rating">
                    <?php echo wc_get_rating_html($product->get_average_rating()); ?>
                    <span class="rating-count">
                        (<?php echo esc_html($product->get_review_count()); ?>)
                    </span>
                </div>
            <?php endif; ?>

            <!-- Product Price -->
            <div class="product-price">
                <?php
                /**
                 * Hook: woocommerce_after_shop_loop_item_title.
                 *
                 * @hooked woocommerce_template_loop_rating - 5
                 * @hooked woocommerce_template_loop_price - 10
                 */
                do_action('woocommerce_after_shop_loop_item_title');
                ?>

                <!-- Price Savings -->
                <?php if ($product->is_on_sale() && $product->get_regular_price()) : ?>
                    <?php
                    $regular_price = (float) $product->get_regular_price();
                    $sale_price = (float) $product->get_sale_price();
                    $savings = $regular_price - $sale_price;
                    ?>
                    <div class="price-savings">
                        <?php echo esc_html(styleetmode_multilingual_text(array(
                            'fr' => 'Économisez ' . wc_price($savings),
                            'en' => 'Save ' . wc_price($savings)
                        ))); ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Stock Status -->
            <?php if (!$product->is_in_stock()) : ?>
                <div class="stock-status out-of-stock">
                    <i class="fas fa-times-circle" aria-hidden="true"></i>
                    <?php echo esc_html(styleetmode_multilingual_text(array(
                        'fr' => 'Rupture de stock',
                        'en' => 'Out of stock'
                    ))); ?>
                </div>
            <?php elseif ($product->get_stock_quantity() && $product->get_stock_quantity() <= 5) : ?>
                <div class="stock-status low-stock">
                    <i class="fas fa-exclamation-triangle" aria-hidden="true"></i>
                    <?php echo esc_html(styleetmode_multilingual_text(array(
                        'fr' => 'Stock limité (' . $product->get_stock_quantity() . ' restant)',
                        'en' => 'Limited stock (' . $product->get_stock_quantity() . ' left)'
                    ))); ?>
                </div>
            <?php endif; ?>

            <!-- Add to Cart Button -->
            <div class="product-add-to-cart">
                <?php
                /**
                 * Hook: woocommerce_after_shop_loop_item.
                 *
                 * @hooked woocommerce_template_loop_add_to_cart - 10
                 */
                do_action('woocommerce_after_shop_loop_item');
                ?>
            </div>
        </div>
    </div>
</li>