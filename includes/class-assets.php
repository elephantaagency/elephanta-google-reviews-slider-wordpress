<?php
/**
 * Asset registration and loading.
 *
 * @package Elephanta\ReviewSlider
 */

namespace Elephanta\ReviewSlider;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers styles and scripts, loading them only where the slider is used.
 */
class Assets {

	const HANDLE       = 'elrs-frontend';
	const BLOCK_HANDLE = 'elrs-block-editor';

	/**
	 * Hook registration.
	 */
	public function __construct() {
		add_action( 'init', array( $this, 'register' ), 5 );
		add_action( 'wp_enqueue_scripts', array( $this, 'maybe_enqueue' ) );
	}

	/**
	 * Register all assets.
	 */
	public function register() {
		wp_register_style( self::HANDLE, ELRS_URL . 'assets/css/frontend.css', array(), ELRS_VERSION );

		wp_register_script(
			self::HANDLE,
			ELRS_URL . 'assets/js/frontend.js',
			array(),
			ELRS_VERSION,
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);

		wp_localize_script(
			self::HANDLE,
			'elrsSlider',
			array(
				'readMore' => __( 'Read more', 'elephanta-review-slider-for-google-reviews' ),
				'readLess' => __( 'Read less', 'elephanta-review-slider-for-google-reviews' ),
				/* translators: %d: slide number. */
				'goTo'     => __( 'Go to slide %d', 'elephanta-review-slider-for-google-reviews' ),
				'pause'    => __( 'Pause autoplay', 'elephanta-review-slider-for-google-reviews' ),
				'play'     => __( 'Start autoplay', 'elephanta-review-slider-for-google-reviews' ),
			)
		);

		wp_register_script(
			self::BLOCK_HANDLE,
			ELRS_URL . 'assets/js/block.js',
			array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-server-side-render', 'wp-i18n' ),
			ELRS_VERSION,
			true
		);

		wp_localize_script(
			self::BLOCK_HANDLE,
			'elrsBlock',
			array(
				'settingsUrl' => admin_url( 'options-general.php?page=' . Settings::PAGE ),
			)
		);

		wp_set_script_translations( self::BLOCK_HANDLE, 'elephanta-review-slider-for-google-reviews' );
	}

	/**
	 * Load assets in the <head> when the current post contains the shortcode.
	 */
	public function maybe_enqueue() {
		if ( ! is_singular() ) {
			return;
		}
		$post = get_post();
		if ( $post && has_shortcode( $post->post_content, Shortcode::TAG ) ) {
			$this->enqueue();
		}
	}

	/**
	 * Enqueue frontend assets (safe to call multiple times).
	 */
	public function enqueue() {
		wp_enqueue_style( self::HANDLE );
		wp_enqueue_script( self::HANDLE );
	}
}
