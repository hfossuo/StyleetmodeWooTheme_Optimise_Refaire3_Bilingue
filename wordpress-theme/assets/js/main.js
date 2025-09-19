/**
 * StyleetMode Enhanced Theme - Main JavaScript
 * 
 * @package StyleetModeEnhanced
 * @version 3.0.0
 */

(function($) {
    'use strict';

    // Theme Object
    const StyleetModeTheme = {
        
        // Initialize all functions
        init: function() {
            this.mobileMenu();
            this.searchOverlay();
            this.wishlistActions();
            this.quickView();
            this.shopFilters();
            this.viewToggle();
            this.productActions();
            this.newsletterSignup();
            this.headerScroll();
            this.lazyLoading();
            this.smoothScroll();
            this.accessibility();
        },

        // Mobile Menu Functionality
        mobileMenu: function() {
            const $mobileToggle = $('#mobile-menu-toggle');
            const $mobileMenu = $('#mobile-menu');

            $mobileToggle.on('click', function() {
                const isExpanded = $(this).attr('aria-expanded') === 'true';
                
                $(this).attr('aria-expanded', !isExpanded);
                $mobileMenu.toggleClass('active');
                
                // Toggle icon
                const $icon = $(this).find('i');
                if ($mobileMenu.hasClass('active')) {
                    $icon.removeClass('fa-bars').addClass('fa-times');
                } else {
                    $icon.removeClass('fa-times').addClass('fa-bars');
                }
                
                // Prevent body scroll
                $('body').toggleClass('menu-open');
            });

            // Close menu on outside click
            $(document).on('click', function(e) {
                if (!$mobileToggle.is(e.target) && !$mobileMenu.is(e.target) && $mobileMenu.has(e.target).length === 0) {
                    $mobileMenu.removeClass('active');
                    $mobileToggle.attr('aria-expanded', 'false');
                    $('body').removeClass('menu-open');
                    $mobileToggle.find('i').removeClass('fa-times').addClass('fa-bars');
                }
            });
        },

        // Search Overlay
        searchOverlay: function() {
            const $searchToggle = $('#search-toggle');
            const $searchOverlay = $('#search-overlay');
            const $searchClose = $('#search-close');

            $searchToggle.on('click', function() {
                const isExpanded = $(this).attr('aria-expanded') === 'true';
                
                $(this).attr('aria-expanded', !isExpanded);
                $searchOverlay.addClass('active').attr('aria-hidden', 'false');
                
                // Focus on search input
                setTimeout(function() {
                    $searchOverlay.find('input[type="search"]').focus();
                }, 300);
                
                $('body').addClass('search-open');
            });

            $searchClose.on('click', function() {
                $searchOverlay.removeClass('active').attr('aria-hidden', 'true');
                $searchToggle.attr('aria-expanded', 'false');
                $('body').removeClass('search-open');
            });

            // Close on outside click
            $searchOverlay.on('click', function(e) {
                if (e.target === this) {
                    $(this).removeClass('active').attr('aria-hidden', 'true');
                    $searchToggle.attr('aria-expanded', 'false');
                    $('body').removeClass('search-open');
                }
            });

            // Close on Escape key
            $(document).on('keydown', function(e) {
                if (e.key === 'Escape' && $searchOverlay.hasClass('active')) {
                    $searchOverlay.removeClass('active').attr('aria-hidden', 'true');
                    $searchToggle.attr('aria-expanded', 'false').focus();
                    $('body').removeClass('search-open');
                }
            });
        },

        // Wishlist Actions
        wishlistActions: function() {
            $(document).on('click', '.wishlist-btn', function(e) {
                e.preventDefault();
                
                const $this = $(this);
                const productId = $this.data('product-id');
                const $icon = $this.find('i');
                
                // Disable button during request
                $this.prop('disabled', true);
                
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
                            // Toggle heart icon
                            if (response.data.action === 'added') {
                                $icon.removeClass('far').addClass('fas');
                                $this.addClass('in-wishlist');
                                StyleetModeTheme.showNotification(styleetmode_ajax.strings.added_to_wishlist, 'success');
                            } else {
                                $icon.removeClass('fas').addClass('far');
                                $this.removeClass('in-wishlist');
                                StyleetModeTheme.showNotification(styleetmode_ajax.strings.removed_from_wishlist, 'info');
                            }
                            
                            // Update wishlist counter
                            $('.wishlist-count').text(response.data.count);
                            if (response.data.count > 0) {
                                $('.wishlist-count').show();
                            } else {
                                $('.wishlist-count').hide();
                            }
                        } else {
                            StyleetModeTheme.showNotification(styleetmode_ajax.strings.error, 'error');
                        }
                    },
                    error: function() {
                        StyleetModeTheme.showNotification(styleetmode_ajax.strings.error, 'error');
                    },
                    complete: function() {
                        $this.prop('disabled', false);
                    }
                });
            });
        },

        // Quick View Modal
        quickView: function() {
            $(document).on('click', '.quick-view-btn', function(e) {
                e.preventDefault();
                
                const productId = $(this).data('product-id');
                
                // Create modal
                const $modal = $('<div class="quick-view-modal" role="dialog" aria-modal="true" aria-labelledby="quick-view-title">');
                const $modalContent = $('<div class="quick-view-content">');
                const $closeBtn = $('<button class="modal-close" aria-label="Close"><i class="fas fa-times"></i></button>');
                
                $modalContent.append($closeBtn);
                $modalContent.append('<div class="modal-loading"><i class="fas fa-spinner fa-spin"></i> ' + styleetmode_ajax.strings.loading + '</div>');
                $modal.append($modalContent);
                
                $('body').append($modal);
                
                // Show modal
                setTimeout(function() {
                    $modal.addClass('active');
                }, 10);
                
                // Load product content via AJAX (implement based on your needs)
                // This is a placeholder - you would implement the actual quick view loading
                setTimeout(function() {
                    $modalContent.find('.modal-loading').html('<p>Quick view content would be loaded here via AJAX.</p>');
                }, 1000);
                
                // Close modal
                $modal.on('click', '.modal-close, .quick-view-modal', function(e) {
                    if (e.target === this) {
                        $modal.removeClass('active');
                        setTimeout(function() {
                            $modal.remove();
                        }, 300);
                    }
                });
            });
        },

        // Shop Filters
        shopFilters: function() {
            const $filterToggle = $('#filter-toggle');
            const $sidebar = $('#shop-sidebar');
            const $sidebarClose = $('#sidebar-close');

            $filterToggle.on('click', function() {
                $sidebar.addClass('active');
                $('body').addClass('filters-open');
            });

            $sidebarClose.on('click', function() {
                $sidebar.removeClass('active');
                $('body').removeClass('filters-open');
            });

            // Close on outside click (mobile)
            $(document).on('click', function(e) {
                if (window.innerWidth <= 768 && 
                    !$filterToggle.is(e.target) && 
                    !$sidebar.is(e.target) && 
                    $sidebar.has(e.target).length === 0) {
                    $sidebar.removeClass('active');
                    $('body').removeClass('filters-open');
                }
            });
        },

        // View Toggle (Grid/List)
        viewToggle: function() {
            $('.view-btn').on('click', function() {
                const view = $(this).data('view');
                const $container = $('#products-container');
                
                $('.view-btn').removeClass('active');
                $(this).addClass('active');
                
                $container.removeClass('grid-view list-view').addClass(view + '-view');
                
                // Store preference
                localStorage.setItem('styleetmode_view_preference', view);
            });

            // Load saved preference
            const savedView = localStorage.getItem('styleetmode_view_preference');
            if (savedView) {
                $(`[data-view="${savedView}"]`).click();
            }
        },

        // Product Actions (Add to Cart)
        productActions: function() {
            // Enhanced add to cart
            $(document).on('click', '.add_to_cart_button', function() {
                const $this = $(this);
                const originalText = $this.html();
                
                // Show loading state
                $this.html('<i class="fas fa-spinner fa-spin"></i> ' + styleetmode_ajax.strings.loading);
                
                // The WooCommerce AJAX will handle the rest
                $(document.body).on('added_to_cart', function() {
                    StyleetModeTheme.showNotification(styleetmode_ajax.strings.added_to_cart, 'success');
                });
            });
        },

        // Newsletter Signup
        newsletterSignup: function() {
            $('#newsletter-form').on('submit', function(e) {
                e.preventDefault();
                
                const $form = $(this);
                const email = $form.find('input[name="newsletter_email"]').val();
                const $button = $form.find('button[type="submit"]');
                const originalHtml = $button.html();
                
                // Show loading state
                $button.html('<i class="fas fa-spinner fa-spin"></i> ' + 
                    (document.documentElement.lang === 'fr' ? 'Envoi...' : 'Sending...')).prop('disabled', true);
                
                $.ajax({
                    url: styleetmode_ajax.ajax_url,
                    type: 'POST',
                    data: {
                        action: 'newsletter_signup',
                        email: email,
                        nonce: styleetmode_ajax.nonce
                    },
                    success: function(response) {
                        if (response.success) {
                            StyleetModeTheme.showNotification(response.data.message, 'success');
                            $form[0].reset();
                        } else {
                            StyleetModeTheme.showNotification(response.data.message, 'error');
                        }
                    },
                    error: function() {
                        StyleetModeTheme.showNotification(styleetmode_ajax.strings.error, 'error');
                    },
                    complete: function() {
                        $button.html(originalHtml).prop('disabled', false);
                    }
                });
            });
        },

        // Header Scroll Effect
        headerScroll: function() {
            let lastScrollTop = 0;
            const $header = $('.site-header');
            
            $(window).scroll(function() {
                const scrollTop = $(this).scrollTop();
                
                if (scrollTop > 100) {
                    $header.addClass('scrolled');
                } else {
                    $header.removeClass('scrolled');
                }
                
                lastScrollTop = scrollTop <= 0 ? 0 : scrollTop;
            });
        },

        // Lazy Loading for Images
        lazyLoading: function() {
            if ('IntersectionObserver' in window) {
                const imageObserver = new IntersectionObserver(function(entries, observer) {
                    entries.forEach(function(entry) {
                        if (entry.isIntersecting) {
                            const img = entry.target;
                            img.src = img.dataset.src;
                            img.classList.add('loaded');
                            imageObserver.unobserve(img);
                        }
                    });
                });

                document.querySelectorAll('img[data-src]').forEach(function(img) {
                    imageObserver.observe(img);
                });
            }
        },

        // Smooth Scroll for Anchor Links
        smoothScroll: function() {
            $('a[href*="#"]:not([href="#"])').on('click', function() {
                if (location.pathname.replace(/^\//, '') === this.pathname.replace(/^\//, '') && 
                    location.hostname === this.hostname) {
                    
                    let target = $(this.hash);
                    target = target.length ? target : $('[name=' + this.hash.slice(1) + ']');
                    
                    if (target.length) {
                        $('html, body').animate({
                            scrollTop: target.offset().top - 80
                        }, 1000);
                        return false;
                    }
                }
            });
        },

        // Accessibility Improvements
        accessibility: function() {
            // Trap focus in modals
            $(document).on('keydown', '.modal.active', function(e) {
                if (e.key === 'Tab') {
                    const $modal = $(this);
                    const $focusableElements = $modal.find('button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])');
                    const $firstElement = $focusableElements.first();
                    const $lastElement = $focusableElements.last();

                    if (e.shiftKey) {
                        if (document.activeElement === $firstElement[0]) {
                            $lastElement.focus();
                            e.preventDefault();
                        }
                    } else {
                        if (document.activeElement === $lastElement[0]) {
                            $firstElement.focus();
                            e.preventDefault();
                        }
                    }
                }
            });

            // Skip links functionality
            $('.skip-link').on('click', function() {
                const target = $(this.getAttribute('href'));
                if (target.length) {
                    target.attr('tabindex', -1).focus();
                }
            });
        },

        // Notification System
        showNotification: function(message, type) {
            type = type || 'info';
            
            const $notification = $(`
                <div class="theme-notification ${type}" role="alert">
                    <div class="notification-content">
                        <span class="notification-message">${message}</span>
                        <button class="notification-close" aria-label="Close notification">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            `);
            
            $('body').append($notification);
            
            // Show notification
            setTimeout(function() {
                $notification.addClass('show');
            }, 100);
            
            // Auto hide after 5 seconds
            setTimeout(function() {
                $notification.removeClass('show');
                setTimeout(function() {
                    $notification.remove();
                }, 300);
            }, 5000);
            
            // Manual close
            $notification.on('click', '.notification-close', function() {
                $notification.removeClass('show');
                setTimeout(function() {
                    $notification.remove();
                }, 300);
            });
        }
    };

    // Initialize theme when document is ready
    $(document).ready(function() {
        StyleetModeTheme.init();
    });

    // Re-initialize on AJAX complete (for WooCommerce)
    $(document).ajaxComplete(function() {
        StyleetModeTheme.lazyLoading();
    });

})(jQuery);

// Vanilla JS for critical functionality (no jQuery dependency)
document.addEventListener('DOMContentLoaded', function() {
    
    // Critical performance improvements
    
    // Preload hover images
    const productCards = document.querySelectorAll('.product-card');
    productCards.forEach(function(card) {
        const hoverImg = card.querySelector('.product-hover-image');
        if (hoverImg) {
            const img = new Image();
            img.src = hoverImg.src;
        }
    });
    
    // Progressive image loading
    if ('loading' in HTMLImageElement.prototype) {
        const images = document.querySelectorAll('img[loading="lazy"]');
        images.forEach(img => {
            img.src = img.dataset.src || img.src;
        });
    }
    
    // Service Worker registration (if available)
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', function() {
            navigator.serviceWorker.register('/sw.js')
                .then(function(registration) {
                    console.log('SW registered: ', registration);
                })
                .catch(function(registrationError) {
                    console.log('SW registration failed: ', registrationError);
                });
        });
    }
});