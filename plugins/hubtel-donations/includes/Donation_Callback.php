<?php

defined('ABSPATH') or die('No script kiddies please!');

/**
 * Register REST API endpoint for Hubtel callbacks
 */
add_action('rest_api_init', 'hubtel_register_callback_endpoint');

function hubtel_register_callback_endpoint()
{
    register_rest_route('hubtel/v1', '/callback', [
        'methods' => 'POST',
        'callback' => 'hubtel_handle_payment_callback',
        'permission_callback' => '__return_true', // Hubtel will call this publicly
    ]);
}

/**
 * Handle payment callback from Hubtel
 */
function hubtel_handle_payment_callback($request)
{
    // Get callback data
    $body = $request->get_json_params();
    $raw_body = $request->get_body();
    $headers = $request->get_headers();

    // Log the callback for debugging
    error_log('Hubtel Callback: ' . print_r($body, true));
    
    // Store callback for admin viewing and Hubtel team sample
    hubtel_store_callback_sample($body, $raw_body, $headers);

    /**
     * Sample Hubtel Callback Structure:
     * {
     *   "Data": {
     *     "Status": "Success",
     *     "TransactionId": "1234567",
     *     "ClientReference": "DONATION-123-1234567890",
     *     "Amount": 100.00,
     *     "Description": "Donation from John Doe"
     *   },
     *   "ResponseCode": "0000"
     * }
     */

    if (!isset($body['Data']) || !isset($body['ResponseCode'])) {
        return new WP_REST_Response([
            'success' => false,
            'message' => 'Invalid callback data',
        ], 400);
    }

    $data = $body['Data'];
    $response_code = $body['ResponseCode'];

    // Extract donation ID from client reference
    $client_reference = $data['ClientReference'] ?? '';

    // Find donation post by reference
    $donation_id = null;

    // Try to get donation by client reference format: DON-{ID} or DONATION-{ID}
    if (strpos($client_reference, 'DON-') === 0) {
        $parts = explode('-', $client_reference);
        if (isset($parts[1])) {
            $donation_id = intval($parts[1]);
        }
    }

    // Alternative: Search by client reference stored in meta
    if (!$donation_id) {
        $args = [
            'post_type' => 'hubtel_donation',
            'meta_query' => [
                [
                    'key' => 'hubtel_reference',
                    'value' => $data['TransactionId'] ?? '',
                ],
            ],
            'posts_per_page' => 1,
        ];
        $donations = get_posts($args);
        if (!empty($donations)) {
            $donation_id = $donations[0]->ID;
        }
    }

    if (!$donation_id) {
        error_log('Hubtel Callback: Donation not found for reference ' . $client_reference);
        return new WP_REST_Response([
            'success' => false,
            'message' => 'Donation not found',
        ], 404);
    }

    // Check if donation exists
    $donation = get_post($donation_id);
    if (!$donation || $donation->post_type !== 'hubtel_donation') {
        return new WP_REST_Response([
            'success' => false,
            'message' => 'Invalid donation',
        ], 404);
    }

    // Determine payment status
    $payment_status = 'failed';
    if ($response_code === '0000' && isset($data['Status']) && $data['Status'] === 'Success') {
        $payment_status = 'paid';
    }

    // Update donation meta
    update_post_meta($donation_id, 'status', $payment_status);
    update_post_meta($donation_id, 'hubtel_reference', $data['TransactionId'] ?? '');
    update_post_meta($donation_id, 'hubtel_external_reference', $data['externalTransactionId'] ?? '');
    update_post_meta($donation_id, 'payment_method', $data['paymentMethod'] ?? '');
    update_post_meta($donation_id, 'payment_date', current_time('mysql'));

    // Store additional transaction details for status checks
    if (isset($data['amount'])) {
        update_post_meta($donation_id, 'hubtel_amount', $data['amount']);
    }
    if (isset($data['charges'])) {
        update_post_meta($donation_id, 'hubtel_charges', $data['charges']);
    }
    if (isset($data['amountAfterCharges'])) {
        update_post_meta($donation_id, 'hubtel_amount_after_charges', $data['amountAfterCharges']);
    }

    // Get donor details
    $donor_name = get_post_meta($donation_id, 'donor_name', true);
    $donor_email = get_post_meta($donation_id, 'donor_email', true);
    $amount = get_post_meta($donation_id, 'amount', true);

    // Send email notification
    if ($payment_status === 'paid') {
        hubtel_send_success_email($donor_name, $donor_email, $amount, $donation_id);
    } else {
        hubtel_send_failed_email($donor_name, $donor_email, $amount, $donation_id);
    }

    return new WP_REST_Response([
        'success' => true,
        'message' => 'Callback processed',
    ], 200);
}

