<?php
/**
 * Sale Contact Form Template
 */

if (!defined('ABSPATH')) {
    exit;
}

$property_id = get_the_ID();
?>

<div class="rc-contact-form-wrapper">
    <form id="rc-contact-form" class="rc-contact-form">
        <input type="hidden" name="property_id" value="<?php echo $property_id; ?>">
        <input type="hidden" name="action" value="send_contact_request">
        <input type="hidden" name="nonce" value="<?php echo wp_create_nonce('rental_core_nonce'); ?>">
        
        <div class="rc-form-row">
            <div class="rc-form-group">
                <label class="rc-form-label">Ваше ім'я</label>
                <input type="text" name="name" class="rc-form-input" required>
            </div>

            <div class="rc-form-group">
                <label class="rc-form-label">Телефон</label>
                <input type="tel" name="phone" class="rc-form-input" required>
            </div>
        </div>

        <div class="rc-form-row">
            <div class="rc-form-group">
                <label class="rc-form-label">Email</label>
                <input type="email" name="email" class="rc-form-input" required>
            </div>
            
            <div class="rc-form-group">
                <label class="rc-form-label">Бажана дата перегляду</label>
                <input type="date" name="viewing_date" class="rc-form-input" min="<?php echo date('Y-m-d'); ?>">
            </div>
        </div>

        <div class="rc-form-group">
            <label class="rc-form-label">Повідомлення</label>
            <textarea name="message" class="rc-form-textarea" rows="5" placeholder="Расскажите о ваших планах покупки..."></textarea>
        </div>

        <button type="submit" class="rc-btn rc-btn-primary rc-submit-btn rc-contact-btn">
            Надіслати запит
        </button>

        <div class="rc-form-messages"></div>
    </form>
</div>