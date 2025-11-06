<?php
/**
 * Admin UI.
 *
 * @package GII_SaaS
 */

namespace GII_SaaS\Modules;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Admin module for plugin.
 */
class Admin {

	/**
	 * Register settings.
	 *
	 * @return void
	 */
	public function register_settings(): void {
		register_setting(
			'gii_saas_settings',
			'gii_saas_google_client_id',
			array(
				'sanitize_callback' => 'sanitize_text_field',
				'type'              => 'string',
			)
		);

		register_setting(
			'gii_saas_settings',
			'gii_saas_google_client_secret',
			array(
				'sanitize_callback' => 'sanitize_text_field',
				'type'              => 'string',
			)
		);

		register_setting(
			'gii_saas_settings',
			'gii_saas_google_redirect_uri',
			array(
				'sanitize_callback' => 'esc_url_raw',
				'type'              => 'string',
				'default'           => home_url( '/oauth/google/callback' ),
			)
		);

		add_settings_section(
			'gii_saas_settings_section',
			__( 'OAuth Configuration', 'gii-saas' ),
			function () {
				echo '<p>' . esc_html__( 'Configure Google OAuth credentials used for customer sign-in.', 'gii-saas' ) . '</p>';
			},
			'gii_saas_settings'
		);

		$this->add_field(
			'gii_saas_google_client_id',
			__( 'Google Client ID', 'gii-saas' ),
			'gii_saas_settings'
		);

		$this->add_field(
			'gii_saas_google_client_secret',
			__( 'Google Client Secret', 'gii-saas' ),
			'gii_saas_settings',
			true
		);

		$this->add_field(
			'gii_saas_google_redirect_uri',
			__( 'Redirect URI', 'gii-saas' ),
			'gii_saas_settings'
		);
	}

	/**
	 * Add field helper.
	 *
	 * @param string $option_name Option name.
	 * @param string $label Label.
	 * @param string $page Settings page.
	 * @param bool   $is_secret Whether field should hide value.
	 * @return void
	 */
	private function add_field( string $option_name, string $label, string $page, bool $is_secret = false ): void {
		add_settings_field(
			$option_name,
			$label,
			function () use ( $option_name, $is_secret ) {
				$value = get_option( $option_name, '' );
				printf(
					'<input type="%1$s" name="%2$s" id="%2$s" value="%3$s" class="regular-text" />',
					$is_secret ? 'password' : 'text',
					esc_attr( $option_name ),
					esc_attr( $value )
				);
			},
			$page,
			'gii_saas_settings_section'
		);
	}

	/**
	 * Register admin menu.
	 *
	 * @return void
	 */
	public function register_menu(): void {
		add_menu_page(
			__( 'GII SaaS', 'gii-saas' ),
			__( 'GII SaaS', 'gii-saas' ),
			'manage_options',
			'gii-saas',
			array( $this, 'render_settings_page' ),
			'dashicons-analytics',
			58
		);
	}

	/**
	 * Render settings page.
	 *
	 * @return void
	 */
	public function render_settings_page(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		?>
		<div class="wrap gii-saas-admin">
			<h1><?php esc_html_e( 'GST Invoice SaaS Settings', 'gii-saas' ); ?></h1>
			<form action="options.php" method="post">
				<?php
				settings_fields( 'gii_saas_settings' );
				do_settings_sections( 'gii_saas_settings' );
				submit_button();
				?>
			</form>
		</div>
		<?php
	}

	/**
	 * Enqueue admin assets.
	 *
	 * @return void
	 */
	public function enqueue_assets(): void {
		wp_enqueue_style(
			'gii-saas-admin',
			GII_SAAS_URL . 'assets/css/admin.css',
			array(),
			GII_SAAS_VERSION
		);
	}
}
