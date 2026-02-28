<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class RentalCore_Template_Loader {
    
    public function __construct() {
        add_filter('single_template', array($this, 'load_custom_templates'));
        add_filter('archive_template', array($this, 'load_archive_templates'));
    }
    
    public function load_custom_templates($template) {
        $post_types = array(
            'rental_property' => 'single-rental-property.php',
            'sale_property' => 'single-sale-property.php'
        );
        
        foreach ($post_types as $post_type => $template_file) {
            if (is_singular($post_type)) {
                $new_template = RENTAL_CORE_PATH . 'templates/single/' . $template_file;
                if (file_exists($new_template)) {
                    return $new_template;
                }
            }
        }
        
        return $template;
    }

    public function load_archive_templates($template) {
        $post_types = array(
            'rental_property' => 'archive/archive-rental-property.php',
            'sale_property' => 'archive/archive-sale-property.php'
        );
        
        foreach ($post_types as $post_type => $template_file) {
            if (is_post_type_archive($post_type)) {
                $new_template = RENTAL_CORE_PATH . 'templates/' . $template_file;
                if (file_exists($new_template)) {
                    return $new_template;
                }
            }
        }
        
        return $template;
    }
}