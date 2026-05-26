<?php
/**
 * Attriby Frontend Tracker.
 *
 * Handles injecting the Attriby tracker.js script
 * and configuration on the frontend.
 *
 * @package Attriby_WP
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Frontend class for Attriby tracker injection.
 */
final class Attriby_Frontend {

	/**
	 * Option key for the API key.
	 *
	 * @var string
	 */
	const OPTION_KEY = 'attriby_api_key';

	/**
	 * Script handle for the tracker.
	 *
	 * @var string
	 */
	const SCRIPT_HANDLE = 'attriby-tracker';

	/**
	 * Tracker script URL.
	 *
	 * @var string
	 */
	const TRACKER_URL = 'http://localhost:3000/tracker.js';

	/**
	 * Single instance.
	 *
	 * @var Attriby_Frontend|null
	 */
	private static $instance = null;

	/**
	 * Get the single instance.
	 *
	 * @return Attriby_Frontend
	 */
	public static function get_instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor. Registers hooks.
	 */
	private function __construct() {
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_tracker' ) );
	}

	/**
	 * Enqueue the Attriby tracker script on the frontend.
	 *
	 * Only injects if an API key is configured and this is
	 * a frontend request (not admin).
	 */
	public function enqueue_tracker() {
		// Bail if in admin context.
		if ( is_admin() ) {
			return;
		}

		// Bail if no API key is saved.
		$api_key = get_option( self::OPTION_KEY, '' );
		if ( empty( $api_key ) ) {
			return;
		}

		// Enqueue tracker script in footer.
		wp_enqueue_script(
			self::SCRIPT_HANDLE,
			self::TRACKER_URL,
			array(),
			ATTRIBY_WP_VERSION,
			true
		);

		// Build configuration object.
		$config = array(
			'apiKey'        => sanitize_text_field( $api_key ),
			'source'        => 'wordpress-plugin',
			'pluginVersion' => ATTRIBY_WP_VERSION,
			'siteUrl'       => home_url(),
		);

		// Inject config before the tracker script.
		wp_add_inline_script(
			self::SCRIPT_HANDLE,
			'window.AttribyConfig = ' . wp_json_encode( $config ) . ';',
			'before'
		);
	}
}
