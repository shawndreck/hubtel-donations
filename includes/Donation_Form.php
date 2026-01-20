<?php

defined('ABSPATH') or die('No script kiddies please!');

/**
 * Register donation form shortcode
 */
add_shortcode('hubtel_donation_form', 'hubtel_render_donation_form');

/**
 * Register donation button shortcode (opens modal)
 */
add_shortcode('hubtel_donation_button', 'hubtel_render_donation_button');

/**
 * Render the donation form
 */
function hubtel_render_donation_form()
{
    ob_start();
    ?>
    <div class="hubtel-donation-form-wrapper">
        <form id="hubtel-donation-form" class="hubtel-donation-form">
            <div class="form-messages"></div>

            <div class="form-group">
                <label for="donor_name">Full Name *</label>
                <input type="text"
                    id="donor_name"
                    name="donor_name"
                    required
                    class="form-control">
            </div>

            <div class="form-group">
                <label for="donor_email">Email Address *</label>
                <input type="email"
                    id="donor_email"
                    name="donor_email"
                    required
                    class="form-control">
            </div>

            <div class="form-group">
                <label for="amount">Donation Amount (GHS) *</label>
                <input type="number"
                    id="amount"
                    name="amount"
                    min="1"
                    step="0.01"
                    required
                    class="form-control"
                    placeholder="Minimum 1 GHS">
            </div>

            <div class="form-group">
                <button type="submit" class="btn-donate">Donate Now</button>
            </div>
        </form>
    </div>

    <style>
        .hubtel-donation-form-wrapper {
            max-width: 500px;
            margin: 0 auto;
            padding: 20px;
        }

        .hubtel-donation-form .form-group {
            margin-bottom: 20px;
        }

        .hubtel-donation-form label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
        }

        .hubtel-donation-form .form-control {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
        }

        .hubtel-donation-form .btn-donate {
            background-color: #5cb85c;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
            width: 100%;
        }

        .hubtel-donation-form .btn-donate:hover {
            background-color: #4cae4c;
        }

        .hubtel-donation-form .btn-donate:disabled {
            background-color: #ccc;
            cursor: not-allowed;
        }

        .form-messages {
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 4px;
            display: none;
        }

        .form-messages.error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
            display: block;
        }

        .form-messages.success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            display: block;
        }
    </style>
<?php
        return ob_get_clean();
}

/**
 * Render donation button that opens modal
 */
