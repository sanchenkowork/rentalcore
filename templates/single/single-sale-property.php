<?php
if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<div class="rc-container">
<div class="rc-property-single rc-sale-single">
    <article id="post-<?php the_ID(); ?>" <?php post_class('rc-property-article'); ?>>
        
        <?php include RENTAL_CORE_PATH . 'templates/partials/property-gallery.php'; ?>
        <?php include RENTAL_CORE_PATH . 'templates/partials/property-header.php'; ?>

        <!-- Row 1: Description & Details -->
        <div class="rc-layout-row">
            <!-- Description -->
            <section class="rc-content-section">
                <h3 class="rc-section-title">Опис</h3>
                <div class="rc-section-content">
                    <?php the_content(); ?>
                    
                    <div class="rc-details-list">
                        <div class="rc-detail-item">
                            <strong>Ціна за м²:</strong>
                            <span>
                                <?php
                                $price = RentalCore_Template_Helper::render_meta_value('_rc_sale_price');
                                $area = RentalCore_Template_Helper::render_meta_value('_rc_total_area');
                                if ($price && $area && $area > 0) {
                                    $price_per_meter = $price / $area;
                                    echo number_format($price_per_meter, 0, ',', ' ') . ' $/м²';
                                } else {
                                    echo '—';
                                }
                                ?>
                            </span>
                        </div>
                        <div class="rc-detail-item">
                            <strong>Статус:</strong>
                            <span>У продажу</span>
                        </div>
                        <div class="rc-detail-item">
                            <strong>Перегляди:</strong>
                            <span>Доступно для огляду</span>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Details -->
            <section class="rc-content-section">
                <div class="rc-section-content">
                    <div class="rc-details-grid">
                        <?php
                        echo RentalCore_Template_Helper::render_details_group('Основні', array(
                            array('label' => 'Адреса', 'meta' => '_rc_address', 'type' => 'address'),
                            array('label' => 'Ціна', 'meta' => '_rc_sale_price', 'format' => function($v) { return number_format($v, 0, ',', ' ') . ' $'; }),
                            array('label' => 'Площа', 'meta' => '_rc_total_area', 'format' => function($v) { return $v . ' м²'; }),
                            array('label' => 'Кімнати', 'meta' => '_rc_rooms'),
                            array('label' => 'Поверх', 'meta' => '_rc_floor')
                        ));
                        
                        echo RentalCore_Template_Helper::render_details_group('Характеристики будівлі', array(
                            array('label' => 'Тип будівлі', 'meta' => '_rc_building_type', 'format' => function($v) { 
                                return $v === 'new' ? 'Новобудова' : 'Вторинний ринок'; 
                            }),
                            array('label' => 'Стан', 'meta' => '_rc_condition', 'format' => function($v) {
                                $condition_labels = array(
                                    'euro' => 'Євроремонт',
                                    'good' => 'Хороший стан', 
                                    'needs_repair' => 'Потребує ремонту'
                                );
                                return $condition_labels[$v] ?? $v;
                            }),
                            array('label' => 'Висота стелі', 'meta' => '_rc_ceiling_height', 'format' => function($v) { return $v . ' м'; }),
                            array('label' => 'Рік побудови', 'meta' => '_rc_year_built')
                        ));
                        
                        echo RentalCore_Template_Helper::render_details_group('Комунальні послуги', array(
                            array('label' => 'Опалення', 'meta' => '_rc_heating'),
                            array('label' => 'Водопостачання', 'meta' => '_rc_water'),
                            array('label' => 'Електрика', 'meta' => '_rc_electricity')
                        ));
                        
                        echo RentalCore_Template_Helper::render_details_group('Додатково', array(
                            array('label' => 'Балкон', 'meta' => '_rc_balcony', 'format' => function($v) { 
                                return $v === 'yes' ? 'Є' : ''; 
                            }),
                            array('label' => 'Меблювання', 'meta' => '_rc_furniture', 'format' => function($v) {
                                $furniture_labels = array(
                                    'furnished' => 'З меблями',
                                    'unfurnished' => 'Без меблів',
                                    'partial' => 'Частково мебльована'
                                );
                                return $furniture_labels[$v] ?? $v;
                            })
                        ));
                        ?>
                    </div>
                </div>
            </section>
        </div>

        <div class="rc-layout-row rc-layout-row-75">
            <?php 
            include RENTAL_CORE_PATH . 'templates/partials/property-map.php';
            include RENTAL_CORE_PATH . 'templates/partials/property-transport.php';
            ?>
        </div>

        <!-- Row 3: Contact Form -->
        <div class="rc-layout-row">
            <!-- Contact Form -->
            <section class="rc-content-section">
                <h3 class="rc-section-title">Запит інформації</h3>
                <div class="rc-section-content">
                    <?php 
                    $contact_form = RENTAL_CORE_PATH . 'templates/form/form-sale-contact.php';
                    if (file_exists($contact_form)) {
                        include $contact_form;
                    }
                    ?>
                </div>
            </section>

            <!-- Контакты -->
            <section class="rc-content-section">
                <h3 class="rc-section-title">Контакти</h3>
                <div class="rc-section-content">
                    <div class="rc-contact-info">
                        <p>Для отримання додаткової інформації або організації перегляду, будь ласка, зв'яжіться з нами.</p>
                        <div class="rc-contact-item">
                            <strong>Телефон:</strong> 
                            <span>+380 XX XXX XXXX</span>
                        </div>
                        <div class="rc-contact-item">
                            <strong>Email:</strong> 
                            <span>info@example.com</span>
                        </div>
                    </div>
                </div>
            </section>
        </div>

    </article>
</div>
</div>

<?php
get_footer();