<?php
/**
 * Review slider template.
 *
 * Override by copying to yourtheme/elephanta-review-slider/reviews.php.
 *
 * @package Elephanta\ReviewSlider
 *
 * @var array $elrs_data Template data provided by Renderer::template().
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$elrs_settings    = $elrs_data['settings'];
$elrs_reviews     = $elrs_data['reviews'];
$elrs_id          = $elrs_data['instance_id'];
$elrs_total       = count( $elrs_reviews );
$elrs_card_class  = $elrs_settings['card_shadow'] ? 'elrs-card elrs-card--shadow' : 'elrs-card';
$elrs_title_tag   = in_array( $elrs_settings['title_tag'], array( 'h2', 'h3', 'h4', 'p', 'div' ), true ) ? $elrs_settings['title_tag'] : 'h2';
$elrs_has_summary = $elrs_settings['show_summary'];

$elrs_style = sprintf(
	'--elrs-gap:%1$dpx;--elrs-bg:%2$s;--elrs-border:%3$s;--elrs-border-width:%4$dpx;--elrs-radius:%5$dpx;--elrs-padding:%6$dpx;--elrs-rating:%7$s;--elrs-name:%8$s;--elrs-text:%9$s;--elrs-desktop:%10$d;--elrs-tablet:%11$d;--elrs-mobile:%12$d;',
	absint( $elrs_settings['slider_gap'] ),
	sanitize_hex_color( $elrs_settings['card_background'] ),
	sanitize_hex_color( $elrs_settings['card_border'] ),
	absint( $elrs_settings['border_width'] ),
	absint( $elrs_settings['border_radius'] ),
	absint( $elrs_settings['card_padding'] ),
	sanitize_hex_color( $elrs_settings['rating_color'] ),
	sanitize_hex_color( $elrs_settings['name_color'] ),
	sanitize_hex_color( $elrs_settings['text_color'] ),
	absint( $elrs_settings['desktop_slides'] ),
	absint( $elrs_settings['tablet_slides'] ),
	absint( $elrs_settings['mobile_slides'] )
);
?>
<section
	id="<?php echo esc_attr( $elrs_id ); ?>"
	class="elrs-reviews"
	style="<?php echo esc_attr( $elrs_style ); ?>"
	data-autoplay="<?php echo esc_attr( $elrs_settings['autoplay'] ? '1' : '0' ); ?>"
	data-speed="<?php echo esc_attr( absint( $elrs_settings['autoplay_speed'] ) ); ?>"
	data-loop="<?php echo esc_attr( $elrs_settings['loop'] ? '1' : '0' ); ?>"
	aria-roledescription="<?php esc_attr_e( 'carousel', 'elephanta-review-slider-for-google-reviews' ); ?>"
	aria-label="<?php esc_attr_e( 'Google reviews', 'elephanta-review-slider-for-google-reviews' ); ?>"
>
	<?php if ( '' !== $elrs_settings['title'] || '' !== $elrs_settings['description'] ) : ?>
		<header class="elrs-heading elrs-summary-wrap--<?php echo sanitize_html_class( $elrs_settings['summary_alignment'] );?>">
			<?php if ( '' !== $elrs_settings['title'] ) : ?>
				<<?php echo esc_html( $elrs_title_tag ); ?> class="elrs-title"><?php echo esc_html( $elrs_settings['title'] ); ?></<?php echo esc_html( $elrs_title_tag ); ?>>
			<?php endif; ?>
			<?php if ( '' !== $elrs_settings['description'] ) : ?>
				<div class="elrs-description"><?php echo wp_kses_post( wpautop( esc_html( $elrs_settings['description'] ) ) ); ?></div>
			<?php endif; ?>
		</header>
	<?php endif; ?>

	<?php
	if ( $elrs_has_summary && 'top' === $elrs_settings['summary_position'] ) {
		include ELRS_DIR . 'templates/partials/summary.php';
	}
	?>

	<div class="elrs-slider">
		<?php if ( $elrs_settings['navigation'] ) : ?>
			<button type="button" class="elrs-nav elrs-prev" aria-controls="<?php echo esc_attr( $elrs_id . '-track' ); ?>" aria-label="<?php esc_attr_e( 'Previous reviews', 'elephanta-review-slider-for-google-reviews' ); ?>" hidden>
				<svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false"><path d="M15 18l-6-6 6-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
			</button>
		<?php endif; ?>
		<?php
		$order_layout = $elrs_settings['order_layout'] ?? 'profile_rating_text';

		if ( 'profile_rating_text' === $order_layout ) {
			$review_template_1 = ELRS_DIR . 'templates/partials/profile.php';
			$review_template_2 = ELRS_DIR . 'templates/partials/rating.php';
			$review_template_3 = ELRS_DIR . 'templates/partials/text.php';
		} elseif ( 'name_rating_text' === $order_layout ) {
			$review_template_1 = ELRS_DIR . 'templates/partials/name.php';
			$review_template_2 = ELRS_DIR . 'templates/partials/rating.php';
			$review_template_3 = ELRS_DIR . 'templates/partials/text.php';
		} else {
			$review_template_1 = ELRS_DIR . 'templates/partials/rating.php';
			$review_template_2 = ELRS_DIR . 'templates/partials/text.php';
			$review_template_3 = ELRS_DIR . 'templates/partials/profile.php';
		}
		?>
		<div class="elrs-viewport">
			<div class="elrs-track" id="<?php echo esc_attr( $elrs_id . '-track' ); ?>" aria-live="off">
				<?php
				foreach ( $elrs_reviews as $elrs_index => $elrs_review ) :
					$elrs_slide_label = sprintf(
						/* translators: 1: slide number, 2: total slides, 3: reviewer name. */
						__( '%1$d of %2$d: review by %3$s', 'elephanta-review-slider-for-google-reviews' ),
						$elrs_index + 1,
						$elrs_total,
						$elrs_review['author']
					);
					?>
					<article class="elrs-slide" role="group" aria-roledescription="<?php esc_attr_e( 'slide', 'elephanta-review-slider-for-google-reviews' ); ?>" aria-label="<?php echo esc_attr( $elrs_slide_label ); ?>">
						<div class="<?php echo esc_attr( $elrs_card_class ); ?>">
							<?php include $review_template_1; ?>
							<?php include $review_template_2; ?>
							<?php include $review_template_3; ?>							
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</div>

		<?php if ( $elrs_settings['navigation'] ) : ?>
			<button type="button" class="elrs-nav elrs-next" aria-controls="<?php echo esc_attr( $elrs_id . '-track' ); ?>" aria-label="<?php esc_attr_e( 'Next reviews', 'elephanta-review-slider-for-google-reviews' ); ?>" hidden>
				<svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false"><path d="M9 18l6-6-6-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
			</button>
		<?php endif; ?>
	</div>

	<?php if ( $elrs_total > 1 && ( $elrs_settings['pagination'] || $elrs_settings['autoplay'] ) ) : ?>
		<div class="elrs-controls"> 
			<?php if ( $elrs_settings['pagination'] ) : ?>
				<div class="elrs-dots" aria-label="<?php esc_attr_e( 'Choose slide', 'elephanta-review-slider-for-google-reviews' ); ?>" role="group" hidden></div>
			<?php endif; ?>
		</div>
	<?php endif; ?>

	<?php
	if ( $elrs_has_summary && 'bottom' === $elrs_settings['summary_position'] ) {
		include ELRS_DIR . 'templates/partials/summary.php';
	}

	if ( ! $elrs_has_summary ) {
		include ELRS_DIR . 'templates/partials/attribution.php';
	}
	?>
</section>
