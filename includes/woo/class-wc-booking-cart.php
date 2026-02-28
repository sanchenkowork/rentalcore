<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class RentalCore_WC_Booking_Cart {
    
    private $wc_booking_product;
    
    public function __construct($wc_booking_product) {
        $this->wc_booking_product = $wc_booking_product;
        
        // Cart & checkout hooks
        add_filter('woocommerce_add_cart_item_data', array($this, 'add_booking_data_to_cart'), 10, 3);
        add_filter('woocommerce_get_item_data', array($this, 'display_booking_data_in_cart'), 10, 2);
        add_action('woocommerce_before_calculate_totals', array($this, 'calculate_booking_price'), 20);
        add_action('woocommerce_checkout_create_order_line_item', array($this, 'lock_booking_price'), 10, 4);
    }

    /**
     * Cart management
     */
    public function add_booking_data_to_cart($cart_item_data, $product_id, $variation_id) {
        $product = wc_get_product($product_id);
        
        if ($product->is_type('booking') && isset($_POST['booking_data'])) {
            $booking_data = json_decode(wp_unslash($_POST['booking_data']), true);
            
            if ($booking_data && is_array($booking_data)) {
                // Sanitize all booking data
                $sanitized_booking_data = array(
                    'property_id' => absint($booking_data['property_id']),
                    'check_in' => sanitize_text_field($booking_data['check_in']),
                    'check_out' => sanitize_text_field($booking_data['check_out']),
                    'guests' => absint($booking_data['guests'])
                );
                
                // Store only essential booking data in cart
                $cart_item_data['booking_data'] = $sanitized_booking_data;
                $cart_item_data['unique_key'] = md5(microtime() . rand());
            }
        }
        
        return $cart_item_data;
    }
    
    public function calculate_booking_price($cart) {
        if (is_admin() && !defined('DOING_AJAX')) return;
        
        foreach ($cart->get_cart() as $cart_item) {
            if (isset($cart_item['booking_data'])) {
                $booking = $cart_item['booking_data'];
                $total_price = $this->wc_booking_product->calculate_booking_total(
                    $booking['property_id'], 
                    $booking['check_in'], 
                    $booking['check_out']
                );
                
                $cart_item['data']->set_price($total_price);
            }
        }
    }
    
    public function display_booking_data_in_cart($item_data, $cart_item) {
        if (isset($cart_item['booking_data'])) {
            $booking = $cart_item['booking_data'];
            
            $item_data[] = array(
                'key' => esc_html__('Check-in', 'rental-core'),
                'value' => esc_html(date('d.m.Y', strtotime($booking['check_in'])))
            );
            
            $item_data[] = array(
                'key' => esc_html__('Check-out', 'rental-core'), 
                'value' => esc_html(date('d.m.Y', strtotime($booking['check_out'])))
            );
            
            $item_data[] = array(
                'key' => esc_html__('Guests', 'rental-core'),
                'value' => esc_html($booking['guests'])
            );
        }
        
        return $item_data;
    }

    /**
     * Checkout & order management
     */
    public function lock_booking_price($item, $cart_item_key, $values, $order) {
        if (isset($values['booking_data'])) {
            $booking = $values['booking_data'];
            $total_price = $this->wc_booking_product->calculate_booking_total(
                $booking['property_id'], 
                $booking['check_in'], 
                $booking['check_out']
            );
            
            // Lock price in order
            $item->set_total($total_price);
            $item->set_subtotal($total_price);
            $item->set_subtotal_tax(0);
            $item->set_total_tax(0);
            
            // Store booking reference with sanitized data
            $item->add_meta_data('_booking_reference', sanitize_text_field(wp_generate_password(8, false)));
            $item->add_meta_data('_property_id', absint($booking['property_id']));
            $item->add_meta_data('_check_in', sanitize_text_field($booking['check_in']));
            $item->add_meta_data('_check_out', sanitize_text_field($booking['check_out']));
            $item->add_meta_data('_guests', absint($booking['guests']));
        }
    }
}