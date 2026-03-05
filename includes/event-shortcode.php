<?php
/**
 * @package Living_Heritage_Events
 * Shortcode for displaying events.
 */

if (!defined('WPINC')) {
    die;
}

/**
 * Register the [lh_events] shortcode.
 */
function lhe_events_shortcode($atts)
{
    $atts = shortcode_atts([
        'layout' => 'cards', // 'cards' or 'carousel'
        'limit' => -1,
    ], $atts, 'lh_events');

    $today = date('Y-m-d');

    // Query Upcoming Events
    $upcoming_query = new WP_Query([
        'post_type' => 'lh_event',
        'posts_per_page' => $atts['limit'],
        'meta_key' => '_lhe_event_date',
        'orderby' => 'meta_value',
        'order' => 'ASC',
        'meta_query' => [
            [
                'key' => '_lhe_event_date',
                'value' => $today,
                'compare' => '>=',
                'type' => 'DATE'
            ]
        ]
    ]);

    // Query Past Events
    $past_query = new WP_Query([
        'post_type' => 'lh_event',
        'posts_per_page' => $atts['limit'],
        'meta_key' => '_lhe_event_date',
        'orderby' => 'meta_value',
        'order' => 'DESC',
        'meta_query' => [
            [
                'key' => '_lhe_event_date',
                'value' => $today,
                'compare' => '<',
                'type' => 'DATE'
            ]
        ]
    ]);

    ob_start();

    echo '<div class="lhe-events-container lhe-layout-' . esc_attr($atts['layout']) . '">';

    // Upcoming Events Section
    if ($upcoming_query->have_posts()) {
        echo '<section class="lhe-upcoming-events">';
        echo '<h2>' . __('Upcoming Events', 'living-heritage-events') . '</h2>';
        lhe_render_events_list($upcoming_query, $atts['layout']);
        echo '</section>';
    }

    // Past Events Section
    if ($past_query->have_posts()) {
        echo '<section class="lhe-past-events">';
        echo '<h2>' . __('Past Events', 'living-heritage-events') . '</h2>';
        lhe_render_events_list($past_query, $atts['layout']);
        echo '</section>';
    }

    if (!$upcoming_query->have_posts() && !$past_query->have_posts()) {
        echo '<p>' . __('No events found.', 'living-heritage-events') . '</p>';
    }

    echo '</div>';

    wp_reset_postdata();

    return ob_get_clean();
}
add_shortcode('lh_events', 'lhe_events_shortcode');

/**
 * Render a list of events in a specific layout.
 */
function lhe_render_events_list($query, $layout)
{
    if ($layout === 'carousel') {
        echo '<div class="lhe-carousel">';
        echo '<div class="lhe-slides">';
    } else {
        echo '<div class="lhe-events-grid">';
    }

    while ($query->have_posts()) {
        $query->the_post();
        $event_date = get_post_meta(get_the_ID(), '_lhe_event_date', true);
        $start_time = get_post_meta(get_the_ID(), '_lhe_start_time', true);
        $end_time = get_post_meta(get_the_ID(), '_lhe_end_time', true);
        $thumbnail = get_the_post_thumbnail_url(get_the_ID(), 'medium');

        $date_obj = date_create($event_date);
        $formatted_date = $date_obj ? date_format($date_obj, 'F j, Y') : $event_date;

        ?>
        <div class="lhe-event-item <?php echo $layout === 'carousel' ? 'lhe-slide' : 'lhe-card'; ?>">
            <div class="lhe-event-card-inner">
                <?php if ($thumbnail): ?>
                    <div class="lhe-event-image" style="background-image: url('<?php echo esc_url($thumbnail); ?>');"></div>
                <?php endif; ?>
                <div class="lhe-event-details">
                    <h3 class="lhe-event-title"><?php the_title(); ?></h3>
                    <div class="lhe-event-meta">
                        <span class="lhe-event-date"><span class="dashicons dashicons-calendar-alt"></span> <?php echo esc_html($formatted_date); ?></span>
                        <span class="lhe-event-time"><span class="dashicons dashicons-clock"></span> <?php echo esc_html($start_time); ?> - <?php echo esc_html($end_time); ?></span>
                    </div>
                    <div class="lhe-event-excerpt">
                        <?php echo wp_trim_words(get_the_excerpt(), 20); ?>
                    </div>
                    <a href="<?php the_permalink(); ?>" class="lhe-view-details-btn"><?php _e('View Details', 'living-heritage-events'); ?></a>
                </div>
            </div>
        </div>
        <?php
    }

    if ($layout === 'carousel') {
        echo '</div>'; // End lhe-slides
        echo '<button class="lhe-carousel-btn prev" aria-label="Previous slide"><span class="dashicons dashicons-arrow-left-alt2"></span></button>';
        echo '<button class="lhe-carousel-btn next" aria-label="Next slide"><span class="dashicons dashicons-arrow-right-alt2"></span></button>';
        echo '</div>'; // End lhe-carousel
    } else {
        echo '</div>'; // End lhe-events-grid
    }
}
