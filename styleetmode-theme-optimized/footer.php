<?php
/**
 * The template for displaying the footer - Optimized Version
 * 
 * @package StyleetModeOptimized
 */

?>

    <footer id="colophon" class="site-footer" role="contentinfo">
        <div class="container">
            <div class="footer-content">
                <!-- Brand Section -->
                <div class="footer-section footer-brand">
                    <h3>
                        <a href="<?php echo esc_url(home_url('/')); ?>" class="site-logo" rel="home" aria-label="<?php bloginfo('name'); ?> - <?php esc_attr_e('Accueil', 'styleetmode'); ?>">
                            <?php bloginfo('name'); ?><span class="highlight">etmode</span>
                        </a>
                    </h3>
                    <p><?php esc_html_e('Votre destination pour les vêtements de luxe pour femmes. Découvrez notre sélection exclusive de créateurs mode féminine.', 'styleetmode'); ?></p>
                    
                    <div class="social-links" role="list" aria-label="<?php esc_attr_e('Réseaux sociaux', 'styleetmode'); ?>">
                        <a href="#" class="social-link facebook" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e('Facebook', 'styleetmode'); ?>">
                            <i class="fab fa-facebook-f" aria-hidden="true"></i>
                        </a>
                        <a href="#" class="social-link instagram" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e('Instagram', 'styleetmode'); ?>">
                            <i class="fab fa-instagram" aria-hidden="true"></i>
                        </a>
                        <a href="#" class="social-link twitter" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e('Twitter', 'styleetmode'); ?>">
                            <i class="fab fa-twitter" aria-hidden="true"></i>
                        </a>
                        <a href="#" class="social-link tiktok" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e('TikTok', 'styleetmode'); ?>">
                            <i class="fab fa-tiktok" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="footer-section">
                    <h3><?php esc_html_e('Liens rapides', 'styleetmode'); ?></h3>
                    <ul class="footer-links" role="list">
                        <?php if (class_exists('WooCommerce')) : ?>
                        <li><a href="<?php echo esc_url(get_permalink(wc_get_page_id('shop'))); ?>"><?php esc_html_e('Boutique', 'styleetmode'); ?></a></li>
                        <li><a href="<?php echo esc_url(add_query_arg('orderby', 'date', get_permalink(wc_get_page_id('shop')))); ?>"><?php esc_html_e('Nouveautés', 'styleetmode'); ?></a></li>
                        <li><a href="<?php echo esc_url(add_query_arg('on_sale', '1', get_permalink(wc_get_page_id('shop')))); ?>"><?php esc_html_e('Promotions', 'styleetmode'); ?></a></li>
                        <?php endif; ?>
                        <li><a href="<?php echo esc_url(get_permalink(get_page_by_path('about'))); ?>"><?php esc_html_e('À propos', 'styleetmode'); ?></a></li>
                        <li><a href="<?php echo esc_url(get_permalink(get_page_by_path('contact'))); ?>"><?php esc_html_e('Contact', 'styleetmode'); ?></a></li>
                    </ul>
                </div>

                <!-- Customer Service -->
                <div class="footer-section">
                    <h3><?php esc_html_e('Service client', 'styleetmode'); ?></h3>
                    <ul class="footer-links" role="list">
                        <li><a href="<?php echo esc_url(get_permalink(get_page_by_path('contact'))); ?>"><?php esc_html_e('Nous contacter', 'styleetmode'); ?></a></li>
                        <li><a href="<?php echo esc_url(get_permalink(get_page_by_path('shipping'))); ?>"><?php esc_html_e('Livraison et retour', 'styleetmode'); ?></a></li>
                        <li><a href="<?php echo esc_url(get_permalink(get_page_by_path('size-guide'))); ?>"><?php esc_html_e('Guide des tailles', 'styleetmode'); ?></a></li>
                        <li><a href="<?php echo esc_url(get_permalink(get_page_by_path('faq'))); ?>"><?php esc_html_e('FAQ', 'styleetmode'); ?></a></li>
                        <?php if (class_exists('WooCommerce')) : ?>
                        <li><a href="<?php echo esc_url(get_permalink(get_page_by_path('track-order'))); ?>"><?php esc_html_e('Suivi de commande', 'styleetmode'); ?></a></li>
                        <?php endif; ?>
                    </ul>
                </div>

                <!-- Newsletter -->
                <div class="footer-section">
                    <h3><?php esc_html_e('Newsletter', 'styleetmode'); ?></h3>
                    <p><?php esc_html_e('Recevez nos dernières offres et nouveautés directement dans votre boîte mail.', 'styleetmode'); ?></p>
                    
                    <form class="newsletter-form" id="newsletter-form" novalidate>
                        <div class="newsletter-input-group">
                            <label for="newsletter-email" class="screen-reader-text"><?php esc_html_e('Adresse email', 'styleetmode'); ?></label>
                            <input 
                                type="email" 
                                id="newsletter-email"
                                name="newsletter_email" 
                                placeholder="<?php esc_attr_e('Votre email', 'styleetmode'); ?>"
                                required 
                                aria-describedby="newsletter-description"
                                autocomplete="email"
                            >
                            <button type="submit" aria-describedby="newsletter-description">
                                <i class="fas fa-paper-plane" aria-hidden="true"></i>
                                <span><?php esc_html_e('S\'abonner', 'styleetmode'); ?></span>
                            </button>
                        </div>
                        <p id="newsletter-description" class="newsletter-description">
                            <?php esc_html_e('En vous abonnant, vous acceptez notre politique de confidentialité.', 'styleetmode'); ?>
                        </p>
                    </form>
                </div>
            </div>

            <!-- Footer Bottom -->
            <div class="footer-bottom">
                <div class="footer-bottom-content">
                    <p class="copyright">
                        &copy; <?php echo date('Y'); ?> - <?php bloginfo('name'); ?> - 
                        <?php esc_html_e('Tous droits réservés', 'styleetmode'); ?> -
                        <?php esc_html_e('Créé avec', 'styleetmode'); ?> <span aria-hidden="true">♥</span> <?php esc_html_e('sur Montréal', 'styleetmode'); ?>
                    </p>
                    <div class="footer-legal">
                        <a href="<?php echo esc_url(get_permalink(get_page_by_path('privacy-policy'))); ?>"><?php esc_html_e('Politique de confidentialité', 'styleetmode'); ?></a>
                        <span aria-hidden="true">|</span>
                        <a href="<?php echo esc_url(get_permalink(get_page_by_path('terms'))); ?>"><?php esc_html_e('Conditions d\'utilisation', 'styleetmode'); ?></a>
                        <?php if (class_exists('WooCommerce')) : ?>
                        <span aria-hidden="true">|</span>
                        <a href="<?php echo esc_url(get_permalink(get_page_by_path('returns'))); ?>"><?php esc_html_e('Politique de retour', 'styleetmode'); ?></a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </footer>
