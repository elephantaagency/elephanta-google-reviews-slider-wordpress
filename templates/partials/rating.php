<?php
/**
 * Star rating for a single review.
 *
 * @package Elephanta\ReviewSlider
 *
 * @var array $elrs_settings Settings.
 * @var array $elrs_review   Current review.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! $elrs_settings['show_rating'] ) {
	return;
}

/* translators: %d: star rating from 1 to 5. */
$elrs_rating_label = sprintf( __( 'Rated %d out of 5', 'elephanta-review-slider-for-google-reviews' ), $elrs_review['rating'] );
?>
<div class="elrs-rating" role="img" aria-label="<?php echo esc_attr( $elrs_rating_label ); ?>">
	<?php for ( $elrs_star = 1; $elrs_star <= 5; $elrs_star++ ) : ?>
		<span class="<?php echo esc_attr( $elrs_star <= $elrs_review['rating'] ? 'is-filled' : 'is-empty' ); ?>" aria-hidden="true">&#9733;</span>
	<?php endfor; ?>
</div>
