<?php
/**
 * Property Gallery Partial
 */
if (!defined('ABSPATH')) {
    exit;
}
?>
<div class="rc-property-gallery">
    <?php 
        $gallery_html = RentalCore_Gallery_Handler::get_property_gallery_html(get_the_ID());
        echo $gallery_html ?: '<div class="rc-main-image">' . get_the_post_thumbnail(null, 'large') . '</div>';
    ?>
</div>