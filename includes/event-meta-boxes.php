<?php
/**
 * @package Living_Heritage_Events
 * Custom Meta Boxes for Event Details.
 */

if (!defined('WPINC')) {
    die;
}

/**
 * Add Meta Box to lh_event post type.
 */
function lhe_add_event_meta_boxes()
{
    add_meta_box(
        'lhe_event_details',
        __('Event Details', 'living-heritage-events'),
        'lhe_render_event_meta_box',
        'lh_event',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'lhe_add_event_meta_boxes');

/**
 * Render the Event Details Meta Box.
 */
function lhe_render_event_meta_box($post)
{
    // Add nonce for security.
    wp_nonce_field('lhe_save_event_meta', 'lhe_event_meta_nonce');

    // Get current values.
    $event_date = get_post_meta($post->ID, '_lhe_event_date', true);
    $start_time = get_post_meta($post->ID, '_lhe_start_time', true);
    $end_time   = get_post_meta($post->ID, '_lhe_end_time', true);

    ?>
    <table class="form-table">
        <tr>
            <th><label for="lhe_event_date"><?php _e('Event Date', 'living-heritage-events'); ?></label></th>
            <td><input type="date" id="lhe_event_date" name="lhe_event_date" value="<?php echo esc_attr($event_date); ?>" class="regular-text"></td>
        </tr>
        <tr>
            <th><label for="lhe_start_time"><?php _e('Start Time', 'living-heritage-events'); ?></label></th>
            <td><input type="time" id="lhe_start_time" name="lhe_start_time" value="<?php echo esc_attr($start_time); ?>" class="regular-text"></td>
        </tr>
        <tr>
            <th><label for="lhe_end_time"><?php _e('End Time', 'living-heritage-events'); ?></label></th>
            <td><input type="time" id="lhe_end_time" name="lhe_end_time" value="<?php echo esc_attr($end_time); ?>" class="regular-text"></td>
        </tr>
    </table>
    <?php
}

/**
 * Save Meta Box data.
 */
function lhe_save_event_meta($post_id)
{
    // Check if nonce is set.
    if (!isset($_POST['lhe_event_meta_nonce'])) {
        return;
    }

    // Verify nonce.
    if (!wp_verify_nonce($_POST['lhe_event_meta_nonce'], 'lhe_save_event_meta')) {
        return;
    }

    // Check if user has permission.
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    // Check for autosave.
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    // Save fields.
    if (isset($_POST['lhe_event_date'])) {
        update_post_meta($post_id, '_lhe_event_date', sanitize_text_field($_POST['lhe_event_date']));
    }
    if (isset($_POST['lhe_start_time'])) {
        update_post_meta($post_id, '_lhe_start_time', sanitize_text_field($_POST['lhe_start_time']));
    }
    if (isset($_POST['lhe_end_time'])) {
        update_post_meta($post_id, '_lhe_end_time', sanitize_text_field($_POST['lhe_end_time']));
    }
}
add_action('save_post', 'lhe_save_event_meta');