/**
 * Send success email to donor
 */
function hubtel_send_success_email($donor_name, $donor_email, $amount, $donation_id)
{
    $to = $donor_email;
    $subject = 'Thank You for Your Donation';

    $message = "Dear {$donor_name},\n\n";
    $message .= "Thank you for your generous donation of GHS " . number_format($amount, 2) . "!\n\n";
    $message .= "Your donation has been received successfully.\n\n";
    $message .= "Donation Reference: #" . $donation_id . "\n";
    $message .= "Amount: GHS " . number_format($amount, 2) . "\n";
    $message .= "Date: " . current_time('F j, Y g:i a') . "\n\n";
    $message .= "Your support makes a real difference. Thank you for your generosity!\n\n";
    $message .= "Best regards,\n";
    $message .= get_bloginfo('name');

    $headers = ['Content-Type: text/plain; charset=UTF-8'];

    wp_mail($to, $subject, $message, $headers);
}

/**
 * Send failed payment email to donor
 */
function hubtel_send_failed_email($donor_name, $donor_email, $amount, $donation_id)
{
    $to = $donor_email;
    $subject = 'Donation Payment Failed';

    $message = "Dear {$donor_name},\n\n";
    $message .= "We're sorry, but your donation payment of GHS " . number_format($amount, 2) . " could not be processed.\n\n";
    $message .= "Donation Reference: #" . $donation_id . "\n";
    $message .= "Amount: GHS " . number_format($amount, 2) . "\n\n";
    $message .= "If you would like to try again, please visit our website.\n\n";
    $message .= "If you have any questions, please contact us.\n\n";
    $message .= "Best regards,\n";
    $message .= get_bloginfo('name');

    $headers = ['Content-Type: text/plain; charset=UTF-8'];

    wp_mail($to, $subject, $message, $headers);
}

/**
 * Handle return URL (when user comes back from Hubtel)
 */
add_action('template_redirect', 'hubtel_handle_return_url');

function hubtel_handle_return_url()
{
    // Check if this is a donation complete redirect
    if (isset($_GET['donation_complete'])) {
        $donation_id = intval($_GET['donation_complete']);
        $status = get_post_meta($donation_id, 'status', true);

        // Redirect to a thank you page or show message
        // For now, we'll just add a query parameter
        if ($status === 'paid') {
            wp_redirect(home_url('?donation_status=success'));
        } else {
            wp_redirect(home_url('?donation_status=pending'));
        }
        exit;
    }

    // Check if this is a cancelled donation
    if (isset($_GET['donation_cancelled'])) {
        wp_redirect(home_url('?donation_status=cancelled'));
        exit;
    }
}

/**
 * Display donation status messages
 */
add_action('wp_footer', 'hubtel_display_status_messages');

