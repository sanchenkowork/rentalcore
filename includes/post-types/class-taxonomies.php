<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class RentalCore_Taxonomies {
    
    public function __construct() {
        add_action('init', array($this, 'register_taxonomies'));
    }
    
    public function register_taxonomies() {
        $taxonomies = array(
            'rc_property_location' => array(
                'labels' => array(
                    'name' => 'Locations',
                    'singular_name' => 'Location'
                ),
                'hierarchical' => true,
                'show_admin_column' => true,
                'post_types' => array('rental_property', 'sale_property')
            ),
            'rc_property_type' => array(
                'labels' => array(
                    'name' => 'Property Types',
                    'singular_name' => 'Property Type'
                ),
                'hierarchical' => false,
                'show_admin_column' => true,
                'post_types' => array('rental_property', 'sale_property')
            )
        );
        
        foreach ($taxonomies as $taxonomy => $args) {
            register_taxonomy($taxonomy, $args['post_types'], array(
                'labels' => $args['labels'],
                'hierarchical' => $args['hierarchical'],
                'show_admin_column' => $args['show_admin_column']
            ));
        }
    }
}