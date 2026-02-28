# Changelog

All notable changes to RentalCore will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.0] - 2026-02-27

### Added
- Uninstall cleanup functionality
- Final production-ready refactor

### Changed
- Improved plugin header with complete WordPress metadata
- Standardized text domain to 'rental-core' across all files
- Internationalized all user-facing strings
- Codebase prepared for production use

### Fixed
- SQL injection vulnerability in availability queries
- Date validation with format checking and range validation
- DateTime exception handling in booking calculations

### Security
- Added prepared statements for all database queries
- Implemented input sanitization for all user inputs
- Added output escaping for email content
- Added ABSPATH guards to all PHP files
- Implemented nonce verification on AJAX requests
- Added capability checks where appropriate

## [0.9.0] - 2026-02-15

### Added
- WooCommerce booking integration with custom product type
- Automated email notifications for bookings and contact requests
- AJAX handlers for availability checking and cart operations

### Changed
- Improved booking form UI with date pickers
- Enhanced property card layout

### Fixed
- Booking price calculation accuracy

## [0.8.0] - 2026-02-01

### Added
- Custom database table for booking management
- Real-time availability checking for rental properties
- Booking system with date range selection

### Changed
- Refactored availability logic into separate class

### Fixed
- Date conflict detection in overlapping bookings

## [0.7.0] - 2026-01-15

### Added
- Custom post types for rental and sale properties
- Custom taxonomies for locations, property types, and amenities
- Advanced search and filtering system
- Property gallery with lightbox functionality
- Interactive Google Maps integration
- Shortcodes for property grids and search forms
- Basic property archive and single templates

---

[1.0.0]: https://github.com/yourusername/rentalcore/releases/tag/v1.0.0
[0.9.0]: https://github.com/yourusername/rentalcore/releases/tag/v0.9.0
[0.8.0]: https://github.com/yourusername/rentalcore/releases/tag/v0.8.0
[0.7.0]: https://github.com/yourusername/rentalcore/releases/tag/v0.7.0
