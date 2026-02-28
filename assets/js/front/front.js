/**
 * Rental Core Frontend JavaScript
 * Common functions for all frontend pages
 */

jQuery(document).ready(function($) {
    'use strict';
    
    // Common utility functions
    const RentalCoreFront = {
        
        /**
         * Initialize common frontend features
         */
        init: function() {
            this.bindEvents();
            this.setupAjax();
        },
        
        /**
         * Bind common event handlers
         */
        bindEvents: function() {
            // Price formatting
            $('.rc-price').each(function() {
                RentalCoreFront.formatPrice($(this));
            });
            
            // Smooth scrolling for internal links
            $('a[href^="#"]').on('click', function(e) {
                RentalCoreFront.smoothScroll(this, e);
            });
        },
        
        /**
         * Setup AJAX security
         */
        setupAjax: function() {
            // Add AJAX nonce to all AJAX requests
            $.ajaxSetup({
                beforeSend: function(xhr) {
                    if (typeof rentalCoreAjax !== 'undefined') {
                        xhr.setRequestHeader('X-WP-Nonce', rentalCoreAjax.nonce);
                    }
                }
            });
        },
        
        /**
         * Format price display
         */
        formatPrice: function($element) {
            let price = $element.text().replace(/[^\d]/g, '');
            if (price) {
                let formatted = new Intl.NumberFormat('uk-UA').format(price);
                $element.text(formatted + ' ₴');
            }
        },
        
        /**
         * Smooth scroll to element
         */
        smoothScroll: function(link, event) {
            event.preventDefault();
            const target = $(link.getAttribute('href'));
            if (target.length) {
                $('html, body').animate({
                    scrollTop: target.offset().top - 100
                }, 800);
            }
        },
        
        /**
         * Show notification message
         */
        showNotification: function(message, type = 'success') {
            const notification = $('<div class="rc-notification rc-notification--' + type + '">' + message + '</div>');
            $('body').append(notification);
            
            notification.slideDown(300);
            setTimeout(function() {
                notification.slideUp(300, function() {
                    $(this).remove();
                });
            }, 5000);
        }
    };
    
    // Initialize frontend features
    RentalCoreFront.init();
});