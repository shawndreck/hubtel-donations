<?php

defined('ABSPATH') or die('No script kiddies please!');

/**
 * Register Donation Custom Post Type
 */
add_action('init', 'hubtel_register_donation_post_type');

function hubtel_register_donation_post_type()
{
    register_post_type('hubtel_donation', [
        'labels' => [
            'name' => 'Donations',
            'singular_name' => 'Donation',
            'add_new' => 'Add New',
            'add_new_item' => 'Add New Donation',
            'edit_item' => 'View Donation',
            'view_item' => 'View Donation',
            'search_items' => 'Search Donations',
            'not_found' => 'No donations found',
        ],
        'public' => false,
        'show_ui' => true,
        'menu_icon' => 'dashicons-heart',
        'supports' => ['title'],
        'capabilities' => [
            'create_posts' => false, // Removes "Add New" button
        ],
        'map_meta_cap' => true,
    ]);
}

/**
 * Add custom admin columns
 */
add_filter('manage_hubtel_donation_posts_columns', 'hubtel_donation_columns');

function hubtel_donation_columns($columns)
{
    // Remove default columns and add custom ones
    return [
        'cb' => $columns['cb'],
        'title' => 'Donation ID',
        'donor_name' => 'Donor Name',
        'donor_email' => 'Donor Email',
        'amount' => 'Amount (GHS)',
        'status' => 'Status',
        'date' => 'Date',
    ];
}

/**
 * Populate custom admin columns
 */
add_action('manage_hubtel_donation_posts_custom_column', 'hubtel_donation_column_content', 10, 2);

function hubtel_donation_column_content($column, $post_id)
{
    switch ($column) {
        case 'donor_name':
            echo esc_html(get_post_meta($post_id, 'donor_name', true));
            break;
        case 'donor_email':
            echo esc_html(get_post_meta($post_id, 'donor_email', true));
            break;
        case 'amount':
            $amount = get_post_meta($post_id, 'amount', true);
            echo $amount ? 'GHS ' . number_format((float)$amount, 2) : '-';
            break;
        case 'status':
            $status = get_post_meta($post_id, 'status', true);
            $status_colors = [
                'pending' => '#f0ad4e',
                'paid' => '#5cb85c',
                'failed' => '#d9534f',
            ];
            $color = isset($status_colors[$status]) ? $status_colors[$status] : '#999';
            echo '<span style="color: ' . esc_attr($color) . '; font-weight: bold;">'
                . esc_html(ucfirst($status)) . '</span>';
            break;
    }
}

/**
 * Make admin columns sortable
 */
add_filter('manage_edit-hubtel_donation_sortable_columns', 'hubtel_donation_sortable_columns');

function hubtel_donation_sortable_columns($columns)
{
    $columns['amount'] = 'amount';
    $columns['status'] = 'status';
    return $columns;
}

/**
 * Add meta box to show donation details
 */
add_action('add_meta_boxes', 'hubtel_add_donation_meta_boxes');

function hubtel_add_donation_meta_boxes()
{
    add_meta_box(
        'hubtel_donation_details',
        'Donation Details',
        'hubtel_donation_details_callback',
        'hubtel_donation',
        'normal',
        'high'
    );
}

/**
 * Render donation details meta box
 */
