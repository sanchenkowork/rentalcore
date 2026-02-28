<?php
/**
 * Property Map Partial
 */
if (!defined('ABSPATH')) {
    exit;
}
?>
<section class="rc-content-section">
          <?php
                        echo RentalCore_Template_Helper::render_details_group('', array(
                            array('label' => 'Адреса', 'meta' => '_rc_address', 'type' => 'address'),
                        ));
                             ?>
    <div class="rc-section-content">
        <?php echo RentalCore_Template_Helper::render_map_section(); ?>
    </div>
</section>