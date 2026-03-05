<?php
/**
 * @package Living_Heritage_Events
 * Template related functions.
 */

if (!defined('WPINC')) {
    die;
}

/**
 * Filter the single template to use our plugin's template.
 */
function lhe_event_single_template($single_template)
{
    global $post;

    if ($post->post_type === 'lh_event') {
        $plugin_template = LHE_PLUGIN_DIR . 'templates/single-lh_event.php';
        if (file_exists($plugin_template)) {
            return $plugin_template;
        }
    }

    return $single_template;
}
add_filter('single_template', 'lhe_event_single_template');
