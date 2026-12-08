<?php
/**
 * Reviewer profile: photo, name (linked to the Google profile) and date.
 *
 * @package Elephanta\ReviewSlider
 *
 * @var array $elrs_settings  Settings.
 * @var array $elrs_review    Current review.
 * @var bool  $elrs_name_only Hide the photo and the divider.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$elrs_show_photo = $elrs_settings['show_photo'] && empty( $elrs_name_only );

if ( ! $elrs_settings['show_name'] && ! $elrs_show_photo ) {
	return;
}
?>
<div class="<?php echo esc_attr( empty( $elrs_name_only ) ? 'elrs-profile' : 'elrs-profile elrs-profile--name-only' ); ?>">
	<?php if ( $elrs_show_photo ) : ?>
		<div class="elrs-avatar">
			<?php if ( '' !== $elrs_review['photo'] ) : ?>
				<img src="<?php echo esc_url( $elrs_review['photo'] ); ?>" width="54" height="54" loading="lazy" decoding="async" referrerpolicy="no-referrer" alt="<?php echo esc_attr( $elrs_review['author'] ); ?>">
			<?php else : ?>
				<span aria-hidden="true"><?php echo esc_html( function_exists( 'mb_substr' ) ? mb_strtoupper( mb_substr( $elrs_review['author'], 0, 1 ) ) : strtoupper( substr( $elrs_review['author'], 0, 1 ) ) ); ?></span>
			<?php endif; ?>
		</div>
	<?php endif; ?>

	<?php if ( $elrs_settings['show_name'] ) : ?>
		<div class="elrs-profile-copy">
			<?php if ( '' !== $elrs_review['author_url'] ) : ?>
				<a class="elrs-author" href="<?php echo esc_url( $elrs_review['author_url'] ); ?>" target="_blank" rel="nofollow noopener noreferrer"><?php echo esc_html( $elrs_review['author'] ); ?><span class="elrs-screen-reader-text"><?php esc_html_e( '(opens in a new tab)', 'elephanta-review-slider-for-google-reviews' ); ?></span></a>
			<?php else : ?>
				<span class="elrs-author"><?php echo esc_html( $elrs_review['author'] ); ?></span>
			<?php endif; ?>
			<?php if ( $elrs_settings['show_date'] && '' !== $elrs_review['date'] ) : ?>
				<span class="elrs-date"><?php echo esc_html( $elrs_review['date'] ); ?></span>
			<?php endif; ?>
		</div>
	<?php endif; ?>
</div>
