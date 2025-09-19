<?php
/**
 * The template for displaying the footer
 *
 * @package StyleetModeEnhanced
 */
?>

    <footer id="colophon" class="site-footer">
        <div class="container">
            <div class="footer-content">
                <!-- Brand & Newsletter -->
                <div class="footer-section">
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="site-logo">
                        Style<span class="highlight">etmode</span>
                    </a>
                    <p>
                        <?php echo esc_html(styleetmode_multilingual_text(array(
                            'fr' => 'Découvrez notre collection exclusive de vêtements de luxe et d\'accessoires de mode.',
                            'en' => 'Discover our exclusive collection of luxury clothing and fashion accessories.'
                        ))); ?>
                    </p>
                    
                    <div class="newsletter-section">
                        <h4><?php echo esc_html(styleetmode_multilingual_text(array(
                            'fr' => 'Restez informé',
                            'en' => 'Stay updated'
                        ))); ?></h4>
                        <form class="newsletter-form" id="newsletter-form">
                            <input type="email" 
                                   name="newsletter_email" 
                                   placeholder="<?php echo esc_attr(styleetmode_multilingual_text(array(
                                       'fr' => 'Votre email',
                                       'en' => 'Your email'
                                   ))); ?>"
                                   required>
                            <button type="submit">
                                <i class="fas fa-envelope" aria-hidden="true"></i>
                                <?php echo esc_html(styleetmode_multilingual_text(array(
                                    'fr' => 'S\'abonner',
                                    'en' => 'Subscribe'
                                ))); ?>
                            </button>
                        </form>
                    </div>

                    <div class="social-links">
                        <a href="#" class="social-link" aria-label="Facebook">
                            <i class="fab fa-facebook-f" aria-hidden="true"></i>
                        </a>
                        <a href="#" class="social-link" aria-label="Instagram">
                            <i class="fab fa-instagram" aria-hidden="true"></i>
                        </a>
                        <a href="#" class="social-link" aria-label="Twitter">
                            <i class="fab fa-twitter" aria-hidden="true"></i>
                        </a>
                        <a href="#" class="social-link" aria-label="YouTube">
                            <i class="fab fa-youtube" aria-hidden="true"></i>
                        </a>
                        <a href="#" class="social-link" aria-label="TikTok">
                            <i class="fab fa-tiktok" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>

                <!-- Company Links -->
                <div class="footer-section">
                    <h3><?php echo esc_html(styleetmode_multilingual_text(array(
                        'fr' => 'Entreprise',
                        'en' => 'Company'
                    ))); ?></h3>
                    
                    <?php if (is_active_sidebar('footer-1')) : ?>
                        <?php dynamic_sidebar('footer-1'); ?>
                    <?php else : ?>
                        <ul class="footer-links">
                            <li><a href="<?php echo esc_url(get_permalink(get_page_by_path('about'))); ?>">
                                <?php echo esc_html(styleetmode_multilingual_text(array(
                                    'fr' => 'À propos',
                                    'en' => 'About Us'
                                ))); ?>
                            </a></li>
                            <li><a href="<?php echo esc_url(get_permalink(get_page_by_path('our-story'))); ?>">
                                <?php echo esc_html(styleetmode_multilingual_text(array(
                                    'fr' => 'Notre histoire',
                                    'en' => 'Our Story'
                                ))); ?>
                            </a></li>
                            <li><a href="<?php echo esc_url(get_permalink(get_page_by_path('careers'))); ?>">
                                <?php echo esc_html(styleetmode_multilingual_text(array(
                                    'fr' => 'Carrières',
                                    'en' => 'Careers'
                                ))); ?>
                            </a></li>
                            <li><a href="<?php echo esc_url(get_permalink(get_page_by_path('blog'))); ?>">
                                <?php echo esc_html(styleetmode_multilingual_text(array(
                                    'fr' => 'Blog',
                                    'en' => 'Blog'
                                ))); ?>
                            </a></li>
                        </ul>
                    <?php endif; ?>
                </div>

                <!-- Customer Service -->
                <div class="footer-section">
                    <h3><?php echo esc_html(styleetmode_multilingual_text(array(
                        'fr' => 'Service Client',
                        'en' => 'Customer Service'
                    ))); ?></h3>
                    
                    <?php if (is_active_sidebar('footer-2')) : ?>
                        <?php dynamic_sidebar('footer-2'); ?>
                    <?php else : ?>
                        <ul class="footer-links">
                            <li><a href="<?php echo esc_url(get_permalink(get_page_by_path('contact'))); ?>">
                                <?php echo esc_html(styleetmode_multilingual_text(array(
                                    'fr' => 'Contactez-nous',
                                    'en' => 'Contact Us'
                                ))); ?>
                            </a></li>
                            <li><a href="<?php echo esc_url(get_permalink(get_page_by_path('faq'))); ?>">
                                <?php echo esc_html(styleetmode_multilingual_text(array(
                                    'fr' => 'FAQ',
                                    'en' => 'FAQ'
                                ))); ?>
                            </a></li>
                            <li><a href="<?php echo esc_url(get_permalink(get_page_by_path('size-guide'))); ?>">
                                <?php echo esc_html(styleetmode_multilingual_text(array(
                                    'fr' => 'Guide des tailles',
                                    'en' => 'Size Guide'
                                ))); ?>
                            </a></li>
                            <li><a href="<?php echo esc_url(get_permalink(get_page_by_path('return-policy'))); ?>">
                                <?php echo esc_html(styleetmode_multilingual_text(array(
                                    'fr' => 'Politique de retour',
                                    'en' => 'Return Policy'
                                ))); ?>
                            </a></li>
                        </ul>
                    <?php endif; ?>
                </div>

                <!-- Information -->
                <div class="footer-section">
                    <h3><?php echo esc_html(styleetmode_multilingual_text(array(
                        'fr' => 'Informations',
                        'en' => 'Information'
                    ))); ?></h3>
                    
                    <?php if (is_active_sidebar('footer-3')) : ?>
                        <?php dynamic_sidebar('footer-3'); ?>
                    <?php else : ?>
                        <ul class="footer-links">
                            <li><a href="<?php echo esc_url(get_permalink(get_page_by_path('shipping'))); ?>">
                                <?php echo esc_html(styleetmode_multilingual_text(array(
                                    'fr' => 'Livraison',
                                    'en' => 'Shipping Info'
                                ))); ?>
                            </a></li>
                            <li><a href="<?php echo esc_url(get_permalink(get_page_by_path('payments'))); ?>">
                                <?php echo esc_html(styleetmode_multilingual_text(array(
                                    'fr' => 'Paiements sécurisés',
                                    'en' => 'Secure Payments'
                                ))); ?>
                            </a></li>
                            <li><a href="<?php echo esc_url(get_permalink(get_page_by_path('loyalty'))); ?>">
                                <?php echo esc_html(styleetmode_multilingual_text(array(
                                    'fr' => 'Programme fidélité',
                                    'en' => 'Loyalty Program'
                                ))); ?>
                            </a></li>
                            <li><a href="<?php echo esc_url(get_permalink(get_page_by_path('gift-card'))); ?>">
                                <?php echo esc_html(styleetmode_multilingual_text(array(
                                    'fr' => 'Carte cadeau',
                                    'en' => 'Gift Card'
                                ))); ?>
                            </a></li>
                        </ul>
                    <?php endif; ?>
                </div>

                <!-- Legal -->
                <div class="footer-section">
                    <h3><?php echo esc_html(styleetmode_multilingual_text(array(
                        'fr' => 'Légal',
                        'en' => 'Legal'
                    ))); ?></h3>
                    
                    <?php if (is_active_sidebar('footer-4')) : ?>
                        <?php dynamic_sidebar('footer-4'); ?>
                    <?php else : ?>
                        <ul class="footer-links">
                            <li><a href="<?php echo esc_url(get_permalink(get_page_by_path('terms'))); ?>">
                                <?php echo esc_html(styleetmode_multilingual_text(array(
                                    'fr' => 'Conditions générales',
                                    'en' => 'Terms & Conditions'
                                ))); ?>
                            </a></li>
                            <li><a href="<?php echo esc_url(get_permalink(get_page_by_path('privacy'))); ?>">
                                <?php echo esc_html(styleetmode_multilingual_text(array(
                                    'fr' => 'Politique de confidentialité',
                                    'en' => 'Privacy Policy'
                                ))); ?>
                            </a></li>
                            <li><a href="<?php echo esc_url(get_permalink(get_page_by_path('legal'))); ?>">
                                <?php echo esc_html(styleetmode_multilingual_text(array(
                                    'fr' => 'Mentions légales',
                                    'en' => 'Legal Notice'
                                ))); ?>
                            </a></li>
                            <li><a href="<?php echo esc_url(get_permalink(get_page_by_path('cookies'))); ?>">
                                <?php echo esc_html(styleetmode_multilingual_text(array(
                                    'fr' => 'Cookies',
                                    'en' => 'Cookies'
                                ))); ?>
                            </a></li>
                        </ul>
                    <?php endif; ?>
                </div>
            </div>

            <div class="footer-bottom">
                <p>
                    &copy; <?php echo esc_html(date('Y')); ?> <?php echo esc_html(get_bloginfo('name')); ?>. 
                    <?php echo esc_html(styleetmode_multilingual_text(array(
                        'fr' => 'Tous droits réservés.',
                        'en' => 'All rights reserved.'
                    ))); ?>
                </p>
            </div>
        </div>
    </footer>
