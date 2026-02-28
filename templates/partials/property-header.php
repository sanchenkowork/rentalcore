<?php
/**
 * Property Header Partial
 */
if (!defined('ABSPATH')) {
    exit;
}

$is_rental = get_post_type() === 'rental_property';
$is_sale = get_post_type() === 'sale_property';
?>
<header class="rc-property-header">
    <h1 class="rc-property-title"><?php the_title(); ?></h1>
    
    <div class="rc-property-meta">
        <?php if ($is_rental): ?>
            <span class="rc-price"><?php echo RentalCore_Template_Helper::render_meta_value('_rc_price_per_night'); ?> ₴ / ніч</span>
            <span class="rc-guests">До <?php echo RentalCore_Template_Helper::render_meta_value('_rc_max_guests'); ?> гостей</span>
            <span class="rc-bedrooms"><?php echo RentalCore_Template_Helper::render_meta_value('_rc_bedrooms'); ?> спальні</span>
            <span class="rc-bathrooms"><?php echo RentalCore_Template_Helper::render_meta_value('_rc_bathrooms'); ?> ванні</span>
        <?php elseif ($is_sale): ?>
            <span class="rc-price"><?php echo number_format(RentalCore_Template_Helper::render_meta_value('_rc_sale_price'), 0, ',', ' '); ?> $</span>
            <span class="rc-area"><?php echo RentalCore_Template_Helper::render_meta_value('_rc_total_area'); ?> м²</span>
            <span class="rc-rooms"><?php echo RentalCore_Template_Helper::render_meta_value('_rc_rooms'); ?> кімнати</span>
            <span class="rc-floor">Поверх <?php echo RentalCore_Template_Helper::render_meta_value('_rc_floor'); ?></span>
        <?php endif; ?>
    </div>
</header>