<?php
/**
 * Settings page view.
 *
 * @package Elephanta\ReviewSlider
 *
 * @var array       $elrs_settings Current settings.
 * @var array|false $elrs_cached   Cached Google response.
 * @var array|false $elrs_notice   One-time notice.
 */

use Elephanta\ReviewSlider\Settings;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$elrs_name       = 'elrs_settings';
$elrs_admin_post = admin_url( 'admin-post.php' );
?>
<div class="wrap elrs-admin">
	<h1><?php esc_html_e( 'Elephanta Review Slider for Google Reviews', 'elephanta-review-slider-for-google-reviews' ); ?></h1>
	<p class="elrs-admin-intro"><?php esc_html_e( 'Connect your Google Business location once, then show your reviews anywhere with the block or shortcode.', 'elephanta-review-slider-for-google-reviews' ); ?></p>

	<?php if ( is_array( $elrs_notice ) && ! empty( $elrs_notice['message'] ) ) : ?>
		<div class="notice notice-<?php echo esc_attr( 'error' === $elrs_notice['type'] ? 'error' : 'success' ); ?> is-dismissible">
			<p><?php echo esc_html( $elrs_notice['message'] ); ?></p>
		</div>
	<?php endif; ?>

	<div class="elrs-admin-grid">
		<div class="elrs-admin-main">
			<form method="post" action="<?php echo esc_url( $elrs_admin_post ); ?>">
				<input type="hidden" name="action" value="elrs_save_settings">
				<?php wp_nonce_field( 'elrs_save_settings' ); ?>

				<div class="elrs-panel">
					<h2><?php esc_html_e( '1. Google connection', 'elephanta-review-slider-for-google-reviews' ); ?></h2>
					<p class="description"><?php esc_html_e( 'Requests to Google are made by your server. The API key is never sent to visitors.', 'elephanta-review-slider-for-google-reviews' ); ?></p>
					<table class="form-table" role="presentation">
						<tr>
							<th scope="row"><label for="elrs_api_key"><?php esc_html_e( 'Google Places API key', 'elephanta-review-slider-for-google-reviews' ); ?></label></th>
							<td>
								<input type="password" id="elrs_api_key" name="<?php echo esc_attr( $elrs_name ); ?>[api_key]" value="<?php echo esc_attr( $elrs_settings['api_key'] ); ?>" class="regular-text" autocomplete="off" spellcheck="false">
								<button type="button" class="button elrs-toggle-key" aria-controls="elrs_api_key" aria-pressed="false" data-show="<?php esc_attr_e( 'Show', 'elephanta-review-slider-for-google-reviews' ); ?>" data-hide="<?php esc_attr_e( 'Hide', 'elephanta-review-slider-for-google-reviews' ); ?>"><?php esc_html_e( 'Show', 'elephanta-review-slider-for-google-reviews' ); ?></button>
								<p class="description">
									<?php esc_html_e( 'Create a key in Google Cloud with "Places API (New)" enabled. Restrict the key to that API.', 'elephanta-review-slider-for-google-reviews' ); ?>
									<a href="https://developers.google.com/maps/documentation/places/web-service/get-api-key" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'How to get an API key', 'elephanta-review-slider-for-google-reviews' ); ?></a>
								</p>
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="elrs_place_id"><?php esc_html_e( 'Google Place ID', 'elephanta-review-slider-for-google-reviews' ); ?></label></th>
							<td>
								<input type="text" id="elrs_place_id" name="<?php echo esc_attr( $elrs_name ); ?>[place_id]" value="<?php echo esc_attr( $elrs_settings['place_id'] ); ?>" class="regular-text" spellcheck="false" placeholder="ChIJ...">
								<p class="description">
									<?php esc_html_e( 'The unique ID of your Google Business location.', 'elephanta-review-slider-for-google-reviews' ); ?>
									<a href="https://developers.google.com/maps/documentation/javascript/examples/places-placeid-finder" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Find your Place ID', 'elephanta-review-slider-for-google-reviews' ); ?></a>
								</p>
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="elrs_language"><?php esc_html_e( 'Review language', 'elephanta-review-slider-for-google-reviews' ); ?></label></th>
							<td>
								<input type="text" id="elrs_language" name="<?php echo esc_attr( $elrs_name ); ?>[language]" value="<?php echo esc_attr( $elrs_settings['language'] ); ?>" class="small-text" placeholder="en" spellcheck="false">
								<p class="description"><?php esc_html_e( 'Optional language code such as en, de or pt-BR. Leave empty to show reviews as Google returns them.', 'elephanta-review-slider-for-google-reviews' ); ?></p>
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="elrs_cache_duration"><?php esc_html_e( 'Refresh reviews every', 'elephanta-review-slider-for-google-reviews' ); ?></label></th>
							<td>
								<select id="elrs_cache_duration" name="<?php echo esc_attr( $elrs_name ); ?>[cache_duration]">
									<?php foreach ( Settings::cache_options() as $elrs_value => $elrs_label ) : ?>
										<option value="<?php echo esc_attr( $elrs_value ); ?>" <?php selected( (int) $elrs_settings['cache_duration'], $elrs_value ); ?>><?php echo esc_html( $elrs_label ); ?></option>
									<?php endforeach; ?>
								</select>
								<p class="description"><?php esc_html_e( 'Reviews are cached so visitors never wait for Google and your API usage stays low.', 'elephanta-review-slider-for-google-reviews' ); ?></p>
							</td>
						</tr>
					</table>
				</div>

				<div class="elrs-panel">
					<h2><?php esc_html_e( '2. Reviews', 'elephanta-review-slider-for-google-reviews' ); ?></h2>
					<table class="form-table" role="presentation">
						<tr>
							<th scope="row"><label for="elrs_review_count"><?php esc_html_e( 'Reviews to show', 'elephanta-review-slider-for-google-reviews' ); ?></label></th>
							<td>
								<input type="number" min="1" max="<?php echo esc_attr( Settings::MAX_REVIEWS ); ?>" id="elrs_review_count" name="<?php echo esc_attr( $elrs_name ); ?>[review_count]" value="<?php echo esc_attr( $elrs_settings['review_count'] ); ?>" class="small-text">
								<p class="description"><?php esc_html_e( 'Google Places API provides up to 5 reviews per location.', 'elephanta-review-slider-for-google-reviews' ); ?></p>
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="elrs_min_rating"><?php esc_html_e( 'Minimum rating', 'elephanta-review-slider-for-google-reviews' ); ?></label></th>
							<td>
								<select id="elrs_min_rating" name="<?php echo esc_attr( $elrs_name ); ?>[min_rating]">
									<?php for ( $elrs_i = 1; $elrs_i <= 5; $elrs_i++ ) : ?>
										<option value="<?php echo esc_attr( $elrs_i ); ?>" <?php selected( (int) $elrs_settings['min_rating'], $elrs_i ); ?>>
											<?php
											echo esc_html(
												1 === $elrs_i
													? __( 'Show all ratings', 'elephanta-review-slider-for-google-reviews' )
													/* translators: %d: number of stars. */
													: sprintf( _n( '%d star and up', '%d stars and up', $elrs_i, 'elephanta-review-slider-for-google-reviews' ), $elrs_i )
											);
											?>
										</option>
									<?php endfor; ?>
								</select>
								<label class="elrs-inline"><input type="checkbox" name="<?php echo esc_attr( $elrs_name ); ?>[hide_empty]" value="1" <?php checked( $elrs_settings['hide_empty'], 1 ); ?>> <?php esc_html_e( 'Hide reviews without text', 'elephanta-review-slider-for-google-reviews' ); ?></label>
							</td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Show', 'elephanta-review-slider-for-google-reviews' ); ?></th>
							<td>
								<fieldset>
									<legend class="screen-reader-text"><?php esc_html_e( 'Review elements', 'elephanta-review-slider-for-google-reviews' ); ?></legend>
									<label><input type="checkbox" name="<?php echo esc_attr( $elrs_name ); ?>[show_rating]" value="1" <?php checked( $elrs_settings['show_rating'], 1 ); ?>> <?php esc_html_e( 'Star rating', 'elephanta-review-slider-for-google-reviews' ); ?></label><br>
									<label><input type="checkbox" name="<?php echo esc_attr( $elrs_name ); ?>[show_name]" value="1" <?php checked( $elrs_settings['show_name'], 1 ); ?>> <?php esc_html_e( 'Reviewer name', 'elephanta-review-slider-for-google-reviews' ); ?></label><br>
									<label><input type="checkbox" name="<?php echo esc_attr( $elrs_name ); ?>[show_photo]" value="1" <?php checked( $elrs_settings['show_photo'], 1 ); ?>> <?php esc_html_e( 'Reviewer photo', 'elephanta-review-slider-for-google-reviews' ); ?></label><br>
									<label><input type="checkbox" name="<?php echo esc_attr( $elrs_name ); ?>[show_text]" value="1" <?php checked( $elrs_settings['show_text'], 1 ); ?>> <?php esc_html_e( 'Review text', 'elephanta-review-slider-for-google-reviews' ); ?></label><br>
									<label><input type="checkbox" name="<?php echo esc_attr( $elrs_name ); ?>[show_date]" value="1" <?php checked( $elrs_settings['show_date'], 1 ); ?>> <?php esc_html_e( 'Review date', 'elephanta-review-slider-for-google-reviews' ); ?></label>
									<select name="<?php echo esc_attr( $elrs_name ); ?>[date_format]" aria-label="<?php esc_attr_e( 'Date format', 'elephanta-review-slider-for-google-reviews' ); ?>">
										<option value="date" <?php selected( $elrs_settings['date_format'], 'date' ); ?>><?php esc_html_e( 'Exact date', 'elephanta-review-slider-for-google-reviews' ); ?></option>
										<option value="relative" <?php selected( $elrs_settings['date_format'], 'relative' ); ?>><?php esc_html_e( 'Relative (e.g. "2 weeks ago")', 'elephanta-review-slider-for-google-reviews' ); ?></option>
									</select>
								</fieldset>
							</td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Long reviews', 'elephanta-review-slider-for-google-reviews' ); ?></th>
							<td>
								<label><input type="checkbox" name="<?php echo esc_attr( $elrs_name ); ?>[limit_lines]" value="1" <?php checked( $elrs_settings['limit_lines'], 1 ); ?>> <?php esc_html_e( 'Limit text to', 'elephanta-review-slider-for-google-reviews' ); ?></label>
								<input type="number" min="1" max="10" name="<?php echo esc_attr( $elrs_name ); ?>[text_lines]" value="<?php echo esc_attr( $elrs_settings['text_lines'] ); ?>" class="small-text" aria-label="<?php esc_attr_e( 'Number of lines', 'elephanta-review-slider-for-google-reviews' ); ?>">
								<?php esc_html_e( 'lines', 'elephanta-review-slider-for-google-reviews' ); ?><br>
								<label><input type="checkbox" name="<?php echo esc_attr( $elrs_name ); ?>[read_more]" value="1" <?php checked( $elrs_settings['read_more'], 1 ); ?>> <?php esc_html_e( 'Show a "Read more" button', 'elephanta-review-slider-for-google-reviews' ); ?></label>
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="elrs_order_layout"><?php esc_html_e( 'Card layout', 'elephanta-review-slider-for-google-reviews' ); ?></label></th>
							<td>
								<select id="elrs_order_layout" name="<?php echo esc_attr( $elrs_name ); ?>[order_layout]">
									<option value="rating_text_profile" <?php selected( $elrs_settings['order_layout'], 'rating_text_profile' ); ?>><?php esc_html_e( 'Rating → Review → Profile', 'elephanta-review-slider-for-google-reviews' ); ?></option>
									<option value="profile_rating_text" <?php selected( $elrs_settings['order_layout'], 'profile_rating_text' ); ?>><?php esc_html_e( 'Profile → Rating → Review', 'elephanta-review-slider-for-google-reviews' ); ?></option>
									<option value="name_rating_text" <?php selected( $elrs_settings['order_layout'], 'name_rating_text' ); ?>><?php esc_html_e( 'Name → Rating → Review (no photo)', 'elephanta-review-slider-for-google-reviews' ); ?></option>
								</select>
							</td>
						</tr>
					</table>
				</div>

				<div class="elrs-panel">
					<h2><?php esc_html_e( '3. Rating summary', 'elephanta-review-slider-for-google-reviews' ); ?></h2>
					<p class="description"><?php esc_html_e( 'Shows your business name, average rating, total number of reviews and the Google Maps attribution.', 'elephanta-review-slider-for-google-reviews' ); ?></p>
					<table class="form-table" role="presentation">
						<tr>
							<th scope="row"><?php esc_html_e( 'Summary', 'elephanta-review-slider-for-google-reviews' ); ?></th>
							<td>
								<label><input type="checkbox" name="<?php echo esc_attr( $elrs_name ); ?>[show_summary]" value="1" <?php checked( $elrs_settings['show_summary'], 1 ); ?>> <?php esc_html_e( 'Show rating summary', 'elephanta-review-slider-for-google-reviews' ); ?></label><br>
								<label><input type="checkbox" name="<?php echo esc_attr( $elrs_name ); ?>[summary_show_rating]" value="1" <?php checked( $elrs_settings['summary_show_rating'], 1 ); ?>> <?php esc_html_e( 'Average rating', 'elephanta-review-slider-for-google-reviews' ); ?></label><br>
								<label><input type="checkbox" name="<?php echo esc_attr( $elrs_name ); ?>[summary_show_reviews]" value="1" <?php checked( $elrs_settings['summary_show_reviews'], 1 ); ?>> <?php esc_html_e( 'Total number of reviews', 'elephanta-review-slider-for-google-reviews' ); ?></label>
								<p class="description"><?php esc_html_e( 'The "Reviews from Google Maps" attribution is always shown, as required by Google.', 'elephanta-review-slider-for-google-reviews' ); ?></p>
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="elrs_summary_position"><?php esc_html_e( 'Position and alignment', 'elephanta-review-slider-for-google-reviews' ); ?></label></th>
							<td>
								<select id="elrs_summary_position" name="<?php echo esc_attr( $elrs_name ); ?>[summary_position]">
									<option value="top" <?php selected( $elrs_settings['summary_position'], 'top' ); ?>><?php esc_html_e( 'Above the slider', 'elephanta-review-slider-for-google-reviews' ); ?></option>
									<option value="bottom" <?php selected( $elrs_settings['summary_position'], 'bottom' ); ?>><?php esc_html_e( 'Below the slider', 'elephanta-review-slider-for-google-reviews' ); ?></option>
								</select>
								<select name="<?php echo esc_attr( $elrs_name ); ?>[summary_alignment]" aria-label="<?php esc_attr_e( 'Alignment', 'elephanta-review-slider-for-google-reviews' ); ?>">
									<option value="left" <?php selected( $elrs_settings['summary_alignment'], 'left' ); ?>><?php esc_html_e( 'Left', 'elephanta-review-slider-for-google-reviews' ); ?></option>
									<option value="center" <?php selected( $elrs_settings['summary_alignment'], 'center' ); ?>><?php esc_html_e( 'Center', 'elephanta-review-slider-for-google-reviews' ); ?></option>
									<option value="right" <?php selected( $elrs_settings['summary_alignment'], 'right' ); ?>><?php esc_html_e( 'Right', 'elephanta-review-slider-for-google-reviews' ); ?></option>
								</select>
							</td>
						</tr>
					</table>
				</div>

				<div class="elrs-panel">
					<h2><?php esc_html_e( '4. Slider', 'elephanta-review-slider-for-google-reviews' ); ?></h2>
					<table class="form-table" role="presentation">
						<tr>
							<th scope="row"><?php esc_html_e( 'Cards per view', 'elephanta-review-slider-for-google-reviews' ); ?></th>
							<td class="elrs-inline-fields">
								<label><?php esc_html_e( 'Desktop', 'elephanta-review-slider-for-google-reviews' ); ?> <input type="number" min="1" max="5" name="<?php echo esc_attr( $elrs_name ); ?>[desktop_slides]" value="<?php echo esc_attr( $elrs_settings['desktop_slides'] ); ?>" class="small-text"></label>
								<label><?php esc_html_e( 'Tablet', 'elephanta-review-slider-for-google-reviews' ); ?> <input type="number" min="1" max="4" name="<?php echo esc_attr( $elrs_name ); ?>[tablet_slides]" value="<?php echo esc_attr( $elrs_settings['tablet_slides'] ); ?>" class="small-text"></label>
								<label><?php esc_html_e( 'Mobile', 'elephanta-review-slider-for-google-reviews' ); ?> <input type="number" min="1" max="2" name="<?php echo esc_attr( $elrs_name ); ?>[mobile_slides]" value="<?php echo esc_attr( $elrs_settings['mobile_slides'] ); ?>" class="small-text"></label>
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="elrs_slider_gap"><?php esc_html_e( 'Gap between cards', 'elephanta-review-slider-for-google-reviews' ); ?></label></th>
							<td><input type="number" min="0" max="100" id="elrs_slider_gap" name="<?php echo esc_attr( $elrs_name ); ?>[slider_gap]" value="<?php echo esc_attr( $elrs_settings['slider_gap'] ); ?>" class="small-text"> px</td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Behavior', 'elephanta-review-slider-for-google-reviews' ); ?></th>
							<td>
								<label><input type="checkbox" name="<?php echo esc_attr( $elrs_name ); ?>[autoplay]" value="1" <?php checked( $elrs_settings['autoplay'], 1 ); ?>> <?php esc_html_e( 'Autoplay every', 'elephanta-review-slider-for-google-reviews' ); ?></label>
								<input type="number" min="2000" max="30000" step="500" name="<?php echo esc_attr( $elrs_name ); ?>[autoplay_speed]" value="<?php echo esc_attr( $elrs_settings['autoplay_speed'] ); ?>" class="small-text elrs-wide-number" aria-label="<?php esc_attr_e( 'Autoplay interval in milliseconds', 'elephanta-review-slider-for-google-reviews' ); ?>"> ms<br>
								<label><input type="checkbox" name="<?php echo esc_attr( $elrs_name ); ?>[loop]" value="1" <?php checked( $elrs_settings['loop'], 1 ); ?>> <?php esc_html_e( 'Loop back to the first review', 'elephanta-review-slider-for-google-reviews' ); ?></label><br>
								<label><input type="checkbox" name="<?php echo esc_attr( $elrs_name ); ?>[navigation]" value="1" <?php checked( $elrs_settings['navigation'], 1 ); ?>> <?php esc_html_e( 'Arrows', 'elephanta-review-slider-for-google-reviews' ); ?></label><br>
								<label><input type="checkbox" name="<?php echo esc_attr( $elrs_name ); ?>[pagination]" value="1" <?php checked( $elrs_settings['pagination'], 1 ); ?>> <?php esc_html_e( 'Dots', 'elephanta-review-slider-for-google-reviews' ); ?></label>
								<p class="description"><?php esc_html_e( 'Autoplay pauses on hover and focus, can be paused by visitors, and is turned off for visitors who prefer reduced motion.', 'elephanta-review-slider-for-google-reviews' ); ?></p>
							</td>
						</tr>
					</table>
				</div>

				<div class="elrs-panel">
					<h2><?php esc_html_e( '5. Card style', 'elephanta-review-slider-for-google-reviews' ); ?></h2>
					<table class="form-table" role="presentation">
						<tr>
							<th scope="row"><?php esc_html_e( 'Colors', 'elephanta-review-slider-for-google-reviews' ); ?></th>
							<td class="elrs-color-fields">
								<?php
								$elrs_colors = array(
									'card_background' => __( 'Background', 'elephanta-review-slider-for-google-reviews' ),
									'card_border'     => __( 'Border', 'elephanta-review-slider-for-google-reviews' ),
									'rating_color'    => __( 'Stars', 'elephanta-review-slider-for-google-reviews' ),
									'name_color'      => __( 'Name', 'elephanta-review-slider-for-google-reviews' ),
									'text_color'      => __( 'Text', 'elephanta-review-slider-for-google-reviews' ),
								);
								foreach ( $elrs_colors as $elrs_key => $elrs_label ) :
									?>
									<label><span><?php echo esc_html( $elrs_label ); ?></span><input class="elrs-color-picker" type="text" name="<?php echo esc_attr( $elrs_name . '[' . $elrs_key . ']' ); ?>" value="<?php echo esc_attr( $elrs_settings[ $elrs_key ] ); ?>" data-default-color="<?php echo esc_attr( Settings::defaults()[ $elrs_key ] ); ?>"></label>
								<?php endforeach; ?>
							</td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Border', 'elephanta-review-slider-for-google-reviews' ); ?></th>
							<td class="elrs-inline-fields">
								<label><?php esc_html_e( 'Width', 'elephanta-review-slider-for-google-reviews' ); ?> <input type="number" min="0" max="10" name="<?php echo esc_attr( $elrs_name ); ?>[border_width]" value="<?php echo esc_attr( $elrs_settings['border_width'] ); ?>" class="small-text"> px</label>
								<label><?php esc_html_e( 'Radius', 'elephanta-review-slider-for-google-reviews' ); ?> <input type="number" min="0" max="100" name="<?php echo esc_attr( $elrs_name ); ?>[border_radius]" value="<?php echo esc_attr( $elrs_settings['border_radius'] ); ?>" class="small-text"> px</label>
								<label><?php esc_html_e( 'Padding', 'elephanta-review-slider-for-google-reviews' ); ?> <input type="number" min="0" max="100" name="<?php echo esc_attr( $elrs_name ); ?>[card_padding]" value="<?php echo esc_attr( $elrs_settings['card_padding'] ); ?>" class="small-text"> px</label>
							</td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Shadow', 'elephanta-review-slider-for-google-reviews' ); ?></th>
							<td><label><input type="checkbox" name="<?php echo esc_attr( $elrs_name ); ?>[card_shadow]" value="1" <?php checked( $elrs_settings['card_shadow'], 1 ); ?>> <?php esc_html_e( 'Add a soft shadow to cards', 'elephanta-review-slider-for-google-reviews' ); ?></label></td>
						</tr>
					</table>
				</div>

				<div class="elrs-panel">
					<h2><?php esc_html_e( '6. Section heading', 'elephanta-review-slider-for-google-reviews' ); ?></h2>
					<table class="form-table" role="presentation">
						<tr>
							<th scope="row"><label for="elrs_title"><?php esc_html_e( 'Title', 'elephanta-review-slider-for-google-reviews' ); ?></label></th>
							<td>
								<input type="text" id="elrs_title" name="<?php echo esc_attr( $elrs_name ); ?>[title]" value="<?php echo esc_attr( $elrs_settings['title'] ); ?>" class="regular-text" placeholder="<?php esc_attr_e( 'What our customers say', 'elephanta-review-slider-for-google-reviews' ); ?>">
								<select name="<?php echo esc_attr( $elrs_name ); ?>[title_tag]" aria-label="<?php esc_attr_e( 'Title HTML tag', 'elephanta-review-slider-for-google-reviews' ); ?>">
									<?php foreach ( Settings::choices()['title_tag'] as $elrs_tag ) : ?>
										<option value="<?php echo esc_attr( $elrs_tag ); ?>" <?php selected( $elrs_settings['title_tag'], $elrs_tag ); ?>><?php echo esc_html( strtoupper( $elrs_tag ) ); ?></option>
									<?php endforeach; ?>
								</select>
								<p class="description"><?php esc_html_e( 'Choose the heading level that fits your page structure for better SEO.', 'elephanta-review-slider-for-google-reviews' ); ?></p>
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="elrs_description"><?php esc_html_e( 'Description', 'elephanta-review-slider-for-google-reviews' ); ?></label></th>
							<td><textarea id="elrs_description" name="<?php echo esc_attr( $elrs_name ); ?>[description]" rows="3" class="large-text"><?php echo esc_textarea( $elrs_settings['description'] ); ?></textarea></td>
						</tr>
					</table>
				</div>

				<?php submit_button( __( 'Save settings', 'elephanta-review-slider-for-google-reviews' ) ); ?>
			</form>
		</div>

		<aside class="elrs-admin-side">
			<div class="elrs-panel">
				<h2><?php esc_html_e( 'Connection status', 'elephanta-review-slider-for-google-reviews' ); ?></h2>
				<?php if ( is_array( $elrs_cached ) ) : ?>
					<p class="elrs-status elrs-status--ok"><?php esc_html_e( 'Connected', 'elephanta-review-slider-for-google-reviews' ); ?></p>
					<dl class="elrs-status-list">
						<dt><?php esc_html_e( 'Business', 'elephanta-review-slider-for-google-reviews' ); ?></dt>
						<dd><?php echo esc_html( isset( $elrs_cached['displayName']['text'] ) ? $elrs_cached['displayName']['text'] : '—' ); ?></dd>
						<dt><?php esc_html_e( 'Average rating', 'elephanta-review-slider-for-google-reviews' ); ?></dt>
						<dd><?php echo esc_html( isset( $elrs_cached['rating'] ) ? number_format_i18n( (float) $elrs_cached['rating'], 1 ) : '—' ); ?></dd>
						<dt><?php esc_html_e( 'Total reviews on Google', 'elephanta-review-slider-for-google-reviews' ); ?></dt>
						<dd><?php echo esc_html( isset( $elrs_cached['userRatingCount'] ) ? number_format_i18n( (int) $elrs_cached['userRatingCount'] ) : '0' ); ?></dd>
						<dt><?php esc_html_e( 'Reviews available to display', 'elephanta-review-slider-for-google-reviews' ); ?></dt>
						<dd><?php echo esc_html( isset( $elrs_cached['reviews'] ) && is_array( $elrs_cached['reviews'] ) ? count( $elrs_cached['reviews'] ) : 0 ); ?></dd>
					</dl>
				<?php elseif ( '' !== $elrs_settings['place_id'] && '' !== $elrs_settings['api_key'] ) : ?>
					<p class="elrs-status"><?php esc_html_e( 'No cached reviews yet. Click "Fetch reviews now" to test the connection.', 'elephanta-review-slider-for-google-reviews' ); ?></p>
				<?php else : ?>
					<p class="elrs-status elrs-status--warn"><?php esc_html_e( 'Not configured. Add your API key and Place ID, then save.', 'elephanta-review-slider-for-google-reviews' ); ?></p>
				<?php endif; ?>

				<p class="elrs-actions">
					<a class="button button-primary" href="<?php echo esc_url( wp_nonce_url( add_query_arg( 'action', 'elrs_refresh_reviews', $elrs_admin_post ), 'elrs_refresh_reviews' ) ); ?>"><?php esc_html_e( 'Fetch reviews now', 'elephanta-review-slider-for-google-reviews' ); ?></a>
					<a class="button" href="<?php echo esc_url( wp_nonce_url( add_query_arg( 'action', 'elrs_clear_cache', $elrs_admin_post ), 'elrs_clear_cache' ) ); ?>"><?php esc_html_e( 'Clear cache', 'elephanta-review-slider-for-google-reviews' ); ?></a>
				</p>
			</div>

			<div class="elrs-panel">
				<h2><?php esc_html_e( 'Add the slider to your site', 'elephanta-review-slider-for-google-reviews' ); ?></h2>
				<p><?php esc_html_e( 'Block editor: add the "Review Slider for Google Reviews" block.', 'elephanta-review-slider-for-google-reviews' ); ?></p>
				<p><?php esc_html_e( 'Anywhere else (Classic Editor, Elementor, Divi, WPBakery, widgets):', 'elephanta-review-slider-for-google-reviews' ); ?></p>
				<p class="elrs-shortcode-row">
					<code class="elrs-shortcode">[elephanta_reviews]</code>
					<button type="button" class="button elrs-copy" data-copy="[elephanta_reviews]" data-copied="<?php esc_attr_e( 'Copied!', 'elephanta-review-slider-for-google-reviews' ); ?>"><?php esc_html_e( 'Copy', 'elephanta-review-slider-for-google-reviews' ); ?></button>
				</p>
				<p class="description"><?php esc_html_e( 'Show another location with [elephanta_reviews place_id="YOUR_PLACE_ID"].', 'elephanta-review-slider-for-google-reviews' ); ?></p>
			</div>

			<div class="elrs-panel">
				<h2><?php esc_html_e( 'Good to know', 'elephanta-review-slider-for-google-reviews' ); ?></h2>
				<ul class="elrs-list">
					<li><?php esc_html_e( 'Google provides up to 5 reviews per location through its API.', 'elephanta-review-slider-for-google-reviews' ); ?></li>
					<li><?php esc_html_e( 'Google API usage and billing are managed in your Google Cloud account.', 'elephanta-review-slider-for-google-reviews' ); ?></li>
					<li><?php esc_html_e( 'If Google is temporarily unreachable, the last fetched reviews are shown.', 'elephanta-review-slider-for-google-reviews' ); ?></li>
				</ul>
			</div>
		</aside>
	</div>
</div>
