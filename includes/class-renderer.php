<?php
/**
 * Builds the review slider HTML.
 *
 * @package Elephanta\ReviewSlider
 */

namespace Elephanta\ReviewSlider;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Shared renderer for the shortcode and the block.
 */
class Renderer {

	/**
	 * API client.
	 *
	 * @var Api
	 */
	private $api;

	/**
	 * Asset manager.
	 *
	 * @var Assets
	 */
	private $assets;

	/**
	 * Constructor.
	 *
	 * @param Api    $api    API client.
	 * @param Assets $assets Asset manager.
	 */
	public function __construct( Api $api, Assets $assets ) {
		$this->api    = $api;
		$this->assets = $assets;
	}

	/**
	 * Render the slider.
	 *
	 * @param string $place_id Optional Place ID overriding the saved one.
	 * @return string
	 */
	public function render( $place_id = '' ) {
		$settings = Settings::get();
		$place_id = '' !== (string) $place_id ? Settings::sanitize_place_id( $place_id ) : $settings['place_id'];

		if ( '' === $place_id || '' === $settings['api_key'] ) {
			return $this->admin_message( __( 'Google reviews are not configured yet. Add your API key and Place ID in Settings → Review Slider.', 'elephanta-review-slider-for-google-reviews' ) );
		}

		$result = $this->api->get_place_data( $place_id, $settings['api_key'], $settings['language'], false, $settings['cache_duration'] );

		if ( is_wp_error( $result ) ) {
			return $this->admin_message( $result->get_error_message() );
		}

		$data = $this->prepare( $result, $settings );

		if ( empty( $data['reviews'] ) ) {
			return $this->admin_message( __( 'No Google reviews match the current settings.', 'elephanta-review-slider-for-google-reviews' ) );
		}

		$this->assets->enqueue();

		return $this->template( 'reviews.php', $data );
	}

	/**
	 * Build template data from the API response.
	 *
	 * @param array $result   API response.
	 * @param array $settings Settings.
	 * @return array
	 */
	private function prepare( array $result, array $settings ) {
		$raw     = isset( $result['reviews'] ) && is_array( $result['reviews'] ) ? $result['reviews'] : array();
		$reviews = array();

		foreach ( $raw as $item ) {
			$review = $this->normalize_review( $item, $settings );
			if ( null === $review ) {
				continue;
			}
			if ( $review['rating'] < (int) $settings['min_rating'] ) {
				continue;
			}
			if ( $settings['hide_empty'] && '' === $review['text'] ) {
				continue;
			}
			$reviews[] = $review;
		}

		 
		$reviews = array_slice( $reviews, 0, (int) $settings['review_count'] );

		/**
		 * Filter the reviews shown in the slider.
		 *
		 * @param array $reviews  Normalized reviews.
		 * @param array $result   Raw Google Places API response.
		 * @param array $settings Plugin settings.
		 */
		$reviews = apply_filters( 'elrs_reviews', $reviews, $result, $settings );

		return array(
			'settings'       => $settings,
			'reviews'        => is_array( $reviews ) ? array_values( $reviews ) : array(),
			'business_name'  => isset( $result['displayName']['text'] ) ? (string) $result['displayName']['text'] : '',
			'rating'         => isset( $result['rating'] ) ? (float) $result['rating'] : 0.0,
			'total_reviews'  => isset( $result['userRatingCount'] ) ? (int) $result['userRatingCount'] : 0,
			'google_url'     => isset( $result['googleMapsUri'] ) ? (string) $result['googleMapsUri'] : '',
			'instance_id'    => 'elrs-' . wp_unique_id(),
		);
	}

	/**
	 * Convert a Google review into a flat array.
	 *
	 * @param mixed $item     Review from the API.
	 * @param array $settings Settings.
	 * @return array|null
	 */
	private function normalize_review( $item, array $settings ) {
		if ( ! is_array( $item ) || empty( $item['authorAttribution']['displayName'] ) ) {
			return null;
		}

		$author    = $item['authorAttribution'];
		$timestamp = ! empty( $item['publishTime'] ) ? strtotime( $item['publishTime'] ) : false;
		$relative  = isset( $item['relativePublishTimeDescription'] ) ? (string) $item['relativePublishTimeDescription'] : '';
		$date      = ( 'relative' === $settings['date_format'] || ! $timestamp ) ? $relative : wp_date( get_option( 'date_format' ), $timestamp );

		$text = '';
		if ( isset( $item['text']['text'] ) ) {
			$text = (string) $item['text']['text'];
		} elseif ( isset( $item['originalText']['text'] ) ) {
			$text = (string) $item['originalText']['text'];
		}

		return array(
			'author'     => (string) $author['displayName'],
			'author_url' => isset( $author['uri'] ) ? (string) $author['uri'] : '',
			'photo'      => isset( $author['photoUri'] ) ? (string) $author['photoUri'] : '',
			'text'       => trim( $text ),
			'rating'     => isset( $item['rating'] ) ? max( 0, min( 5, (int) $item['rating'] ) ) : 0,
			'timestamp'  => $timestamp ? (int) $timestamp : 0,
			'date'       => (string) $date,
		);
	}

	/**
	 * Message visible to administrators only; visitors see nothing.
	 *
	 * @param string $message Message.
	 * @return string
	 */
	private function admin_message( $message ) {
		if ( ! current_user_can( 'manage_options' ) ) {
			return '';
		}
		return '<p class="elrs-message"><strong>' . esc_html__( 'Review Slider:', 'elephanta-review-slider-for-google-reviews' ) . '</strong> '
			. esc_html( $message ) . ' <em>' . esc_html__( '(Only administrators see this message.)', 'elephanta-review-slider-for-google-reviews' ) . '</em></p>';
	}

	/**
	 * Load a template. Themes can override it at
	 * yourtheme/elephanta-review-slider/{template}.
	 *
	 * @param string $name      Template file name.
	 * @param array  $elrs_data Template data.
	 * @return string
	 */
	private function template( $name, array $elrs_data ) {
		$path = locate_template( 'elephanta-review-slider/' . $name );
		if ( ! $path ) {
			$path = ELRS_DIR . 'templates/' . $name;
		}

		/**
		 * Filter the template path.
		 *
		 * @param string $path Absolute template path.
		 * @param string $name Template file name.
		 */
		$path = apply_filters( 'elrs_template_path', $path, $name );

		if ( ! is_string( $path ) || ! file_exists( $path ) ) {
			return '';
		}

		ob_start();
		include $path;
		return (string) ob_get_clean();
	}
}