function hubtel_donation_details_callback($post)
{
    $donor_name = get_post_meta($post->ID, 'donor_name', true);
    $donor_email = get_post_meta($post->ID, 'donor_email', true);
    $amount = get_post_meta($post->ID, 'amount', true);
    $status = get_post_meta($post->ID, 'status', true);
    $hubtel_reference = get_post_meta($post->ID, 'hubtel_reference', true);
    $hubtel_external_reference = get_post_meta($post->ID, 'hubtel_external_reference', true);
    $payment_method = get_post_meta($post->ID, 'payment_method', true);
    $payment_date = get_post_meta($post->ID, 'payment_date', true);
    $last_status_check = get_post_meta($post->ID, 'last_status_check', true);
    $last_status_check_result = get_post_meta($post->ID, 'last_status_check_result', true);
    $hubtel_amount = get_post_meta($post->ID, 'hubtel_amount', true);
    $hubtel_charges = get_post_meta($post->ID, 'hubtel_charges', true);
    $hubtel_amount_after_charges = get_post_meta($post->ID, 'hubtel_amount_after_charges', true);

    // Decode last check result if available
    $previous_check = null;
    if ($last_status_check_result) {
        $previous_check = json_decode($last_status_check_result, true);
    }
    ?>
    <table class="form-table">
        <tr>
            <th><strong>Donor Name:</strong></th>
            <td><?php echo esc_html($donor_name); ?></td>
        </tr>
        <tr>
            <th><strong>Donor Email:</strong></th>
            <td><?php echo esc_html($donor_email); ?></td>
        </tr>
        <tr>
            <th><strong>Amount:</strong></th>
            <td>GHS <?php echo number_format((float)$amount, 2); ?></td>
        </tr>
        <tr>
            <th><strong>Status:</strong></th>
            <td>
                <span id="donation-status-display" style="font-weight: bold; color: <?php
                        echo $status === 'paid' ? '#28a745' : ($status === 'pending' ? '#ffc107' : '#dc3545');
    ?>;">
                    <?php echo esc_html(ucfirst($status)); ?>
                </span>
            </td>
        </tr>
        <tr>
            <th><strong>Hubtel Transaction ID:</strong></th>
            <td><?php echo esc_html($hubtel_reference ?: 'N/A'); ?></td>
        </tr>
        <?php if ($hubtel_external_reference): ?>
        <tr>
            <th><strong>Network Transaction ID:</strong></th>
            <td><?php echo esc_html($hubtel_external_reference); ?></td>
        </tr>
        <?php endif; ?>
        <?php if ($payment_method): ?>
        <tr>
            <th><strong>Payment Method:</strong></th>
            <td><?php echo esc_html(ucfirst($payment_method)); ?></td>
        </tr>
        <?php endif; ?>
        <tr>
            <th><strong>Payment Date:</strong></th>
            <td><?php echo $payment_date ? esc_html($payment_date) : 'Pending'; ?></td>
        </tr>
        <?php if ($hubtel_amount): ?>
        <tr>
            <th><strong>Hubtel Amount:</strong></th>
            <td>GHS <?php echo number_format((float)$hubtel_amount, 2); ?></td>
        </tr>
        <?php endif; ?>
        <?php if ($hubtel_charges): ?>
        <tr>
            <th><strong>Transaction Charges:</strong></th>
            <td>GHS <?php echo number_format((float)$hubtel_charges, 2); ?></td>
        </tr>
        <?php endif; ?>
        <?php if ($hubtel_amount_after_charges): ?>
        <tr>
            <th><strong>Amount After Charges:</strong></th>
            <td>GHS <?php echo number_format((float)$hubtel_amount_after_charges, 2); ?></td>
        </tr>
        <?php endif; ?>
        <?php if ($last_status_check): ?>
        <tr>
            <th><strong>Last Status Check:</strong></th>
            <td><?php echo esc_html($last_status_check); ?></td>
        </tr>
        <?php endif; ?>
    </table>

    <div style="margin-top: 20px;">
        <button type="button" id="hubtel-check-status-btn" class="button button-primary" data-donation-id="<?php echo esc_attr($post->ID); ?>">
            <span class="dashicons dashicons-update" style="margin-top: 3px;"></span> Check Transaction Status
        </button>
        <span id="hubtel-status-message" style="margin-left: 10px; font-weight: bold;"></span>
    </div>

    <?php if ($previous_check): ?>
    <div id="hubtel-last-check-info" style="margin-top: 20px; padding: 15px; background: #f0f8ff; border-left: 4px solid #0066cc; border-radius: 4px;">
        <h3 style="margin-top: 0; font-size: 14px; color: #0066cc;">
            <span class="dashicons dashicons-info" style="margin-top: 2px;"></span>
            Last Status Check Results
        </h3>

        <?php if ($previous_check['success'] && isset($previous_check['data'])): ?>
            <div style="margin-top: 10px;">
                <p style="margin: 5px 0;"><strong>Status:</strong>
                    <span style="color: <?php
                        echo $previous_check['data']['status'] === 'Paid' ? '#28a745' :
                            ($previous_check['data']['status'] === 'Unpaid' ? '#ffc107' : '#6c757d');
            ?>;">
                        <?php echo esc_html($previous_check['data']['status']); ?>
                    </span>
                </p>
                <?php if (isset($previous_check['data']['amount'])): ?>
                <p style="margin: 5px 0;"><strong>Amount:</strong> GHS <?php echo number_format((float)$previous_check['data']['amount'], 2); ?></p>
                <?php endif; ?>
                <?php if (isset($previous_check['data']['charges'])): ?>
                <p style="margin: 5px 0;"><strong>Charges:</strong> GHS <?php echo number_format((float)$previous_check['data']['charges'], 2); ?></p>
                <?php endif; ?>
                <?php if (isset($previous_check['data']['amountAfterCharges'])): ?>
                <p style="margin: 5px 0;"><strong>Amount After Charges:</strong> GHS <?php echo number_format((float)$previous_check['data']['amountAfterCharges'], 2); ?></p>
                <?php endif; ?>
                <?php if (isset($previous_check['data']['paymentMethod'])): ?>
                <p style="margin: 5px 0;"><strong>Payment Method:</strong> <?php echo esc_html($previous_check['data']['paymentMethod']); ?></p>
                <?php endif; ?>
                <?php if (isset($previous_check['data']['date'])): ?>
                <p style="margin: 5px 0;"><strong>Transaction Date:</strong> <?php echo esc_html($previous_check['data']['date']); ?></p>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div style="margin-top: 10px; color: #dc3545;">
                <p style="margin: 5px 0;"><strong>Status:</strong> Failed</p>
                <p style="margin: 5px 0;"><strong>Message:</strong> <?php echo esc_html($previous_check['message'] ?? 'Unknown error'); ?></p>
            </div>
        <?php endif; ?>

        <p style="margin: 10px 0 0 0; font-size: 12px; color: #666;">
            <em>Last checked: <?php echo esc_html($last_status_check); ?></em>
        </p>
    </div>
    <?php endif; ?>

    <div id="hubtel-technical-details" style="margin-top: 20px;">
        <button type="button" id="hubtel-toggle-technical" class="button" style="margin-bottom: 10px;">
            <span class="dashicons dashicons-visibility" style="margin-top: 3px;"></span>
            <span id="toggle-text">Show Technical Details</span>
        </button>

        <div id="hubtel-technical-content" style="display: none; background: #f5f5f5; padding: 15px; border: 1px solid #ddd; border-radius: 4px;">
            <?php if ($previous_check && isset($previous_check['technical_details'])): ?>
            <h4 style="margin-top: 0;">Request Details</h4>
            <pre id="hubtel-request-details" style="background: #fff; padding: 10px; overflow-x: auto; font-size: 12px;"><?php
                if (isset($previous_check['technical_details']['request'])) {
                    $req = $previous_check['technical_details']['request'];
                    echo 'HTTP Method: ' . esc_html($req['method']) . "\n";
                    echo 'URL: ' . esc_html($req['url']) . "\n";
                    echo 'Timestamp: ' . esc_html($req['timestamp']) . "\n";
                    echo "\nHeaders:\n";
                    echo 'Authorization: ' . esc_html($req['headers']['Authorization']);
                }
                ?></pre>

            <h4>Response Details</h4>
            <pre id="hubtel-response-details" style="background: #fff; padding: 10px; overflow-x: auto; font-size: 12px;"><?php
                    if (isset($previous_check['technical_details']['response'])) {
                        $res = $previous_check['technical_details']['response'];
                        if (isset($res['error'])) {
                            echo 'Error: ' . esc_html($res['error']) . "\n";
                            echo 'Timestamp: ' . esc_html($res['timestamp']);
                        } else {
                            echo 'HTTP Status Code: ' . esc_html($res['status_code']) . "\n";
                            echo 'Timestamp: ' . esc_html($res['timestamp']) . "\n\n";
                            echo "Response Body:\n";
                            echo esc_html(json_encode($res['body'], JSON_PRETTY_PRINT));
                        }
                    }
    ?></pre>
            <?php else: ?>
            <div id="hubtel-no-details" style="padding: 20px; text-align: center; color: #666;">
                <span class="dashicons dashicons-info" style="font-size: 48px; color: #ddd; margin-bottom: 10px;"></span>
                <p style="margin: 10px 0; font-size: 14px;"><strong>No technical details available yet.</strong></p>
                <p style="margin: 0; font-size: 13px;">Click the <strong>"Check Transaction Status"</strong> button above to check the transaction status and view technical details.</p>
            </div>
            <h4 style="margin-top: 0; display: none;">Request Details</h4>
            <pre id="hubtel-request-details" style="background: #fff; padding: 10px; overflow-x: auto; font-size: 12px; display: none;"></pre>

            <h4 style="display: none;">Response Details</h4>
            <pre id="hubtel-response-details" style="background: #fff; padding: 10px; overflow-x: auto; font-size: 12px; display: none;"></pre>
            <?php endif; ?>
        </div>
    </div>

    <p style="margin-top: 20px;"><em>Donations are read-only and cannot be edited manually.</em></p>

    <style>
        #hubtel-status-message.success { color: #28a745; }
        #hubtel-status-message.error { color: #dc3545; }
        #hubtel-check-status-btn:disabled { opacity: 0.6; cursor: not-allowed; }
    </style>
<?php
}
