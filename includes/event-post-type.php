<?php
/**
 * @package Living_Heritage_Events
 * Registers the 'Event' Custom Post Type.
 */

if (!defined('WPINC')) {
    die;
}

/**
 * Register the Custom Post Type for Events.
 */
function lhe_register_event_post_type()
{

    $labels = [
        'name' => _x('Events', 'Post Type General Name', 'living-heritage-events'),
        'singular_name' => _x('Event', 'Post Type Singular Name', 'living-heritage-events'),
        'menu_name' => __('Events', 'living-heritage-events'),
        'name_admin_bar' => __('Event', 'living-heritage-events'),
        'add_new_item' => __('Add New Event', 'living-heritage-events'),
        'add_new' => __('Add New', 'living-heritage-events'),
        'new_item' => __('New Event', 'living-heritage-events'),
        'edit_item' => __('Edit Event', 'living-heritage-events'),
        'update_item' => __('Update Event', 'living-heritage-events'),
        'view_item' => __('View Event', 'living-heritage-events'),
        'search_items' => __('Search Events', 'living-heritage-events'),
        'not_found' => __('Not found', 'living-heritage-events'),
        'not_found_in_trash' => __('Not found in Trash', 'living-heritage-events'),
    ];

    $args = [
        'label' => __('Event', 'living-heritage-events'),
        'description' => __('Nursery events for the school', 'living-heritage-events'),
        'labels' => $labels,
        'supports' => ['title', 'editor', 'thumbnail'],
        'hierarchical' => false,
        'public' => true,
        'show_ui' => true,
        'show_in_menu' => true,
        'menu_position' => 21,
        'menu_icon' => 'dashicons-calendar-alt',
        'show_in_admin_bar' => true,
        'show_in_nav_menus' => true,
        'can_export' => true,
        'has_archive' => true,
        'exclude_from_search' => false,
        'publicly_queryable' => true,
        'capability_type' => 'post',
        'show_in_rest' => true,
        'rewrite' => ['slug' => 'events'],
    ];

    register_post_type('lh_event', $args);
}
add_action('init', 'lhe_register_event_post_type', 0);
