<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class RentalCore_Booking_AJAX {
    
    private $availability;
    private $emails;
    
    public function __construct($availability, $emails) {
        $this->availability = $availability;
        $this->emails = $emails;
        
        // AJAX для проверки доступности
        add_action('wp_ajax_check_availability', array($this, 'ajax_check_availability'));
        add_action('wp_ajax_nopriv_check_availability', array($this, 'ajax_check_availability'));
        
        // AJAX для контактной формы продаж
        add_action('wp_ajax_send_contact_request', array($this, 'ajax_send_contact_request'));
        add_action('wp_ajax_nopriv_send_contact_request', array($this, 'ajax_send_contact_request'));
    }
    
    public function ajax_check_availability() {
        check_ajax_referer('rental_core_nonce', 'nonce');
        
        $property_id = intval($_POST['property_id']);
        $check_in = sanitize_text_field($_POST['check_in']);
        $check_out = sanitize_text_field($_POST['check_out']);
        
        $available = $this->availability->check_availability($property_id, $check_in, $check_out);
        $price = $this->availability->calculate_price($property_id, $check_in, $check_out);
        
        wp_send_json_success(array(
            'available' => $available,
            'total_price' => $price,
            'price_formatted' => number_format($price, 0, ',', ' ') . ' ₴'
        ));
    }
    
    public function ajax_send_contact_request() {
        check_ajax_referer('rental_core_nonce', 'nonce');
        
        $property_id = intval($_POST['property_id']);
        $name = sanitize_text_field($_POST['name']);
        $phone = sanitize_text_field($_POST['phone']);
        $email = sanitize_email($_POST['email']);
        $message = sanitize_textarea_field($_POST['message']);
        
        // Валидация
        if (empty($name) || empty($phone) || empty($email)) {
            wp_send_json_error('Пожалуйста, заполните все обязательные поля');
        }
        
        // Отправляем email
        $this->emails->send_contact_notification($property_id, $name, $phone, $email, $message);
        
        wp_send_json_success('Запрос успешно отправлен! Мы свяжемся с вами в ближайшее время.');
    }
}