<?php
/**
 * Plugin Name:       Living Heritage Reviews
 * Description:       A plugin to display and collect parent testimonials via a shortcode and popup form.
 * Version:           1.0.0
 * Author:            Victor Ohis
 * License:           GPL v2 or later
 * Text Domain:       living-heritage-reviews
 */

// If this file is called directly, abort.
if (!defined('WPINC')) {
    die;
}

/**
 * Define constants for the plugin.
 */
define('LHR_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('LHR_PLUGIN_URL', plugin_dir_url(__FILE__));

/**
 * Include the necessary files.
 */
require_once LHR_PLUGIN_DIR . 'includes/post-type.php';
require_once LHR_PLUGIN_DIR . 'includes/meta-boxes.php';
require_once LHR_PLUGIN_DIR . 'includes/enqueue.php';
require_once LHR_PLUGIN_DIR . 'includes/shortcode.php';
require_once LHR_PLUGIN_DIR . 'includes/ajax-handler.php';

/**
 * Flush rewrite rules on activation to prevent 404 errors on the new post type.
 */
function lhr_activate_plugin()
{
    // Make sure our post type is registered before flushing.
    lhr_register_review_post_type();
    flush_rewrite_rules();
}
register_activation_hook(__FILE__, 'lhr_activate_plugin');

/**
 * Flush rewrite rules on deactivation as well for clean-up.
 */
function lhr_deactivate_plugin()
{
    flush_rewrite_rules();
}
register_deactivation_hook(__FILE__, 'lhr_deactivate_plugin');