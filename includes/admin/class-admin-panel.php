<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class RentalCore_Admin_Panel {
    
    public function __construct() {
        add_action('admin_menu', array($this, 'add_admin_menu'));
    }
    
    public function add_admin_menu() {
        add_menu_page(
            'RentalCore',
            'RentalCore',
            'manage_options',
            'rentalcore',
            array($this, 'render_admin_page'),
            'dashicons-building',
            58
        );
    }

    public function render_admin_page() {
        // Security check
        if (!current_user_can('manage_options')) {
            wp_die('У вас нет прав для доступа к этой странице.');
        }
        ?>
        <div class="wrap">
            <h1>RentalCore - Управление недвижимостью</h1>
            
            <div class="rc-admin-dashboard">
                <div class="rc-stats-grid">
                    <div class="rc-stat-card">
                        <h3>Всего объектов</h3>
                        <span class="rc-stat-number">
                            <?php 
                            $rental = wp_count_posts('rental_property')->publish;
                            $sale = wp_count_posts('sale_property')->publish;
                            echo $rental + $sale;
                            ?>
                        </span>
                    </div>
                    
                    <div class="rc-stat-card">
                        <h3>Аренда</h3>
                        <span class="rc-stat-number">
                            <?php echo wp_count_posts('rental_property')->publish; ?>
                        </span>
                    </div>
                    
                    <div class="rc-stat-card">
                        <h3>Продажа</h3>
                        <span class="rc-stat-number">
                            <?php echo wp_count_posts('sale_property')->publish; ?>
                        </span>
                    </div>
                </div>
                
                <div class="rc-quick-actions">
                    <h2>Быстрые действия</h2>
                    <div class="rc-action-buttons">
                        <a href="<?php echo admin_url('post-new.php?post_type=rental_property'); ?>" class="button button-primary">
                            Добавить объект аренды
                        </a>
                        <a href="<?php echo admin_url('post-new.php?post_type=sale_property'); ?>" class="button button-primary">
                            Добавить объект продажи
                        </a>
                        <a href="<?php echo admin_url('edit.php?post_type=rental_property'); ?>" class="button">
                            Все объекты аренды
                        </a>
                        <a href="<?php echo admin_url('edit.php?post_type=sale_property'); ?>" class="button">
                            Все объекты продажи
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
}