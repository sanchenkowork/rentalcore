## WordPress Integration

The plugin integrates with WordPress and WooCommerce using hooks instead of modifying core:

- AJAX requests are handled via `wp_ajax_*` and `wp_ajax_nopriv_*` actions
- Cart data is attached using `woocommerce_add_cart_item_data`
- Booking is created after checkout using `woocommerce_checkout_order_processed`
- Email notifications use `wp_mail()`

This ensures the plugin remains extensible and compatible with updates.

# Booking Flow

A concise explanation of how the rental booking system works.

---

## 30-Second Overview

This is a WooCommerce-integrated booking system for property rentals. Users select dates on a property page, the system checks availability, adds the booking to a WooCommerce cart, and completes checkout like a normal product purchase. After checkout, the booking is saved to a custom database table and confirmation emails are sent to both customer and admin.

---

## How It Works (Step by Step)

1. **User selects dates** on the property page and clicks "Add to Cart"

2. **AJAX request** sends booking data (property ID, dates, guest info) to the server with a security nonce

3. **Availability check** queries the database for conflicting bookings on the same property and dates

4. **Add to WooCommerce cart** - If available, booking data is attached to the cart item as metadata

5. **Checkout process** - User proceeds through standard WooCommerce checkout (no payment required for this demo)

6. **Save booking** - After order completion, booking details are saved to a custom table linking the WooCommerce order to the property and dates

7. **Email notifications** - Confirmation emails are sent to the customer and admin with booking details

---

## Architecture Strengths

### 1. Separation of Concerns
Different classes handle specific tasks: one manages availability checking, another handles cart operations, and a third manages the database. This makes the code organized and easier to maintain.

### 2. WooCommerce Integration (Not Dependence)
The plugin uses WooCommerce for cart and checkout but stores booking data in its own table. If WooCommerce is removed, the core booking data remains intact.

### 3. Security-First Design
Every user input is sanitized before processing. Date formats are validated. Database queries use prepared statements. All file access is protected.

---

## Potential Improvements

### 1. Add Booking Management UI
Currently there is no admin interface to view or manage bookings from the custom table. An admin dashboard showing upcoming bookings would improve usability.

### 2. Implement Payment Gateway Integration
The current demo uses "Cash on Delivery" as a placeholder. Integrating with Stripe or PayPal would make this a production-ready booking system with actual payment processing.

---

## Quick Interview Talking Points

- **Tech Stack:** WordPress + WooCommerce + Custom Database Table
- **Key Challenge:** Preventing double-bookings through availability checking
- **Data Flow:** Frontend → AJAX → Availability Check → Cart → Order → Database
- **Security Approach:** Sanitization at every input point + prepared statements
- **Integration Strategy:** Hooks into WooCommerce rather than modifying core

---

**Use Case:** This system works for vacation rentals, equipment bookings, appointment scheduling, or any scenario requiring date-based reservations with availability checking.
