<?php

/**
 * Uninstall Hubtel Donations
 *
 * Cleanup all plugin data when plugin is uninstalled (not just deactivated)
 * This file is called automatically by WordPress when user clicks "Delete" on plugin
 */

// Exit if accessed directly or not during uninstall
if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

/**
 * Delete all donation posts
 */
function hubtel_donations_delete_posts()
{
    global $wpdb;

    // Get all donation post IDs
    $donation_posts = get_posts([
        'post_type' => 'hubtel_donation',
        'numberposts' => -1,
        'post_status' => 'any',
        'fields' => 'ids',
    ]);

    // Delete each donation post and its meta
    foreach ($donation_posts as $post_id) {
        wp_delete_post($post_id, true); // true = force delete, bypass trash
    }
}

/**
 * Delete plugin options
 */
function hubtel_donations_delete_options()
{
    delete_option('hubtel_api_id');
    delete_option('hubtel_api_key');
    delete_option('hubtel_merchant_account');
}

/**
 * Remove custom capabilities (if any were added)
 */
function hubtel_donations_remove_capabilities()
{
    // Get all roles
    global $wp_roles;

    if (!isset($wp_roles)) {
        $wp_roles = new WP_Roles();
    }

    // Remove capabilities from administrator role
    $admin_role = get_role('administrator');
    if ($admin_role) {
        $admin_role->remove_cap('manage_hubtel_donations');
    }
}

/**
 * Execute cleanup
 */
hubtel_donations_delete_posts();
hubtel_donations_delete_options();
hubtel_donations_remove_capabilities();

// Clear any cached data
wp_cache_flush();