function hubtel_display_status_messages()
{
    if (!isset($_GET['donation_status'])) {
        return;
    }

    $status = $_GET['donation_status'];
    $message = '';
    $type = 'info';

    switch ($status) {
        case 'success':
            $message = 'Thank you! Your donation was successful. You will receive a confirmation email shortly.';
            $type = 'success';
            break;
        case 'pending':
            $message = 'Your donation is being processed. You will receive a confirmation email once payment is confirmed.';
            $type = 'info';
            break;
        case 'cancelled':
            $message = 'Your donation was cancelled. If you would like to try again, please submit the form.';
            $type = 'warning';
            break;
    }

    if ($message) {
        ?>
        <div style="position: fixed; top: 20px; right: 20px; background: <?php
                                                                                    echo $type === 'success' ? '#d4edda' : ($type === 'warning' ? '#fff3cd' : '#d1ecf1');
        ?>; color: <?php
                    echo $type === 'success' ? '#155724' : ($type === 'warning' ? '#856404' : '#0c5460');
        ?>; padding: 15px 20px; border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.2); z-index: 9999; max-width: 400px;">
            <?php echo esc_html($message); ?>
        </div>
        <script>
            setTimeout(function() {
                const msg = document.querySelector('[style*="position: fixed"]');
                if (msg) msg.style.display = 'none';
            }, 5000);
        </script>
<?php
    }
}

/**
 * AJAX handler to check transaction status from admin
 */
add_action('wp_ajax_hubtel_check_transaction_status', 'hubtel_ajax_check_transaction_status');

function hubtel_ajax_check_transaction_status()
{
    // Verify nonce
    check_ajax_referer('hubtel_check_status', 'nonce');

    // Check user permissions
    if (!current_user_can('edit_posts')) {
        wp_send_json_error(['message' => 'Unauthorized access']);
    }

    // Get donation ID
    $donation_id = isset($_POST['donation_id']) ? intval($_POST['donation_id']) : 0;

    if (!$donation_id) {
        wp_send_json_error(['message' => 'Invalid donation ID']);
    }

    // Get donation details
    $donation = get_post($donation_id);
    if (!$donation || $donation->post_type !== 'hubtel_donation') {
        wp_send_json_error(['message' => 'Donation not found']);
    }

    // Get transaction identifiers
    $client_reference = 'DON-' . $donation_id;
    $hubtel_transaction_id = get_post_meta($donation_id, 'hubtel_reference', true);
    $network_transaction_id = get_post_meta($donation_id, 'hubtel_external_reference', true);

    // Initialize Hubtel service
    $hubtel = new Hubtel_Service();

    // Check transaction status
    $result = $hubtel->checkTransactionStatus(
        $client_reference,
        $hubtel_transaction_id,
        $network_transaction_id
    );

    // If successful, update donation meta with latest status
    if ($result['success'] && isset($result['data'])) {
        $data = $result['data'];

        // Map Hubtel status to our status
        $status_map = [
            'Paid' => 'paid',
            'Unpaid' => 'pending',
            'Refunded' => 'refunded',
        ];

        $new_status = $status_map[$data['status']] ?? 'pending';
        $old_status = get_post_meta($donation_id, 'status', true);

        // Update status if changed
        if ($new_status !== $old_status) {
            update_post_meta($donation_id, 'status', $new_status);
        }

        // Update transaction details
        if (isset($data['transactionId'])) {
            update_post_meta($donation_id, 'hubtel_reference', $data['transactionId']);
        }
        if (isset($data['externalTransactionId'])) {
            update_post_meta($donation_id, 'hubtel_external_reference', $data['externalTransactionId']);
        }
        if (isset($data['paymentMethod'])) {
            update_post_meta($donation_id, 'payment_method', $data['paymentMethod']);
        }
        if (isset($data['amount'])) {
            update_post_meta($donation_id, 'hubtel_amount', $data['amount']);
        }
        if (isset($data['charges'])) {
            update_post_meta($donation_id, 'hubtel_charges', $data['charges']);
        }
        if (isset($data['amountAfterCharges'])) {
            update_post_meta($donation_id, 'hubtel_amount_after_charges', $data['amountAfterCharges']);
        }

        // Store the last status check
        update_post_meta($donation_id, 'last_status_check', current_time('mysql'));
        update_post_meta($donation_id, 'last_status_check_result', json_encode($result));
    }

    // Return result
    wp_send_json_success($result);
}

