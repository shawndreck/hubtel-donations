# Hubtel Donations - WordPress Plugin

A simple, focused WordPress plugin for NGOs in Ghana to accept donations via Hubtel payment gateway.

## 🚀 Current Version: 1.2.0

### Latest Features (v1.2.0)
- 📦 **Callback Sample Capture** - Log and view actual Hubtel callbacks
- 👁️ **Admin Panel** - View captured callback payloads for debugging
- 📝 **File Logging** - Persistent callback storage

### Version 1.1.0

✨ **Transaction Status Check API** - Mandatory Hubtel requirement now implemented:
- Check transaction status directly from admin donation detail pages
- View technical details (API request/response) for debugging
- Automatic status updates when callbacks are delayed or missed
- Handles IP whitelisting errors gracefully

## Features

- 🎯 **Single Purpose** - Built specifically for donations, not e-commerce
- 💰 **Multiple Payment Methods** - Mobile Money, Cards, Wallets, GhQR
- 📝 **Simple Integration** - Just add `[hubtel_donation_form]` shortcode
- 🔔 **Email Notifications** - Automatic donor confirmations
- 📊 **Admin Dashboard** - Track all donations with status
- ✅ **Transaction Status Check** - Manual status verification from Hubtel API
- 🔍 **Technical Details** - Debug API requests/responses
- 🔒 **Secure** - WordPress Custom Post Types, no custom tables
- 🌍 **Ghana-Focused** - Built for Ghanaian NGOs

## Installation

### From WordPress.org (Recommended)

1. Log in to WordPress admin
2. Go to Plugins → Add New
3. Search for "Hubtel Donations"
4. Click Install and Activate

### Manual Installation

1. Download the latest release
2. Upload to `/wp-content/plugins/hubtel-donations/`
3. Activate through WordPress admin

### Development Installation

```bash
# Clone the repository
git clone https://github.com/yourusername/hubtel-donations.git
cd hubtel-donations

# Start development environment with Docker
cd .docker
docker-compose up -d

# Access WordPress at http://localhost:8080
# The plugin is automatically mounted and ready to use
```

## Configuration

### 1. Get Hubtel API Credentials

