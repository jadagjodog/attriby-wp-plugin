<?php
/**
 * Plugin Name:       Attriby
 * Plugin URI:        https://attriby.id
 * Description:       Attriby tracking plugin for WordPress.
 * Version:           0.1.0
 * Author:            Attriby
 * Author URI:        https://attriby.id
 * License:           GPL2
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       attriby-wp
 * Domain Path:       /languages
 * Requires at least: 5.0
 * Requires PHP:      7.4
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Main plugin class.
 */
final class Attriby_WP {

	/**
	 * Plugin version.
	 *
	 * @var string
	 */
	const VERSION = '0.1.0';

	/**
	 * Single instance.
	 *
	 * @var Attriby_WP|null
	 */
	private static $instance = null;

	/**
	 * Get the single instance.
	 *
	 * @return Attriby_WP
	 */
	public static function get_instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor.
	 */
	private function __construct() {
		$this->define_constants();
		$this->init_hooks();
	}

	/**
	 * Define plugin constants.
	 */
	private function define_constants() {
		define( 'ATTRIBY_WP_VERSION', self::VERSION );
		define( 'ATTRIBY_WP_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
		define( 'ATTRIBY_WP_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
		define( 'ATTRIBY_WP_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );

		// Attriby app URLs — override in wp-config.php for local development.
		if ( ! defined( 'ATTRIBY_APP_URL' ) ) {
			define( 'ATTRIBY_APP_URL', 'https://attriby.id' );
		}
		if ( ! defined( 'ATTRIBY_DASHBOARD_URL' ) ) {
			define( 'ATTRIBY_DASHBOARD_URL', 'https://attriby.id/dashboard' );
		}
		if ( ! defined( 'ATTRIBY_SETUP_URL' ) ) {
			define( 'ATTRIBY_SETUP_URL', 'https://attriby.id/dashboard/setup' );
		}
		if ( ! defined( 'ATTRIBY_DOCS_URL' ) ) {
			define( 'ATTRIBY_DOCS_URL', 'https://attriby.id/docs' );
		}
	}

	/**
	 * Initialize hooks.
	 */
	private function init_hooks() {
		register_activation_hook( __FILE__, array( $this, 'activate' ) );
		register_deactivation_hook( __FILE__, array( $this, 'deactivate' ) );

		add_action( 'plugins_loaded', array( $this, 'includes' ) );
	}

	/**
	 * Load include files.
	 */
	public function includes() {
		require_once ATTRIBY_WP_PLUGIN_DIR . 'includes/admin/class-attriby-admin.php';
		Attriby_Admin::get_instance();

		require_once ATTRIBY_WP_PLUGIN_DIR . 'includes/frontend/class-attriby-frontend.php';
		Attriby_Frontend::get_instance();
	}

	/**
	 * Plugin activation callback.
	 */
	public function activate() {
		// Activation logic placeholder.
	}

	/**
	 * Plugin deactivation callback.
	 */
	public function deactivate() {
		// Deactivation logic placeholder.
	}
}

/**
 * Initialize the plugin.
 */
function attriby_wp() {
	return Attriby_WP::get_instance();
}

// Kick off.
attriby_wp();
