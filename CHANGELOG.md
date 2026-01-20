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

## [1.2.0] - 2026-01-20

### Added
- **Callback Sample Capture** - Automatically log all Hubtel callbacks for debugging and Hubtel team support
- Admin panel to view captured callback samples (Donations → Callback Samples)
- File logging to `wp-content/uploads/hubtel-callbacks.log` with complete payload details
- Database storage of last 20 callbacks with full metadata
- Copy-to-clipboard functionality for easy sharing of callback JSON
- Download log file button for sending to Hubtel support team
- Expandable sections showing full JSON, raw body, and headers
- IP address and timestamp tracking for each callback
- Clear all samples button for data cleanup

### Changed
- Enhanced callback handler to capture and store complete request details
- Added raw body and headers capture alongside parsed JSON data

## [1.1.0] - 2026-01-20

### Added
- **Transaction Status Check API** - Mandatory implementation to check transaction status when callbacks are not received
- Admin "Check Transaction Status" button on donation detail pages
- Real-time status checking from Hubtel's Transaction Status API
- Technical details toggler showing request/response information for debugging
- Automatic status updates when checking reveals different status
- Storage of transaction details (external transaction ID, payment method, charges, amount after charges)
- Pre-populated technical details from last status check
- Helpful message when no technical details are available yet
- Support for clientReference, hubtelTransactionId, and networkTransactionId parameters
- Handling of IP whitelisting errors (403 responses)
- Admin JavaScript for dynamic status checking without page reload

### Changed
- Enhanced callback handler to store additional transaction metadata
- Improved donation detail page UI with color-coded status display
- Technical details section now always visible with toggle functionality
- Status check results persist in database (overwrites previous to prevent bloat)

### Fixed
- Technical details toggler remains functional after status checks
- No automatic page reload - updates happen dynamically
- Proper error handling for non-whitelisted IP addresses

### Documentation
- Updated README with Transaction Status Check feature
- Added notes about IP whitelisting requirements
- Documented POS Sales ID usage in status check API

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