</div><!-- #page -->

<!-- Enhanced Back to Top Button -->
<button id="back-to-top" class="back-to-top" aria-label="<?php esc_attr_e('Retour en haut', 'styleetmode'); ?>" style="display: none;">
    <i class="fas fa-chevron-up" aria-hidden="true"></i>
</button>

<!-- Enhanced Quick View Modal -->
<div id="quick-view-modal" class="modal" role="dialog" aria-modal="true" aria-labelledby="quick-view-title" aria-hidden="true" style="display: none;">
    <div class="modal-content">
        <button class="modal-close" aria-label="<?php esc_attr_e('Fermer', 'styleetmode'); ?>">
            <i class="fas fa-times" aria-hidden="true"></i>
        </button>
        <div id="quick-view-content">
            <!-- Content loaded via AJAX -->
        </div>
    </div>
</div>

<!-- Enhanced Wishlist Sidebar -->
<div id="wishlist-sidebar" class="sidebar-overlay" role="dialog" aria-modal="true" aria-labelledby="wishlist-title" aria-hidden="true" style="display: none;">
    <div class="sidebar-content">
        <div class="sidebar-header">
            <h3 id="wishlist-title"><?php esc_html_e('Liste de souhaits', 'styleetmode'); ?></h3>
            <button class="sidebar-close" aria-label="<?php esc_attr_e('Fermer', 'styleetmode'); ?>">
                <i class="fas fa-times" aria-hidden="true"></i>
            </button>
        </div>
        <div class="sidebar-body">
            <div id="wishlist-items">
                <!-- Wishlist items loaded via AJAX -->
            </div>
        </div>
    </div>
