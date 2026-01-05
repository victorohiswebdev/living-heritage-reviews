<?php
/**
 * @package Living_Heritage_Reviews
 * Registers the 'Review' Custom Post Type.
 */

if (!defined('WPINC')) {
    die;
}

/**
 * Register the Custom Post Type for Reviews.
 */
function lhr_register_review_post_type()
{

    $labels = [
        'name' => _x('Testimonials', 'Post Type General Name', 'living-heritage-reviews'),
        'singular_name' => _x('Testimonial', 'Post Type Singular Name', 'living-heritage-reviews'),
        'menu_name' => __('Testimonials', 'living-heritage-reviews'),
        'name_admin_bar' => __('Testimonial', 'living-heritage-reviews'),
        'add_new_item' => __('Add New Testimonial', 'living-heritage-reviews'),
        'add_new' => __('Add New', 'living-heritage-reviews'),
        'new_item' => __('New Testimonial', 'living-heritage-reviews'),
        'edit_item' => __('Edit Testimonial', 'living-heritage-reviews'),
        'update_item' => __('Update Testimonial', 'living-heritage-reviews'),
        'view_item' => __('View Testimonial', 'living-heritage-reviews'),
        'search_items' => __('Search Testimonials', 'living-heritage-reviews'),
        'not_found' => __('Not found', 'living-heritage-reviews'),
        'not_found_in_trash' => __('Not found in Trash', 'living-heritage-reviews'),
    ];

    $args = [
        'label' => __('Testimonial', 'living-heritage-reviews'),
        'description' => __('Parent testimonials for the school', 'living-heritage-reviews'),
        'labels' => $labels,
        'supports' => ['title', 'editor'], // We'll use 'title' for the name and 'editor' for the review text.
        'hierarchical' => false,
        'public' => true,
        'show_ui' => true,
        'show_in_menu' => true,
        'menu_position' => 20,
        'menu_icon' => 'dashicons-format-quote',
        'show_in_admin_bar' => true,
        'show_in_nav_menus' => false,
        'can_export' => true,
        'has_archive' => false,
        'exclude_from_search' => true,
        'publicly_queryable' => false,
        'capability_type' => 'post',
        'show_in_rest' => true, // Important for Block Editor compatibility
    ];

    register_post_type('lh_review', $args);
}
add_action('init', 'lhr_register_review_post_type', 0);