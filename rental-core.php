<?php
/**
 * Plugin Name: RentalCore
 * Plugin URI: https://example.com/rentalcore
 * Description: Apartment rental and sale management system for Ukraine
 * Version: 1.0.0
 * Author: Your Name
 * Author URI: https://example.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: rental-core
 * Domain Path: /languages
 * Requires PHP: 7.4
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Plugin constants
define('RENTAL_CORE_PATH', plugin_dir_path(__FILE__));
define('RENTAL_CORE_URL', plugin_dir_url(__FILE__));

// Check PHP version
if (version_compare(PHP_VERSION, '7.4', '<')) {
    add_action('admin_notices', function() {
        echo '<div class="error"><p>' . esc_html__('RentalCore requires PHP 7.4 or higher. Current version: ', 'rental-core') . esc_html(PHP_VERSION) . '</p></div>';
    });
    return;
}

// Prevent class duplication
if (!class_exists('RentalCore')) {

class RentalCore {
        
    public function __construct() {
        add_action('plugins_loaded', array($this, 'init'));
        add_action('woocommerce_loaded', array($this, 'load_woocommerce_integration'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_styles'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_frontend_scripts'));
        register_activation_hook(__FILE__, array($this, 'activate'));
        register_deactivation_hook(__FILE__, array($this, 'deactivate'));

          // Добавьте этот хук для body класса
        add_filter('body_class', array($this, 'add_body_class'));
    }

    // Добавьте этот метод в класс RentalCore
    public function add_body_class($classes) {
        // Просто добавляем основной класс плагина на всех страницах
        $classes[] = 'rental-core-plugin';
        return $classes;
    }
    
    /**
     * Enqueue admin styles and scripts
     */
    public function enqueue_admin_styles($hook) {
        if (in_array($hook, array('post.php', 'post-new.php'))) {
            $screen = get_current_screen();
            if ($screen && in_array($screen->post_type, array('rental_property', 'sale_property'))) {
                wp_enqueue_style('rental-core-admin', RENTAL_CORE_URL . 'assets/css/admin.css', array(), '1.0.0');
                wp_enqueue_script('rental-core-admin', RENTAL_CORE_URL . 'assets/js/admin/admin.js', array('jquery'), '1.0.0', true);
            }
        }
    }
    
    /**
     * Enqueue frontend styles and scripts for gallery
     */
    public function enqueue_frontend_scripts() {
        // Основные фронтенд скрипты на всех страницах
        wp_enqueue_script(
            'rental-core-front',
            RENTAL_CORE_URL . 'assets/js/front/front.js',
            array('jquery'),
            '1.0.0',
            true
        );
        
        // WooCommerce booking скрипты на страницах аренды
        if (is_singular('rental_property')) {
            wp_enqueue_script(
                'rental-core-booking-wc',
                RENTAL_CORE_URL . 'assets/js/front/booking-wc.js',
                array('jquery', 'wc-cart-fragments'),
                '1.0.0',
                true
            );
            
            // Передаем данные в JS
            wp_localize_script('rental-core-booking-wc', 'rentalCoreAjax', array(
                'ajaxurl' => admin_url('admin-ajax.php'),
                'nonce' => wp_create_nonce('rental_core_nonce')
            ));
        }

        // Галерея только на single страницах
        if (is_singular(array('rental_property', 'sale_property'))) {
            $this->enqueue_gallery_assets();
        }
    }
    
    /**
     * Compact method to enqueue gallery assets
     */
    private function enqueue_gallery_assets() {
        // CSS files
        $styles = array(
            'rc-swiper' => array('js/swiper/swiper-bundle.min.css', '11.0.5'),
            'rc-photoswipe' => array('js/photoswipe/photoswipe.css', '5.4.3'),
            'rental-core-main' => array('css/main.css', '1.0.0'),
        );
        
        foreach ($styles as $handle => $data) {
            wp_enqueue_style($handle, RENTAL_CORE_URL . 'assets/' . $data[0], array(), $data[1]);
        }
        
        // JS files - ПРАВИЛЬНЫЕ ПУТИ И ЗАВИСИМОСТИ
        $scripts = array(
            'rc-swiper' => array('js/swiper/swiper-bundle.min.js', array(), '11.0.5'),
            'rc-photoswipe' => array('js/photoswipe/photoswipe.umd.min.js', array(), '5.4.3'),
            'rc-photoswipe-lightbox' => array('js/photoswipe/photoswipe-lightbox.umd.min.js', array('rc-photoswipe'), '5.4.3'),
            'rental-core-gallery' => array('js/front/single-gallery.js', array('rc-swiper', 'rc-photoswipe', 'rc-photoswipe-lightbox'), '1.0.0')
        );
        
        foreach ($scripts as $handle => $data) {
            wp_enqueue_script($handle, RENTAL_CORE_URL . 'assets/' . $data[0], $data[1], $data[2], true);
        }
    }
    
    private function create_wc_booking_product() {
        if (class_exists('RentalCore_WC_Booking_Product') && class_exists('WooCommerce')) {
            new RentalCore_WC_Booking_Product();
        }
    }
    
    public function init() {
        $this->load_dependencies();
        $this->create_cpt_manager();
        $this->create_booking_system();
        $this->create_shortcodes();
        $this->create_search_handler();
        $this->create_search_shortcodes();
        $this->create_admin_panel();
        $this->create_wc_booking_product();
    }

    private function create_admin_panel() {
        if (class_exists('RentalCore_Admin_Panel')) {
            new RentalCore_Admin_Panel();
        }
    }
    
    private function load_dependencies() {
        $files = array(
            // Post Types & Taxonomies
            'post-types/class-cpt-manager.php',
            'post-types/class-taxonomies.php',
            
            // Meta Boxes
            'post-types/meta/class-meta-base.php',
            'post-types/meta/class-meta-manager.php',
            'post-types/meta/class-rental-meta.php',
            'post-types/meta/class-sale-meta.php',
            
            // Templates & Gallery
            'post-types/templates/class-template-loader.php',
            'post-types/templates/class-template-helper.php',
            'post-types/templates/class-gallery-handler.php',
            
            // Admin
            'admin/class-admin-panel.php',
            
        // Bookings - НОВЫЕ ПУТИ
        'bookings/class-booking-system.php',
        'bookings/class-booking-availability.php',
        'bookings/class-booking-ajax.php',
        'bookings/class-booking-email.php',
            
            // WooCommerce
        'woo/class-wc-integration.php',
        'woo/class-wc-booking-admin.php',      // ← ПЕРВЫМ должен загружаться
        'woo/class-wc-booking-cart.php',       // ← ВТОРЫМ
        'woo/class-wc-booking-ajax.php',       // ← ТРЕТЬИМ  
        'woo/class-wc-booking-product.php',    // ← ПОСЛЕДНИМ (использует предыдущие классы)
            
            // Shortcodes
            'class-shortcodes.php',
            'class-search-shortcodes.php',
            
            // Search
            'class-search-handler.php'
        );
        
        foreach ($files as $file) {
            $file_path = RENTAL_CORE_PATH . 'includes/' . $file;
            if (file_exists($file_path)) {
                require_once $file_path;
            } else {
                error_log("RentalCore: File not found - " . $file_path);
            }
        }
    }

    private function create_search_handler() {
        if (class_exists('RentalCore_Search_Handler')) {
            new RentalCore_Search_Handler();
        }
    }

    private function create_search_shortcodes() {
        if (class_exists('RentalCore_Search_Shortcodes')) {
            new RentalCore_Search_Shortcodes();
        }
    }
    
    private function create_cpt_manager() {
        // CPT Manager
        if (class_exists('RentalCore_CPT_Manager')) {
            new RentalCore_CPT_Manager();
        }

        // Taxonomies ← ДОБАВЬ ЭТОТ БЛОК
        if (class_exists('RentalCore_Taxonomies')) {
            new RentalCore_Taxonomies();
        }
        
        // Template Loader
        if (class_exists('RentalCore_Template_Loader')) {
            new RentalCore_Template_Loader();
        }
        
        // Meta Managers
        if (class_exists('RentalCore_Meta_Manager')) {
            new RentalCore_Meta_Manager();
        }
        if (class_exists('RentalCore_Rental_Meta')) {
            new RentalCore_Rental_Meta();
        }
        if (class_exists('RentalCore_Sale_Meta')) {
            new RentalCore_Sale_Meta();
        }
        
        // Template Helpers
        if (class_exists('RentalCore_Template_Helper')) {
            // Static class, no instantiation needed
        }
        if (class_exists('RentalCore_Gallery_Handler')) {
            // Static class, no instantiation needed
        }
    }
    