</div>

<!-- Enhanced CSS for modals and overlays -->
<style>
/* Modal and Overlay Enhancements */
.modal {
    position: fixed;
    z-index: 10000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.8);
    backdrop-filter: blur(5px);
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s ease;
}

.modal.show {
    opacity: 1;
    visibility: visible;
}

.modal-content {
    background-color: white;
    margin: 5% auto;
    padding: 0;
    border-radius: 16px;
    width: 90%;
    max-width: 900px;
    position: relative;
    max-height: 90vh;
    overflow: hidden;
    transform: scale(0.7);
    transition: transform 0.3s ease;
}

.modal.show .modal-content {
    transform: scale(1);
}

.modal-close {
    position: absolute;
    top: 20px;
    right: 20px;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: rgba(255,255,255,0.9);
    border: none;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    z-index: 10;
    transition: all 0.3s ease;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.modal-close:hover {
    background: white;
    color: #ec4899;
    transform: scale(1.1);
}

.sidebar-overlay {
    position: fixed;
    top: 0;
    right: -400px;
    width: 400px;
    height: 100vh;
    background: white;
    box-shadow: -2px 0 20px rgba(0,0,0,0.15);
    z-index: 9999;
    transition: right 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.sidebar-overlay.active {
    right: 0;
}

.sidebar-header {
    padding: 24px;
    border-bottom: 1px solid #e5e7eb;
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #f9fafb;
}

.sidebar-header h3 {
    margin: 0;
    font-size: 18px;
    font-weight: 600;
    color: #111827;
}

.sidebar-close {
    background: none;
    border: none;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    color: #6b7280;
    transition: all 0.3s ease;
}

.sidebar-close:hover {
    background: #e5e7eb;
    color: #374151;
}

.sidebar-body {
    padding: 24px;
    height: calc(100vh - 80px);
    overflow-y: auto;
}

.back-to-top {
    position: fixed;
    bottom: 30px;
    right: 30px;
    width: 56px;
    height: 56px;
    background: #ec4899;
    color: white;
    border: none;
    border-radius: 50%;
    cursor: pointer;
    box-shadow: 0 4px 20px rgba(236, 72, 153, 0.4);
    z-index: 1000;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
}

.back-to-top:hover {
    background: #db2777;
    transform: translateY(-3px);
    box-shadow: 0 6px 25px rgba(236, 72, 153, 0.5);
}

.search-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100vh;
    background: rgba(0,0,0,0.95);
    backdrop-filter: blur(10px);
    z-index: 9998;
    display: none;
    opacity: 0;
    transition: opacity 0.4s ease;
}

.search-overlay.show {
    opacity: 1;
}

.search-overlay-content {
    position: relative;
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    padding: 40px 20px;
}

.search-overlay-inner {
    width: 100%;
    max-width: 700px;
    text-align: center;
}

.search-title {
    color: white;
    font-size: 32px;
    font-weight: 600;
    margin-bottom: 40px;
    opacity: 0;
    transform: translateY(30px);
    animation: fadeInUp 0.6s ease 0.2s both;
}

.search-close {
    position: absolute;
    top: 30px;
    right: 30px;
    background: none;
    border: none;
    color: white;
    font-size: 24px;
    cursor: pointer;
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
}

.search-close:hover {
    background: rgba(255,255,255,0.1);
    transform: scale(1.1);
}

.search-form-wrapper {
    margin-bottom: 40px;
    opacity: 0;
    transform: translateY(30px);
    animation: fadeInUp 0.6s ease 0.4s both;
}

.search-form-wrapper input {
    width: 100%;
    padding: 20px 24px;
    font-size: 20px;
    border: 2px solid rgba(255,255,255,0.2);
    border-radius: 50px;
    background: rgba(255,255,255,0.1);
    color: white;
    text-align: center;
    backdrop-filter: blur(10px);
    transition: all 0.3s ease;
}

.search-form-wrapper input:focus {
    outline: none;
    border-color: #ec4899;
    background: rgba(255,255,255,0.15);
    box-shadow: 0 0 0 4px rgba(236, 72, 153, 0.3);
}

.search-form-wrapper input::placeholder {
    color: rgba(255,255,255,0.7);
}

.search-suggestions {
    opacity: 0;
    transform: translateY(30px);
    animation: fadeInUp 0.6s ease 0.6s both;
}

.search-suggestions-title {
    color: rgba(255,255,255,0.8);
    font-size: 16px;
    margin-bottom: 20px;
}

.search-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    justify-content: center;
}

