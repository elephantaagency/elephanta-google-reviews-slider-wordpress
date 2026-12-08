<?php
/**
 * Review text with optional line clamp and "Read more".
 *
 * @package Elephanta\ReviewSlider
 *
 * @var array  $elrs_settings Settings.
 * @var array  $elrs_review   Current review.
 * @var string $elrs_id       Slider instance ID.
 * @var int    $elrs_index    Review index.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! $elrs_settings['show_text'] || '' === $elrs_review['text'] ) {
	return;
}

$elrs_text_id = $elrs_id . '-text-' . $elrs_index;
$elrs_clamped = (bool) $elrs_settings['limit_lines'];
?>
<div
	id="<?php echo esc_attr( $elrs_text_id ); ?>"
	class="<?php echo esc_attr( $elrs_clamped ? 'elrs-text elrs-text--clamped' : 'elrs-text' ); ?>"
	<?php if ( $elrs_clamped ) : ?>
		style="<?php echo esc_attr( '--elrs-lines:' . absint( $elrs_settings['text_lines'] ) ); ?>"
	<?php endif; ?>
>
	<?php echo wp_kses_post( wpautop( esc_html( $elrs_review['text'] ) ) ); ?>
</div>
<?php if ( $elrs_clamped && $elrs_settings['read_more'] ) : ?>
	<button type="button" class="elrs-read-more" aria-controls="<?php echo esc_attr( $elrs_text_id ); ?>" aria-expanded="false" hidden><?php esc_html_e( 'Read more', 'elephanta-review-slider-for-google-reviews' ); ?></button>
<?php endif; ?>