</div><!-- #page -->

<?php wp_footer(); ?>

<!-- Enhanced JavaScript for better UX -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Mobile menu toggle
    const mobileMenuToggle = document.getElementById('mobile-menu-toggle');
    const mobileMenu = document.getElementById('mobile-menu');
    
    if (mobileMenuToggle && mobileMenu) {
        mobileMenuToggle.addEventListener('click', function() {
            const isExpanded = this.getAttribute('aria-expanded') === 'true';
            this.setAttribute('aria-expanded', !isExpanded);
            mobileMenu.classList.toggle('active');
            
            // Change icon
            const icon = this.querySelector('i');
            if (icon) {
                if (mobileMenu.classList.contains('active')) {
                    icon.className = 'fas fa-times';
                } else {
                    icon.className = 'fas fa-bars';
                }
            }
        });
    }
    
    // Search overlay toggle
    const searchToggle = document.getElementById('search-toggle');
    const searchOverlay = document.getElementById('search-overlay');
    const searchClose = document.getElementById('search-close');
    
    if (searchToggle && searchOverlay) {
        searchToggle.addEventListener('click', function() {
            const isExpanded = this.getAttribute('aria-expanded') === 'true';
            this.setAttribute('aria-expanded', !isExpanded);
            searchOverlay.classList.add('active');
            searchOverlay.setAttribute('aria-hidden', 'false');
            
            // Focus on search input
            const searchInput = searchOverlay.querySelector('input[type="search"]');
            if (searchInput) {
                setTimeout(() => searchInput.focus(), 300);
            }
        });
    }
    
    if (searchClose && searchOverlay) {
        searchClose.addEventListener('click', function() {
            searchOverlay.classList.remove('active');
            searchOverlay.setAttribute('aria-hidden', 'true');
            if (searchToggle) {
                searchToggle.setAttribute('aria-expanded', 'false');
            }
        });
    }
    
    // Close search overlay on outside click
    if (searchOverlay) {
        searchOverlay.addEventListener('click', function(e) {
            if (e.target === this) {
                this.classList.remove('active');
                this.setAttribute('aria-hidden', 'true');
                if (searchToggle) {
                    searchToggle.setAttribute('aria-expanded', 'false');
                }
            }
        });
    }
    
    // Newsletter form submission
    const newsletterForm = document.getElementById('newsletter-form');
    if (newsletterForm) {
        newsletterForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const email = this.querySelector('input[name="newsletter_email"]').value;
            const button = this.querySelector('button[type="submit"]');
            const originalText = button.innerHTML;
            
            // Show loading state
            button.innerHTML = '<i class="fas fa-spinner fa-spin" aria-hidden="true"></i> ' + 
                (document.documentElement.lang === 'fr' ? 'Envoi...' : 'Sending...');
            button.disabled = true;
            
            // Simulate newsletter signup (replace with actual AJAX call)
            fetch('<?php echo esc_url(admin_url('admin-ajax.php')); ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'action=newsletter_signup&email=' + encodeURIComponent(email) + 
                      '&nonce=<?php echo wp_create_nonce('styleetmode_nonce'); ?>'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.data.message);
                    newsletterForm.reset();
                } else {
                    alert(data.data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert(document.documentElement.lang === 'fr' ? 
                    'Une erreur s\'est produite. Veuillez réessayer.' : 
                    'An error occurred. Please try again.');
            })
            .finally(() => {
                button.innerHTML = originalText;
                button.disabled = false;
            });
        });
    }
    
    // Header scroll effect
    let lastScrollTop = 0;
    const header = document.querySelector('.site-header');
    
    window.addEventListener('scroll', function() {
        const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
        
        if (scrollTop > 100) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
        
        lastScrollTop = scrollTop <= 0 ? 0 : scrollTop;
    }, { passive: true });
});
</script>

</body>
</html>