<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class RentalCore_Search_Shortcodes {
    
    public function __construct() {
        add_shortcode('rc_search_form', array($this, 'search_form_shortcode'));
    }
    
    public function search_form_shortcode($atts) {
        $atts = shortcode_atts(array(
            'style' => 'hero' // hero, compact, sidebar
        ), $atts);
        
        ob_start();
        include RENTAL_CORE_PATH . 'templates/search/search-form.php';
        return ob_get_clean();
    }
}