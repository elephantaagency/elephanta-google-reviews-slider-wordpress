<?php
/**
 * Business summary: average rating, total count and Google Maps attribution.
 *
 * @package Elephanta\ReviewSlider
 *
 * @var array $elrs_settings Settings.
 * @var array $elrs_data     Template data.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$elrs_summary_classes = sprintf(
	'elrs-summary-wrap elrs-summary-wrap--%1$s elrs-summary-wrap--%2$s',
	sanitize_html_class( $elrs_settings['summary_alignment'] ),
	sanitize_html_class( $elrs_settings['summary_position'] )
);
$elrs_summary_box     = $elrs_settings['card_shadow'] ? 'elrs-summary elrs-card--shadow' : 'elrs-summary';
$elrs_average_label   = sprintf(
	/* translators: %s: average rating, e.g. 4.8. */
	__( 'Average rating %s out of 5', 'elephanta-review-slider-for-google-reviews' ),
	number_format_i18n( $elrs_data['rating'], 1 )
);
?>
<div class="<?php echo esc_attr( $elrs_summary_classes ); ?>">
	<div class="<?php echo esc_attr( $elrs_summary_box ); ?>">
		<?php if ( '' !== $elrs_data['business_name'] ) : ?>
			<span class="elrs-summary-name"><?php echo esc_html( $elrs_data['business_name'] ); ?></span>
		<?php endif; ?>

		<?php if ( $elrs_settings['summary_show_rating'] && $elrs_data['rating'] > 0 ) : ?>
			<span class="elrs-summary-rating">
				<strong><?php echo esc_html( number_format_i18n( $elrs_data['rating'], 1 ) ); ?></strong>
				<span class="elrs-summary-stars" role="img" aria-label="<?php echo esc_attr( $elrs_average_label ); ?>">
					<span class="elrs-summary-stars-fill" style="<?php echo esc_attr( 'width:' . round( $elrs_data['rating'] / 5 * 100, 1 ) . '%' ); ?>" aria-hidden="true">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
					<span aria-hidden="true">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
				</span>
			</span>
		<?php endif; ?>

		<?php if ( $elrs_settings['summary_show_reviews'] && $elrs_data['total_reviews'] > 0 ) : ?>
			<span class="elrs-summary-count">
				<?php
				printf(
					/* translators: %s: number of reviews. */
					esc_html( _n( '%s review', '%s reviews', $elrs_data['total_reviews'], 'elephanta-review-slider-for-google-reviews' ) ),
					esc_html( number_format_i18n( $elrs_data['total_reviews'] ) )
				);
				?>
			</span>
		<?php endif; ?>

		<?php include ELRS_DIR . 'templates/partials/attribution.php'; ?>
	</div>
</div>
