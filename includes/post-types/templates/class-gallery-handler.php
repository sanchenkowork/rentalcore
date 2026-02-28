<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class RentalCore_Gallery_Handler {
    
    public static function get_property_gallery_html($post_id) {
        $gallery_ids = get_post_meta($post_id, '_rc_gallery_ids', true);
        if (!$gallery_ids) return '';
        
        $images = array();
        foreach (explode(',', $gallery_ids) as $image_id) {
            $image_data = wp_get_attachment_image_src($image_id, 'large');
            $full_image = wp_get_attachment_image_src($image_id, 'full');
            if ($image_data) {
                $images[] = array(
                    'src' => $image_data[0],
                    'full_src' => $full_image[0],
                    'width' => $image_data[1],
                    'height' => $image_data[2],
                    'alt' => get_post_meta($image_id, '_wp_attachment_image_alt', true) ?: ''
                );
            }
        }
        
        if (empty($images)) return '';
        
        ob_start();
        ?>
        <div class="rc-gallery-slider swiper">
            <div class="swiper-wrapper">
                <?php foreach ($images as $image): ?>
                <div class="swiper-slide" 
                    data-pswp-src="<?php echo esc_url($image['full_src']); ?>"
                    data-pswp-width="<?php echo esc_attr($image['width']); ?>"
                    data-pswp-height="<?php echo esc_attr($image['height']); ?>">
                    <img src="<?php echo esc_url($image['src']); ?>" alt="<?php echo esc_attr($image['alt']); ?>">
                </div>
                <?php endforeach; ?>
            </div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>

        <div class="pswp" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="pswp__bg"></div>
            <div class="pswp__scroll-wrap">
                <div class="pswp__container">
                    <div class="pswp__item"></div>
                    <div class="pswp__item"></div>
                    <div class="pswp__item"></div>
                </div>
                <div class="pswp__ui pswp__ui--hidden">
                    <div class="pswp__top-bar">
                        <div class="pswp__counter"></div>
                        <button class="pswp__button pswp__button--close" title="Close (Esc)"></button>
                        <button class="pswp__button pswp__button--share" title="Share"></button>
                        <button class="pswp__button pswp__button--fs" title="Toggle fullscreen"></button>
                        <button class="pswp__button pswp__button--zoom" title="Zoom in/out"></button>
                    </div>
                    <div class="pswp__share-modal pswp__share-modal--hidden pswp__single-tap">
                        <div class="pswp__share-tooltip"></div>
                    </div>
                    <button class="pswp__button pswp__button--arrow--left" title="Previous (arrow left)"></button>
                    <button class="pswp__button pswp__button--arrow--right" title="Next (arrow right)"></button>
                    <div class="pswp__caption">
                        <div class="pswp__caption__center"></div>
                    </div>
                </div>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }
}