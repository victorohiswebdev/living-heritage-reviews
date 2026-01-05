<?php
/**
 * @package Living_Heritage_Reviews
 * Handles the AJAX submission for new reviews.
 */

if (!defined('WPINC')) {
    die;
}

/**
 * The main AJAX handler function.
 */
function lhr_handle_ajax_submission()
{
    // 1. Security Check: Verify the nonce.
    if (!check_ajax_referer('lhr_review_nonce', 'security', false)) {
        wp_send_json_error(['message' => 'Security check failed.'], 403);
        return;
    }

    // 2. Validate required fields.
    $required_fields = ['name', 'review', 'rating'];
    foreach ($required_fields as $field) {
        if (empty($_POST[$field])) {
            wp_send_json_error(['message' => 'Please fill out all required fields.'], 400);
            return;
        }
    }

    // 3. Sanitize the data.
    $name = sanitize_text_field($_POST['name']);
    $review = sanitize_textarea_field($_POST['review']);
    $rating = absint($_POST['rating']);

    // 4. Create the new review post.
    $post_data = [
        'post_title' => $name,
        'post_content' => $review,
        'post_status' => 'pending', // IMPORTANT: All reviews must be approved
        'post_type' => 'lh_review',
    ];

    $post_id = wp_insert_post($post_data, true); // The 'true' returns a WP_Error on failure.

    if (is_wp_error($post_id)) {
        wp_send_json_error(['message' => 'Failed to save the review.'], 500);
        return;
    }

    // 5. Save the star rating as post meta.
    update_post_meta($post_id, '_lhr_star_rating', $rating);

    // 6. Success!
    wp_send_json_success(['message' => 'Review submitted successfully.']);
}

// Hook for logged-in users
add_action('wp_ajax_lhr_submit_review', 'lhr_handle_ajax_submission');
// Hook for non-logged-in users
add_action('wp_ajax_nopriv_lhr_submit_review', 'lhr_handle_ajax_submission');