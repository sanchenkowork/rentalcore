<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class RentalCore_Shortcodes {
    
    public function __construct() {
        add_shortcode('rc_properties', array($this, 'properties_shortcode'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_styles'));
    }
    
    public function enqueue_styles() {
        if ($this->has_shortcode()) {
            wp_enqueue_style('rental-core-main', RENTAL_CORE_URL . 'assets/css/main.css', array(), '1.0.0');
            wp_enqueue_style('rental-core-responsive', RENTAL_CORE_URL . 'assets/css/responsive.css', array('rental-core-main'), '1.0.0');
        }
    }
    
    private function has_shortcode() {
        global $post;
        return $post && has_shortcode($post->post_content, 'rc_properties');
    }
    
    public function properties_shortcode($atts) {
        $atts = shortcode_atts(array(
            'type' => 'rental_property',
            'limit' => 6,
            'location' => '',
            'property_type' => '',
            'orderby' => 'date',
            'order' => 'DESC',
            'featured' => 'no'
        ), $atts);
        
        $properties_query = $this->get_properties_query($atts);
        
        ob_start();
        
        if ($properties_query->have_posts()) {
            $this->render_properties_grid($properties_query, $atts['type']);
            wp_reset_postdata();
        } else {
            $this->render_no_results();
        }
        
        return ob_get_clean();
    }
    
    private function get_properties_query($atts) {
        $args = array(
            'post_type' => $atts['type'],
            'posts_per_page' => intval($atts['limit']),
            'orderby' => $atts['orderby'],
            'order' => $atts['order'],
            'post_status' => 'publish'
        );
        
        // Добавляем meta_query если нужно featured
        if ($atts['featured'] === 'yes') {
            $args['meta_query'] = $this->get_featured_meta_query();
        }
        
        // Добавляем tax_query если есть фильтры
        $tax_query = $this->get_tax_query($atts);
        if (!empty($tax_query)) {
            $args['tax_query'] = $tax_query;
        }
        
        return new WP_Query($args);
    }
    
    private function get_featured_meta_query() {
        return array(
            array(
                'key' => '_rc_featured',
                'value' => 'yes',
                'compare' => '='
            )
        );
    }
    
    private function get_tax_query($atts) {
        $tax_query = array();
        
        if (!empty($atts['location'])) {
            $tax_query[] = array(
                'taxonomy' => 'rc_property_location',
                'field' => 'slug',
                'terms' => $this->parse_comma_separated($atts['location'])
            );
        }
        
        if (!empty($atts['property_type'])) {
            $tax_query[] = array(
                'taxonomy' => 'rc_property_type',
                'field' => 'slug',
                'terms' => $this->parse_comma_separated($atts['property_type'])
            );
        }
        
        if (!empty($tax_query)) {
            $tax_query['relation'] = 'AND';
            return $tax_query;
        }
        
        return array();
    }
    
    private function parse_comma_separated($string) {
        return array_map('trim', explode(',', $string));
    }
    
    private function render_properties_grid($query, $property_type) {
        echo '<div class="rc-properties-shortcode">';
        echo '<div class="rc-properties-grid">';
        
        while ($query->have_posts()) {
            $query->the_post();
            $this->render_property_card($property_type);
        }
        
        echo '</div>';
        echo '</div>';
    }
    
    private function render_property_card($property_type) {
        $template_file = $property_type === 'rental_property' 
            ? 'property-card-rental.php' 
            : 'property-card-sale.php';
            
        $template_path = RENTAL_CORE_PATH . 'templates/card/' . $template_file;
        
        if (file_exists($template_path)) {
            include $template_path;
        } else {
            $this->render_fallback_card();
        }
    }
    
    private function render_fallback_card() {
        ?>
        <div class="rc-property-card rc-property-card-fallback">
            <h3><?php the_title(); ?></h3>
            <div class="rc-property-excerpt">
                <?php the_excerpt(); ?>
            </div>
        </div>
        <?php
    }
    
    private function render_no_results() {
        echo '<div class="rc-no-results">';
        echo '<p>Нет объектов для отображения</p>';
        echo '</div>';
    }
}