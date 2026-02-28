<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class RentalCore_Sale_Meta extends RentalCore_Meta_Base {
    
    public function __construct() {
        parent::__construct('sale_property', 'save_sale_meta');
    }
    
    public function add_meta_boxes() {
        add_meta_box(
            'sale_property_details',
            'Sale Details',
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
            'building' => 'Характеристики',
            'utilities' => 'Коммунальные услуги', 
            'additional' => 'Дополнительно'
        );
        ?>
        <div class="rental-core-meta">
            <?php $this->render_tabs_nav($tabs); ?>
            
            <!-- Basic Tab -->
            <div class="rc-tab-content active" id="basic-tab">
                <?php
                $this->render_field_group(array(
                    'name' => '_rc_sale_price',
                    'label' => 'Sale Price (UAH)',
                    'type' => 'number',
                    'step' => '0.01',
                    'placeholder' => '0.00'
                ));
                
                $this->render_field_group(array(
                    'name' => '_rc_total_area',
                    'label' => 'Total Area (m²)',
                    'type' => 'number', 
                    'step' => '0.01',
                    'placeholder' => '0.00'
                ));
                
                $this->render_field_group(array(
                    'name' => '_rc_rooms',
                    'label' => 'Rooms',
                    'type' => 'number',
                    'placeholder' => '2'
                ));
                
                $this->render_field_group(array(
                    'name' => '_rc_floor',
                    'label' => 'Floor',
                    'type' => 'number',
                    'placeholder' => '1'
                ));
                ?>
            </div>
            
            <!-- Building Characteristics Tab -->
            <div class="rc-tab-content" id="building-tab">
                <?php
                $this->render_field_group(array(
                    'name' => '_rc_building_type',
                    'label' => 'Building Type',
                    'type' => 'select',
                    'placeholder' => 'Select type',
                    'options' => array(
                        'new' => 'Новострой',
                        'secondary' => 'Вторичка'
                    )
                ));
                
                $this->render_field_group(array(
                    'name' => '_rc_condition',
                    'label' => 'Condition', 
                    'type' => 'select',
                    'placeholder' => 'Select condition',
                    'options' => array(
                        'euro' => 'Євроремонт',
                        'good' => 'Хороший стан', 
                        'needs_repair' => 'Потребує ремонту'
                    )
                ));
                
                $this->render_field_group(array(
                    'name' => '_rc_ceiling_height',
                    'label' => 'Ceiling Height (m)',
                    'type' => 'number',
                    'step' => '0.01',
                    'placeholder' => '2.50'
                ));
                
                $this->render_field_group(array(
                    'name' => '_rc_year_built',
                    'label' => 'Year Built',
                    'type' => 'number',
                    'min' => '1900',
                    'max' => date('Y'),
                    'placeholder' => '2020'
                ));
                ?>
            </div>
            
            <!-- Utilities Tab -->
            <div class="rc-tab-content" id="utilities-tab">
                <?php
                $this->render_field_group(array(
                    'name' => '_rc_heating',
                    'label' => 'Heating',
                    'type' => 'text',
                    'placeholder' => 'Центральное отопление'
                ));
                
                $this->render_field_group(array(
                    'name' => '_rc_water',
                    'label' => 'Water Supply',
                    'type' => 'text', 
                    'placeholder' => 'Центральное водоснабжение'
                ));
                
                $this->render_field_group(array(
                    'name' => '_rc_electricity',
                    'label' => 'Electricity',
                    'type' => 'text',
                    'placeholder' => '220V'
                ));
                ?>
            </div>
            
            <!-- Additional Tab -->
            <div class="rc-tab-content" id="additional-tab">
                <?php
                $this->render_field_group(array(
                    'name' => '_rc_balcony',
                    'label' => 'Balcony',
                    'type' => 'select',
                    'placeholder' => 'Select option',
                    'options' => array(
                        'yes' => 'Є балкон/лоджія',
                        'no' => 'Немає балкона'
                    )
                ));
                
                $this->render_field_group(array(
                    'name' => '_rc_furniture',
                    'label' => 'Furniture',
                    'type' => 'select',
                    'placeholder' => 'Select option', 
                    'options' => array(
                        'furnished' => 'З меблями',
                        'unfurnished' => 'Без меблів',
                        'partial' => 'Частково мебльована'
                    )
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
            '_rc_sale_price', '_rc_total_area', '_rc_rooms', '_rc_floor',
            '_rc_building_type', '_rc_condition', '_rc_ceiling_height', '_rc_year_built',
            '_rc_heating', '_rc_water', '_rc_electricity', '_rc_balcony', '_rc_furniture'
        );
        
        $this->save_meta_fields($post_id, $fields);
    }
}