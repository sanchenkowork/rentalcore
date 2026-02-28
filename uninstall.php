<?php
/**
 * Uninstall script for RentalCore plugin
 * 
 * This file is executed when the plugin is deleted via WordPress admin
 */

// Prevent direct access
if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

// Check user capabilities
if (!current_user_can('activate_plugins')) {
    return;
}

global $wpdb;

// Drop custom table
$table_name = $wpdb->prefix . 'rental_bookings';
$wpdb->query("DROP TABLE IF EXISTS `{$table_name}`");

// Delete plugin options (add any custom options here if needed)
delete_option('rentalcore_version');
delete_option('rentalcore_db_version');

// Clear any transients
delete_transient('rentalcore_stats');
