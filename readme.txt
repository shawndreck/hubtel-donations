=== Hubtel Donations ===
Contributors: maxwelldadzie
Tags: donations, hubtel, payment gateway, ghana, mobile money
Requires at least: 5.8
Tested up to: 6.4
Requires PHP: 7.4
Stable tag: 1.2.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Accept donations via Hubtel payment gateway for NGOs in Ghana. Supports Mobile Money, Bank Cards, Wallets, and GhQR.

== Description ==

Hubtel Donations is a simple, lightweight WordPress plugin designed specifically for NGOs and charitable organizations in Ghana to accept donations through the Hubtel payment gateway.

**Key Features:**

* 🎯 **Single Purpose** - Built specifically for donations (not e-commerce)
* 💰 **Multiple Payment Methods** - Mobile Money, Bank Cards, Hubtel Wallet, G-Money, Zeepay, GhQR
* 📝 **Simple Shortcode** - Embed donation form anywhere with `[hubtel_donation_form]`
* 🔔 **Email Notifications** - Automatic donor confirmation emails
* 📊 **Admin Dashboard** - View all donations with status tracking
* 🔒 **Secure** - Uses WordPress Custom Post Types (no custom database tables)
* 🌍 **Ghana-Focused** - Built specifically for Ghanaian NGOs

**How It Works:**

1. Donor fills out the donation form on your website
2. Donor is redirected to Hubtel's secure checkout page
3. Donor completes payment via their preferred method
4. Donation status is updated automatically via webhook
5. Donor receives confirmation email
6. NGO staff can view all donations in WordPress admin

**No WooCommerce Required!**

This plugin is standalone and does not depend on WooCommerce or any e-commerce platform. It's designed to be simple, clean, and focused solely on accepting donations.

== Installation ==

**Automatic Installation:**

1. Log in to your WordPress admin panel
2. Navigate to Plugins → Add New
3. Search for "Hubtel Donations"
4. Click "Install Now" and then "Activate"

**Manual Installation:**

1. Download the plugin ZIP file
2. Log in to WordPress admin panel
3. Navigate to Plugins → Add New → Upload Plugin
4. Choose the ZIP file and click "Install Now"
5. Click "Activate Plugin"

**Configuration:**

1. Go to Donations → Settings
2. Enter your Hubtel API credentials:
   - **API ID** - From your Hubtel dashboard
   - **API Key** - From your Hubtel dashboard
   - **Merchant Account Number** - Your POS Sales ID
3. Click "Save Settings"

**Getting Hubtel Credentials:**

1. Log in to [Hubtel Unity Dashboard](https://unity.hubtel.com/)
2. Navigate to Sales → Settings → API Credentials
3. Copy your API ID and API Key
4. Find your POS Sales ID (Merchant Account Number)

**Configure Webhook (Important!):**

1. In Hubtel dashboard, go to Sales → Settings → Webhooks
2. Add your callback URL: `https://yoursite.com/wp-json/hubtel/v1/callback`
3. Save the webhook configuration

== Frequently Asked Questions ==

= Do I need a Hubtel account? =

Yes, you need a Hubtel merchant account with "Receive Money Online" enabled. Sign up at [https://hubtel.com](https://hubtel.com).

= Does this work with WooCommerce? =

No, this plugin is standalone and does not require or integrate with WooCommerce. It's built specifically for simple donation workflows.

= What payment methods are supported? =

The plugin supports all Hubtel payment methods:
- MTN Mobile Money
- Vodafone Cash
- AirtelTigo Money
- Visa/Mastercard
- Hubtel Wallet
- G-Money
- Zeepay
- GhQR
- Cash/Cheque

= How do I display the donation form? =

Use the shortcode `[hubtel_donation_form]` in any post, page, or widget. It's compatible with Elementor and other page builders.

= Can I customize the donation form? =

The form includes basic styling. You can customize it further using CSS in your theme's stylesheet.

= What happens to donation data? =

Donations are stored as WordPress Custom Post Types in your database. No external services store your data.

= Do donors receive email confirmations? =

Yes, donors automatically receive email confirmations for both successful and failed payments.

= Is there a minimum donation amount? =

Yes, the minimum donation amount is 1 GHS (Ghanaian Cedis).

= Can I test before going live? =

Yes, you can test using Hubtel's test credentials. Contact Hubtel support for sandbox access.

= What if the payment callback fails? =

You can manually check payment status in your Hubtel dashboard. The plugin also supports manual status updates.

== Screenshots ==

1. Donation form displayed on the frontend
2. Admin donations list with status indicators
3. Individual donation details in admin
4. Plugin settings page
5. Donor email confirmation

== Changelog ==

= 1.2.0 - 2026-01-20 =
* Added: Callback sample capture for debugging and Hubtel team support
* Added: Admin panel to view last 20 callback samples (Donations → Callback Samples)
* Added: Automatic logging to file (wp-content/uploads/hubtel-callbacks.log)
* Added: Copy-to-clipboard functionality for callback JSON
* Added: Download log file button for easy sharing with Hubtel support
* Added: Expandable sections for full JSON, raw body, and headers
* Added: IP address and timestamp tracking
* Changed: Enhanced callback handler to capture complete request details

= 1.1.0 - 2026-01-20 =
* Added: Transaction Status Check API integration (mandatory Hubtel requirement)
* Added: "Check Transaction Status" button on donation detail pages in admin
* Added: Technical details toggler showing API request/response for debugging
* Added: Automatic status updates when manual check reveals different status
* Added: Storage of additional transaction metadata (external transaction ID, charges, payment method)
* Added: Pre-populated technical details from last status check
* Changed: Enhanced donation detail page UI with color-coded status indicators
* Changed: Technical details section now always visible with helpful messaging
* Fixed: Technical details toggler remains functional after status checks
* Fixed: Dynamic updates without page reload

= 1.0.0 - 2026-01-19 =
* Initial release
* Donation form shortcode
* Hubtel payment integration
* Custom post type for donations
* Email notifications
* Admin settings page
* Payment callback handling
* Support for all Hubtel payment methods

== Upgrade Notice ==

= 1.2.0 =
Adds callback sample capture for easier debugging and support. View and download actual Hubtel callback payloads from admin panel.

= 1.1.0 =
Important update: Adds mandatory Transaction Status Check API to verify payment status when callbacks fail. Includes admin UI improvements for better transaction monitoring.

= 1.0.0 =
Initial release of Hubtel Donations plugin.

== Support ==

For support, please visit:
- Plugin Support Forum: [WordPress.org Support](https://wordpress.org/support/plugin/hubtel-donations/)
- Hubtel Documentation: [https://developers.hubtel.com](https://developers.hubtel.com)
- Report Issues: [GitHub Issues](https://github.com/yourusername/hubtel-donations/issues)

== Privacy Policy ==

This plugin:
- Stores donor information (name, email, amount) in your WordPress database
- Sends payment data to Hubtel for processing
- Does not share data with any third parties except Hubtel
- Complies with GDPR requirements for data storage

== Credits ==

Developed by Maxwell Dadzie
Hubtel Payment Gateway: [Hubtel](https://hubtel.com)
