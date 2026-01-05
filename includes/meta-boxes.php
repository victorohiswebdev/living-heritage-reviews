<?php
/**
 * @package Living_Heritage_Reviews
 * Adds and saves the custom meta box for the star rating.
 */

if (!defined('WPINC')) {
    die;
}

/**
 * Add the meta box to the 'lh_review' post type screen.
 */
function lhr_add_star_rating_meta_box()
{
    add_meta_box(
        'lhr_star_rating_id',       // Unique ID
        'Star Rating',              // Box title
        'lhr_render_star_rating_box', // Callback function
        'lh_review',                // Post type
        'side',                     // Context (side, normal, advanced)
        'default'                   // Priority
    );
}
add_action('add_meta_boxes', 'lhr_add_star_rating_meta_box');

/**
 * Render the HTML for the meta box.
 *
 * @param WP_Post $post The post object.
 */
function lhr_render_star_rating_box($post)
{
    // Add a nonce field for security.
    wp_nonce_field('lhr_save_rating_data', 'lhr_rating_nonce');

    // Get the saved rating value.
    $rating = get_post_meta($post->ID, '_lhr_star_rating', true);
    ?>
    <label for="lhr_star_rating" class="screen-reader-text">Star Rating</label>
    <select name="lhr_star_rating" id="lhr_star_rating" style="width:100%;">
        <option value="">Select a rating...</option>
        <option value="5" <?php selected($rating, '5'); ?>>★★★★★ (5 Stars)</option>
        <option value="4" <?php selected($rating, '4'); ?>>★★★★☆ (4 Stars)</option>
        <option value="3" <?php selected($rating, '3'); ?>>★★★☆☆ (3 Stars)</option>
        <option value="2" <?php selected($rating, '2'); ?>>★★☆☆☆ (2 Stars)</option>
        <option value="1" <?php selected($rating, '1'); ?>>★☆☆☆☆ (1 Star)</option>
    </select>
    <?php
}

/**
 * Save the meta box data when the post is saved.
 *
 * @param int $post_id The ID of the post being saved.
 */
function lhr_save_star_rating_meta_box($post_id)
{
    // 1. Check if our nonce is set and valid.
    if (!isset($_POST['lhr_rating_nonce']) || !wp_verify_nonce($_POST['lhr_rating_nonce'], 'lhr_save_rating_data')) {
        return;
    }

    // 2. Check if this is an autosave.
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    // 3. Check the user's permissions.
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    // 4. Sanitize and save the data.
    if (isset($_POST['lhr_star_rating'])) {
        $rating = absint($_POST['lhr_star_rating']);
        update_post_meta($post_id, '_lhr_star_rating', $rating);
    }
}
add_action('save_post', 'lhr_save_star_rating_meta_box');