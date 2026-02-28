<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class RentalCore_WC_Booking_Admin {
    
    public function __construct() {
        // Admin product fields
        add_action('woocommerce_product_options_general_product_data', array($this, 'booking_product_custom_fields'));
        add_action('woocommerce_process_product_meta', array($this, 'save_booking_product_fields'));
        add_filter('woocommerce_product_data_tabs', array($this, 'hide_product_data_tabs'));
        add_filter('woocommerce_is_sold_individually', array($this, 'sold_individually'), 10, 2);
    }

    /**
     * Admin product management
     */
    public function booking_product_custom_fields() {
        global $product_object;
        
        if ($product_object && 'booking' === $product_object->get_type()) {
            echo '<div class="options_group">';
            woocommerce_wp_select(array(
                'id' => '_linked_property_id',
                'label' => esc_html__('Linked Property', 'rental-core'),
                'options' => $this->get_rental_properties_options()
            ));
            echo '</div>';
        }
    }
    
    public function save_booking_product_fields($product_id) {
        $product = wc_get_product($product_id);
        
        if ($product->is_type('booking') && isset($_POST['_linked_property_id'])) {
            $linked_property_id = absint($_POST['_linked_property_id']);
            $product->update_meta_data('_linked_property_id', $linked_property_id);
            $product->save();
        }
    }
    
    public function hide_product_data_tabs($tabs) {
        global $post;
        
        if ($post && 'booking' === wc_get_product($post->ID)->get_type()) {
            unset($tabs['inventory'], $tabs['shipping'], $tabs['linked_product'], $tabs['attribute'], $tabs['variations']);
        }
        
        return $tabs;
    }
    
    public function sold_individually($individually, $product) {
        return $product->get_type() === 'booking' ? true : $individually;
    }
    
    private function get_rental_properties_options() {
        $properties = get_posts(array(
            'post_type' => 'rental_property',
            'posts_per_page' => -1,
            'post_status' => 'publish'
        ));
        
        $options = array('' => esc_html__('Select Property', 'rental-core'));
        foreach ($properties as $property) {
            $options[absint($property->ID)] = esc_html($property->post_title);
        }
        
        return $options;
    }
}