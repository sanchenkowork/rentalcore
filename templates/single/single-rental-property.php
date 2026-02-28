<?php
if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<div class="rc-container">
<div class="rc-property-single rc-rental-single">
    <article id="post-<?php the_ID(); ?>" <?php post_class('rc-property-article'); ?>>
        
        <?php include RENTAL_CORE_PATH . 'templates/partials/property-gallery.php'; ?>
        <div class="rc-layout-content-wrap">
        <div class="rc-layout-content">
        <?php include RENTAL_CORE_PATH . 'templates/partials/property-header.php'; ?>

        <!-- Row 1: Description & Details -->
        <div class="rc-layout-row">
            <!-- Description -->
            <section class="rc-content-section">
                <h3 class="rc-section-title">Опис</h3>
                <div class="rc-section-content">
                    <?php the_content(); ?>
                </div>
            </section>
        </div>
 <!-- Row 2: Description & Details -->
        <div class="rc-layout-row rc-layout-row-50">
                    <!-- Details -->
            <section class="rc-content-section">
                <div class="rc-section-content">
                    <div class="rc-details-grid">
                        <?php
                        echo RentalCore_Template_Helper::render_details_group('Основні', array(
                            array('label' => 'Адреса', 'meta' => '_rc_address', 'type' => 'address'),
                            array('label' => 'Макс. гостей', 'meta' => '_rc_max_guests'),
                            array('label' => 'Спальні', 'meta' => '_rc_bedrooms'),
                            array('label' => 'Ванні', 'meta' => '_rc_bathrooms')
                        ));
                             ?>

                                     </div>
                </div>
            </section>
            
                   <section class="rc-content-section">
                <div class="rc-section-content">
                    <div class="rc-details-grid">
                        <?php 
                        echo RentalCore_Template_Helper::render_details_group('Зручності', array(
                            array('label' => 'Зручності', 'meta' => '_rc_amenities'),
                            array('label' => 'Кухня', 'meta' => '_rc_kitchen_equipment'),
                            array('label' => 'Парковка', 'meta' => '_rc_parking'),
                            array('label' => 'Тварини', 'meta' => '_rc_pets_allowed', 'type' => 'pets')
                        ));
                        ?>

                                     </div>
                                           </div>
            </section>
              <section class="rc-content-section">
                <div class="rc-section-content">
                    <div class="rc-details-grid">
                        <?php 
                        echo RentalCore_Template_Helper::render_details_group('Умови бронювання', array(
                            array('label' => 'Мін. термін', 'meta' => '_rc_min_stay', 'type' => 'nights'),
                            array('label' => 'Заселення', 'meta' => '_rc_checkin_time'),
                            array('label' => 'Виселення', 'meta' => '_rc_checkout_time'),
                            array('label' => 'Залог', 'meta' => '_rc_security_deposit', 'type' => 'currency')
                        ));
                        ?>
                    </div>
                </div>
            </section>

            <?php 

            include RENTAL_CORE_PATH . 'templates/partials/property-transport.php';
            ?>
        </div>
        <div class="rc-layout-row">
            <?php 
            include RENTAL_CORE_PATH . 'templates/partials/property-map.php';
            ?>
        </div>
</div>
                <div class="rc-layout-sidebar">
            <!-- Booking Form in Sidebar -->
            <section class="rc-content-section">
                <h3 class="rc-section-title">Забронювати</h3>
                <div class="rc-section-content">
                    <?php 
                    $booking_form = RENTAL_CORE_PATH . 'templates/form/form-rental-booking-wc.php';
                    if (file_exists($booking_form)) {
                        include $booking_form;
                    }
                    ?>
                </div>
            </section>
        </div> 
    </article> 
    </div>
</div>
</div>

<?php
get_footer();