<?php
/**
 * The template for displaying WooCommerce pages - Optimized Version
 * 
 * @package StyleetModeOptimized
 */

get_header(); ?>

<main class="site-main woocommerce-page" role="main">
    <div class="container">
        <?php
        /**
         * Hook: woocommerce_before_main_content.
         */
        do_action('woocommerce_before_main_content');
        ?>
        
        <div class="woocommerce-content">
            <?php woocommerce_content(); ?>
        </div>
        
        <?php
        /**
         * Hook: woocommerce_after_main_content.
         */
        do_action('woocommerce_after_main_content');
        ?>
    </div>
</main>

<style>
/* Enhanced WooCommerce General Styles */
.woocommerce-page {
    padding: 40px 0;
}

.woocommerce-content {
    background: white;
    border-radius: var(--radius-lg);
    padding: 40px;
    box-shadow: var(--shadow-sm);
    border: 1px solid var(--border-color);
}

/* Enhanced Form Styles */
.woocommerce form .form-row {
    margin-bottom: 20px;
}

.woocommerce form .form-row label {
    font-weight: 500;
    color: var(--secondary-color);
    margin-bottom: 8px;
    display: block;
}

.woocommerce form .input-text,
.woocommerce form select,
.woocommerce form textarea {
    width: 100%;
    padding: 12px 16px;
    border: 1px solid var(--border-color);
    border-radius: var(--radius-md);
    font-size: 16px;
    transition: var(--transition);
    background: white;
}

.woocommerce form .input-text:focus,
.woocommerce form select:focus,
.woocommerce form textarea:focus {
    outline: none;
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(236, 72, 153, 0.1);
}

/* Enhanced Button Styles */
.woocommerce .button,
.woocommerce button.button,
.woocommerce input.button {
    background: var(--primary-color);
    color: white;
    border: none;
    padding: 14px 28px;
    border-radius: var(--radius-md);
    font-weight: 600;
    cursor: pointer;
    transition: var(--transition);
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    font-size: 16px;
}

.woocommerce .button:hover,
.woocommerce button.button:hover,
.woocommerce input.button:hover {
    background: var(--primary-dark);
    transform: translateY(-2px);
    box-shadow: var(--shadow-lg);
    color: white;
}

.woocommerce .button.alt {
    background: var(--secondary-color);
}

.woocommerce .button.alt:hover {
    background: #374151;
}

/* Enhanced Table Styles */
.woocommerce table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 20px;
    background: white;
    border-radius: var(--radius-lg);
    overflow: hidden;
    box-shadow: var(--shadow-sm);
}

.woocommerce table th,
.woocommerce table td {
    padding: 16px;
    text-align: left;
    border-bottom: 1px solid var(--border-color);
}

.woocommerce table th {
    background: var(--bg-light);
    font-weight: 600;
    color: var(--secondary-color);
}

.woocommerce table tr:last-child td {
    border-bottom: none;
}

.woocommerce table tr:hover {
    background: rgba(236, 72, 153, 0.02);
}

/* Enhanced Notices */
.woocommerce .woocommerce-error,
.woocommerce .woocommerce-info,
.woocommerce .woocommerce-message {
    padding: 16px 20px;
    margin-bottom: 20px;
    border-radius: var(--radius-md);
    border-left: 4px solid;
    background: white;
    box-shadow: var(--shadow-sm);
}

.woocommerce .woocommerce-error {
    border-left-color: #dc2626;
    background: #fef2f2;
    color: #991b1b;
}

.woocommerce .woocommerce-info {
    border-left-color: #2563eb;
    background: #eff6ff;
    color: #1d4ed8;
}

.woocommerce .woocommerce-message {
    border-left-color: #059669;
    background: #ecfdf5;
    color: #047857;
}

/* Enhanced Pagination */
.woocommerce nav.woocommerce-pagination {
    margin-top: 40px;
    text-align: center;
}

.woocommerce nav.woocommerce-pagination ul {
    display: inline-flex;
    gap: 8px;
    list-style: none;
    padding: 0;
    margin: 0;
}

.woocommerce nav.woocommerce-pagination ul li {
    margin: 0;
}

.woocommerce nav.woocommerce-pagination ul li a,
.woocommerce nav.woocommerce-pagination ul li span {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 44px;
    height: 44px;
    border: 1px solid var(--border-color);
    border-radius: var(--radius-md);
    color: var(--text-color);
    text-decoration: none;
    transition: var(--transition);
    font-weight: 500;
}

.woocommerce nav.woocommerce-pagination ul li a:hover,
.woocommerce nav.woocommerce-pagination ul li span.current {
    background: var(--primary-color);
    color: white;
    border-color: var(--primary-color);
}

/* Enhanced Breadcrumbs */
.woocommerce .woocommerce-breadcrumb {
    margin-bottom: 30px;
    padding: 16px 20px;
    background: var(--bg-light);
    border-radius: var(--radius-md);
    font-size: 14px;
}

