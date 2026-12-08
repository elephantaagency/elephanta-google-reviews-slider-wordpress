<?php
/**
 * Google Places API (New) client with caching.
 *
 * @package Elephanta\ReviewSlider
 */

namespace Elephanta\ReviewSlider;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Fetches place details and reviews from Google.
 */
class Api {

	const ENDPOINT     = 'https://places.googleapis.com/v1/places/';
	const FIELD_MASK   = 'id,displayName,rating,userRatingCount,reviews,googleMapsUri';
	const CACHE_PREFIX = 'elrs_place_';
	const STALE_PREFIX = 'elrs_stale_';
	const KEYS_OPTION  = 'elrs_cache_keys';

	/**
	 * How long the last good response is kept as a fallback if Google is unreachable.
	 */
	const STALE_TTL = 259200; // 3 days.

	/**
	 * Get place data, from cache when possible.
	 *
	 * @param string $place_id       Google Place ID.
	 * @param string $api_key        Google API key.
	 * @param string $language       Optional language code.
	 * @param bool   $force_refresh  Skip the cache.
	 * @param int    $cache_duration Cache lifetime in seconds.
	 * @return array|\WP_Error
	 */
	public function get_place_data( $place_id, $api_key, $language = '', $force_refresh = false, $cache_duration = 0 ) {
		$place_id = Settings::sanitize_place_id( $place_id );
		$language = Settings::sanitize_language( $language );
		$api_key  = trim( sanitize_text_field( $api_key ) );

		if ( '' === $place_id || '' === $api_key ) {
			return new \WP_Error(
				'elrs_missing_configuration',
				__( 'Add your Google API key and Place ID in Settings → Review Slider.', 'elephanta-review-slider-for-google-reviews' )
			);
		}

		$hash = self::cache_hash( $place_id, $language );

		if ( ! $force_refresh ) {
			$cached = get_transient( self::CACHE_PREFIX . $hash );
			if ( is_array( $cached ) ) {
				return $cached;
			}
		}

		$result = $this->fetch( $place_id, $api_key, $language );

		if ( is_wp_error( $result ) ) {
			$stale = $force_refresh ? false : get_transient( self::STALE_PREFIX . $hash );
			return is_array( $stale ) ? $stale : $result;
		}

		$duration = absint( $cache_duration );
		$duration = min( DAY_IN_SECONDS, max( HOUR_IN_SECONDS, $duration ? $duration : 12 * HOUR_IN_SECONDS ) );

		set_transient( self::CACHE_PREFIX . $hash, $result, $duration );
		set_transient( self::STALE_PREFIX . $hash, $result, max( $duration, self::STALE_TTL ) );
		$this->remember( $hash );

		return $result;
	}

	/**
	 * Cached data for a place, without calling Google.
	 *
	 * @param string $place_id Google Place ID.
	 * @param string $language Language code.
	 * @return array|false
	 */
	public function get_cached( $place_id, $language = '' ) {
		$place_id = Settings::sanitize_place_id( $place_id );
		if ( '' === $place_id ) {
			return false;
		}
		$cached = get_transient( self::CACHE_PREFIX . self::cache_hash( $place_id, Settings::sanitize_language( $language ) ) );
		return is_array( $cached ) ? $cached : false;
	}

	/**
	 * Delete every cached response created by the plugin.
	 */
	public function clear_all_cache() {
		$keys = get_option( self::KEYS_OPTION, array() );
		if ( is_array( $keys ) ) {
			foreach ( $keys as $hash ) {
				delete_transient( self::CACHE_PREFIX . sanitize_key( $hash ) );
				delete_transient( self::STALE_PREFIX . sanitize_key( $hash ) );
			}
		}
		delete_option( self::KEYS_OPTION );
	}

	/**
	 * Cache hash for a place/language pair.
	 *
	 * @param string $place_id Place ID.
	 * @param string $language Language code.
	 * @return string
	 */
	public static function cache_hash( $place_id, $language ) {
		return md5( $place_id . '|' . strtolower( $language ) );
	}

	/**
	 * Request place details from Google.
	 *
	 * @param string $place_id Place ID.
	 * @param string $api_key  API key.
	 * @param string $language Language code.
	 * @return array|\WP_Error
	 */
	private function fetch( $place_id, $api_key, $language ) {
		$url = self::ENDPOINT . rawurlencode( $place_id );
		if ( '' !== $language ) {
			$url = add_query_arg( 'languageCode', rawurlencode( $language ), $url );
		}

		$response = wp_remote_get(
			$url,
			array(
				'timeout' => 15,
				'headers' => array(
					'X-Goog-Api-Key'   => $api_key,
					'X-Goog-FieldMask' => self::FIELD_MASK,
				),
			)
		);

		if ( is_wp_error( $response ) ) {
			return new \WP_Error(
				'elrs_connection_error',
				sprintf(
					/* translators: %s: HTTP error message. */
					__( 'Could not connect to Google: %s', 'elephanta-review-slider-for-google-reviews' ),
					$response->get_error_message()
				)
			);
		}

		$status = (int) wp_remote_retrieve_response_code( $response );
		$body   = json_decode( wp_remote_retrieve_body( $response ), true );

		if ( 200 !== $status || ! is_array( $body ) ) {
			$message = __( 'Google Places API returned an error.', 'elephanta-review-slider-for-google-reviews' );
			if ( is_array( $body ) && ! empty( $body['error']['message'] ) ) {
				$message = sanitize_text_field( $body['error']['message'] );
			}
			return new \WP_Error( 'elrs_api_error', $message, array( 'status' => $status ) );
		}

		return $body;
	}

	/**
	 * Track cache keys so they can be removed on "Clear cache" and uninstall.
	 *
	 * @param string $hash Cache hash.
	 */
	private function remember( $hash ) {
		$keys = get_option( self::KEYS_OPTION, array() );
		$keys = is_array( $keys ) ? $keys : array();
		if ( in_array( $hash, $keys, true ) ) {
			return;
		}
		$keys[] = $hash;
		update_option( self::KEYS_OPTION, array_slice( $keys, -100 ), false );
	}
}
