<?php
/**
 * The template for displaying all single events.
 *
 * @package Living_Heritage_Events
 */

get_header(); ?>

<div class="lhe-single-event-container">
    <?php
    while (have_posts()) :
        the_post();
        $event_date = get_post_meta(get_the_ID(), '_lhe_event_date', true);
        $start_time = get_post_meta(get_the_ID(), '_lhe_start_time', true);
        $end_time = get_post_meta(get_the_ID(), '_lhe_end_time', true);
        $thumbnail = get_the_post_thumbnail_url(get_the_ID(), 'full');

        $date_obj = date_create($event_date);
        $formatted_date = $date_obj ? date_format($date_obj, 'l, F j, Y') : $event_date;

        $location = "19-20 St. Mary's Place, SO14 3HY, Southampton";
        $phone = "0238 202 5228";
        $email = "info@livingheritage.co.uk"; // Placeholder email
        $subject = rawurlencode("Register Interest: " . get_the_title());
        $body = rawurlencode("I am interested in attending the event: " . get_the_title() . " on " . $formatted_date);
        $mailto_link = "mailto:$email?subject=$subject&body=$body";
        ?>

        <article id="post-<?php the_ID(); ?>" <?php post_class('lhe-event-article'); ?>>
            <?php if ($thumbnail): ?>
                <div class="lhe-single-event-hero" style="background-image: url('<?php echo esc_url($thumbnail); ?>');">
                    <div class="lhe-hero-overlay">
                        <header class="lhe-event-header">
                            <h1 class="lhe-event-title"><?php the_title(); ?></h1>
                            <div class="lhe-event-meta-top">
                                <span><span class="dashicons dashicons-calendar-alt"></span> <?php echo esc_html($formatted_date); ?></span>
                                <span><span class="dashicons dashicons-clock"></span> <?php echo esc_html($start_time); ?> - <?php echo esc_html($end_time); ?></span>
                            </div>
                        </header>
                    </div>
                </div>
            <?php else: ?>
                <header class="lhe-event-header no-hero">
                    <h1 class="lhe-event-title"><?php the_title(); ?></h1>
                    <div class="lhe-event-meta-top">
                        <span><span class="dashicons dashicons-calendar-alt"></span> <?php echo esc_html($formatted_date); ?></span>
                        <span><span class="dashicons dashicons-clock"></span> <?php echo esc_html($start_time); ?> - <?php echo esc_html($end_time); ?></span>
                    </div>
                </header>
            <?php endif; ?>

            <div class="lhe-event-content-wrapper">
                <div class="lhe-event-main-content">
                    <div class="lhe-event-description">
                        <?php the_content(); ?>
                    </div>
                </div>

                <aside class="lhe-event-sidebar">
                    <div class="lhe-event-info-card">
                        <h3><?php _e('Event Information', 'living-heritage-events'); ?></h3>
                        <ul class="lhe-info-list">
                            <li>
                                <span class="dashicons dashicons-location"></span>
                                <div>
                                    <strong><?php _e('Location', 'living-heritage-events'); ?></strong><br>
                                    <?php echo esc_html($location); ?>
                                </div>
                            </li>
                            <li>
                                <span class="dashicons dashicons-phone"></span>
                                <div>
                                    <strong><?php _e('Contact Us', 'living-heritage-events'); ?></strong><br>
                                    <?php echo esc_html($phone); ?>
                                </div>
                            </li>
                        </ul>
                        <a href="<?php echo $mailto_link; ?>" class="lhe-register-btn"><?php _e('Register Interest', 'living-heritage-events'); ?></a>
                    </div>
                </aside>
            </div>
        </article>

    <?php endwhile; ?>
</div>

<style>
.lhe-single-event-container {
    font-family: 'Poppins', sans-serif;
    max-width: 1000px;
    margin: 40px auto;
    padding: 0 20px;
    color: #333;
}

.lhe-single-event-hero {
    height: 400px;
    background-size: cover;
    background-position: center;
    position: relative;
    border-radius: 15px;
    overflow: hidden;
    margin-bottom: 30px;
}

.lhe-hero-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: linear-gradient(transparent, rgba(0,0,0,0.8));
    padding: 40px;
    color: #fff;
}

.lhe-event-header.no-hero {
    margin-bottom: 30px;
    border-bottom: 2px solid #eee;
    padding-bottom: 20px;
}

.lhe-event-title {
    font-size: 2.5rem;
    margin-bottom: 10px;
    line-height: 1.2;
}

.lhe-event-meta-top {
    font-size: 1.1rem;
    opacity: 0.9;
}

.lhe-event-meta-top span {
    margin-right: 20px;
}

.lhe-event-content-wrapper {
    display: flex;
    flex-wrap: wrap;
    gap: 40px;
}

.lhe-event-main-content {
    flex: 1;
    min-width: 300px;
}

.lhe-event-description {
    font-size: 1.1rem;
    line-height: 1.8;
}

.lhe-event-sidebar {
    width: 350px;
}

.lhe-event-info-card {
    background: #f8fafc;
    padding: 30px;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
}

.lhe-event-info-card h3 {
    margin-top: 0;
    margin-bottom: 20px;
    font-size: 1.5rem;
}

.lhe-info-list {
    list-style: none;
    padding: 0;
    margin: 0 0 30px 0;
}

.lhe-info-list li {
    display: flex;
    gap: 15px;
    margin-bottom: 20px;
}

.lhe-info-list .dashicons {
    color: #2563eb;
    font-size: 24px;
    width: 24px;
    height: 24px;
}

.lhe-register-btn {
    display: block;
    background: #2563eb;
    color: #fff;
    text-align: center;
    padding: 15px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    font-size: 1.1rem;
    transition: background 0.3s;
}

.lhe-register-btn:hover {
    background: #1d4ed8;
    color: #fff;
}

@media (max-width: 768px) {
    .lhe-event-sidebar {
        width: 100%;
    }
}
</style>

<?php get_footer(); ?>