.woocommerce .woocommerce-breadcrumb a {
    color: var(--text-light);
    text-decoration: none;
    transition: var(--transition);
}

.woocommerce .woocommerce-breadcrumb a:hover {
    color: var(--primary-color);
}

/* Single Product Enhancements */
.single-product .woocommerce-content {
    padding: 0;
    background: transparent;
    box-shadow: none;
    border: none;
}

/* Cart Page Enhancements */
.woocommerce-cart .woocommerce-content {
    max-width: 1200px;
    margin: 0 auto;
}

.woocommerce table.shop_table {
    margin-bottom: 30px;
}

.woocommerce .cart-collaterals {
    display: grid;
    grid-template-columns: 1fr 400px;
    gap: 40px;
    margin-top: 40px;
}

.woocommerce .cart_totals {
    background: var(--bg-light);
    padding: 30px;
    border-radius: var(--radius-lg);
    border: 1px solid var(--border-color);
}

.woocommerce .cart_totals h2 {
    margin-bottom: 20px;
    color: var(--secondary-color);
    font-size: 24px;
}

/* Checkout Page Enhancements */
.woocommerce-checkout .woocommerce-content {
    max-width: 1200px;
    margin: 0 auto;
}

.woocommerce .col2-set {
    display: grid;
    grid-template-columns: 1fr 400px;
    gap: 40px;
}

.woocommerce .col-1,
.woocommerce .col-2 {
    width: auto;
    float: none;
}

.woocommerce-checkout #order_review,
.woocommerce-checkout #order_review_heading {
    background: var(--bg-light);
    padding: 30px;
    border-radius: var(--radius-lg);
    border: 1px solid var(--border-color);
    position: sticky;
    top: 100px;
}

/* My Account Page */
.woocommerce-account .woocommerce-MyAccount-navigation {
    background: var(--bg-light);
    padding: 30px;
    border-radius: var(--radius-lg);
    margin-bottom: 30px;
}

.woocommerce-account .woocommerce-MyAccount-navigation ul {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-wrap: wrap;
    gap: 16px;
}

.woocommerce-account .woocommerce-MyAccount-navigation ul li {
    margin: 0;
}

.woocommerce-account .woocommerce-MyAccount-navigation ul li a {
    display: block;
    padding: 12px 20px;
    background: white;
    color: var(--text-color);
    text-decoration: none;
    border-radius: var(--radius-md);
    transition: var(--transition);
    border: 1px solid var(--border-color);
}

.woocommerce-account .woocommerce-MyAccount-navigation ul li.is-active a,
.woocommerce-account .woocommerce-MyAccount-navigation ul li a:hover {
    background: var(--primary-color);
    color: white;
    border-color: var(--primary-color);
}

/* Loading States */
.woocommerce .blockUI.blockOverlay {
    background: rgba(255,255,255,0.8) !important;
    backdrop-filter: blur(2px);
}

.woocommerce .blockUI.blockOverlay::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 40px;
    height: 40px;
    margin: -20px 0 0 -20px;
    border: 3px solid var(--primary-light);
    border-top: 3px solid var(--primary-color);
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

/* Responsive Design */
@media (max-width: 768px) {
    .woocommerce-content {
        padding: 20px;
        border-radius: var(--radius-md);
    }
    
    .woocommerce .cart-collaterals {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .woocommerce .col2-set {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .woocommerce-checkout #order_review,
    .woocommerce-checkout #order_review_heading {
        position: static;
        padding: 20px;
    }
    
    .woocommerce-account .woocommerce-MyAccount-navigation ul {
        flex-direction: column;
    }
    
    .woocommerce table th,
    .woocommerce table td {
        padding: 12px 8px;
        font-size: 14px;
    }
    
    .woocommerce nav.woocommerce-pagination ul li a,
    .woocommerce nav.woocommerce-pagination ul li span {
        width: 36px;
        height: 36px;
        font-size: 14px;
    }
}

/* Print Styles */
@media print {
    .woocommerce .button,
    .woocommerce-account .woocommerce-MyAccount-navigation,
    .product-actions {
        display: none !important;
    }
    
    .woocommerce-content {
        box-shadow: none;
        border: 1px solid #000;
    }
}

/* High Contrast Mode */
@media (prefers-contrast: high) {
    .woocommerce table th {
        background: #000;
        color: #fff;
    }
    
    .woocommerce .button {
        border: 2px solid #000;
    }
}

/* Reduced Motion */
@media (prefers-reduced-motion: reduce) {
    .woocommerce .button,
    .woocommerce table tr,
    .woocommerce form .input-text,
    .woocommerce nav.woocommerce-pagination ul li a {
        transition: none;
    }
    
    .woocommerce .button:hover {
        transform: none;
    }
}
</style>

<?php get_footer(); ?>