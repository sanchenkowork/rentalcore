<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class RentalCore_Template_Helper {
    
    /**
     * Render meta value with check
     */
    public static function render_meta_value($meta_key, $post_id = null) {
        if (!$post_id) {
            $post_id = get_the_ID();
        }
        return get_post_meta($post_id, $meta_key, true);
    }
    
    /**
     * Render address link
     */
    public static function render_address_link($address) {
        if (!$address) {
            return 'Адреса не вказана';
        }
        
        $map_url = "https://maps.google.com/?q=" . urlencode($address);
        return '<a href="' . esc_url($map_url) . '" target="_blank" class="rc-address-link">' . 
               esc_html($address) . ' <span class="rc-map-icon">🗺️</span></a>';
    }
    
    /**
     * Render map section
     */
    public static function render_map_section() {
        $coordinates = self::render_meta_value('_rc_coordinates');
        
        if (!$coordinates) {
            return '<p>Карта недоступна</p>';
        }
        
        $coords_array = array_map('trim', explode(',', $coordinates));
        if (count($coords_array) !== 2) {
            return '<p>Неверный формат координат</p>';
        }
        
        $map_url = "https://maps.google.com/maps?q={$coords_array[0]},{$coords_array[1]}&z=15&output=embed";
        return '<div class="rc-static-map">
                <iframe width="100%" height="250" frameborder="0" scrolling="no" marginheight="0" marginwidth="0" src="' . esc_url($map_url) . '"></iframe>
            </div>';
    }
    
    /**
     * Render transport section
     */
    public static function render_transport_section() {
        $transport_data = array(
            'metro' => array(
                'name' => self::render_meta_value('_rc_metro_name'),
                'time' => self::render_meta_value('_rc_metro_time'),
                'icon' => '🚇'
            ),
            'bus' => array(
                'name' => self::render_meta_value('_rc_bus_info'),
                'time' => self::render_meta_value('_rc_bus_distance'),
                'icon' => '🚌'
            ),
            'taxi' => array(
                'name' => 'Таксі',
                'time' => self::render_meta_value('_rc_taxi_time'),
                'icon' => '🚕'
            )
        );
        
        $output = '<div class="rc-transport-info">';
        $has_transport = false;
        
        foreach ($transport_data as $item) {
            if ($item['name'] && $item['time']) {
                $has_transport = true;
                $output .= '<div class="rc-transport-item">
                    <span class="rc-transport-icon">' . $item['icon'] . '</span>
                    <div class="rc-transport-details">
                        <strong>' . esc_html($item['name']) . '</strong>
                        <span>' . esc_html($item['time']) . '</span>
                    </div>
                </div>';
            }
        }
        
        if (!$has_transport) {
            $output .= '<p>Інформація про транспорт відсутня</p>';
        }
        
        $output .= '</div>';
        return $output;
    }
    
    /**
     * Render details group
     */
    public static function render_details_group($title, $fields) {
        $has_content = false;
        $output = '';
        
        foreach ($fields as $field) {
            $value = self::render_meta_value($field['meta']);
            
            // Проверяем условие отображения
            $should_display = $value && (!isset($field['condition']) || $field['condition']($value));
            
            if ($should_display) {
                $has_content = true;
                
                // Определяем тип поля
                $field_type = isset($field['type']) ? $field['type'] : 'text';
                
                switch ($field_type) {
                    case 'address':
                        $display_value = self::render_address_link($value);
                        break;
                    case 'pets':
                        $display_value = $value === 'yes' ? 'Дозволено' : '';
                        break;
                    case 'currency':
                        $display_value = $value . ' ₴';
                        break;
                    case 'nights':
                        $display_value = $value . ' ночей';
                        break;
                    default:
                        if (isset($field['format']) && is_callable($field['format'])) {
                            $display_value = $field['format']($value);
                        } else {
                            $display_value = esc_html($value);
                        }
                        break;
                }
                
                if ($display_value) {
                    $output .= '<li class="rc-detail-item">
                        <strong class="rc-detail-label">' . $field['label'] . ':</strong> 
                        <span class="rc-detail-value">' . $display_value . '</span>
                    </li>';
                }
            }
        }
        
        if (!$has_content) {
            return '';
        }
        
        return '<div class="rc-details-group">
            <h4 class="rc-details-subtitle">' . $title . '</h4>
            <ul class="rc-details-list">' . $output . '</ul>
        </div>';
    }
}