function hubtel_render_donation_button($atts)
{
    // Parse shortcode attributes
    $atts = shortcode_atts([
        'text' => 'Donate Now',
        'class' => '',
        'style' => 'default', // default, primary, success
    ], $atts);

    ob_start();
    ?>
    <button type="button"
            class="hubtel-donation-trigger <?php echo esc_attr($atts['class']); ?> hubtel-btn-<?php echo esc_attr($atts['style']); ?>"
            onclick="hubtelOpenDonationModal()">
        <?php echo esc_html($atts['text']); ?>
    </button>

    <!-- Modal overlay -->
    <div id="hubtel-donation-modal" class="hubtel-modal" style="display: none;">
        <div class="hubtel-modal-overlay" onclick="hubtelCloseDonationModal()"></div>
        <div class="hubtel-modal-content">
            <button type="button" class="hubtel-modal-close" onclick="hubtelCloseDonationModal()">&times;</button>
            <h2 class="hubtel-modal-title">Make a Donation</h2>
            <?php echo hubtel_render_donation_form(); ?>
        </div>
    </div>

    <style>
        /* Button Styles */
        .hubtel-donation-trigger {
            padding: 12px 30px;
            font-size: 16px;
            font-weight: 600;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .hubtel-btn-default {
            background-color: #5cb85c;
            color: white;
        }

        .hubtel-btn-default:hover {
            background-color: #4cae4c;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }

        .hubtel-btn-primary {
            background-color: #007bff;
            color: white;
        }

        .hubtel-btn-primary:hover {
            background-color: #0056b3;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }

        .hubtel-btn-success {
            background-color: #28a745;
            color: white;
        }

        .hubtel-btn-success:hover {
            background-color: #218838;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }

        /* Modal Styles */
        .hubtel-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 999999;
        }

        .hubtel-modal-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(4px);
        }

        .hubtel-modal-content {
            position: relative;
            background: white;
            width: 90%;
            max-width: 600px;
            margin: 50px auto;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
            max-height: 90vh;
            overflow-y: auto;
            animation: hubtelSlideDown 0.3s ease;
        }

        @keyframes hubtelSlideDown {
            from {
                opacity: 0;
                transform: translateY(-50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .hubtel-modal-close {
            position: absolute;
            top: 15px;
            right: 15px;
            background: none;
            border: none;
            font-size: 32px;
            line-height: 1;
            color: #999;
            cursor: pointer;
            padding: 0;
            width: 32px;
            height: 32px;
            transition: color 0.2s;
        }

        .hubtel-modal-close:hover {
            color: #333;
        }

        .hubtel-modal-title {
            margin: 0 0 20px 0;
            font-size: 24px;
            color: #333;
        }

        /* Adjust form wrapper in modal */
        .hubtel-modal .hubtel-donation-form-wrapper {
            margin: 0;
            padding: 0;
            max-width: none;
        }

        /* Mobile responsive */
        @media (max-width: 768px) {
            .hubtel-modal-content {
                width: 95%;
                margin: 20px auto;
                padding: 20px;
            }

            .hubtel-modal-title {
                font-size: 20px;
            }
        }
    </style>

    <script>
        function hubtelOpenDonationModal() {
            document.getElementById('hubtel-donation-modal').style.display = 'block';
            document.body.style.overflow = 'hidden'; // Prevent body scroll
        }

        function hubtelCloseDonationModal() {
            document.getElementById('hubtel-donation-modal').style.display = 'none';
            document.body.style.overflow = ''; // Restore body scroll
        }

        // Close modal on Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                hubtelCloseDonationModal();
            }
        });
    </script>
<?php
        return ob_get_clean();
}

/**
 * Enqueue frontend scripts
 */
add_action('wp_enqueue_scripts', 'hubtel_enqueue_form_scripts');

function hubtel_enqueue_form_scripts()
{
    // Only enqueue if shortcode is present
    global $post;
    if (is_a($post, 'WP_Post') && (has_shortcode($post->post_content, 'hubtel_donation_form') || has_shortcode($post->post_content, 'hubtel_donation_button'))) {
        wp_enqueue_script(
            'hubtel-donation-form',
            HUBTEL_DONATIONS_URL . 'assets/donation-form.js',
            [], // No dependencies
            HUBTEL_DONATIONS_VERSION, // Version
            true // In footer
        );

        // Pass AJAX URL to JavaScript
        wp_localize_script('hubtel-donation-form', 'hubtelDonations', [
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('hubtel_donation_nonce'),
        ]);
    }
}

/**
 * Handle AJAX form submission
 */
add_action('wp_ajax_hubtel_process_donation', 'hubtel_process_donation');
add_action('wp_ajax_nopriv_hubtel_process_donation', 'hubtel_process_donation');

function hubtel_process_donation()
{
    // Verify nonce
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'hubtel_donation_nonce')) {
        wp_send_json_error(['message' => 'Security check failed']);
    }

    // Server-side validation
    $donor_name = sanitize_text_field($_POST['donor_name'] ?? '');
    $donor_email = sanitize_email($_POST['donor_email'] ?? '');
    $amount = floatval($_POST['amount'] ?? 0);

    // Validate required fields
    if (empty($donor_name)) {
        wp_send_json_error(['message' => 'Please enter your name']);
    }

    if (empty($donor_email) || !is_email($donor_email)) {
        wp_send_json_error(['message' => 'Please enter a valid email address']);
    }

    if ($amount < 1) {
        wp_send_json_error(['message' => 'Minimum donation amount is 1 GHS']);
    }

    // Create donation post
    $donation_id = wp_insert_post([
        'post_title' => 'Donation from ' . $donor_name . ' - ' . current_time('mysql'),
        'post_type' => 'hubtel_donation',
        'post_status' => 'publish',
    ]);

    if (is_wp_error($donation_id)) {
        wp_send_json_error(['message' => 'Failed to create donation record']);
    }

    // Save donation meta
    update_post_meta($donation_id, 'donor_name', $donor_name);
    update_post_meta($donation_id, 'donor_email', $donor_email);
    update_post_meta($donation_id, 'amount', $amount);
    update_post_meta($donation_id, 'status', 'pending');

    // Initialize payment with Hubtel
    $hubtel = new Hubtel_Service();
    $payment = $hubtel->initializePayment($donation_id, $amount, $donor_name, $donor_email);

    if (!$payment['success']) {
        // Update donation status to failed
        update_post_meta($donation_id, 'status', 'failed');
        wp_send_json_error(['message' => $payment['message']]);
    }

    // Return success with checkout URL
    wp_send_json_success([
        'checkout_url' => $payment['checkout_url'],
        'message' => 'Redirecting to payment...',
    ]);
}
