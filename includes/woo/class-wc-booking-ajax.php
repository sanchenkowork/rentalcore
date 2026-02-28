<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class RentalCore_WC_Booking_AJAX {
    
    private $wc_booking_product;
    
    public function __construct($wc_booking_product) {
        $this->wc_booking_product = $wc_booking_product;
        
        // AJAX handlers
        add_action('wp_ajax_add_booking_to_cart', array($this, 'ajax_add_booking_to_cart'));
        add_action('wp_ajax_nopriv_add_booking_to_cart', array($this, 'ajax_add_booking_to_cart'));
        add_action('wp_ajax_calculate_booking_price', array($this, 'ajax_calculate_booking_price'));
        add_action('wp_ajax_nopriv_calculate_booking_price', array($this, 'ajax_calculate_booking_price'));
    }

    /**
     * AJAX handlers
     */
    public function ajax_add_booking_to_cart() {
        check_ajax_referer('rental_core_nonce', 'nonce');
        
        $product_id = absint($_POST['product_id']);
        $booking_data = json_decode(wp_unslash($_POST['booking_data']), true);
        
        if (!$product_id || !$booking_data || !is_array($booking_data)) {
            wp_send_json_error('Invalid data');
        }

        // Sanitize booking data
        $sanitized_booking_data = array(
            'property_id' => absint($booking_data['property_id']),
            'check_in' => sanitize_text_field($booking_data['check_in']),
            'check_out' => sanitize_text_field($booking_data['check_out']),
            'guests' => absint($booking_data['guests']),
            'guest_name' => isset($booking_data['guest_name']) ? sanitize_text_field($booking_data['guest_name']) : '',
            'guest_phone' => isset($booking_data['guest_phone']) ? sanitize_text_field($booking_data['guest_phone']) : '',
            'guest_email' => isset($booking_data['guest_email']) ? sanitize_email($booking_data['guest_email']) : '',
            'guest_message' => isset($booking_data['guest_message']) ? sanitize_textarea_field($booking_data['guest_message']) : ''
        );

        // Calculate price
        $total_price = $this->wc_booking_product->calculate_booking_total(
            $sanitized_booking_data['property_id'], 
            $sanitized_booking_data['check_in'], 
            $sanitized_booking_data['check_out']
        );
        
        // Prepare cart data
        $cart_item_data = array(
            'booking_data' => array(
                'property_id' => $sanitized_booking_data['property_id'],
                'check_in' => $sanitized_booking_data['check_in'],
                'check_out' => $sanitized_booking_data['check_out'],
                'guests' => $sanitized_booking_data['guests']
            )
        );
        
        // Add to cart
        $cart_item_key = WC()->cart->add_to_cart($product_id, 1, 0, array(), $cart_item_data);
        
        if ($cart_item_key) {
            // Send notification with sanitized data
            $this->send_booking_notification($sanitized_booking_data);
            wp_send_json_success(array('cart_url' => esc_url(wc_get_cart_url())));
        } else {
            wp_send_json_error('Could not add to cart');
        }
    }
    
    public function ajax_calculate_booking_price() {
        check_ajax_referer('rental_core_nonce', 'nonce');
        
        $property_id = absint($_POST['property_id']);
        $check_in = sanitize_text_field($_POST['check_in']);
        $check_out = sanitize_text_field($_POST['check_out']);
        
        if (!$property_id || !$check_in || !$check_out) {
            wp_send_json_error('Invalid data');
        }
        
        $total_price = $this->wc_booking_product->calculate_booking_total($property_id, $check_in, $check_out);
        $nights = $this->wc_booking_product->calculate_nights($check_in, $check_out);
        
        wp_send_json_success(array(
            'price_formatted' => esc_html(number_format($total_price, 0, ',', ' ') . ' ₴'),
            'nights' => absint($nights)
        ));
    }

    /**
     * Notifications
     */
    private function send_booking_notification($booking_data) {
        $to = sanitize_email(get_option('admin_email'));
        $property_title = esc_html(get_the_title($booking_data['property_id']));
        $property_link = esc_url(get_permalink($booking_data['property_id']));
        
        $message = "
        New booking request:
        
        Property: {$property_title}
        Link: {$property_link}
        
        Dates: " . esc_html(date('d.m.Y', strtotime($booking_data['check_in']))) . " - " . esc_html(date('d.m.Y', strtotime($booking_data['check_out']))) . "
        Guests: " . absint($booking_data['guests']) . "
        
        Contact details:
        Name: " . esc_html($booking_data['guest_name']) . "
        Phone: " . esc_html($booking_data['guest_phone']) . "
        Email: " . esc_html($booking_data['guest_email']) . "
        Message: " . esc_html($booking_data['guest_message']) . "
        
        Added to WooCommerce cart.
        ";
        
        wp_mail($to, "New Booking: {$property_title}", sanitize_textarea_field($message));
    }
}