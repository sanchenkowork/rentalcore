<?php
/**
 * Archive template for rental properties
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$search_params = RentalCore_Search_Handler::get_search_params();
$is_search = !empty($search_params['location']);
?>

<div class="rc-container">
<div class="rc-archive-page rc-rental-archive">
    <header class="rc-archive-header">
        <?php if ($is_search): ?>
            <h1 class="rc-archive-title"><?php echo RentalCore_Search_Handler::get_seo_title(); ?></h1>
            <div class="rc-archive-description">
                <p>Результаты поиска</p>
            </div>
        <?php else: ?>
            <h1 class="rc-archive-title">Аренда квартир</h1>
            <div class="rc-archive-description">
                <p>Выберите идеальную квартиру для вашего отдыха</p>
            </div>
        <?php endif; ?>
    </header>

    <div class="rc-archive-content">
        <aside class="rc-sidebar">
            <div class="rc-search-widget">
                <h3>Поиск</h3>
                <form class="rc-search-form" method="GET">
                    <div class="rc-form-group">
                        <label class="rc-form-label">Локация</label>
                        <select name="location" class="rc-form-select">
                            <option value="">Все локации</option>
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
                        <label class="rc-form-label">Тип недвижимости</label>
                        <select name="type" class="rc-form-select">
                            <option value="">Все типы</option>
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
                        <label class="rc-form-label">Цена за ночь (до)</label>
                        <input type="number" name="max_price" placeholder="Макс. цена" 
                               value="<?php echo isset($_GET['max_price']) ? esc_attr($_GET['max_price']) : ''; ?>" 
                               class="rc-form-input">
                    </div>
                    
                    <button type="submit" class="rc-btn rc-btn-primary rc-submit-btn">Найти</button>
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
                        <?php include RENTAL_CORE_PATH . 'templates/card/property-card-rental.php'; ?>
                    <?php endwhile; ?>
                    <?php wp_reset_postdata(); ?>
                <?php else : ?>
                    <div class="rc-no-results">
                        <p>К сожалению, нет доступных объектов для аренды.</p>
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