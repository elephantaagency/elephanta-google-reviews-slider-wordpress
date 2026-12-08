<?php
/**
 * Admin settings screen.
 *
 * @package Elephanta\ReviewSlider
 */

namespace Elephanta\ReviewSlider;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Settings page and admin actions.
 */
class Admin {

	const NOTICE_PREFIX = 'elrs_notice_';

	/**
	 * API client.
	 *
	 * @var Api
	 */
	private $api;

	/**
	 * Page hook suffix.
	 *
	 * @var string
	 */
	private $hook_suffix = '';

	/**
	 * Constructor.
	 *
	 * @param Api $api API client.
	 */
	public function __construct( Api $api ) {
		$this->api = $api;

		add_action( 'admin_menu', array( $this, 'add_page' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue' ) );
		add_action( 'admin_post_elrs_save_settings', array( $this, 'save_settings' ) );
		add_action( 'admin_post_elrs_refresh_reviews', array( $this, 'refresh_reviews' ) );
		add_action( 'admin_post_elrs_clear_cache', array( $this, 'clear_cache' ) );
		add_filter( 'plugin_action_links_' . ELRS_BASENAME, array( $this, 'action_links' ) );
		
		add_action( 'admin_notices', array( $this, 'admin_banner' ) );
	}

	/**
	 * Register the page under Settings.
	 */
	public function add_page() {
		$this->hook_suffix = (string) add_menu_page(
			__( 'Elephanta Reviews', 'elephanta-review-slider-for-google-reviews' ),
			__( 'Elephanta Reviews', 'elephanta-review-slider-for-google-reviews' ),
			'manage_options',
			Settings::PAGE,
			array( $this, 'render_page' ),
			'dashicons-star-filled',
			30
		);
	}
	/**
	 * Settings link on the Plugins screen.
	 *
	 * @param array $links Existing links.
	 * @return array
	 */
	public function action_links( $links ) {
		$settings = sprintf(
			'<a href="%s">%s</a>',
			esc_url( $this->page_url() ),
			esc_html__( 'Settings', 'elephanta-review-slider-for-google-reviews' )
		);
		array_unshift( $links, $settings );
		return $links;
	}

	/**
	 * Admin assets for our page only.
	 *
	 * @param string $hook_suffix Current admin page.
	 */
	public function enqueue( $hook_suffix ) {
		if ( $hook_suffix !== $this->hook_suffix ) {
			return;
		}

		wp_enqueue_style( 'wp-color-picker' );
		wp_enqueue_style( 'elrs-admin', ELRS_URL . 'assets/css/admin.css', array(), ELRS_VERSION);
		wp_enqueue_script( 'elrs-admin', ELRS_URL . 'assets/js/admin.js', array( 'jquery', 'wp-color-picker' ), ELRS_VERSION, true );
	}

	/**
	 * Render the settings page.
	 */
	public function render_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$elrs_settings = Settings::get();
		$elrs_cached   = $this->api->get_cached( $elrs_settings['place_id'], $elrs_settings['language'] );
		$elrs_notice   = get_transient( self::NOTICE_PREFIX . get_current_user_id() );

		if ( false !== $elrs_notice ) {
			delete_transient( self::NOTICE_PREFIX . get_current_user_id() );
		}

		include ELRS_DIR . 'admin/views/settings-page.php';
	}

	/**
	 * Save settings.
	 */
	public function save_settings() {
		$this->authorize( 'elrs_save_settings' );

		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized, WordPress.Security.NonceVerification.Missing -- Nonce verified in authorize(); sanitized field by field in Settings::sanitize().
		$input = isset( $_POST['elrs_settings'] ) && is_array( $_POST['elrs_settings'] ) ? wp_unslash( $_POST['elrs_settings'] ) : array();

		$old = Settings::get();
		$new = Settings::sanitize( $input );

		update_option( Settings::OPTION, $new );

		if ( $old['place_id'] !== $new['place_id'] || $old['api_key'] !== $new['api_key'] || $old['language'] !== $new['language'] ) {
			$this->api->clear_all_cache();
		}

		$this->redirect( 'success', __( 'Settings saved.', 'elephanta-review-slider-for-google-reviews' ) );
	}

	/**
	 * Fetch fresh reviews from Google (also acts as a connection test).
	 */
	public function refresh_reviews() {
		$this->authorize( 'elrs_refresh_reviews' );

		$settings = Settings::get();

		if ( '' === $settings['place_id'] || '' === $settings['api_key'] ) {
			$this->redirect( 'error', __( 'Add your Google API key and Place ID, save, then try again.', 'elephanta-review-slider-for-google-reviews' ) );
		}

		$result = $this->api->get_place_data( $settings['place_id'], $settings['api_key'], $settings['language'], true, $settings['cache_duration'] );

		if ( is_wp_error( $result ) ) {
			$this->redirect(
				'error',
				sprintf(
					/* translators: %s: error message from Google. */
					__( 'Google could not be reached: %s', 'elephanta-review-slider-for-google-reviews' ),
					$result->get_error_message()
				)
			);
		}

		$count = isset( $result['reviews'] ) && is_array( $result['reviews'] ) ? count( $result['reviews'] ) : 0;
		$name  = isset( $result['displayName']['text'] ) ? $result['displayName']['text'] : __( 'your business', 'elephanta-review-slider-for-google-reviews' );

		$this->redirect(
			'success',
			sprintf(
				/* translators: 1: business name, 2: number of reviews. */
				_n( 'Connected to %1$s. %2$d review fetched from Google.', 'Connected to %1$s. %2$d reviews fetched from Google.', $count, 'elephanta-review-slider-for-google-reviews' ),
				$name,
				$count
			)
		);
	}

	/**
	 * Clear cached reviews.
	 */
	public function clear_cache() {
		$this->authorize( 'elrs_clear_cache' );
		$this->api->clear_all_cache();
		$this->redirect( 'success', __( 'Review cache cleared.', 'elephanta-review-slider-for-google-reviews' ) );
	}
	/**
	 * Display remote admin information banner.
	 *
	 * @return void
	 */
	public function admin_banner() {
		?>
			<style>
				.notice.elrs-admin-info-bar{padding:0!important;margin:10px 20px 10px 0!important;border:0!important;overflow:hidden}.elrs-banner-frame{position:relative;width:100%;aspect-ratio:1200/203;overflow:hidden}.elrs-banner-frame iframe{display:block;width:100%;height:100%;border:0;border-left:4px solid #002A25;box-sizing:border-box}@media(max-width:782px){.notice.elrs-admin-info-bar{margin-right:10px!important}}@media(max-width:600px){.elrs-banner-frame{aspect-ratio:390/421}}
			</style>

			<div class="notice notice-success is-dismissible elrs-admin-info-bar " id="elrs-admin-info-bar" data-repeat-notice-after="">
				<div class="elrs-banner-frame">
					<iframe
					src="https://assets.elephantaagency.com/plugins/google-review-banner/"
					frameborder="0"
					scrolling="no"
					title="<?php esc_attr_e( 'Elephanta Agency Information', 'elephanta-review-slider-for-google-reviews' ); ?>">
				</iframe>
			</div>
		</div>
		<?php
	}
	/**
	 * Capability and nonce check.
	 *
	 * @param string $action Nonce action.
	 */
	private function authorize( $action ) {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to do this.', 'elephanta-review-slider-for-google-reviews' ), 403 );
		}
		check_admin_referer( $action );
	}

	/**
	 * Store a one-time notice for the current user and go back to the settings page.
	 *
	 * @param string $type    success|error.
	 * @param string $message Message.
	 */
	private function redirect( $type, $message ) {
		set_transient(
			self::NOTICE_PREFIX . get_current_user_id(),
			array(
				'type'    => 'error' === $type ? 'error' : 'success',
				'message' => sanitize_text_field( $message ),
			),
			MINUTE_IN_SECONDS
		);
		wp_safe_redirect( $this->page_url() );
		exit;
	}
	/**
	 * Settings page URL.
	 *
	 * @return string
	 */
 
	private function page_url() {
		return admin_url( 'admin.php?page=' . Settings::PAGE );
	}
}
