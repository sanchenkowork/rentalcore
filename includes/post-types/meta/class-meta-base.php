<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

abstract class RentalCore_Meta_Base {
    protected $post_type;
    protected $meta_nonce;
    protected $meta_nonce_action;
    
    public function __construct($post_type, $nonce_action) {
        $this->post_type = $post_type;
        $this->meta_nonce_action = $nonce_action;
        $this->meta_nonce = $nonce_action . '_nonce';
        
        add_action('add_meta_boxes', array($this, 'add_meta_boxes'));
        add_action('save_post', array($this, 'save_meta_boxes'));
    }
    
    abstract public function add_meta_boxes();
    abstract public function render_meta_box($post);
    abstract public function save_meta_boxes($post_id);
    
    /**
     * Общий метод для рендера nonce поля
     */
    protected function render_nonce_field() {
        wp_nonce_field($this->meta_nonce_action, $this->meta_nonce);
    }
    
    /**
     * Общий метод для проверки nonce
     */
    protected function verify_nonce($post_id) {
        return isset($_POST[$this->meta_nonce]) && 
               wp_verify_nonce($_POST[$this->meta_nonce], $this->meta_nonce_action);
    }
    
    /**
     * Общий метод для сохранения метаполей
     */
    protected function save_meta_fields($post_id, $fields) {
        foreach ($fields as $field) {
            if (isset($_POST[$field])) {
                update_post_meta($post_id, $field, sanitize_text_field($_POST[$field]));
            }
        }
    }
    
    /**
     * Общий метод для получения первого ключа массива (аналог array_key_first для PHP < 7.3)
     */
    protected function get_first_array_key($array) {
        if (function_exists('array_key_first')) {
            return array_key_first($array);
        }
        
        foreach ($array as $key => $value) {
            return $key;
        }
        return null;
    }
    
    /**
     * Общий метод для рендера табов
     */
    protected function render_tabs_nav($tabs, $active_tab = '') {
        if (empty($active_tab)) {
            $active_tab = $this->get_first_array_key($tabs);
        }
        ?>
        <div class="rc-tabs-nav">
            <?php foreach ($tabs as $tab_id => $tab_name): ?>
                <button type="button" class="rc-tab-button <?php echo $tab_id === $active_tab ? 'active' : ''; ?>" 
                        data-tab="<?php echo esc_attr($tab_id); ?>">
                    <?php echo esc_html($tab_name); ?>
                </button>
            <?php endforeach; ?>
        </div>
        <?php
    }
    
    /**
     * Общий метод для рендера группы полей
     */
    protected function render_field_group($args) {
        $defaults = array(
            'type' => 'text',
            'description' => '',
            'placeholder' => '',
            'options' => array()
        );
        $args = wp_parse_args($args, $defaults);
        
        $current_value = get_post_meta(get_the_ID(), $args['name'], true);
        ?>
        <div class="rc-field-group">
            <label><?php echo esc_html($args['label']); ?>:</label>
            
            <?php 
            switch ($args['type']) {
                case 'textarea': ?>
                    <textarea name="<?php echo esc_attr($args['name']); ?>" 
                              placeholder="<?php echo esc_attr($args['placeholder']); ?>"><?php echo esc_textarea($current_value); ?></textarea>
                    <?php 
                    break;
                
                case 'select': ?>
                    <select name="<?php echo esc_attr($args['name']); ?>">
                        <option value=""><?php echo esc_html($args['placeholder'] ?: 'Select option'); ?></option>
                        <?php foreach ($args['options'] as $value => $label): ?>
                            <option value="<?php echo esc_attr($value); ?>" <?php selected($current_value, $value); ?>>
                                <?php echo esc_html($label); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php 
                    break;
                
                case 'checkbox': ?>
                    <label>
                        <input type="checkbox" name="<?php echo esc_attr($args['name']); ?>" value="yes" <?php checked($current_value, 'yes'); ?>>
                        <?php echo esc_html($args['placeholder']); ?>
                    </label>
                    <?php 
                    break;
                
                default: ?>
                    <input type="<?php echo esc_attr($args['type']); ?>" 
                           name="<?php echo esc_attr($args['name']); ?>" 
                           value="<?php echo esc_attr($current_value); ?>" 
                           placeholder="<?php echo esc_attr($args['placeholder']); ?>"
                           <?php echo isset($args['step']) ? 'step="' . esc_attr($args['step']) . '"' : ''; ?>
                           <?php echo isset($args['min']) ? 'min="' . esc_attr($args['min']) . '"' : ''; ?>
                           <?php echo isset($args['max']) ? 'max="' . esc_attr($args['max']) . '"' : ''; ?>>
                    <?php 
                    break;
            }
            ?>
            
            <?php if ($args['description']): ?>
                <p class="description"><?php echo esc_html($args['description']); ?></p>
            <?php endif; ?>
        </div>
        <?php
    }
}