1. Log in to [Hubtel Unity Dashboard](https://unity.hubtel.com/)
2. Navigate to **Sales → Settings → API Credentials**
3. Copy your:
   - **API ID** (username for authentication)
   - **API Key** (password for authentication)
   - **POS Sales ID** (Merchant Account Number)

### 2. Configure Plugin Settings

1. In WordPress admin, go to **Donations → Settings**
2. Enter your credentials:
   - **Hubtel API ID**: Your API ID from Hubtel
   - **Hubtel API Key**: Your API Key from Hubtel
   - **Hubtel Merchant Account Number**: Your POS Sales ID
3. Click **Save Settings**

### 3. Configure Webhook (Critical!)

For automatic payment status updates, you **must** configure the webhook in Hubtel:

1. In Hubtel dashboard, go to **Sales → Settings → Webhooks**
2. Add your callback URL:
   ```
   https://yoursite.com/wp-json/hubtel/v1/callback
   ```
3. Save the configuration

**Note:** Replace `yoursite.com` with your actual domain.

## Usage

### Display Donation Form

Add the shortcode to any page, post, or widget:

```
[hubtel_donation_form]
```

**Compatible with:**
- Classic Editor
- Block Editor (Gutenberg)
- Elementor
- Any page builder that supports shortcodes

### Donation Flow

1. **Donor submits form** with name, email, and amount
2. **Server validates** the submission
3. **Payment initialized** with Hubtel
4. **Donor redirected** to Hubtel checkout
5. **Payment processed** via Mobile Money/Card/Wallet
6. **Webhook callback** updates donation status
7. **Email sent** to donor confirming payment
8. **Admin can view** donation in WordPress dashboard

## Development

### Requirements

- PHP 7.4 or higher
- WordPress 5.8 or higher
- Hubtel merchant account with "Receive Money Online" enabled

### File Structure

```
hubtel-donations/
├── hubtel-donations.php       # Main plugin file
├── includes/
│   ├── Donation_Post_Type.php # Custom post type registration
│   ├── Donation_Form.php      # Shortcode and form handler
│   ├── Hubtel_Service.php     # Hubtel API integration (includes status check)
│   └── Donation_Callback.php  # Webhook/callback handler & AJAX status check
├── assets/
│   ├── donation-form.js       # Frontend JavaScript
│   └── admin-donation-status.js # Admin status check functionality
├── readme.txt                 # WordPress.org readme
├── README.md                  # Developer documentation
├── LICENSE.txt                # GPL v2+ license
├── CHANGELOG.md               # Version history
└── uninstall.php             # Cleanup on uninstall
```

### Local Development

#### Using Docker

```bash
# Start WordPress with Docker Compose
cd /path/to/hubtel-donations-dev
docker-compose up -d

# Access WordPress at http://localhost:8080
# Mount plugins directory for live development
```

#### Testing Webhooks Locally

Use a tunneling service to expose localhost:

```bash
# Using ngrok
ngrok http 8080

# Using localtunnel
npx localtunnel --port 8080
```

Update your Hubtel webhook URL to the tunnel URL:
```
https://abc123.ngrok.io/wp-json/hubtel/v1/callback
```

### Testing

#### Manual Testing

1. Create a test page with `[hubtel_donation_form]`
2. Submit a donation with test amount (1 GHS minimum)
3. Complete payment on Hubtel checkout
4. Verify donation appears in admin with correct status

#### Test Webhook Manually

```bash
curl -X POST https://yoursite.com/wp-json/hubtel/v1/callback \
  -H "Content-Type: application/json" \
  -d '{
    "ResponseCode": "0000",
    "Status": "Success",
    "Data": {
        "CheckoutId": "test123",
        "ClientReference": "DON-1",
        "Status": "Success",
        "Amount": 1.00,
        "Description": "Test payment"
    }
  }'
```

## Filters and Hooks

### Available Filters

```php
// Customize minimum donation amount
add_filter('hubtel_donations_minimum_amount', function($amount) {
    return 5.00; // Change minimum to 5 GHS
});

// Customize email subject
add_filter('hubtel_donation_success_email_subject', function($subject) {
    return 'Thank You for Your Generous Donation!';
});
```

### Available Actions

```php
// Run custom code after successful payment
add_action('hubtel_donation_payment_success', function($donation_id) {
    // Your custom code
}, 10, 1);

// Run custom code after failed payment
add_action('hubtel_donation_payment_failed', function($donation_id) {
    // Your custom code
}, 10, 1);
```

## API Endpoints

### Payment Callback

**Endpoint:** `/wp-json/hubtel/v1/callback`
**Method:** POST
**Public:** Yes (called by Hubtel)

**Request Body:**
```json
{
  "ResponseCode": "0000",
  "Status": "Success",
  "Data": {
    "CheckoutId": "abc123",
    "ClientReference": "DON-123",
    "Status": "Success",
    "Amount": 100.00
  }
}
```

## Troubleshooting

### Donation Status Stays "Pending"

**Cause:** Webhook not configured or not reachable

**Solutions:**
1. Verify webhook URL in Hubtel dashboard
2. Check if URL is publicly accessible
3. Review server firewall rules
4. Check WordPress REST API is enabled
5. Manually test callback endpoint

### Payment Fails with 401 Error

**Cause:** Invalid API credentials

**Solutions:**
1. Verify API ID and API Key from Hubtel dashboard
2. Ensure you're using "Receive Money" credentials (not SMS API)
3. Check Merchant Account Number is correct
4. Confirm "Receive Money Online" is enabled in Hubtel

### Form Not Displaying

**Cause:** Shortcode not recognized

**Solutions:**
1. Verify plugin is activated
2. Clear WordPress cache
3. Check for JavaScript errors in browser console
4. Ensure shortcode is typed correctly: `[hubtel_donation_form]`

## Security

- All user input is sanitized and validated
- AJAX requests use WordPress nonces
- API credentials stored securely in WordPress options
- No sensitive data exposed in frontend
- Follows WordPress coding standards
- GPL v2+ licensed

## Support

- **Plugin Support:** [WordPress.org Forum](https://wordpress.org/support/plugin/hubtel-donations/)
- **Bug Reports:** [GitHub Issues](https://github.com/yourusername/hubtel-donations/issues)
- **Hubtel Docs:** [https://developers.hubtel.com](https://developers.hubtel.com)

## Contributing

Contributions are welcome! Please:

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Submit a pull request

## License

This plugin is licensed under GPL v2 or later.

Copyright (C) 2026 Maxwell Dadzie

This program is free software; you can redistribute it and/or modify it under the terms of the GNU General Public License as published by the Free Software Foundation; either version 2 of the License, or (at your option) any later version.

## Credits

- **Developer:** Maxwell Dadzie
- **Payment Gateway:** [Hubtel](https://hubtel.com)
- **Built for:** NGOs and charitable organizations in Ghana

## Changelog

See [CHANGELOG.md](CHANGELOG.md) for version history.
