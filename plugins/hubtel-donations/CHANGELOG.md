# Changelog

All notable changes to Hubtel Donations will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.0] - 2026-01-19

### Added
- Initial plugin release
- Donation form shortcode `[hubtel_donation_form]`
- Hubtel payment gateway integration
- Support for all Hubtel payment methods (Mobile Money, Cards, Wallets, GhQR)
- Custom Post Type for donation storage
- Admin settings page for Hubtel API credentials
- Donation status tracking (pending, paid, failed)
- Email notifications for successful payments
- Email notifications for failed payments
- REST API endpoint for Hubtel payment callbacks
- Admin columns showing donor details and payment status
- Meta boxes displaying full donation information
- Minimum donation amount validation (1 GHS)
- Server-side form validation
- Client-side form validation
- Donation form styling
- Return URL handling after payment
- Cancellation URL handling
- Security measures (nonce verification, input sanitization)
- WordPress coding standards compliance
- GPL v2+ licensing

### Security
- Input sanitization for all user-submitted data
- Nonce verification for AJAX requests
- WordPress authentication for admin pages
- Secure API credential storage
- Base64 encoded authentication headers

### Documentation
- Complete readme.txt for WordPress.org
- Installation instructions
- Configuration guide
- FAQ section
- Screenshots documentation
- Developer documentation
- License file (GPL v2+)

## [Unreleased]

### Planned Features
- Recurring donation support
- Custom donation amounts (preset options)
- Donation goals and progress bars
- Donor management dashboard
- Export donations to CSV
- Tax receipt generation
- Multi-currency support
- Custom email templates
- Donation widget
- Thank you page customization
- Google Analytics integration
- Donation reports and statistics
