<?php
/**
 * Rental property card template
 */

if (!defined('ABSPATH')) {
    exit;
}

$property_id = get_the_ID();
$price = get_post_meta($property_id, '_rc_price_per_night', true);
$guests = get_post_meta($property_id, '_rc_max_guests', true);
$bedrooms = get_post_meta($property_id, '_rc_bedrooms', true);
$bathrooms = get_post_meta($property_id, '_rc_bathrooms', true);
?>

<article class="rc-property-card rc-rental-card">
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
            <span class="rc-price"><?php echo number_format($price, 0, ',', ' '); ?> ₴ / ніч</span>
        </div>
    </div>

    <div class="rc-card-content">
        <h3 class="rc-card-title">
            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
        </h3>

        <div class="rc-card-meta">
            <div class="rc-meta-item">
                <span class="rc-meta-icon">👤</span>
                <span class="rc-meta-text"><?php echo $guests; ?> особи</span>
            </div>
            <div class="rc-meta-item">
                <span class="rc-meta-icon">🛏️</span>
                <span class="rc-meta-text"><?php echo $bedrooms; ?> спальні</span>
            </div>
            <div class="rc-meta-item">
                <span class="rc-meta-icon">🚿</span>
                <span class="rc-meta-text"><?php echo $bathrooms; ?> ванні</span>
            </div>
        </div>

        <div class="rc-card-actions">
            <a href="<?php the_permalink(); ?>" class="rc-btn rc-btn-primary">Докладніше</a>
        </div>
    </div>
</article>