private function create_booking_system() {
    if (class_exists('RentalCore_Booking_System')) {
        new RentalCore_Booking_System();
    }
    
    // Теперь нужно также инициализировать остальные классы бронирований
    if (class_exists('RentalCore_Availability')) {
        // Availability инициализируется через Booking_System, но можно создать экземпляр если нужно
    }
    
    if (class_exists('RentalCore_Booking_AJAX')) {
        // AJAX класс инициализируется через Booking_System
    }
    
    if (class_exists('RentalCore_Booking_Emails')) {
        // Emails класс инициализируется через Booking_System
    }
}

    private function create_shortcodes() {
        if (class_exists('RentalCore_Shortcodes')) {
            new RentalCore_Shortcodes();
        }
    }
    
    public function load_woocommerce_integration() {
        if (class_exists('WooCommerce')) {
            if (class_exists('RentalCore_WooCommerce_Integration')) {
                new RentalCore_WooCommerce_Integration();
            }
            if (class_exists('RentalCore_Payment_Handler')) {
                new RentalCore_Payment_Handler();
            }
        }
    }
    
    public function activate() {
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'rental_bookings';
        
        $sql = "CREATE TABLE $table_name (
            booking_id BIGINT(20) NOT NULL AUTO_INCREMENT,
            property_id BIGINT(20) NOT NULL,
            user_id BIGINT(20) NOT NULL,
            check_in_date DATE NOT NULL,
            check_out_date DATE NOT NULL,
            total_price DECIMAL(10,2) NOT NULL,
            status VARCHAR(20) DEFAULT 'pending',
            woo_order_id BIGINT(20),
            guest_info TEXT,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (booking_id),
            KEY property_id (property_id),
            KEY check_in_date (check_in_date),
            KEY status (status)
        ) {$wpdb->get_charset_collate()};";
        
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);
        
        flush_rewrite_rules();
    }
    
    public function deactivate() {
        flush_rewrite_rules();
    }
}

// Initialize the plugin
new RentalCore();
}