/**
 * Store callback sample for admin viewing and Hubtel team
 */
function hubtel_store_callback_sample($body, $raw_body, $headers)
{
    $upload_dir = wp_upload_dir();
    $log_file = $upload_dir['basedir'] . '/hubtel-callbacks.log';
    
    // Prepare callback entry
    $callback_entry = [
        'timestamp' => current_time('mysql'),
        'date_formatted' => current_time('Y-m-d H:i:s'),
        'headers' => $headers,
        'body_parsed' => $body,
        'body_raw' => $raw_body,
        'ip_address' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
        'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown',
    ];
    
    // Write to log file
    $log_entry = "=== Hubtel Callback Received ===" . PHP_EOL;
    $log_entry .= "Timestamp: " . $callback_entry['date_formatted'] . PHP_EOL;
    $log_entry .= "IP Address: " . $callback_entry['ip_address'] . PHP_EOL;
    $log_entry .= "Raw Body: " . $raw_body . PHP_EOL;
    $log_entry .= "Parsed Data: " . json_encode($body, JSON_PRETTY_PRINT) . PHP_EOL;
    $log_entry .= "Headers: " . json_encode($headers, JSON_PRETTY_PRINT) . PHP_EOL;
    $log_entry .= str_repeat("=", 50) . PHP_EOL . PHP_EOL;
    
    file_put_contents($log_file, $log_entry, FILE_APPEND);
    
    // Store in database (keep last 20 callbacks)
    $stored_callbacks = get_option('hubtel_callback_samples', []);
    
    // Add new callback to beginning
    array_unshift($stored_callbacks, $callback_entry);
    
    // Keep only last 20
    $stored_callbacks = array_slice($stored_callbacks, 0, 20);
    
    update_option('hubtel_callback_samples', $stored_callbacks);
}

/**
 * Add admin menu for callback samples
 */
add_action('admin_menu', 'hubtel_add_callback_samples_menu', 20);

function hubtel_add_callback_samples_menu()
{
    add_submenu_page(
        'edit.php?post_type=hubtel_donation',
        'Callback Samples',
        'Callback Samples',
        'manage_options',
        'hubtel-callback-samples',
        'hubtel_callback_samples_page'
    );
}

/**
 * Display callback samples admin page
 */
