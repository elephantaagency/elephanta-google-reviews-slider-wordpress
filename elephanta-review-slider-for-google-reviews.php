<?php
/**
 * Plugin Name:       Elephanta Review Slider for Google Reviews
 * Description:       Display your Google Business reviews in a fast, responsive and fully customizable review slider. Includes a shortcode, a block and smart caching.
 * Version:           1.0.0
 * Requires at least: 6.3
 * Requires PHP:      7.4
 * Author:            Elephanta Agency
 * Author URI:        https://elephantaagency.com/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       elephanta-review-slider-for-google-reviews
 *
 * @package Elephanta\ReviewSlider
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ELRS_VERSION', '1.0.0' );
define( 'ELRS_FILE', __FILE__ );
define( 'ELRS_DIR', plugin_dir_path( __FILE__ ) );
define( 'ELRS_URL', plugin_dir_url( __FILE__ ) );
define( 'ELRS_BASENAME', plugin_basename( __FILE__ ) );

require_once ELRS_DIR . 'includes/class-settings.php';
require_once ELRS_DIR . 'includes/class-api.php';
require_once ELRS_DIR . 'includes/class-assets.php';
require_once ELRS_DIR . 'includes/class-renderer.php';
require_once ELRS_DIR . 'includes/class-shortcode.php';
require_once ELRS_DIR . 'includes/class-block.php';
require_once ELRS_DIR . 'includes/class-plugin.php';

if ( is_admin() ) {
	require_once ELRS_DIR . 'admin/class-admin.php';
}

register_activation_hook( __FILE__, array( '\Elephanta\ReviewSlider\Plugin', 'activate' ) );

add_action( 'plugins_loaded', array( '\Elephanta\ReviewSlider\Plugin', 'instance' ) );
