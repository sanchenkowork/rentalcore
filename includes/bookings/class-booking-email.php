<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class RentalCore_Booking_Emails {
    
    public function send_booking_notification($booking_id, $guest_info) {
        $to = get_option('admin_email');
        $subject = 'Новое бронирование квартиры #' . absint($booking_id);
        
        $name = sanitize_text_field($guest_info['name'] ?? '');
        $email = sanitize_email($guest_info['email'] ?? '');
        $phone = sanitize_text_field($guest_info['phone'] ?? '');
        $guests = absint($guest_info['guests'] ?? 0);
        $message_text = sanitize_textarea_field($guest_info['message'] ?? '');
        
        $message = sprintf(
            "Новое бронирование на сайте:\n\n" .
            "ID бронирования: %d\n" .
            "Имя: %s\n" .
            "Email: %s\n" .
            "Телефон: %s\n" .
            "Гостей: %d\n" .
            "Сообщение: %s\n\n" .
            "Для просмотра деталей перейдите в админ-панель.",
            absint($booking_id),
            $name,
            $email,
            $phone,
            $guests,
            $message_text
        );
        
        wp_mail($to, $subject, $message);
    }
    
    public function send_contact_notification($property_id, $name, $phone, $email, $message) {
        $to = get_option('admin_email');
        $property_id = absint($property_id);
        $property_title = get_the_title($property_id);
        $subject = 'Запрос по недвижимости: ' . sanitize_text_field($property_title);
        
        $name = sanitize_text_field($name);
        $phone = sanitize_text_field($phone);
        $email = sanitize_email($email);
        $message_text = sanitize_textarea_field($message);
        $property_link = esc_url(get_permalink($property_id));
        
        $email_body = sprintf(
            "Новый запрос по недвижимости:\n\n" .
            "Объект: %s\n" .
            "Имя: %s\n" .
            "Телефон: %s\n" .
            "Email: %s\n" .
            "Сообщение: %s\n\n" .
            "Ссылка на объект: %s",
            sanitize_text_field($property_title),
            $name,
            $phone,
            $email,
            $message_text,
            $property_link
        );
        
        wp_mail($to, $subject, $email_body);
    }
}