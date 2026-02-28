<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class RentalCore_Search_Handler {
    
    public function __construct() {
        add_action('template_redirect', array($this, 'handle_search_redirect'));
    }
    
    public function handle_search_redirect() {
        if (isset($_GET['rc_search']) && !empty($_GET['rc_location'])) {
            $url = $this->build_search_url();
            wp_redirect($url);
            exit;
        }
    }
    
    private function build_search_url() {
        $params = array();
        
        $property_type = !empty($_GET['rc_type']) ? $_GET['rc_type'] : 'rental';
        $base_url = home_url('/' . $property_type . '_property/');
        
        if (!empty($_GET['rc_location'])) {
            $params['location'] = sanitize_text_field($_GET['rc_location']);
        }
        
        return $base_url . '?' . http_build_query($params);
    }
    
    public static function get_search_params() {
        return array(
            'location' => isset($_GET['location']) ? sanitize_text_field($_GET['location']) : ''
        );
    }
    
    public static function perform_search($args = array()) {
        $defaults = array(
            'posts_per_page' => 12,
            'post_status' => 'publish'
        );
        
        $params = self::get_search_params();
        
        if (is_post_type_archive('rental_property')) {
            $defaults['post_type'] = 'rental_property';
        } elseif (is_post_type_archive('sale_property')) {
            $defaults['post_type'] = 'sale_property';
        }
        
        $tax_query = array();
        
        if (!empty($params['location'])) {
            $tax_query[] = array(
                'taxonomy' => 'rc_property_location',
                'field' => 'slug',
                'terms' => $params['location']
            );
        }
        
        if (!empty($_GET['type'])) {
            $tax_query[] = array(
                'taxonomy' => 'rc_property_type',
                'field' => 'slug',
                'terms' => sanitize_text_field($_GET['type'])
            );
        }
        
        if (!empty($tax_query)) {
            $defaults['tax_query'] = $tax_query;
        }
        
        if (!empty($_GET['max_price'])) {
            $defaults['meta_query'] = array(
                array(
                    'key' => 'rc_price_per_night',
                    'value' => intval($_GET['max_price']),
                    'type' => 'NUMERIC',
                    'compare' => '<='
                )
            );
        }
        
        if (!empty($_GET['min_area'])) {
            $area_query = array(
                'key' => 'rc_property_area',
                'value' => intval($_GET['min_area']),
                'type' => 'NUMERIC',
                'compare' => '>='
            );
            
            if (isset($defaults['meta_query'])) {
                $defaults['meta_query'][] = $area_query;
            } else {
                $defaults['meta_query'] = array($area_query);
            }
        }
        
        if (!empty($_GET['rooms'])) {
            $rooms_query = array(
                'key' => 'rc_rooms_count',
                'value' => intval($_GET['rooms']),
                'type' => 'NUMERIC',
                'compare' => '='
            );
            
            if (isset($defaults['meta_query'])) {
                $defaults['meta_query'][] = $rooms_query;
            } else {
                $defaults['meta_query'] = array($rooms_query);
            }
        }
        
        $args = wp_parse_args($args, $defaults);
        
        return new WP_Query($args);
    }
    
    public static function get_seo_title() {
        $post_type = get_post_type();
        $params = self::get_search_params();
        
        $title_parts = array();
        
        if (is_post_type_archive('rental_property')) {
            $title_parts[] = 'Аренда недвижимости';
        } elseif (is_post_type_archive('sale_property')) {
            $title_parts[] = 'Продажа недвижимости';
        }
        
        if (!empty($params['location'])) {
            $location = get_term_by('slug', $params['location'], 'rc_property_location');
            $title_parts[] = 'в ' . ($location ? $location->name : $params['location']);
        }
        
        return implode(' ', $title_parts);
    }
}