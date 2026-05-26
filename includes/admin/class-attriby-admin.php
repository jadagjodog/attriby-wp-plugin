<?php
/**
 * Attriby Admin Settings Page.
 *
 * Handles the admin menu, settings page rendering,
 * and API key option management.
 *
 * @package Attriby_WP
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Admin class for Attriby settings page.
 */
final class Attriby_Admin {

	/**
	 * Option key for storing the API key.
	 *
	 * @var string
	 */
	const OPTION_KEY = 'attriby_api_key';

	/**
	 * Option group for settings registration.
	 *
	 * @var string
	 */
	const OPTION_GROUP = 'attriby_settings';

	/**
	 * Settings page slug.
	 *
	 * @var string
	 */
	const PAGE_SLUG = 'attriby-settings';

	/**
	 * Single instance.
	 *
	 * @var Attriby_Admin|null
	 */
	private static $instance = null;

	/**
	 * Get the single instance.
	 *
	 * @return Attriby_Admin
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
		add_action( 'admin_menu', array( $this, 'add_menu_page' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
	}

	/**
	 * Add the Attriby menu page to the admin sidebar.
	 */
	public function add_menu_page() {
		add_menu_page(
			__( 'Attriby', 'attriby-wp' ),
			__( 'Attriby', 'attriby-wp' ),
			'manage_options',
			self::PAGE_SLUG,
			array( $this, 'render_settings_page' ),
			'dashicons-chart-area',
			81
		);
	}

	/**
	 * Register the API key setting using the Settings API.
	 */
	public function register_settings() {
		register_setting(
			self::OPTION_GROUP,
			self::OPTION_KEY,
			array(
				'type'              => 'string',
				'sanitize_callback' => 'sanitize_text_field',
				'default'           => '',
			)
		);
	}

	/**
	 * Render the admin settings page.
	 */
	public function render_settings_page() {
		// Security check.
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$api_key      = get_option( self::OPTION_KEY, '' );
		$is_connected = ! empty( $api_key );

		// Resolve Attriby URLs (constants defined in main plugin file).
		$login_url     = ATTRIBY_APP_URL . '/login';
		$dashboard_url = ATTRIBY_DASHBOARD_URL;
		$setup_url     = ATTRIBY_SETUP_URL;
		$docs_url      = ATTRIBY_DOCS_URL;

		?>
		<div class="wrap">
			<h1>
				<span class="dashicons dashicons-chart-area" style="font-size: 28px; width: 28px; height: 28px; margin-right: 4px; vertical-align: middle;"></span>
				<?php esc_html_e( 'Attriby Settings', 'attriby-wp' ); ?>
			</h1>

			<p class="description" style="margin-bottom: 24px; font-size: 14px;">
				<?php esc_html_e( 'Connect your WordPress site to Attriby to start tracking attribution data.', 'attriby-wp' ); ?>
			</p>

			<div style="display: flex; flex-wrap: wrap; gap: 20px; align-items: flex-start;">

				<!-- Left Column: Main Content -->
				<div style="flex: 1; min-width: 420px; max-width: 680px;">

					<?php $this->render_connection_status_card( $is_connected ); ?>

					<?php $this->render_settings_form( $api_key ); ?>

					<?php if ( ! $is_connected ) : ?>
						<?php $this->render_tutorial_section( $login_url, $setup_url ); ?>
					<?php endif; ?>

				</div>

				<!-- Right Column: Sidebar -->
				<div style="width: 280px; flex-shrink: 0;">

					<?php $this->render_quick_access_card( $login_url, $dashboard_url, $setup_url, $docs_url ); ?>

					<?php $this->render_helper_card(); ?>

				</div>

			</div>
		</div>
		<?php
	}

