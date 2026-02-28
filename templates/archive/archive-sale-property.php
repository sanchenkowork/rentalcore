<?php
if (!defined('ABSPATH')) {
    exit;
}

get_header();

$search_params = RentalCore_Search_Handler::get_search_params();
$is_search = !empty($search_params['location']);
?>

<div class="rc-container">
<div class="rc-archive-page rc-sale-archive">
    <header class="rc-archive-header">
        <?php if ($is_search): ?>
            <h1 class="rc-archive-title"><?php echo RentalCore_Search_Handler::get_seo_title(); ?></h1>
            <div class="rc-archive-description">
                <p>Результаты поиска</p>
            </div>
        <?php else: ?>
            <h1 class="rc-archive-title">Нерухомість для покупки</h1>
            <div class="rc-archive-description">
                <p>Знайдіть ідеальну нерухомість для інвестицій чи проживання</p>
            </div>
        <?php endif; ?>
    </header>

    <div class="rc-archive-content">
        <aside class="rc-sidebar">
            <div class="rc-search-widget">
                <h3>Пошук нерухомості</h3>
                <form class="rc-search-form" method="GET">
                    <div class="rc-form-group">
                        <label class="rc-form-label">Локація</label>
                        <select name="location" class="rc-form-select">
                            <option value="">Усі локації</option>
                            <?php
                            $locations = get_terms(array(
                                'taxonomy' => 'rc_property_location',
                                'hide_empty' => true,
                                'parent' => 0, // Только основные категории
                                'orderby' => 'name',
                                'order' => 'ASC'
                            ));
                            foreach ($locations as $location) {
                                $selected = isset($_GET['location']) && $_GET['location'] === $location->slug ? 'selected' : '';
                                echo '<option value="' . $location->slug . '" ' . $selected . '>' . $location->name . '</option>';
                            }
                            ?>
                        </select>
                    </div>
                    
                    <div class="rc-form-group">
                        <label class="rc-form-label">Тип нерухомості</label>
                        <select name="type" class="rc-form-select">
                            <option value="">Усі типи</option>
                            <?php
                            $types = get_terms(array(
                                'taxonomy' => 'rc_property_type',
                                'hide_empty' => true,
                            ));
                            foreach ($types as $type) {
                                $selected = isset($_GET['type']) && $_GET['type'] === $type->slug ? 'selected' : '';
                                echo '<option value="' . $type->slug . '" ' . $selected . '>' . $type->name . '</option>';
                            }
                            ?>
                        </select>
                    </div>
                    
                    <div class="rc-form-group">
                        <label class="rc-form-label">Ціна (до)</label>
                        <input type="number" name="max_price" placeholder="Макс. ціна, ₴" 
                               value="<?php echo isset($_GET['max_price']) ? esc_attr($_GET['max_price']) : ''; ?>" 
                               class="rc-form-input">
                    </div>
                    
                    <div class="rc-form-group">
                        <label class="rc-form-label">Площа (от)</label>
                        <input type="number" name="min_area" placeholder="Мін. площадь, м²" 
                               value="<?php echo isset($_GET['min_area']) ? esc_attr($_GET['min_area']) : ''; ?>" 
                               class="rc-form-input">
                    </div>
                    
                    <div class="rc-form-group">
                        <label class="rc-form-label">Кімнат</label>
                        <select name="rooms" class="rc-form-select">
                            <option value="">Будь-яка кількість</option>
                            <option value="1" <?php selected(isset($_GET['rooms']) && $_GET['rooms'] === '1'); ?>>1 кімната</option>
                            <option value="2" <?php selected(isset($_GET['rooms']) && $_GET['rooms'] === '2'); ?>>2 кімнати</option>
                            <option value="3" <?php selected(isset($_GET['rooms']) && $_GET['rooms'] === '3'); ?>>3 кімнати</option>
                            <option value="4" <?php selected(isset($_GET['rooms']) && $_GET['rooms'] === '4'); ?>>4+ кімнати</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="rc-btn rc-btn-primary rc-submit-btn">Знайти</button>
                </form>
            </div>
        </aside>

        <main class="rc-main-content">
            <?php
            if ($is_search) {
                $properties_query = RentalCore_Search_Handler::perform_search();
            } else {
                $properties_query = $wp_query;
            }
            ?>

            <div class="rc-properties-grid">
                <?php if ($properties_query->have_posts()) : ?>
                    <?php while ($properties_query->have_posts()) : $properties_query->the_post(); ?>
                        <?php include RENTAL_CORE_PATH . 'templates/card/property-card-sale.php'; ?>
                    <?php endwhile; ?>
                    <?php wp_reset_postdata(); ?>
                <?php else : ?>
                    <div class="rc-no-results">
                        <p>На жаль, немає об'єктів нерухомості для продажу.</p>
                    </div>
                <?php endif; ?>
            </div>

            <div class="rc-pagination">
                <?php echo paginate_links(array(
                    'total' => $properties_query->max_num_pages
                )); ?>
            </div>
        </main>
    </div>
</div>
</div>

<?php
get_footer();