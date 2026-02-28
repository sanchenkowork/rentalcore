<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Проверка активации WooCommerce
if (!class_exists('WooCommerce')) {
    return;
}

if (!class_exists('WC_Product_Booking')) {
    class WC_Product_Booking extends WC_Product_Simple {
        public function get_type() {
            return 'booking';
        }
        
        public function is_purchasable() {
            return true;
        }
        
        public function is_virtual() {
            return true;
        }
        
        public function is_in_stock() {
            return true;
        }
        
        public function is_sold_individually() {
            return true;
        }
        
        public function get_sale_price($context = 'view') {
            return '';
        }
        
        public function get_regular_price($context = 'view') {
            return '';
        }
        
        public function get_tax_status($context = 'view') {
            return 'none';
        }
        
        public function managing_stock($context = 'view') {
            return false;
        }
    }
}

class RentalCore_WC_Booking_Product {
    
    private $ajax_handler;
    private $cart_handler;
    private $admin_handler;
    
    public function __construct() {
        // Product type registration
        add_filter('product_type_selector', array($this, 'add_booking_product_type'));
        add_filter('woocommerce_product_class', array($this, 'register_booking_product_class'), 10, 2);
        
        // Initialize handlers
        $this->admin_handler = new RentalCore_WC_Booking_Admin();
        $this->cart_handler = new RentalCore_WC_Booking_Cart($this);
        $this->ajax_handler = new RentalCore_WC_Booking_AJAX($this);
    }

    /**
     * Product type registration
     */
    public function register_booking_product_class($classname, $product_type) {
        return $product_type == 'booking' ? 'WC_Product_Booking' : $classname;
    }
    
    public function add_booking_product_type($types) {
        $types['booking'] = esc_html__('Apartment Booking', 'rental-core');
        return $types;
    }

    /**
     * Product lookup
     */
    public function get_booking_product_id($property_id) {
        $products = wc_get_products(array(
            'type' => 'booking',
            'limit' => 1,
            'meta_key' => '_linked_property_id',
            'meta_value' => absint($property_id),
            'return' => 'ids'
        ));
        
        return $products ? $products[0] : 0;
    }

    /**
     * Price calculation (публичные методы для использования другими классами)
     */
    public function calculate_booking_total($property_id, $check_in, $check_out) {
        $price_per_night = get_post_meta(absint($property_id), '_rc_price_per_night', true) ?: 0;
        $nights = $this->calculate_nights($check_in, $check_out);
        return floatval($price_per_night) * intval($nights);
    }
    
    public function calculate_nights($check_in, $check_out) {
        try {
            $start = new DateTime(sanitize_text_field($check_in));
            $end = new DateTime(sanitize_text_field($check_out));
            return $end->diff($start)->days;
        } catch (Exception $e) {
            return 0;
        }
    }
}