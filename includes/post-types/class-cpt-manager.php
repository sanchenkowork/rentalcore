<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class RentalCore_CPT_Manager {
    
    public function __construct() {
        add_action('init', array($this, 'register_custom_post_types'));
    }
    
    public function register_custom_post_types() {
        $post_types = array(
            'rental_property' => array(
                'labels' => array(
                    'name' => 'Rental Properties',
                    'singular_name' => 'Rental Property'
                ),
                'public' => true,
                'has_archive' => true,
                'supports' => array('title', 'editor', 'thumbnail'),
                'menu_icon' => 'dashicons-building'
            ),
            'sale_property' => array(
                'labels' => array(
                    'name' => 'Sale Properties', 
                    'singular_name' => 'Sale Property'
                ),
                'public' => true,
                'has_archive' => true,
                'supports' => array('title', 'editor', 'thumbnail'),
                'menu_icon' => 'dashicons-admin-home'
            )
        );
        
        foreach ($post_types as $post_type => $args) {
            register_post_type($post_type, $args);
        }
    }
}