	/**
	 * Render the connection status card.
	 *
	 * @param bool $is_connected Whether the API key is set.
	 */
	private function render_connection_status_card( $is_connected ) {
		if ( $is_connected ) {
			$icon        = 'dashicons-yes-alt';
			$icon_color  = '#00a32a';
			$border_color = '#00a32a';
			$bg_color    = '#f0f6eb';
			$label       = __( 'Connected', 'attriby-wp' );
			$description = __( 'Tracker is configured and ready. Attriby is actively tracking your site.', 'attriby-wp' );
		} else {
			$icon        = 'dashicons-warning';
			$icon_color  = '#dba617';
			$border_color = '#dba617';
			$bg_color    = '#fcf9e8';
			$label       = __( 'Not Connected', 'attriby-wp' );
			$description = __( 'Please paste your Attriby API Key to activate tracking.', 'attriby-wp' );
		}
		?>
		<div style="
			background: <?php echo esc_attr( $bg_color ); ?>;
			border: 1px solid #ccd0d4;
			border-left: 4px solid <?php echo esc_attr( $border_color ); ?>;
			padding: 18px 20px;
			margin-bottom: 24px;
			border-radius: 4px;
		">
			<div style="display: flex; align-items: center; gap: 10px; margin-bottom: 6px;">
				<span class="dashicons <?php echo esc_attr( $icon ); ?>" style="
					color: <?php echo esc_attr( $icon_color ); ?>;
					font-size: 22px;
					width: 22px;
					height: 22px;
					line-height: 22px;
				"></span>
				<strong style="font-size: 15px; color: <?php echo esc_attr( $icon_color ); ?>;">
					<?php echo esc_html( $label ); ?>
				</strong>
			</div>
			<p style="margin: 0; color: #50575e; font-size: 13px; line-height: 1.5;">
				<?php echo esc_html( $description ); ?>
			</p>
		</div>
		<?php
	}

	/**
	 * Render the settings form for the API key.
	 *
	 * @param string $api_key Current API key value.
	 */
	private function render_settings_form( $api_key ) {
		?>
		<div style="
			background: #fff;
			border: 1px solid #ccd0d4;
			padding: 20px 24px;
			margin-bottom: 24px;
			border-radius: 4px;
			box-shadow: 0 1px 1px rgba(0,0,0,0.04);
		">
			<h2 style="margin: 0 0 16px 0; padding: 0; font-size: 14px; font-weight: 600; color: #1d2327;">
				<?php esc_html_e( 'API Key Configuration', 'attriby-wp' ); ?>
			</h2>

			<form method="post" action="options.php">
				<?php settings_fields( self::OPTION_GROUP ); ?>

				<table class="form-table" role="presentation" style="margin-bottom: 12px;">
					<tr>
						<th scope="row" style="width: 120px;">
							<label for="<?php echo esc_attr( self::OPTION_KEY ); ?>">
								<?php esc_html_e( 'API Key', 'attriby-wp' ); ?>
							</label>
						</th>
						<td>
							<input
								type="password"
								id="<?php echo esc_attr( self::OPTION_KEY ); ?>"
								name="<?php echo esc_attr( self::OPTION_KEY ); ?>"
								value="<?php echo esc_attr( $api_key ); ?>"
								class="regular-text"
								style="max-width: 360px;"
								autocomplete="off"
								placeholder="<?php esc_attr_e( 'Paste your API key here…', 'attriby-wp' ); ?>"
							/>
							<p class="description" style="margin-top: 6px;">
								<?php esc_html_e( 'The API Key connects your WordPress website to Attriby analytics.', 'attriby-wp' ); ?>
							</p>
						</td>
					</tr>
				</table>

				<?php submit_button( __( 'Save Settings', 'attriby-wp' ), 'primary', 'submit', true ); ?>
			</form>
		</div>
		<?php
	}

	/**
	 * Render the step-by-step tutorial section.
	 *
	 * @param string $login_url Attriby login URL.
	 * @param string $setup_url Attriby setup tracking URL.
	 */
	private function render_tutorial_section( $login_url, $setup_url ) {
		$steps = array(
			array(
				/* translators: %s: Attriby login URL */
				'text' => sprintf( __( 'Login to your <a href="%s" target="_blank">Attriby account</a>', 'attriby-wp' ), esc_url( $login_url ) ),
			),
			array(
				'text' => __( 'Open your project dashboard', 'attriby-wp' ),
			),
			array(
				/* translators: %s: Attriby setup URL */
				'text' => sprintf( __( 'Go to <a href="%s" target="_blank">Setup Tracking</a>', 'attriby-wp' ), esc_url( $setup_url ) ),
			),
			array(
				'text' => __( 'Copy the API Key', 'attriby-wp' ),
			),
			array(
				'text' => __( 'Paste the API Key into the field above', 'attriby-wp' ),
			),
			array(
				'text' => __( 'Click <strong>Save Settings</strong>', 'attriby-wp' ),
			),
		);
		?>
		<div style="
			background: #fff;
			border: 1px solid #ccd0d4;
			padding: 20px 24px;
			margin-bottom: 24px;
			border-radius: 4px;
			box-shadow: 0 1px 1px rgba(0,0,0,0.04);
		">
			<h2 style="margin: 0 0 14px 0; padding: 0; font-size: 14px; font-weight: 600; color: #1d2327;">
				<span class="dashicons dashicons-lightbulb" style="color: #dba617; font-size: 18px; width: 18px; height: 18px; vertical-align: text-bottom; margin-right: 2px;"></span>
				<?php esc_html_e( 'How to Get Your API Key', 'attriby-wp' ); ?>
			</h2>

			<ol style="
				margin: 0;
				padding: 0 0 0 24px;
				color: #3c434a;
				font-size: 13px;
				line-height: 1.8;
			">
				<?php foreach ( $steps as $step ) : ?>
					<li><?php echo wp_kses_post( $step['text'] ); ?></li>
				<?php endforeach; ?>
			</ol>

			<p style="margin: 14px 0 0 0; padding: 10px 14px; background: #f6f7f7; border-radius: 3px; font-size: 12px; color: #646970; line-height: 1.5;">
				<span class="dashicons dashicons-info-outline" style="font-size: 14px; width: 14px; height: 14px; vertical-align: text-bottom; margin-right: 2px;"></span>
				<?php esc_html_e( 'The API Key connects your WordPress website to Attriby analytics. It is safe to paste here — only administrators can see this page.', 'attriby-wp' ); ?>
			</p>
		</div>
		<?php
	}