.search-tag {
    background: rgba(255,255,255,0.1);
    color: white;
    padding: 8px 16px;
    border-radius: 25px;
    text-decoration: none;
    font-size: 14px;
    transition: all 0.3s ease;
    border: 1px solid rgba(255,255,255,0.2);
}

.search-tag:hover {
    background: #ec4899;
    border-color: #ec4899;
    transform: translateY(-2px);
}

.newsletter-form {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.newsletter-input-group {
    display: flex;
    border-radius: 8px;
    overflow: hidden;
    border: 1px solid #374151;
    background: #1f2937;
}

.newsletter-form input {
    flex: 1;
    padding: 14px 16px;
    border: none;
    background: transparent;
    color: white;
    font-size: 14px;
}

.newsletter-form input:focus {
    outline: none;
}

.newsletter-form input::placeholder {
    color: #9ca3af;
}

.newsletter-form button {
    background: #ec4899;
    color: white;
    border: none;
    padding: 14px 20px;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: 600;
}

.newsletter-form button:hover {
    background: #db2777;
}

.newsletter-description {
    font-size: 12px;
    color: #9ca3af;
    margin: 0;
    text-align: left;
}

.footer-legal {
    display: flex;
    gap: 12px;
    align-items: center;
    flex-wrap: wrap;
}

.footer-legal a {
    color: #9ca3af;
    text-decoration: none;
    font-size: 14px;
    transition: color 0.3s ease;
}

.footer-legal a:hover {
    color: #ec4899;
}

.footer-bottom-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 16px;
}

@media (max-width: 768px) {
    .sidebar-overlay {
        width: 100%;
        right: -100%;
    }
    
    .search-title {
        font-size: 24px;
    }
    
    .search-form-wrapper input {
        font-size: 18px;
        padding: 16px 20px;
    }
    
    .search-tags {
        gap: 8px;
    }
    
    .footer-bottom-content {
        flex-direction: column;
        text-align: center;
    }
    
    .footer-legal {
        justify-content: center;
    }
    
    .newsletter-input-group {
        flex-direction: column;
    }
    
    .newsletter-form button {
        justify-content: center;
    }
}

/* Screen reader only text */
.screen-reader-text {
    clip: rect(1px, 1px, 1px, 1px);
    position: absolute !important;
    height: 1px;
    width: 1px;
    overflow: hidden;
}

.screen-reader-text:focus {
    background-color: #f1f1f1;
    border-radius: 3px;
    box-shadow: 0 0 2px 2px rgba(0,0,0,0.6);
    clip: auto !important;
    color: #21759b;
    display: block;
    font-size: 14px;
    font-weight: bold;
    height: auto;
    left: 5px;
    line-height: normal;
    padding: 15px 23px 14px;
    text-decoration: none;
    top: 5px;
    width: auto;
    z-index: 100000;
}

/* Body scroll lock when modals are open */
body.modal-open,
body.sidebar-open,
body.search-overlay-open,
body.mobile-menu-open {
    overflow: hidden;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>

<?php wp_footer(); ?>

</body>
</html>