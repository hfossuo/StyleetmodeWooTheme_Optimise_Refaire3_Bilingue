/**
 * StyleetMode Optimized - Main JavaScript
 * Enhanced version with improved performance and functionality
 */

(function($) {
    'use strict';

    // Performance optimization: Use requestAnimationFrame for smooth animations
    let ticking = false;

    // DOM Ready
    $(document).ready(function() {
        initializeTheme();
    });

    // Initialize all theme functionality
    function initializeTheme() {
        initMobileMenu();
        initSearchOverlay();
        initBackToTop();
        initWishlist();
        initQuickView();
        initCountdown();
        initNewsletter();
        initSmoothScroll();
        initImageLoading();
        initScrollEffects();
        initProductInteractions();
        initPerformanceOptimizations();
    }

    /**
     * Enhanced Mobile Menu with better UX
     */
    function initMobileMenu() {
        const $toggle = $('#mobile-menu-toggle');
        const $menu = $('#mobile-menu');
        const $body = $('body');

        $toggle.on('click', function(e) {
            e.preventDefault();
            const isActive = $menu.hasClass('active');
            
            if (isActive) {
                closeMobileMenu();
            } else {
                openMobileMenu();
            }
        });

        function openMobileMenu() {
            $menu.addClass('active');
            $toggle.find('i').removeClass('fa-bars').addClass('fa-times');
            $body.addClass('mobile-menu-open');
            
            // Prevent body scroll
            $body.css('overflow', 'hidden');
        }

        function closeMobileMenu() {
            $menu.removeClass('active');
            $toggle.find('i').removeClass('fa-times').addClass('fa-bars');
            $body.removeClass('mobile-menu-open');
            $body.css('overflow', '');
        }

        // Close menu when clicking outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.header-actions, #mobile-menu').length && $menu.hasClass('active')) {
                closeMobileMenu();
            }
        });

        // Close menu on escape key
        $(document).on('keydown', function(e) {
            if (e.keyCode === 27 && $menu.hasClass('active')) {
                closeMobileMenu();
            }
        });

        // Close menu on window resize
        $(window).on('resize', debounce(function() {
            if ($(window).width() > 768) {
                closeMobileMenu();
            }
        }, 250));
    }

    /**
     * Enhanced Search Overlay
     */
    function initSearchOverlay() {
        const $overlay = $('#search-overlay');
        const $searchToggle = $('#search-toggle');
        const $searchClose = $('#search-close');
        const $searchInput = $overlay.find('input');

        $searchToggle.on('click', function(e) {
            e.preventDefault();
            openSearchOverlay();
        });

        $searchClose.on('click', function(e) {
            e.preventDefault();
            closeSearchOverlay();
        });

        // Close on overlay click
        $overlay.on('click', function(e) {
            if (e.target === this) {
                closeSearchOverlay();
            }
        });

        // Close on escape key
        $(document).on('keydown', function(e) {
            if (e.keyCode === 27 && $overlay.is(':visible')) {
                closeSearchOverlay();
            }
        });

        function openSearchOverlay() {
            $overlay.fadeIn(300);
            $('body').addClass('search-overlay-open');
            setTimeout(() => $searchInput.focus(), 350);
        }

        function closeSearchOverlay() {
            $overlay.fadeOut(300);
            $('body').removeClass('search-overlay-open');
        }
    }

    /**
     * Enhanced Back to Top with smooth reveal
     */
    function initBackToTop() {
        const $backToTop = $('#back-to-top');
        let isVisible = false;

        $(window).on('scroll', throttle(function() {
            const scrollTop = $(window).scrollTop();
            const shouldShow = scrollTop > 300;

            if (shouldShow && !isVisible) {
                $backToTop.fadeIn(300);
                isVisible = true;
            } else if (!shouldShow && isVisible) {
                $backToTop.fadeOut(300);
                isVisible = false;
            }
        }, 100));

        $backToTop.on('click', function(e) {
            e.preventDefault();
            $('html, body').animate({
                scrollTop: 0
            }, 800, 'easeInOutCubic');
        });
    }

    /**
     * Enhanced Wishlist with better feedback
     */
    function initWishlist() {
        $(document).on('click', '.wishlist-btn', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const $button = $(this);
            const productId = $button.data('product-id');
            
            if ($button.hasClass('loading') || $button.hasClass('added')) {
                return;
            }
            
            // Add loading state
            $button.addClass('loading');
            
            // Create loading spinner
            const originalContent = $button.html();
            $button.html('<i class="fas fa-spinner fa-spin"></i>');
            
            $.ajax({
                url: styleetmode_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'add_to_wishlist',
                    product_id: productId,
                    nonce: styleetmode_ajax.nonce
                },
                success: function(response) {
                    if (response.success) {
                        $button.removeClass('loading').addClass('added');
                        $button.html('<i class="fas fa-heart"></i>');
                        
                        showNotification(response.data.message, 'success');
                        
                        // Update wishlist count if exists
                        if (response.data.count) {
                            $('.wishlist-count').text(response.data.count);
                        }
                    } else {
                        showNotification(response.data.message, 'error');
                        $button.html(originalContent);
                    }
                },
                error: function() {
                    showNotification(styleetmode_ajax.strings.error, 'error');
                    $button.html(originalContent);
                },
                complete: function() {
                    $button.removeClass('loading');
                }
            });
        });

        // Wishlist sidebar toggle
        $('.wishlist-toggle').on('click', function(e) {
            e.preventDefault();
            $('#wishlist-sidebar').addClass('active');
            $('body').addClass('sidebar-open');
            loadWishlistItems();
        });

        $('.sidebar-close').on('click', function(e) {
            e.preventDefault();
            $('#wishlist-sidebar').removeClass('active');
            $('body').removeClass('sidebar-open');
        });
    }

    /**
     * Enhanced Quick View with loading states
     */
    function initQuickView() {
        $(document).on('click', '.quick-view-btn', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const productId = $(this).data('product-id');
            const $modal = $('#quick-view-modal');
            const $content = $('#quick-view-content');
            
            // Show loading
            $content.html(`
                <div class="quick-view-loading">
                    <div class="loading-spinner">
                        <i class="fas fa-spinner fa-spin"></i>
                        <p>${styleetmode_ajax.strings.loading}</p>
                    </div>
                </div>
            `);
            
            $modal.fadeIn(300);
            $('body').addClass('modal-open');
            
            // Load product data
            $.ajax({
                url: styleetmode_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'load_quick_view',
                    product_id: productId,
                    nonce: styleetmode_ajax.nonce
                },
                success: function(response) {
                    if (response.success) {
                        $content.html(response.data.html);
                        
                        // Initialize any form elements in the quick view
                        $content.find('.quantity').each(function() {
                            initQuantityInputs($(this));
                        });
                    } else {
                        $content.html('<p>Erreur lors du chargement du produit.</p>');
                    }
                },
                error: function() {
                    $content.html('<p>Erreur lors du chargement du produit.</p>');
                }
            });
        });

        // Close modal events
        $(document).on('click', '.modal-close, .modal', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });

        $(document).on('keydown', function(e) {
            if (e.keyCode === 27) {
                closeModal();
            }
        });

        function closeModal() {
            $('#quick-view-modal').fadeOut(300);
            $('body').removeClass('modal-open');
        }
    }

    /**
     * Enhanced Countdown Timer with better formatting
     */
    function initCountdown() {
        const $timer = $('#countdown-timer');
        
        if (!$timer.length) return;

        function updateCountdown() {
            const now = new Date().getTime();
            const endTime = new Date();
            
            // Set countdown to end of day plus some hours
            endTime.setHours(23, 59, 59, 999);
            endTime.setTime(endTime.getTime() + (12 * 60 * 60 * 1000)); // Add 12 hours
            
            const timeLeft = endTime.getTime() - now;
            
            if (timeLeft > 0) {
                const hours = Math.floor((timeLeft % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((timeLeft % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((timeLeft % (1000 * 60)) / 1000);
                
                const display = 
                    (hours < 10 ? '0' : '') + hours + ':' +
                    (minutes < 10 ? '0' : '') + minutes + ':' +
                    (seconds < 10 ? '0' : '') + seconds;
                
                $timer.text(display);
                
                // Add urgency styling when time is low
                if (hours < 1) {
                    $timer.addClass('urgent');
                }
            } else {
                $timer.text('00:00:00').addClass('expired');
            }
        }
        
        updateCountdown();
        setInterval(updateCountdown, 1000);
    }

    /**
     * Enhanced Newsletter with validation
     */
    function initNewsletter() {
        $('#newsletter-form').on('submit', function(e) {
            e.preventDefault();
            
            const $form = $(this);
            const $input = $form.find('input[name="newsletter_email"]');
            const $button = $form.find('button');
            const email = $input.val().trim();
            
            // Clear previous states
            $input.removeClass('error');
            
            // Validate email
            if (!email || !isValidEmail(email)) {
                $input.addClass('error');
                showNotification('Veuillez entrer une adresse email valide', 'error');
                $input.focus();
                return;
            }
            
            // Add loading state
            const originalText = $button.text();
            $button.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Inscription...');
            
            $.ajax({
                url: styleetmode_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'subscribe_newsletter',
                    email: email,
                    nonce: styleetmode_ajax.nonce
                },
                success: function(response) {
                    if (response.success) {
                        showNotification(response.data.message, 'success');
                        $form[0].reset();
                        $input.removeClass('error');
                    } else {
                        showNotification(response.data.message || 'Erreur lors de l\'inscription', 'error');
                    }
                },
                error: function() {
                    showNotification(styleetmode_ajax.strings.error, 'error');
                },
                complete: function() {
                    $button.prop('disabled', false).text(originalText);
                }
            });
        });
    }

    /**
     * Smooth Scrolling for Anchor Links
     */
    function initSmoothScroll() {
        $('a[href*="#"]:not([href="#"])').on('click', function(e) {
            const href = this.getAttribute('href');
            const targetId = href.substring(href.indexOf('#'));
            const $target = $(targetId);
            
            if (location.pathname.replace(/^\//, '') === this.pathname.replace(/^\//, '') && 
                location.hostname === this.hostname && 
                $target.length) {
                
                e.preventDefault();
                
                const offset = $('.site-header').outerHeight() || 80;
                
                $('html, body').animate({
                    scrollTop: $target.offset().top - offset
                }, 1000, 'easeInOutCubic');
            }
        });
    }

    /**
     * Enhanced Image Loading with Intersection Observer
     */
    function initImageLoading() {
        // Lazy loading with Intersection Observer for better performance
        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        const src = img.dataset.src;
                        
                        if (src) {
                            img.src = src;
                            img.removeAttribute('data-src');
                            img.classList.add('loaded');
                        }
                        
                        observer.unobserve(img);
                    }
                });
            }, {
                rootMargin: '50px 0px',
                threshold: 0.01
            });

            // Observe all images with data-src
            document.querySelectorAll('img[data-src]').forEach(img => {
                imageObserver.observe(img);
            });
        } else {
            // Fallback for older browsers
            $('img[data-src]').each(function() {
                const $img = $(this);
                $img.attr('src', $img.data('src')).removeAttr('data-src').addClass('loaded');
            });
        }

        // Handle image loading errors
        $('img').on('error', function() {
            const $img = $(this);
            if (!$img.hasClass('error-handled')) {
                $img.addClass('error-handled');
                // You can set a fallback image here
                // $img.attr('src', '/path/to/fallback-image.jpg');
            }
        });
    }

    /**
     * Scroll Effects with Performance Optimization
     */
    function initScrollEffects() {
        const $header = $('.site-header');
        let lastScrollTop = 0;

        $(window).on('scroll', throttle(function() {
            const scrollTop = $(window).scrollTop();
            
            // Add scrolled class to header
            if (scrollTop > 100) {
                $header.addClass('scrolled');
            } else {
                $header.removeClass('scrolled');
            }
            
            // Hide/show header on scroll
            if (scrollTop > lastScrollTop && scrollTop > 200) {
                $header.addClass('header-hidden');
            } else {
                $header.removeClass('header-hidden');
            }
            
            lastScrollTop = scrollTop;
        }, 100));
    }

    /**
     * Product Interaction Enhancements
     */
    function initProductInteractions() {
        // Quantity input enhancements
        $('.quantity').each(function() {
            initQuantityInputs($(this));
        });

        // Product card hover effects
        $('.woocommerce ul.products li.product').on('mouseenter', function() {
            $(this).find('.product-actions').addClass('visible');
        }).on('mouseleave', function() {
            $(this).find('.product-actions').removeClass('visible');
        });
    }

    /**
     * Initialize quantity inputs with plus/minus buttons
     */
    function initQuantityInputs($container) {
        if ($container.find('.qty-btn').length) return; // Already initialized

        const $input = $container.find('.qty');
        const $minus = $('<button type="button" class="qty-btn qty-minus">-</button>');
        const $plus = $('<button type="button" class="qty-btn qty-plus">+</button>');

        $input.before($minus).after($plus);

        $minus.on('click', function(e) {
            e.preventDefault();
            const currentVal = parseInt($input.val()) || 0;
            const min = parseInt($input.attr('min')) || 1;
            
            if (currentVal > min) {
                $input.val(currentVal - 1).trigger('change');
            }
        });

        $plus.on('click', function(e) {
            e.preventDefault();
            const currentVal = parseInt($input.val()) || 0;
            const max = parseInt($input.attr('max')) || 999;
            
            if (currentVal < max) {
                $input.val(currentVal + 1).trigger('change');
            }
        });
    }

    /**
     * Performance Optimizations
     */
    function initPerformanceOptimizations() {
        // Preload critical resources
        preloadCriticalResources();
        
        // Optimize images
        optimizeImages();
        
        // Cache DOM elements
        cacheCommonElements();
    }

    function preloadCriticalResources() {
        // Preload fonts
        const fontLink = document.createElement('link');
        fontLink.rel = 'preload';
        fontLink.href = 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap';
        fontLink.as = 'style';
        document.head.appendChild(fontLink);
    }

    function optimizeImages() {
        // Add loading="lazy" to images not in viewport
        $('img').not('.hero-image-card img, .product-image img:first-child').attr('loading', 'lazy');
    }

    function cacheCommonElements() {
        // Cache frequently used elements
        window.styleetmodeCache = {
            $window: $(window),
            $document: $(document),
            $body: $('body'),
            $header: $('.site-header')
        };
    }

    /**
     * WooCommerce Integration Enhancements
     */
    
    // Enhanced add to cart feedback
    $(document.body).on('added_to_cart', function(event, fragments, cart_hash, $button) {
        showNotification(styleetmode_ajax.strings.added_to_cart, 'success');
        
        // Add cart animation
        $button.addClass('added');
        setTimeout(() => $button.removeClass('added'), 2000);
    });

    // Update cart count with animation
    $(document.body).on('wc_fragments_refreshed', function() {
        $('.cart-count').addClass('updated');
        setTimeout(() => $('.cart-count').removeClass('updated'), 600);
    });

    /**
     * Utility Functions
     */
    
    function loadWishlistItems() {
        const $container = $('#wishlist-items');
        
        $container.html(`
            <div class="loading-spinner">
                <i class="fas fa-spinner fa-spin"></i>
                <p>${styleetmode_ajax.strings.loading}</p>
            </div>
        `);
        
        $.ajax({
            url: styleetmode_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'load_wishlist',
                nonce: styleetmode_ajax.nonce
            },
            success: function(response) {
                if (response.success) {
                    $container.html(response.data.html);
                } else {
                    $container.html('<p>Aucun produit dans votre liste de souhaits</p>');
                }
            },
            error: function() {
                $container.html('<p>Erreur lors du chargement</p>');
            }
        });
    }

    function showNotification(message, type = 'info') {
        const $notification = $(`
            <div class="notification notification-${type}">
                <div class="notification-content">
                    <span class="notification-message">${message}</span>
                    <button class="notification-close" aria-label="Fermer">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        `);
        
        $('body').append($notification);
        
        // Show notification
        setTimeout(() => $notification.addClass('show'), 100);
        
        // Auto hide after 5 seconds
        const hideTimeout = setTimeout(() => hideNotification($notification), 5000);
        
        // Manual close
        $notification.find('.notification-close').on('click', function() {
            clearTimeout(hideTimeout);
            hideNotification($notification);
        });
        
        function hideNotification($notif) {
            $notif.removeClass('show');
            setTimeout(() => $notif.remove(), 300);
        }
    }

    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    // Performance utility functions
    function throttle(func, limit) {
        let inThrottle;
        return function() {
            const args = arguments;
            const context = this;
            if (!inThrottle) {
                func.apply(context, args);
                inThrottle = true;
                setTimeout(() => inThrottle = false, limit);
            }
        };
    }

    function debounce(func, wait, immediate) {
        let timeout;
        return function() {
            const context = this;
            const args = arguments;
            const later = function() {
                timeout = null;
                if (!immediate) func.apply(context, args);
            };
            const callNow = immediate && !timeout;
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
            if (callNow) func.apply(context, args);
        };
    }

    // Custom easing function
    $.easing.easeInOutCubic = function(x, t, b, c, d) {
        if ((t /= d / 2) < 1) return c / 2 * t * t * t + b;
        return c / 2 * ((t -= 2) * t * t + 2) + b;
    };

})(jQuery);

