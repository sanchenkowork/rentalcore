<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class RentalCore_WooCommerce_Integration {
    
    public function __construct() {
        add_action('woocommerce_checkout_create_order_line_item', array($this, 'add_booking_data_to_order'), 10, 4);
        add_action('woocommerce_checkout_order_processed', array($this, 'create_booking_from_order'), 10, 3);
    }
    
    public function add_booking_data_to_order($item, $cart_item_key, $values, $order) {
        if (isset($values['booking_data'])) {
            $booking_data = $values['booking_data'];
            
            // Основные данные бронирования
            $item->add_meta_data('_property_id', $booking_data['property_id']);
            $item->add_meta_data('_check_in', $booking_data['check_in']);
            $item->add_meta_data('_check_out', $booking_data['check_out']);
            $item->add_meta_data('_guests', $booking_data['guests']);
            
            // Контактные данные из формы
            $item->add_meta_data('_guest_name', $booking_data['guest_name']);
            $item->add_meta_data('_guest_phone', $booking_data['guest_phone']);
            $item->add_meta_data('_guest_email', $booking_data['guest_email']);
            $item->add_meta_data('_guest_message', $booking_data['guest_message']);
        }
    }
    
    public function create_booking_from_order($order_id, $posted_data, $order) {
        foreach ($order->get_items() as $item) {
            $property_id = $item->get_meta('_property_id');
            
            if ($property_id) {
                // Используем данные из формы (не из WooCommerce)
                $guest_info = array(
                    'name' => $item->get_meta('_guest_name'),
                    'email' => $item->get_meta('_guest_email'),
                    'phone' => $item->get_meta('_guest_phone'),
                    'message' => $item->get_meta('_guest_message'),
                    'guests' => $item->get_meta('_guests'),
                    'order_id' => $order_id
                );
                
                // Создаем бронирование в системе
                if (class_exists('RentalCore_Booking_System')) {
                    $booking_system = new RentalCore_Booking_System();
                    $booking_id = $booking_system->create_booking(
                        $property_id, 
                        $item->get_meta('_check_in'), 
                        $item->get_meta('_check_out'), 
                        $guest_info
                    );
                    
                    // Сохраняем ID бронирования в заказе
                    if (!is_wp_error($booking_id)) {
                        $item->add_meta_data('_booking_id', $booking_id);
                        $item->save();
                        
                        // Отправляем уведомление о создании бронирования
                        $this->send_booking_confirmation($booking_id, $guest_info, $order_id);
                    }
                }
            }
        }
    }
    
    /**
     * Отправка подтверждения бронирования
     */
    private function send_booking_confirmation($booking_id, $guest_info, $order_id) {
        $to = $guest_info['email'];
        $subject = 'Подтверждение бронирования #' . $booking_id;
        
        $message = "
        Ваше бронирование подтверждено!
        
        Номер бронирования: {$booking_id}
        Номер заказа: {$order_id}
        
        Даты: {$guest_info['check_in']} - {$guest_info['check_out']}
        Гостей: {$guest_info['guests']}
        
        Мы свяжемся с вами для уточнения деталей.
        
        С уважением,
        Служба бронирования
        ";
        
        wp_mail($to, $subject, $message);
        
        // Дублируем уведомление администратору
        $admin_subject = 'Новое подтвержденное бронирование #' . $booking_id;
        $admin_message = "
        Новое подтвержденное бронирование:
        
        ID бронирования: {$booking_id}
        ID заказа: {$order_id}
        
        Контактные данные:
        Имя: {$guest_info['name']}
        Телефон: {$guest_info['phone']}
        Email: {$guest_info['email']}
        
        Даты: {$guest_info['check_in']} - {$guest_info['check_out']}
        Гостей: {$guest_info['guests']}
        Сообщение: {$guest_info['message']}
        ";
        
        wp_mail(get_option('admin_email'), $admin_subject, $admin_message);
    }
}