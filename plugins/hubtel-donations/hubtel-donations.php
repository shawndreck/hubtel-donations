<?php

/**
 * Plugin Name: Hubtel Donations
 * Description: A plugin to facilitate donations via Hubtel payment gateway for NGOs.
 * Version: 1.0.0
 * Author: Maxwell Dadzie
 * License: GPL2+
 * License URI: https://www.gnu.org/licenses/gpl-2.0.txt
 */
defined('ABSPATH') or die('No script kiddies please!');

// Define plugin path constant (used later)
define('HUBTEL_DONATIONS_PATH', plugin_dir_path(__FILE__));
define('HUBTEL_DONATIONS_URL', plugin_dir_url(__FILE__));
define('HUBTEL_DONATIONS_VERSION', '1.0.0');

//Load required files in order
require_once HUBTEL_DONATIONS_PATH . 'includes/Donation_Post_Type.php';
require_once HUBTEL_DONATIONS_PATH . 'includes/Hubtel_Service.php';
require_once HUBTEL_DONATIONS_PATH . 'includes/Donation_Form.php';
require_once HUBTEL_DONATIONS_PATH . 'includes/Donation_Callback.php';

// Initialize components
add_action('init', 'hubtel_donations_init');
add_action('admin_menu', 'hubtel_donations_settings_menu');
add_action('admin_init', 'hubtel_donations_register_settings');
add_action('admin_enqueue_scripts', 'hubtel_donations_enqueue_admin_scripts');

/**
 * Initialize plugin components
 */
function hubtel_donations_init()
{
    // Components are initialized via their own hooks in respective files
}

/**
 * Enqueue admin scripts and styles
 */
function hubtel_donations_enqueue_admin_scripts($hook)
{
    // Only load on donation edit page
    global $post_type;
    if ($post_type !== 'hubtel_donation') {
        return;
    }

    // Enqueue admin donation status check script
    wp_enqueue_script(
        'hubtel-admin-donation-status',
        HUBTEL_DONATIONS_URL . 'assets/admin-donation-status.js',
        ['jquery'],
        HUBTEL_DONATIONS_VERSION,
        true
    );

    // Localize script with AJAX URL and nonce
    wp_localize_script('hubtel-admin-donation-status', 'hubtelAdmin', [
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('hubtel_check_status'),
    ]);
}

/**
 * Add settings page to admin menu
 */
function hubtel_donations_settings_menu()
{
    add_submenu_page(
        'edit.php?post_type=hubtel_donation',
        'Hubtel Donations Settings',
        'Settings',
        'manage_options',
        'hubtel-donations-settings',
        'hubtel_donations_settings_page'
    );
}

/**
 * Register plugin settings
 */
function hubtel_donations_register_settings()
{
    register_setting('hubtel_donations_settings', 'hubtel_api_id');
    register_setting('hubtel_donations_settings', 'hubtel_api_key');
    register_setting('hubtel_donations_settings', 'hubtel_merchant_account');
}

/**
 * Render settings page
 */
function hubtel_donations_settings_page()
{
    if (!current_user_can('manage_options')) {
        return;
    }

    // Save settings message
    if (isset($_GET['settings-updated'])) {
        add_settings_error('hubtel_donations_messages', 'hubtel_donations_message', 'Settings Saved', 'updated');
    }
    settings_errors('hubtel_donations_messages');
    ?>
    <div class="wrap">
        <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
        <form method="post" action="options.php">
            <?php
                settings_fields('hubtel_donations_settings');
    ?>
            <table class="form-table">
                <tr>
                    <th scope="row">
                        <label for="hubtel_api_id">Hubtel API ID</label>
                    </th>
                    <td>
                        <input type="text"
                            id="hubtel_api_id"
                            name="hubtel_api_id"
                            value="<?php echo esc_attr(get_option('hubtel_api_id')); ?>"
                            class="regular-text">
                        <p class="description">Your Hubtel API ID (username for authentication)</p>
                    </td>
                </tr>

                <tr>
                    <th scope="row">
                        <label for="hubtel_api_key">Hubtel API Key</label>
                    </th>
                    <td>
                        <input type="password"
                            id="hubtel_api_key"
                            name="hubtel_api_key"
                            value="<?php echo esc_attr(get_option('hubtel_api_key')); ?>"
                            class="regular-text">
                        <p class="description">Your Hubtel API Key (password for authentication)</p>
                    </td>
                </tr>

                <tr>
                    <th scope="row">
                        <label for="hubtel_merchant_account">Hubtel Merchant Account Number</label>
                    </th>
                    <td>
                        <input type="text"
                            id="hubtel_merchant_account"
                            name="hubtel_merchant_account"
                            value="<?php echo esc_attr(get_option('hubtel_merchant_account')); ?>"
                            class="regular-text">
                        <p class="description">Your Hubtel merchant account number</p>
                    </td>
                </tr>
            </table>
            <?php submit_button('Save Settings'); ?>
        </form>
    </div>
<?php
}


/**
 * Activation hook - flush rewrite rules
 */
register_activation_hook(__FILE__, 'hubtel_donations_activate');
function hubtel_donations_activate()
{
    // Trigger post type registration
    require_once HUBTEL_DONATIONS_PATH . 'includes/Donation_Post_Type.php';
    flush_rewrite_rules();
}


/**
 * Deactivation hook
 */
register_deactivation_hook(__FILE__, 'hubtel_donations_deactivate');
function hubtel_donations_deactivate()
{
    flush_rewrite_rules();
}