	/**
	 * Render the quick access links card.
	 *
	 * @param string $login_url     Attriby login URL.
	 * @param string $dashboard_url Attriby dashboard URL.
	 * @param string $setup_url     Attriby setup URL.
	 * @param string $docs_url      Attriby docs URL.
	 */
	private function render_quick_access_card( $login_url, $dashboard_url, $setup_url, $docs_url ) {
		$links = array(
			array(
				'url'   => $dashboard_url,
				'label' => __( 'Open Dashboard', 'attriby-wp' ),
				'icon'  => 'dashicons-admin-home',
			),
			array(
				'url'   => $setup_url,
				'label' => __( 'Setup Tracking', 'attriby-wp' ),
				'icon'  => 'dashicons-admin-generic',
			),
			array(
				'url'   => $docs_url,
				'label' => __( 'Documentation', 'attriby-wp' ),
				'icon'  => 'dashicons-book',
			),
		);
		?>
		<div style="
			background: #fff;
			border: 1px solid #ccd0d4;
			padding: 18px 20px;
			margin-bottom: 20px;
			border-radius: 4px;
			box-shadow: 0 1px 1px rgba(0,0,0,0.04);
		">
			<h3 style="margin: 0 0 14px 0; padding: 0; font-size: 13px; font-weight: 600; color: #1d2327;">
				<?php esc_html_e( 'Quick Access', 'attriby-wp' ); ?>
			</h3>

			<p style="margin: 0 0 12px 0;">
				<a href="<?php echo esc_url( $login_url ); ?>" target="_blank" class="button button-primary" style="width: 100%; text-align: center; margin-bottom: 6px;">
					<span class="dashicons dashicons-lock" style="font-size: 16px; width: 16px; height: 16px; vertical-align: text-bottom; margin-right: 4px;"></span>
					<?php esc_html_e( 'Login to Attriby', 'attriby-wp' ); ?>
				</a>
			</p>

			<ul style="margin: 0; padding: 0; list-style: none;">
				<?php foreach ( $links as $link ) : ?>
					<li style="margin-bottom: 8px;">
						<a href="<?php echo esc_url( $link['url'] ); ?>" target="_blank" style="
							display: flex;
							align-items: center;
							gap: 6px;
							font-size: 13px;
							color: #2271b1;
							text-decoration: none;
							padding: 4px 0;
						">
							<span class="dashicons <?php echo esc_attr( $link['icon'] ); ?>" style="font-size: 16px; width: 16px; height: 16px; color: #646970;"></span>
							<?php echo esc_html( $link['label'] ); ?>
							<span class="dashicons dashicons-external" style="font-size: 12px; width: 12px; height: 12px; color: #999; margin-left: auto;"></span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
		<?php
	}

	/**
	 * Render the helper info card.
	 */
	private function render_helper_card() {
		?>
		<div style="
			background: #f6f7f7;
			border: 1px solid #dcdcde;
			padding: 16px 18px;
			border-radius: 4px;
		">
			<h3 style="margin: 0 0 8px 0; padding: 0; font-size: 13px; font-weight: 600; color: #1d2327;">
				<?php esc_html_e( 'Need Help?', 'attriby-wp' ); ?>
			</h3>
			<p style="margin: 0; font-size: 12px; color: #646970; line-height: 1.6;">
				<?php
				printf(
					/* translators: %s: Attriby website URL */
					esc_html__( 'Visit %s for guides and support, or contact our team for assistance.', 'attriby-wp' ),
					'<a href="' . esc_url( ATTRIBY_APP_URL ) . '" target="_blank">attriby.id</a>'
				);
				?>
			</p>
		</div>
		<?php
	}
}
