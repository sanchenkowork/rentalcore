<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class RentalCore_Rental_Meta extends RentalCore_Meta_Base {
    
    public function __construct() {
        parent::__construct('rental_property', 'save_rental_meta');
    }
    
    public function add_meta_boxes() {
        add_meta_box(
            'rental_property_details',
            'Rental Details',
            array($this, 'render_meta_box'),
            $this->post_type,
            'normal',
            'high'
        );
    }

    public function render_meta_box($post) {
        $this->render_nonce_field();
        
        $tabs = array(
            'basic' => 'Основные',
            'amenities' => 'Удобства', 
            'conditions' => 'Условия'
        );
        ?>
        <div class="rental-core-meta">
            <?php $this->render_tabs_nav($tabs); ?>
            
            <!-- Basic Tab -->
            <div class="rc-tab-content active" id="basic-tab">
                <?php
                $this->render_field_group(array(
                    'name' => '_rc_price_per_night',
                    'label' => 'Price per night (UAH)',
                    'type' => 'number',
                    'step' => '0.01',
                    'placeholder' => '0.00'
                ));
                
                $this->render_field_group(array(
                    'name' => '_rc_max_guests', 
                    'label' => 'Max guests',
                    'type' => 'number',
                    'placeholder' => '2'
                ));
                
                $this->render_field_group(array(
                    'name' => '_rc_bedrooms',
                    'label' => 'Bedrooms', 
                    'type' => 'number',
                    'placeholder' => '1'
                ));
                
                $this->render_field_group(array(
                    'name' => '_rc_bathrooms',
                    'label' => 'Bathrooms',
                    'type' => 'number', 
                    'placeholder' => '1'
                ));
                ?>
            </div>
            
            <!-- Amenities Tab -->
            <div class="rc-tab-content" id="amenities-tab">
                <?php
                $this->render_field_group(array(
                    'name' => '_rc_amenities',
                    'label' => 'Amenities (comma separated)', 
                    'type' => 'textarea',
                    'placeholder' => 'Wi-Fi, TV, Air conditioning, Heating',
                    'description' => 'Перечислите удобства через запятую'
                ));
                
                $this->render_field_group(array(
                    'name' => '_rc_kitchen_equipment',
                    'label' => 'Kitchen Equipment',
                    'type' => 'textarea',
                    'placeholder' => 'Refrigerator, Oven, Microwave, Dishwasher', 
                    'description' => 'Оборудование кухни через запятую'
                ));
                
                $this->render_field_group(array(
                    'name' => '_rc_parking',
                    'label' => 'Parking',
                    'type' => 'text',
                    'placeholder' => 'Free parking',
                    'description' => 'Например: Бесплатная парковка, Платная парковка, Гараж'
                ));
                
                $this->render_field_group(array(
                    'name' => '_rc_pets_allowed',
                    'label' => 'Pets allowed',
                    'type' => 'checkbox', 
                    'placeholder' => 'Pets allowed'
                ));
                ?>
            </div>
            
            <!-- Conditions Tab -->
            <div class="rc-tab-content" id="conditions-tab">
                <?php
                $this->render_field_group(array(
                    'name' => '_rc_min_stay',
                    'label' => 'Minimum stay (nights)',
                    'type' => 'number',
                    'min' => '1',
                    'placeholder' => '1'
                ));
                
                $this->render_field_group(array(
                    'name' => '_rc_checkin_time',
                    'label' => 'Check-in time',
                    'type' => 'text',
                    'placeholder' => '14:00',
                    'description' => 'Например: 14:00, 15:00, после 12:00'
                ));
                
                $this->render_field_group(array(
                    'name' => '_rc_checkout_time', 
                    'label' => 'Check-out time',
                    'type' => 'text',
                    'placeholder' => '12:00',
                    'description' => 'Например: 12:00, 11:00, до 13:00'
                ));
                
                $this->render_field_group(array(
                    'name' => '_rc_security_deposit',
                    'label' => 'Security deposit (UAH)',
                    'type' => 'number',
                    'step' => '0.01', 
                    'placeholder' => '1000.00'
                ));
                ?>
            </div>
        </div>
        <?php
    }

    public function save_meta_boxes($post_id) {
        if (!$this->verify_nonce($post_id)) {
            return;
        }
        
        $fields = array(
            '_rc_price_per_night', '_rc_max_guests', '_rc_bedrooms', '_rc_bathrooms',
            '_rc_amenities', '_rc_kitchen_equipment', '_rc_parking',
            '_rc_min_stay', '_rc_checkin_time', '_rc_checkout_time', '_rc_security_deposit'
        );
        
        $this->save_meta_fields($post_id, $fields);
        
        // Обработка чекбокса
        $pets_allowed = isset($_POST['_rc_pets_allowed']) ? 'yes' : 'no';
        update_post_meta($post_id, '_rc_pets_allowed', $pets_allowed);
    }
}