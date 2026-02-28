<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class RentalCore_Meta_Manager extends RentalCore_Meta_Base {
    
    protected $post_types; // ← ОБЪЯВЛЯЕМ СВОЙСТВО
    
    public function __construct() {
        parent::__construct('', 'save_common_meta');
        $this->post_types = array('rental_property', 'sale_property');
    }
    
    public function add_meta_boxes() {
        $common_meta_boxes = array(
            'gallery' => array(
                'id' => 'rc_property_gallery',
                'title' => 'Галерея',
                'context' => 'normal'
            ),
            'featured' => array(
                'id' => 'rc_property_featured', 
                'title' => 'Featured Property',
                'context' => 'side'
            ),
            'core' => array(
                'id' => 'rc_property_core',
                'title' => 'Meta Core',
                'context' => 'normal'
            )
        );
        
        foreach ($this->post_types as $post_type) {
            foreach ($common_meta_boxes as $box) {
                add_meta_box(
                    $box['id'],
                    $box['title'],
                    array($this, 'render_' . $box['id'] . '_meta_box'),
                    $post_type,
                    $box['context'],
                    'high'
                );
            }
        }
    }

    public function render_rc_property_gallery_meta_box($post) {
        wp_nonce_field('save_gallery_meta', 'gallery_meta_nonce');
        
        $gallery_ids = get_post_meta($post->ID, '_rc_gallery_ids', true);
        ?>
        <div class="rental-core-meta">
            <input type="hidden" id="rc_gallery_ids" name="_rc_gallery_ids" value="<?php echo esc_attr($gallery_ids); ?>">
            
            <div class="rc-gallery-preview" id="rc_gallery_preview">
                <?php if ($gallery_ids): ?>
                    <?php foreach (explode(',', $gallery_ids) as $image_id): ?>
                        <?php if ($image_url = wp_get_attachment_image_url($image_id, 'thumbnail')): ?>
                            <div class="rc-gallery-item" data-id="<?php echo esc_attr($image_id); ?>">
                                <img src="<?php echo esc_url($image_url); ?>" alt="">
                                <button type="button" class="rc-remove-image">×</button>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>Нет изображений</p>
                <?php endif; ?>
            </div>
            
            <button type="button" class="button" id="rc_add_gallery_images">Добавить изображения</button>
        </div>
        <?php
    }

    public function render_rc_property_featured_meta_box($post) {
        wp_nonce_field('save_featured_meta', 'featured_meta_nonce');
        $featured = get_post_meta($post->ID, '_rc_featured', true);
        ?>
        <div class="rental-core-meta">
            <label>
                <input type="checkbox" name="_rc_featured" value="yes" <?php checked($featured, 'yes'); ?>>
                Сделать featured
            </label>
        </div>
        <?php
    }

    public function render_rc_property_core_meta_box($post) {
        wp_nonce_field('save_core_meta', 'core_meta_nonce');
        ?>
        <div class="rental-core-meta">
            <div class="rc-tabs-nav">
                <button type="button" class="rc-tab-button active" data-tab="location">Локация</button>
                <button type="button" class="rc-tab-button" data-tab="transport">Транспорт</button>
            </div>
            
            <div class="rc-tab-content active" id="location-tab">
                <?php
                $this->render_field_group(array(
                    'name' => '_rc_address',
                    'label' => 'Address (for display)',
                    'type' => 'textarea',
                    'placeholder' => 'Киев, ул. Крещатик, 1'
                ));
                
                $this->render_field_group(array(
                    'name' => '_rc_coordinates',
                    'label' => 'Coordinates (Latitude, Longitude)',
                    'type' => 'text', 
                    'placeholder' => '52.290159614940194, 21.025745253015295',
                    'description' => 'Введите координаты в формате: широта, долгота'
                ));
                ?>
            </div>
            
            <div class="rc-tab-content" id="transport-tab">
                <?php
                $this->render_field_group(array(
                    'name' => '_rc_metro_name',
                    'label' => 'Метро / Трамвай',
                    'type' => 'text',
                    'placeholder' => 'Метро "Крещатик"'
                ));
                
                $this->render_field_group(array(
                    'name' => '_rc_metro_time',
                    'label' => 'Відстань зупинки',
                    'type' => 'text',
                    'placeholder' => '5 хвилин'
                ));
                
                $this->render_field_group(array(
                    'name' => '_rc_bus_info',
                    'label' => 'Автобус / Тролейбус',
                    'type' => 'text',
                    'placeholder' => 'Автобус №62'
                ));
                
                $this->render_field_group(array(
                    'name' => '_rc_bus_distance',
                    'label' => 'Відстань зупинки',
                    'type' => 'text',
                    'placeholder' => '100м'
                ));
                
                $this->render_field_group(array(
                    'name' => '_rc_taxi_time',
                    'label' => 'Час до центра на таксі',
                    'type' => 'text', 
                    'placeholder' => '5 хвилин'
                ));
                ?>
            </div>
        </div>
        <?php
    }

    public function render_meta_box($post) {
        // Не используется в этом классе
    }

    public function save_meta_boxes($post_id) {
        // Gallery
        if (isset($_POST['gallery_meta_nonce']) && wp_verify_nonce($_POST['gallery_meta_nonce'], 'save_gallery_meta')) {
            if (isset($_POST['_rc_gallery_ids'])) {
                update_post_meta($post_id, '_rc_gallery_ids', sanitize_text_field($_POST['_rc_gallery_ids']));
            }
        }

        // Featured
        if (isset($_POST['featured_meta_nonce']) && wp_verify_nonce($_POST['featured_meta_nonce'], 'save_featured_meta')) {
            $featured = isset($_POST['_rc_featured']) ? 'yes' : 'no';
            update_post_meta($post_id, '_rc_featured', $featured);
        }

        // Core
        if (isset($_POST['core_meta_nonce']) && wp_verify_nonce($_POST['core_meta_nonce'], 'save_core_meta')) {
            $core_fields = array(
                '_rc_address', '_rc_latitude', '_rc_longitude',
                '_rc_metro_name', '_rc_metro_time', '_rc_bus_info',
                '_rc_bus_distance', '_rc_taxi_time'
            );
            
            foreach ($core_fields as $field) {
                if (isset($_POST[$field])) {
                    update_post_meta($post_id, $field, sanitize_text_field($_POST[$field]));
                }
            }

            // Обработка координат
            if (isset($_POST['_rc_coordinates'])) {
                $coordinates = sanitize_text_field($_POST['_rc_coordinates']);
                $coords_array = array_map('trim', explode(',', $coordinates));
                
                if (count($coords_array) === 2) {
                    update_post_meta($post_id, '_rc_latitude', $coords_array[0]);
                    update_post_meta($post_id, '_rc_longitude', $coords_array[1]);
                } else {
                    update_post_meta($post_id, '_rc_latitude', '');
                    update_post_meta($post_id, '_rc_longitude', '');
                }
            }
        }
    }
}