function hubtel_callback_samples_page()
{
    if (!current_user_can('manage_options')) {
        return;
    }
    
    $callbacks = get_option('hubtel_callback_samples', []);
    $upload_dir = wp_upload_dir();
    $log_file = $upload_dir['basedir'] . '/hubtel-callbacks.log';
    $log_url = $upload_dir['baseurl'] . '/hubtel-callbacks.log';
    ?>
    <div class="wrap">
        <h1>Hubtel Callback Samples</h1>
        
        <div class="notice notice-info">
            <p><strong>For Hubtel Team:</strong> These are the actual callback payloads received from Hubtel's API.</p>
            <p>
                <strong>Log File:</strong> 
                <?php if (file_exists($log_file)): ?>
                    <a href="<?php echo esc_url($log_url); ?>" target="_blank" class="button">Download Log File</a>
                    <code><?php echo esc_html($log_file); ?></code>
                <?php else: ?>
                    <em>No callbacks logged yet. File will be created when first callback is received.</em>
                <?php endif; ?>
            </p>
        </div>
        
        <?php if (empty($callbacks)): ?>
            <div class="notice notice-warning">
                <p>No callbacks received yet. Callbacks will appear here when Hubtel sends payment notifications.</p>
            </div>
        <?php else: ?>
            <p>Showing last <?php echo count($callbacks); ?> callbacks (most recent first):</p>
            
            <?php foreach ($callbacks as $index => $callback): ?>
                <div class="card" style="margin-bottom: 20px;">
                    <h2 style="margin-top: 0;">
                        Callback #<?php echo ($index + 1); ?> 
                        <small style="color: #666; font-weight: normal;">
                            - <?php echo esc_html($callback['date_formatted']); ?>
                        </small>
                    </h2>
                    
                    <p>
                        <strong>IP Address:</strong> <?php echo esc_html($callback['ip_address']); ?><br>
                        <strong>Client Reference:</strong> <?php echo esc_html($callback['body_parsed']['Data']['ClientReference'] ?? 'N/A'); ?><br>
                        <strong>Status:</strong> <?php echo esc_html($callback['body_parsed']['Data']['Status'] ?? 'N/A'); ?><br>
                        <strong>Response Code:</strong> <?php echo esc_html($callback['body_parsed']['ResponseCode'] ?? 'N/A'); ?>
                    </p>
                    
                    <details style="margin-top: 10px;">
                        <summary style="cursor: pointer; font-weight: bold; padding: 10px; background: #f0f0f0; border-radius: 4px;">
                            Show Full Payload (JSON)
                        </summary>
                        <div style="margin-top: 10px;">
                            <button type="button" class="button" onclick="copyToClipboard<?php echo $index; ?>()">
                                Copy JSON
                            </button>
                            <pre id="callback-json-<?php echo $index; ?>" style="background: #f5f5f5; padding: 15px; overflow-x: auto; border: 1px solid #ddd; border-radius: 4px; margin-top: 10px;"><?php echo esc_html(json_encode($callback['body_parsed'], JSON_PRETTY_PRINT)); ?></pre>
                            
                            <script>
                            function copyToClipboard<?php echo $index; ?>() {
                                var text = document.getElementById('callback-json-<?php echo $index; ?>').textContent;
                                navigator.clipboard.writeText(text).then(function() {
                                    alert('JSON copied to clipboard!');
                                });
                            }
                            </script>
                        </div>
                    </details>
                    
                    <details style="margin-top: 10px;">
                        <summary style="cursor: pointer; font-weight: bold; padding: 10px; background: #f0f0f0; border-radius: 4px;">
                            Show Raw Body
                        </summary>
                        <pre style="background: #f5f5f5; padding: 15px; overflow-x: auto; border: 1px solid #ddd; border-radius: 4px; margin-top: 10px;"><?php echo esc_html($callback['body_raw']); ?></pre>
                    </details>
                    
                    <details style="margin-top: 10px;">
                        <summary style="cursor: pointer; font-weight: bold; padding: 10px; background: #f0f0f0; border-radius: 4px;">
                            Show Headers
                        </summary>
                        <pre style="background: #f5f5f5; padding: 15px; overflow-x: auto; border: 1px solid #ddd; border-radius: 4px; margin-top: 10px;"><?php echo esc_html(json_encode($callback['headers'], JSON_PRETTY_PRINT)); ?></pre>
                    </details>
                </div>
            <?php endforeach; ?>
            
            <form method="post" onsubmit="return confirm('Are you sure you want to clear all callback samples?');">
                <?php wp_nonce_field('hubtel_clear_callbacks', 'hubtel_clear_nonce'); ?>
                <button type="submit" name="clear_callbacks" class="button button-secondary">Clear All Callback Samples</button>
            </form>
        <?php endif; ?>
    </div>
    <?php
    
    // Handle clear action
    if (isset($_POST['clear_callbacks']) && check_admin_referer('hubtel_clear_callbacks', 'hubtel_clear_nonce')) {
        delete_option('hubtel_callback_samples');
        if (file_exists($log_file)) {
            unlink($log_file);
        }
        echo '<div class="notice notice-success"><p>Callback samples cleared!</p></div>';
        echo '<script>setTimeout(function(){ window.location.reload(); }, 1000);</script>';
    }
}
