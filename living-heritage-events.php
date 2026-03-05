<?php
/**
 * Plugin Name:       Living Heritage Events
 * Description:       A plugin to display and manage nursery events via a shortcode and custom post type.
 * Version:           1.0.0
 * Author:            Victor Ohis
 * License:           GPL v2 or later
 * Text Domain:       living-heritage-events
 */

// If this file is called directly, abort.
if (!defined('WPINC')) {
    die;
}

/**
 * Define constants for the plugin.
 */
define('LHE_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('LHE_PLUGIN_URL', plugin_dir_url(__FILE__));

/**
 * Include the necessary files.
 */
require_once LHE_PLUGIN_DIR . 'includes/event-post-type.php';
require_once LHE_PLUGIN_DIR . 'includes/event-meta-boxes.php';
require_once LHE_PLUGIN_DIR . 'includes/event-enqueue.php';
require_once LHE_PLUGIN_DIR . 'includes/event-shortcode.php';
require_once LHE_PLUGIN_DIR . 'includes/event-templates.php';

/**
 * Flush rewrite rules on activation to prevent 404 errors on the new post type.
 */
function lhe_activate_plugin()
{
    // Make sure our post type is registered before flushing.
    lhe_register_event_post_type();
    flush_rewrite_rules();
}
register_activation_hook(__FILE__, 'lhe_activate_plugin');

/**
 * Flush rewrite rules on deactivation as well for clean-up.
 */
function lhe_deactivate_plugin()
{
    flush_rewrite_rules();
}
register_deactivation_hook(__FILE__, 'lhe_deactivate_plugin');
