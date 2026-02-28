<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class RentalCore_Availability {
    
    private $table_name;
    
    public function __construct() {
        global $wpdb;
        $this->table_name = $wpdb->prefix . 'rental_bookings';
    }
    
    public function check_availability($property_id, $check_in, $check_out) {
        global $wpdb;
        
        // Validate dates
        if (!$this->is_valid_date($check_in) || !$this->is_valid_date($check_out)) {
            return false;
        }
        
        // Ensure check_out is after check_in
        if (strtotime($check_out) <= strtotime($check_in)) {
            return false;
        }
        
        $table_name = $this->table_name;
        $sql = $wpdb->prepare("
            SELECT COUNT(*) 
            FROM `{$table_name}` 
            WHERE property_id = %d 
            AND status IN ('confirmed', 'pending') 
            AND (
                (check_in_date <= %s AND check_out_date >= %s) OR
                (check_in_date <= %s AND check_out_date >= %s) OR
                (check_in_date >= %s AND check_out_date <= %s)
            )
        ", $property_id, $check_in, $check_in, $check_out, $check_out, $check_in, $check_out);
        
        $conflicts = $wpdb->get_var($sql);
        
        return $conflicts == 0;
    }
    
    public function calculate_price($property_id, $check_in, $check_out) {
        // Validate dates
        if (!$this->is_valid_date($check_in) || !$this->is_valid_date($check_out)) {
            return 0;
        }
        
        // Ensure check_out is after check_in
        if (strtotime($check_out) <= strtotime($check_in)) {
            return 0;
        }
        
        $price_per_night = get_post_meta($property_id, '_rc_price_per_night', true);
        $nights = (strtotime($check_out) - strtotime($check_in)) / (60 * 60 * 24);
        
        return $price_per_night * $nights;
    }
    
    /**
     * Validate date format (Y-m-d)
     *
     * @param string $date Date string to validate
     * @return bool True if valid, false otherwise
     */
    private function is_valid_date($date) {
        if (empty($date)) {
            return false;
        }
        
        $d = DateTime::createFromFormat('Y-m-d', $date);
        return $d && $d->format('Y-m-d') === $date;
    }
}