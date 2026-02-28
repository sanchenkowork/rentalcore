<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class RentalCore_Booking_System {
    
    private $table_name;
    private $availability;
    private $emails;
    
    public function __construct() {
        global $wpdb;
        $this->table_name = $wpdb->prefix . 'rental_bookings';
        
        // Инициализируем зависимости
        $this->availability = new RentalCore_Availability();
        $this->emails = new RentalCore_Booking_Emails();
        
        // Инициализируем AJAX обработчики
        new RentalCore_Booking_AJAX($this->availability, $this->emails);
        
        // Подключаем скрипты
        add_action('wp_enqueue_scripts', array($this, 'enqueue_scripts'));
    }
    
    public function enqueue_scripts() {
        wp_enqueue_script('jquery');
        
        wp_enqueue_style('rental-core-main', RENTAL_CORE_URL . 'assets/css/main.css', array(), '1.0.0');
        wp_enqueue_style('rental-core-responsive', RENTAL_CORE_URL . 'assets/css/responsive.css', array('rental-core-main'), '1.0.0', 'screen and (max-width: 1200px)');
        
        // WooCommerce стили только если WooCommerce активен
        if (class_exists('WooCommerce') && (is_cart() || is_checkout())) {
            wp_enqueue_style('rental-core-woocommerce', RENTAL_CORE_URL . 'assets/css/woocommerce.css', array('woocommerce-general', 'rental-core-main'), '1.0.0');
        }
    }
    
    public function create_booking($property_id, $check_in, $check_out, $guest_info = array()) {
        global $wpdb;
        
        if (!$this->availability->check_availability($property_id, $check_in, $check_out)) {
            return new WP_Error('unavailable', 'Selected dates are not available');
        }
        
        $total_price = $this->availability->calculate_price($property_id, $check_in, $check_out);
        $user_id = get_current_user_id();
        
        $result = $wpdb->insert(
            $this->table_name,
            array(
                'property_id' => $property_id,
                'user_id' => $user_id,
                'check_in_date' => $check_in,
                'check_out_date' => $check_out,
                'total_price' => $total_price,
                'status' => 'pending',
                'guest_info' => maybe_serialize($guest_info),
                'created_at' => current_time('mysql')
            ),
            array('%d', '%d', '%s', '%s', '%f', '%s', '%s', '%s')
        );
        
        if ($result) {
            $booking_id = $wpdb->insert_id;
            // Отправляем уведомление о бронировании
            $this->emails->send_booking_notification($booking_id, $guest_info);
            return $booking_id;
        }
        
        return new WP_Error('db_error', 'Could not create booking');
    }
}