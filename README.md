# Hubtel Donations - WordPress Plugin Development

A focused WordPress plugin for NGOs in Ghana to accept donations via Hubtel payment gateway.

## 🚀 Current Version: 1.2.0

### Latest Features
- ✅ Transaction Status Check API (mandatory Hubtel requirement)
- ✅ Callback Sample Capture for debugging
- ✅ Admin UI for viewing callback payloads
- ✅ Technical details toggler for API debugging

## 📁 Project Structure

```
hubtel-donations-dev/
├── docker-compose.yml           # Local WordPress development environment
├── plugins/
│   ├── index.php               # Directory protection
│   └── hubtel-donations/       # Main plugin directory
│       ├── hubtel-donations.php
│       ├── includes/
│       │   ├── Donation_Post_Type.php
│       │   ├── Donation_Form.php
│       │   ├── Hubtel_Service.php
│       │   └── Donation_Callback.php
│       ├── assets/
│       │   ├── donation-form.js
│       │   └── admin-donation-status.js
│       ├── dist/               # Production builds
│       │   └── hubtel-donations-1.2.0.zip
│       ├── build.sh            # Build script
│       ├── readme.txt          # WordPress.org format
│       ├── README.md           # Developer docs
│       └── CHANGELOG.md        # Version history
```

## 🛠️ Development Setup

### Prerequisites
- Docker & Docker Compose
- Git

### Quick Start

```bash
# Clone the repository
git clone <repository-url>
cd hubtel-donations-dev

# Start WordPress with Docker
docker-compose up -d

# Access WordPress
# URL: http://localhost:8080
# Database: wp/wp/wp
```

### Working with the Plugin

The plugin is automatically mounted in the WordPress container:
```bash
# Plugin path in container
/var/www/html/wp-content/plugins/hubtel-donations
```

Changes made to files are immediately reflected (no rebuild needed).

## 🔧 Configuration

### 1. WordPress Setup
1. Access http://localhost:8080
2. Complete WordPress installation
3. Activate "Hubtel Donations" plugin

### 2. Hubtel API Credentials
1. Get credentials from [Hubtel Unity Dashboard](https://unity.hubtel.com/)
2. Navigate to: **Sales → Settings → API Credentials**
3. In WordPress: **Donations → Settings**
4. Enter:
   - API ID
   - API Key
   - Merchant Account Number (POS Sales ID: `2032355`)

### 3. Webhook Configuration

**For Local Development:**
Use a tunnel service to expose localhost:

```bash
# Using ngrok
ngrok http 8080

# Or using localtunnel
npx localtunnel --port 8080
```

Then configure webhook in Hubtel:
- URL: `https://your-tunnel-url/wp-json/hubtel/v1/callback`

**For Production:**
- URL: `https://yoursite.com/wp-json/hubtel/v1/callback`
- **Important:** Submit your production IP to Hubtel for whitelisting

## 📦 Building for Production

```bash
cd plugins/hubtel-donations
bash build.sh
```

Output: `dist/hubtel-donations-1.2.0.zip`

## 🧪 Testing

### Test Donation Flow
1. Create a page with shortcode: `[hubtel_donation_form]`
2. Fill donation form (minimum 1 GHS)
3. Complete payment on Hubtel checkout
4. Check donation in admin: **Donations → All Donations**

### Test Status Check
1. Open any donation in admin
2. Click "Check Transaction Status" button
3. View technical details (request/response)

### View Callback Samples
1. Navigate to: **Donations → Callback Samples**
2. View captured callbacks
3. Download log file or copy JSON

## 📊 Database Structure

### Custom Post Type
- **Type:** `hubtel_donation`
- **Supports:** title
- **Public:** false (admin only)

### Post Meta Fields
```
donor_name                    # Donor's name
donor_email                   # Donor's email
amount                        # Donation amount
status                        # pending, paid, failed, refunded
hubtel_reference             # Hubtel transaction ID
hubtel_external_reference    # Network transaction ID (from telco)
payment_method               # mobilemoney, card, wallet, etc.
payment_date                 # Payment completion timestamp
hubtel_amount                # Amount from Hubtel
hubtel_charges               # Transaction charges
hubtel_amount_after_charges  # Net amount
last_status_check            # Last manual status check timestamp
last_status_check_result     # Full API response (JSON)
```

### WordPress Options
```
hubtel_api_id                # API credentials
hubtel_api_key
hubtel_merchant_account
hubtel_callback_samples      # Last 20 callbacks (array)
```

## 🔌 API Endpoints

### Public Endpoints

**Donation Form Handler**
```
POST /wp-admin/admin-ajax.php?action=hubtel_process_donation
```

**Payment Callback** (Hubtel calls this)
```
POST /wp-json/hubtel/v1/callback
```

### Admin AJAX Endpoints

**Transaction Status Check**
```
POST /wp-admin/admin-ajax.php?action=hubtel_check_transaction_status
```

## 📝 Version History

### v1.2.0 (2026-01-20)
- Added callback sample capture system
- Admin panel for viewing callbacks
- File logging to wp-content/uploads

### v1.1.0 (2026-01-20)
- Implemented Transaction Status Check API
- Added admin UI with technical details toggler
- Dynamic status updates without page reload

### v1.0.0 (2026-01-19)
- Initial release
- Donation form with shortcode
- Hubtel payment integration
- Email notifications

## 🐛 Debugging

### Enable WordPress Debug Mode

Edit `wp-config.php` (or use Docker env vars):
```php
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);
```

View logs:
- WordPress: `/wp-content/debug.log`
- Hubtel Callbacks: `/wp-content/uploads/hubtel-callbacks.log`

### Common Issues

**Callback not received:**
- Verify webhook URL is configured in Hubtel
- Check tunnel is running (local dev)
- Verify IP is whitelisted (production)

**Status check returns 403:**
- IP not whitelisted by Hubtel
- Contact Hubtel to whitelist your server IP

**Database URL wrong:**
```bash
# Update WordPress URLs
docker-compose exec db mysql -uwp -pwp wp -e \
  "UPDATE wp_options SET option_value='http://localhost:8080' \
   WHERE option_name IN ('siteurl', 'home');"
```

## 📋 Git Workflow

```bash
# Create feature branch
git checkout -b feature/your-feature

# Make changes and commit
git add .
git commit -m "Description of changes"

# Push to remote
git push origin feature/your-feature

# Merge to main after review
git checkout main
git merge feature/your-feature
git push origin main
```

## 🚀 Deployment

### Manual Upload
1. Download: `dist/hubtel-donations-1.2.0.zip`
2. WordPress Admin: **Plugins → Add New → Upload**
3. Activate plugin
4. Configure settings

### Via FTP/SFTP
```bash
# Upload entire plugin folder
scp -r plugins/hubtel-donations/ user@server:/path/to/wp-content/plugins/
```

## 📞 Support & Resources

- **Hubtel Documentation:** https://developers.hubtel.com
- **WordPress Codex:** https://codex.wordpress.org
- **Plugin Support:** Create an issue in this repository

## 📄 License

GPL v2 or later

## 👨‍💻 Author

Maxwell Dadzie

---

**Note:** This is a development repository. For production use, always use the built ZIP file from `dist/` directory.
