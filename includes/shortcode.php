<?php
/**
 * @package Living_Heritage_Reviews
 */

if ( ! defined( 'WPINC' ) ) {
    die;
}

function lhr_render_reviews_shortcode() {
    wp_enqueue_style( 'lhr-frontend-css' );
    wp_enqueue_style( 'lhr-modal-css' );
    wp_enqueue_script( 'lhr-frontend-js' );
    wp_enqueue_script( 'lhr-modal-js' );

    $args = [
        'post_type' => 'lh_review',
        'post_status' => 'publish',
        'posts_per_page' => -1,
    ];
    $reviews_query = new WP_Query( $args );

    ob_start();
    ?>
    <div class="lhr-reviews-wrapper">
        <h3>What Our Parents Say</h3>
        <div id="lhr-carousel" class="lhr-carousel">
            <div class="lhr-slides">
                <?php if ( $reviews_query->have_posts() ) : ?>
                    <?php while ( $reviews_query->have_posts() ) : $reviews_query->the_post(); ?>
                        <?php $rating = absint( get_post_meta( get_the_ID(), '_lhr_star_rating', true ) ); ?>
                        <div class="lhr-slide">
                            <div class="lhr-review-card">
                                <?php if ( $rating > 0 ) : ?>
                                    <div class="lhr-star-rating">
                                        <?php for ( $i = 1; $i <= 5; $i++ ) : ?>
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="<?php echo ( $i <= $rating ) ? 'currentColor' : '#e5e7eb'; ?>"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.957a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.368 2.448a1 1 0 00-.364 1.118l1.287 3.957c.3.921-.755 1.688-1.54 1.118l-3.368-2.448a1 1 0 00-1.176 0l-3.368 2.448c-.784.57-1.838-.197-1.54-1.118l1.287-3.957a1 1 0 00-.364-1.118L2.07 9.384c-.783-.57-.38-1.81.588-1.81h4.162a1 1 0 00.95-.69L9.049 2.927z"></path></svg>
                                        <?php endfor; ?>
                                    </div>
                                <?php endif; ?>
                                <blockquote><?php the_content(); ?></blockquote>
                                <cite>
                                    <span class="author"><?php the_title(); ?></span>
                                </cite>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="lhr-slide"><div class="lhr-review-card"><p>No reviews yet. Be the first!</p></div></div>
                <?php endif; wp_reset_postdata(); ?>
            </div>

            <?php if ( $reviews_query->post_count > 1 ) : ?>
                <button id="lhr-prev-btn" class="lhr-carousel-btn prev">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                </button>
                <button id="lhr-next-btn" class="lhr-carousel-btn next">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </button>
            <?php endif; ?>
        </div>
        <div class="lhr-cta-container">
            <button id="lhr-open-modal-btn" class="lhr-cta-btn">Leave a Review</button>
        </div>
    </div>

    <!-- ==================================================================== -->
    <!-- FIX: THE MODAL HTML IS NOW INCLUDED AGAIN. -->
    <!-- ==================================================================== -->
    <div id="lhr-modal-overlay" class="lhr-modal-overlay">
        <div class="lhr-modal-container">
            <button id="lhr-close-modal-btn" class="lhr-modal-close-btn">&times;</button>
            <h4>Share Your Experience</h4>
            <form id="lhr-review-form">
                <?php wp_nonce_field( 'lhr_review_nonce', 'lhr_security' ); ?>
                <div class="lhr-form-group">
                    <label for="lhr_name">Your Name</label>
                    <input type="text" id="lhr_name" name="name" required>
                </div>
                <div class="lhr-form-group">
                    <label for="lhr_review">Your Review</label>
                    <textarea id="lhr_review" name="review" rows="4" required></textarea>
                </div>
                <div class="lhr-form-group">
                    <label>Your Rating</label>
                    <div class="lhr-star-rating-input">
                        <input type="radio" id="star5" name="rating" value="5" required><label for="star5" title="5 stars">★</label>
                        <input type="radio" id="star4" name="rating" value="4"><label for="star4" title="4 stars">★</label>
                        <input type="radio" id="star3" name="rating" value="3"><label for="star3" title="3 stars">★</label>
                        <input type="radio" id="star2" name="rating" value="2"><label for="star2" title="2 stars">★</label>
                        <input type="radio" id="star1" name="rating" value="1"><label for="star1" title="1 star">★</label>
                    </div>
                </div>
                <button type="submit" class="lhr-submit-review-btn">Submit Review</button>
                <div id="lhr-form-message" class="lhr-form-message"></div>
            </form>
        </div>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode( 'living_heritage_reviews', 'lhr_render_reviews_shortcode' );