<?php
/**
 * Search Form Template
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$current_type = isset($_GET['rc_type']) ? $_GET['rc_type'] : 'rental';
?>
<div class="rc-search-form rc-search-form--hero">
    <form method="GET" action="<?php echo home_url('/'); ?>">
        <input type="hidden" name="rc_search" value="1">
        
        <div class="rc-search-fields">
            <div class="rc-form-group">
                <label class="rc-form-label">Тип недвижимости</label>
                <select name="rc_type" class="rc-form-select">
                    <option value="rental" <?php selected($current_type, 'rental'); ?>>Аренда</option>
                    <option value="sale" <?php selected($current_type, 'sale'); ?>>Продажа</option>
                </select>
            </div>
            
            <div class="rc-form-group">
                <label class="rc-form-label">Город</label>
                <select name="rc_location" class="rc-form-select" required>
                    <option value="">Выберите город</option>
                    <?php
                    $locations = get_terms(array(
                        'taxonomy' => 'rc_property_location',
                        'hide_empty' => true,
                        'parent' => 0,
                        'orderby' => 'name',
                        'order' => 'ASC'
                    ));
                    
                    if (!is_wp_error($locations) && !empty($locations)) {
                        foreach ($locations as $location) {
                            $selected = isset($_GET['rc_location']) && $_GET['rc_location'] === $location->slug ? 'selected' : '';
                            echo '<option value="' . esc_attr($location->slug) . '" ' . $selected . '>' . esc_html($location->name) . '</option>';
                        }
                    }
                    ?>
                </select>
            </div>
            
            <div class="rc-form-group">
                <button type="submit" class="rc-btn rc-btn-primary rc-submit-btn">
                    <span>Найти недвижимость</span>
                </button>
            </div>
        </div>
    </form>
</div>