<?php
/**
 * @package Living_Heritage_Events
 * Enqueues scripts and styles.
 */

if (!defined('WPINC')) {
    die;
}

/**
 * Enqueue scripts and styles for the frontend.
 */
function lhe_enqueue_scripts()
{
    wp_enqueue_style('dashicons');
    wp_enqueue_style('lhe-frontend-css', LHE_PLUGIN_URL . 'assets/css/event-frontend.css', [], '1.0.0');
    wp_enqueue_script('lhe-frontend-js', LHE_PLUGIN_URL . 'assets/js/event-frontend.js', ['jquery'], '1.0.0', true);

    // Pass PHP data to JS.
    wp_localize_script('lhe-frontend-js', 'lhe_ajax_obj', [
        'ajax_url' => admin_url('admin-ajax.php'),
    ]);
}
add_action('wp_enqueue_scripts', 'lhe_enqueue_scripts');

/**
 * Enqueue scripts and styles for the admin.
 */
function lhe_enqueue_admin_scripts($hook)
{
    if ($hook === 'post.php' || $hook === 'post-new.php') {
        global $post;
        if ($post && $post->post_type === 'lh_event') {
            // Add any admin specific styling if needed.
        }
    }
}
add_action('admin_enqueue_scripts', 'lhe_enqueue_admin_scripts');
