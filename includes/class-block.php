<?php
/**
 * Block: elephanta/review-slider.
 *
 * @package Elephanta\ReviewSlider
 */

namespace Elephanta\ReviewSlider;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers the dynamic block.
 */
class Block {

	/**
	 * Renderer.
	 *
	 * @var Renderer
	 */
	private $renderer;

	/**
	 * Constructor.
	 *
	 * @param Renderer $renderer Renderer.
	 */
	public function __construct( Renderer $renderer ) {
		$this->renderer = $renderer;
		add_action( 'init', array( $this, 'register' ) );
	}

	/**
	 * Register the block from block.json.
	 */
	public function register() {
		register_block_type(
			ELRS_DIR . 'blocks/review-slider',
			array(
				'render_callback' => array( $this, 'render' ),
			)
		);
	}

	/**
	 * Block render callback.
	 *
	 * @param array $attributes Block attributes.
	 * @return string
	 */
	public function render( $attributes ) {
		$place_id = isset( $attributes['placeId'] ) ? (string) $attributes['placeId'] : '';
		$html     = $this->renderer->render( $place_id );

		if ( '' === $html ) {
			return '';
		}

		return '<div ' . get_block_wrapper_attributes() . '>' . $html . '</div>';
	}
}
