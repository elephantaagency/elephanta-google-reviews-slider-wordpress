<?php
/**
 * Settings: defaults, retrieval and sanitization.
 *
 * @package Elephanta\ReviewSlider
 */

namespace Elephanta\ReviewSlider;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Settings helper.
 */
class Settings {

	/**
	 * Option name.
	 */
	const OPTION = 'elrs_settings';

	/**
	 * Admin settings page slug.
	 */
	const PAGE = 'elephanta-review-slider';

	/**
	 * Google Places API returns at most five reviews per place.
	 */
	const MAX_REVIEWS = 5;

	/**
	 * Default settings.
	 *
	 * @return array
	 */
	public static function defaults() {
		return array(
			'api_key'              => '',
			'place_id'             => '',
			'language'             => '',
			'cache_duration'       => 12 * HOUR_IN_SECONDS,
			'review_count'         => self::MAX_REVIEWS,
			'min_rating'           => 1,
			'hide_empty'           => 0,
			'show_rating'          => 1,
			'show_name'            => 1,
			'show_photo'           => 1,
			'show_date'            => 1,
			'date_format'          => 'date',
			'show_text'            => 1,
			'limit_lines'          => 1,
			'text_lines'           => 4,
			'read_more'            => 1,
			'order_layout'         => 'rating_text_profile',
			'desktop_slides'       => 3,
			'tablet_slides'        => 2,
			'mobile_slides'        => 1,
			'slider_gap'           => 30,
			'autoplay'             => 1,
			'autoplay_speed'       => 5000,
			'loop'                 => 1,
			'navigation'           => 1,
			'pagination'           => 1,
			'card_background'      => '#ffffff',
			'card_border'          => '#e5e5e5',
			'border_width'         => 1,
			'border_radius'        => 20,
			'card_shadow'          => 0,
			'card_padding'         => 30,
			'rating_color'         => '#ffb822',
			'name_color'           => '#172b4c',
			'text_color'           => '#5f6368',
			'title'                => '',
			'title_tag'            => 'h2',
			'description'          => '',
			'show_summary'         => 1,
			'summary_position'     => 'top',
			'summary_alignment'    => 'center',
			'summary_show_rating'  => 1,
			'summary_show_reviews' => 1,
		);
	}

	/**
	 * Saved settings merged with defaults.
	 *
	 * @return array
	 */
	public static function get() {
		$settings = get_option( self::OPTION, array() );
		return wp_parse_args( is_array( $settings ) ? $settings : array(), self::defaults() );
	}

	/**
	 * Cache duration choices (seconds => label).
	 *
	 * @return array
	 */
	public static function cache_options() {
		return array(
			HOUR_IN_SECONDS      => __( '1 hour', 'elephanta-review-slider-for-google-reviews' ),
			6 * HOUR_IN_SECONDS  => __( '6 hours', 'elephanta-review-slider-for-google-reviews' ),
			12 * HOUR_IN_SECONDS => __( '12 hours (recommended)', 'elephanta-review-slider-for-google-reviews' ),
			DAY_IN_SECONDS       => __( '24 hours', 'elephanta-review-slider-for-google-reviews' ),
		);
	}

	/**
	 * Allowed values for choice settings.
	 *
	 * @return array
	 */
	public static function choices() {
		return array(
			'order'             => array( 'newest', 'oldest', 'highest', 'lowest', 'random' ),
			'date_format'       => array( 'date', 'relative' ),
			'order_layout'      => array( 'rating_text_profile', 'profile_rating_text', 'name_rating_text' ),
			'title_tag'         => array( 'h2', 'h3', 'h4', 'p', 'div' ),
			'summary_position'  => array( 'top', 'bottom' ),
			'summary_alignment' => array( 'left', 'center', 'right' ),
		);
	}

	/**
	 * Keep only characters valid in a Google Place ID.
	 *
	 * @param string $place_id Raw Place ID.
	 * @return string
	 */
	public static function sanitize_place_id( $place_id ) {
		return (string) preg_replace( '/[^A-Za-z0-9_\-]/', '', sanitize_text_field( (string) $place_id ) );
	}

	/**
	 * Validate a BCP-47 language code such as "en" or "pt-BR".
	 *
	 * @param string $language Raw language code.
	 * @return string
	 */
	public static function sanitize_language( $language ) {
		$language = trim( sanitize_text_field( (string) $language ) );
		return preg_match( '/^[A-Za-z]{2,3}(-[A-Za-z0-9]{2,8})?$/', $language ) ? $language : '';
	}

	/**
	 * Sanitize the full settings array.
	 *
	 * @param mixed $input Raw input.
	 * @return array
	 */
	public static function sanitize( $input ) {
		$defaults = self::defaults();
		$input    = is_array( $input ) ? $input : array();
		$output   = array();

		$output['api_key']  = isset( $input['api_key'] ) ? trim( sanitize_text_field( $input['api_key'] ) ) : '';
		$output['place_id'] = isset( $input['place_id'] ) ? self::sanitize_place_id( $input['place_id'] ) : '';
		$output['language'] = isset( $input['language'] ) ? self::sanitize_language( $input['language'] ) : '';

		$cache                    = isset( $input['cache_duration'] ) ? absint( $input['cache_duration'] ) : 0;
		$output['cache_duration'] = array_key_exists( $cache, self::cache_options() ) ? $cache : $defaults['cache_duration'];

		$ranges = array(
			'review_count'   => array( 1, self::MAX_REVIEWS ),
			'min_rating'     => array( 1, 5 ),
			'text_lines'     => array( 1, 10 ),
			'desktop_slides' => array( 1, 5 ),
			'tablet_slides'  => array( 1, 4 ),
			'mobile_slides'  => array( 1, 2 ),
			'slider_gap'     => array( 0, 100 ),
			'autoplay_speed' => array( 2000, 30000 ),
			'border_width'   => array( 0, 10 ),
			'border_radius'  => array( 0, 100 ),
			'card_padding'   => array( 0, 100 ),
		);
		foreach ( $ranges as $key => $range ) {
			$value          = isset( $input[ $key ] ) && '' !== $input[ $key ] ? absint( $input[ $key ] ) : $defaults[ $key ];
			$output[ $key ] = min( $range[1], max( $range[0], $value ) );
		}

		$bools = array(
			'hide_empty',
			'show_rating',
			'show_name',
			'show_photo',
			'show_date',
			'show_text',
			'limit_lines',
			'read_more',
			'autoplay',
			'loop',
			'navigation',
			'pagination',
			'card_shadow',
			'show_summary',
			'summary_show_rating',
			'summary_show_reviews',
		);
		foreach ( $bools as $key ) {
			$output[ $key ] = empty( $input[ $key ] ) ? 0 : 1;
		}

		foreach ( self::choices() as $key => $allowed ) {
			$value          = isset( $input[ $key ] ) ? sanitize_key( $input[ $key ] ) : '';
			$output[ $key ] = in_array( $value, $allowed, true ) ? $value : $defaults[ $key ];
		}

		foreach ( array( 'card_background', 'card_border', 'rating_color', 'name_color', 'text_color' ) as $key ) {
			$color          = isset( $input[ $key ] ) ? sanitize_hex_color( $input[ $key ] ) : '';
			$output[ $key ] = $color ? $color : $defaults[ $key ];
		}

		$output['title']       = isset( $input['title'] ) ? sanitize_text_field( $input['title'] ) : '';
		$output['description'] = isset( $input['description'] ) ? sanitize_textarea_field( $input['description'] ) : '';

		return $output;
	}
}
