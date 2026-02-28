<?php
/**
 * Sale property card template
 */

if (!defined('ABSPATH')) {
    exit;
}

$property_id = get_the_ID();
$price = get_post_meta($property_id, '_rc_sale_price', true);
$area = get_post_meta($property_id, '_rc_total_area', true);
$rooms = get_post_meta($property_id, '_rc_rooms', true);
$floor = get_post_meta($property_id, '_rc_floor', true);
$building_type = get_post_meta($property_id, '_rc_building_type', true);
?>

<article class="rc-property-card rc-sale-card">
    <div class="rc-card-image">
        <?php if (has_post_thumbnail()) : ?>
            <a href="<?php the_permalink(); ?>">
                <?php the_post_thumbnail('medium'); ?>
            </a>
        <?php else : ?>
            <div class="rc-no-image">
                <span>Нет изображения</span>
            </div>
        <?php endif; ?>
        
        <div class="rc-card-badge">
            <span class="rc-price"><?php echo number_format($price, 0, ',', ' '); ?> $</span>
        </div>
    </div>

    <div class="rc-card-content">
        <h3 class="rc-card-title">
            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
        </h3>

        <div class="rc-card-location">
            <?php
            $locations = get_the_terms($property_id, 'rc_property_location');
            if ($locations && !is_wp_error($locations)) {
                echo '<span class="rc-location">' . $locations[0]->name . '</span>';
            }
            ?>
        </div>

        <div class="rc-card-meta">
            <div class="rc-meta-item">
                <span class="rc-meta-icon">📐</span>
                <span class="rc-meta-text"><?php echo $area; ?> м²</span>
            </div>
            <div class="rc-meta-item">
                <span class="rc-meta-icon">🚪</span>
                <span class="rc-meta-text"><?php echo $rooms; ?> кімнати</span>
            </div>
            <div class="rc-meta-item">
                <span class="rc-meta-icon">🏢</span>
                <span class="rc-meta-text">Поверх <?php echo $floor; ?></span>
            </div>
            <?php if ($building_type) : ?>
            <div class="rc-meta-item">
                <span class="rc-meta-icon">🏘️</span>
                <span class="rc-meta-text"><?php echo $building_type; ?></span>
            </div>
            <?php endif; ?>
        </div>

        <div class="rc-card-price-details">
            <div class="rc-price-per-meter">
                <?php 
                $price_per_meter = $area > 0 ? $price / $area : 0;
                echo number_format($price_per_meter, 0, ',', ' ') . ' $/м²';
                ?>
            </div>
        </div>

        <div class="rc-card-actions">
            <a href="<?php the_permalink(); ?>" class="rc-btn rc-btn-primary">Докладніше</a>
        </div>
    </div>
</article>