// Add enhanced notification styles
jQuery(document).ready(function($) {
    if (!$('#notification-styles-enhanced').length) {
        $('head').append(`
            <style id="notification-styles-enhanced">
                .notification {
                    position: fixed;
                    top: 20px;
                    right: -400px;
                    background: white;
                    border-radius: 12px;
                    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
                    z-index: 10001;
                    transition: right 0.4s cubic-bezier(0.4, 0, 0.2, 1);
                    border-left: 4px solid #10b981;
                    max-width: 380px;
                    min-width: 300px;
                    overflow: hidden;
                }
                
                .notification-content {
                    padding: 16px 20px;
                    display: flex;
                    align-items: center;
                    justify-content: space-between;
                    gap: 12px;
                }
                
                .notification-message {
                    flex: 1;
                    font-size: 14px;
                    line-height: 1.5;
                    color: #374151;
                }
                
                .notification-close {
                    background: none;
                    border: none;
                    color: #9ca3af;
                    cursor: pointer;
                    padding: 4px;
                    border-radius: 4px;
                    transition: all 0.2s ease;
                    flex-shrink: 0;
                }
                
                .notification-close:hover {
                    background: #f3f4f6;
                    color: #6b7280;
                }
                
                .notification.notification-error {
                    border-left-color: #ef4444;
                }
                
                .notification.notification-success {
                    border-left-color: #10b981;
                }
                
                .notification.notification-info {
                    border-left-color: #3b82f6;
                }
                
                .notification.show {
                    right: 20px;
                }
                
                .loading-spinner {
                    text-align: center;
                    padding: 40px 20px;
                    color: #6b7280;
                }
                
                .loading-spinner i {
                    font-size: 24px;
                    margin-bottom: 12px;
                    display: block;
                }
                
                .quick-view-loading {
                    min-height: 300px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                }
                
                .cart-count.updated {
                    animation: cartBounce 0.6s ease;
                }
                
                @keyframes cartBounce {
                    0%, 20%, 60%, 100% { transform: scale(1); }
                    40% { transform: scale(1.3); }
                    80% { transform: scale(1.1); }
                }
                
                .countdown-display.urgent {
                    background: #dc2626 !important;
                    animation: pulse 2s infinite;
                }
                
                .countdown-display.expired {
                    background: #6b7280 !important;
                }
                
                @keyframes pulse {
                    0%, 100% { opacity: 1; }
                    50% { opacity: 0.8; }
                }
                
                .newsletter-form input.error {
                    border-color: #ef4444;
                    box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
                }
                
                .qty-btn {
                    background: #f3f4f6;
                    border: 1px solid #d1d5db;
                    width: 32px;
                    height: 32px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    cursor: pointer;
                    transition: all 0.2s ease;
                    font-weight: 600;
                }
                
                .qty-btn:hover {
                    background: #e5e7eb;
                    border-color: #9ca3af;
                }
                
                .qty-minus {
                    border-radius: 6px 0 0 6px;
                }
                
                .qty-plus {
                    border-radius: 0 6px 6px 0;
                }
                
                .quantity {
                    display: flex;
                    align-items: center;
                }
                
                .quantity .qty {
                    border-left: none;
                    border-right: none;
                    border-radius: 0;
                    text-align: center;
                    width: 60px;
                    margin: 0;
                }
                
                @media (max-width: 480px) {
                    .notification {
                        right: -100%;
                        left: 20px;
                        max-width: none;
                        min-width: auto;
                    }
                    
                    .notification.show {
                        right: 20px;
                    }
                }
            </style>
        `);
    }
});