<?php
/**
 * WooCommerce Booking Form Template with Contact Fields
 */

if (!defined('ABSPATH')) {
    exit;
}

$property_id = get_the_ID();
$wc_booking_product = new RentalCore_WC_Booking_Product();
$booking_product_id = $wc_booking_product->get_booking_product_id($property_id);

wp_enqueue_script('rental-core-booking-wc', RENTAL_CORE_URL . 'assets/js/front/booking-wc.js', array('jquery', 'wc-cart-fragments'), '1.0.0', true);
?>

<div class="rc-booking-form-wrapper">
    <form id="rc-booking-form-wc" class="rc-booking-form">
        <input type="hidden" name="property_id" value="<?php echo $property_id; ?>">
        <input type="hidden" name="booking_product_id" value="<?php echo $booking_product_id; ?>">
        
        <!-- Даты бронирования -->
        <div class="rc-form-row">
            <div class="rc-form-group">
                <label class="rc-form-label">Дата заезда</label>
                <input type="date" name="check_in" class="rc-form-input" required min="<?php echo date('Y-m-d'); ?>">
            </div>

            <div class="rc-form-group">
                <label class="rc-form-label">Дата выезда</label>
                <input type="date" name="check_out" class="rc-form-input" required>
            </div>
        </div>

        <!-- Гости и контактные данные -->
        <div class="rc-form-row">
            <div class="rc-form-group">
                <label class="rc-form-label">Количество гостей</label>
                <select name="guests" class="rc-form-select" required>
                    <?php
                    $max_guests = get_post_meta($property_id, '_rc_max_guests', true) ?: 1;
                    for ($i = 1; $i <= $max_guests; $i++): 
                    ?>
                        <option value="<?php echo $i; ?>"><?php echo $i; ?> гостей</option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="rc-form-group">
                <label class="rc-form-label">Ваше имя</label>
                <input type="text" name="guest_name" class="rc-form-input" required>
            </div>
        </div>

        <div class="rc-form-row">

            <div class="rc-form-group">
                <label class="rc-form-label">Телефон</label>
                <input type="tel" name="guest_phone" class="rc-form-input" required>
            </div>
                    <div class="rc-form-group">
            <label class="rc-form-label">Email</label>
            <input type="email" name="guest_email" class="rc-form-input" required>
        </div>
        </div>


        <div class="rc-form-group">
            <label class="rc-form-label">Сообщение (необязательно)</label>
            <textarea name="guest_message" class="rc-form-textarea" rows="3"></textarea>
        </div>

        <!-- Блок с расчетом цены -->
        <div class="rc-booking-summary">
            <div class="rc-price-item">
                <span>Итого:</span>
                <span id="rc-total-price">0 ₴</span>
            </div>
        </div>

        <button type="submit" class="rc-btn rc-btn-primary rc-submit-btn">
            Забронировать
        </button>

        <div class="rc-form-messages"></div>
    </form>
</div>