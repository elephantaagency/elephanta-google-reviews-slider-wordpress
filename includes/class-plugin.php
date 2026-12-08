<?php
/**
 * Main plugin class.
 *
 * @package Elephanta\ReviewSlider
 */

namespace Elephanta\ReviewSlider;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Wires the plugin components together.
 */
final class Plugin {

	/**
	 * Singleton instance.
	 *
	 * @var Plugin|null
	 */
	private static $instance = null;

	/**
	 * API client.
	 *
	 * @var Api
	 */
	public $api;

	/**
	 * Asset manager.
	 *
	 * @var Assets
	 */
	public $assets;

	/**
	 * Renderer.
	 *
	 * @var Renderer
	 */
	public $renderer;

	/**
	 * Shortcode.
	 *
	 * @var Shortcode
	 */
	public $shortcode;

	/**
	 * Block.
	 *
	 * @var Block
	 */
	public $block;

	/**
	 * Admin (only in wp-admin).
	 *
	 * @var Admin|null
	 */
	public $admin = null;

	/**
	 * Get the instance.
	 *
	 * @return Plugin
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor.
	 */
	private function __construct() {
		$this->api       = new Api();
		$this->assets    = new Assets();
		$this->renderer  = new Renderer( $this->api, $this->assets );
		$this->shortcode = new Shortcode( $this->renderer );
		$this->block     = new Block( $this->renderer );

		if ( is_admin() && class_exists( __NAMESPACE__ . '\Admin' ) ) {
			$this->admin = new Admin( $this->api );
		}
	}

	/**
	 * Activation: store default settings once.
	 */
	public static function activate() {
		if ( false === get_option( Settings::OPTION ) ) {
			add_option( Settings::OPTION, Settings::defaults() );
		}
	}
}
