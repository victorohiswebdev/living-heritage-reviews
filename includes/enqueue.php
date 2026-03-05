<?php
/**
 * @package Living_Heritage_Reviews
 * Handles script and style enqueueing.
 */

if (!defined('WPINC')) {
    die;
}

/**
 * Register all the plugin's assets.
 */
function lhr_register_assets()
{
    // Register styles
    wp_register_style('lhr-frontend-css', LHR_PLUGIN_URL . 'assets/css/reviews-frontend.css', [], '1.0.0');
    wp_register_style('lhr-modal-css', LHR_PLUGIN_URL . 'assets/css/modal.css', [], '1.0.0');

    // Register scripts
    // We will create these JS files in the next phase.
    wp_register_script('lhr-frontend-js', LHR_PLUGIN_URL . 'assets/js/reviews-frontend.js', ['jquery'], '1.0.0', true);
    wp_register_script('lhr-modal-js', LHR_PLUGIN_URL . 'assets/js/modal.js', ['jquery'], '1.0.0', true);

    // We can pass the WordPress AJAX URL to our script.
    wp_localize_script('lhr-modal-js', 'lhr_ajax_obj', [
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('lhr_review_nonce'),
    ]);
}
add_action('wp_enqueue_scripts', 'lhr_register_assets');
