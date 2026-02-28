# RentalCore Architecture

Simple explanation of how the plugin is organized.

---

## 1. Overview

RentalCore is a WordPress plugin for property rentals and sales. It:
- Creates custom property listings (rental and sale)
- Manages bookings with availability checking
- Integrates with WooCommerce for booking checkout
- Sends email notifications
- Provides search and filtering

---

## 2. Main Components

```
rental-core.php         - Main plugin file, initializes everything
includes/
  admin/               - Admin dashboard
  bookings/            - Booking system (availability, emails, AJAX)
  post-types/          - Custom post types (properties, taxonomies)
  woo/                 - WooCommerce integration
templates/             - HTML templates for property pages
assets/                - CSS and JavaScript files
uninstall.php          - Cleanup when plugin is deleted
```

---

## 3. Key Classes

### Main Plugin
- **RentalCore** - Main class that loads all components

### Bookings
- **RentalCore_Availability** - Checks if dates are available and calculates prices
- **RentalCore_Booking_System** - Saves bookings to database
- **RentalCore_Booking_Emails** - Sends email notifications
- **RentalCore_Booking_AJAX** - Handles AJAX requests (check availability, contact forms)

### WooCommerce
- **RentalCore_WC_Booking_Product** - Custom WooCommerce product type for bookings
- **RentalCore_WC_Booking_Cart** - Adds booking data to cart and checkout
- **RentalCore_WC_Booking_AJAX** - AJAX for cart operations

### Properties
- **RentalCore_CPT_Manager** - Registers rental_property and sale_property post types
- **RentalCore_Taxonomies** - Registers location, type, and amenity taxonomies
- **RentalCore_Meta_Manager** - Handles property meta fields (price, rooms, etc.)

### Search
- **RentalCore_Search_Handler** - Processes search requests and builds queries
- **RentalCore_Shortcodes** - Displays property grids

---

## 4. Data Flow: How Booking Works

```
1. User selects dates on property page
   ↓
2. JavaScript sends AJAX request to check_availability()
   ↓
3. RentalCore_Availability checks database for conflicts
   ↓
4. If available, user clicks "Add to Cart"
   ↓
5. RentalCore_WC_Booking_Cart adds booking data to WooCommerce cart
   ↓
6. User proceeds to checkout
   ↓
7. On order completion, RentalCore_WC_Integration creates booking in database
   ↓
8. RentalCore_Booking_Emails sends notification to admin
```

---

## 5. Important Functions

### Booking Availability
- `check_availability($property_id, $check_in, $check_out)` - Returns true/false
- `calculate_price($property_id, $check_in, $check_out)` - Returns total price
- `is_valid_date($date)` - Validates Y-m-d format

### Database
- `create_booking($data)` - Saves booking to wp_rental_bookings table
- `get_bookings_for_property($property_id)` - Gets all bookings for a property

### Emails
- `send_booking_notification($booking_id, $guest_info)` - Emails admin about new booking
- `send_contact_notification($property_id, $name, $phone, $email, $message)` - Emails about inquiries

### WooCommerce
- `add_booking_to_cart($product_id, $booking_data)` - Adds booking to WooCommerce cart
- `calculate_booking_total($property_id, $check_in, $check_out)` - Calculates cart price

---

## Quick Reference

| If you want to... | Look in... |
|-------------------|------------|
| Fix availability logic | includes/bookings/class-booking-availability.php |
| Change email content | includes/bookings/class-booking-email.php |
| Modify property fields | includes/post-types/meta/ |
| Adjust cart behavior | includes/woo/class-wc-booking-cart.php |
| Change templates | templates/ |
| Add CSS/JS | assets/ |

---

**Tip:** All include files have `ABSPATH` guards at the top to prevent direct access.
