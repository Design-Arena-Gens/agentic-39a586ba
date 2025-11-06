<?php
/**
 * Main plugin orchestrator.
 *
 * @package GII_SaaS
 */

namespace GII_SaaS;

use GII_SaaS\Modules\Admin;
use GII_SaaS\Modules\Auth;
use GII_SaaS\Modules\Invoices;
use GII_SaaS\Modules\Products;
use GII_SaaS\Modules\Rest_Controller;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Plugin
 */
class Plugin {

	/**
	 * Product module.
	 *
	 * @var Products
	 */
	private Products $products;

	/**
	 * Invoice module.
	 *
	 * @var Invoices
	 */
	private Invoices $invoices;

	/**
	 * REST Controller.
	 *
	 * @var Rest_Controller
	 */
	private Rest_Controller $rest_controller;

	/**
	 * Authentication module.
	 *
	 * @var Auth
	 */
	private Auth $auth;

	/**
	 * Admin module.
	 *
	 * @var Admin
	 */
	private Admin $admin;

	/**
	 * Constructor.
	 */
	public function __construct() {
		$this->products        = new Products();
		$this->invoices        = new Invoices();
		$this->rest_controller = new Rest_Controller( $this->products, $this->invoices );
		$this->auth            = new Auth();
		$this->admin           = new Admin();
	}

	/**
	 * Register hooks.
	 *
	 * @return void
	 */
	public function run(): void {
		add_action( 'init', array( $this, 'load_textdomain' ) );
		add_action( 'init', array( $this->products, 'register_post_type' ) );
		add_action( 'init', array( $this->invoices, 'register_post_type' ) );
		add_action( 'rest_api_init', array( $this->rest_controller, 'register_routes' ) );
		add_filter( 'gii_saas_google_oauth_url', array( $this->auth, 'get_google_oauth_url' ) );
		add_action( 'admin_post_nopriv_gii_register_user', array( $this->auth, 'handle_registration' ) );
		add_action( 'admin_post_gii_register_user', array( $this->auth, 'handle_registration' ) );
		add_action( 'enqueue_block_editor_assets', array( $this, 'enqueue_editor_assets' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_public_assets' ) );
		add_action( 'admin_enqueue_scripts', array( $this->admin, 'enqueue_assets' ) );
		add_action( 'admin_menu', array( $this->admin, 'register_menu' ) );
		add_action( 'admin_init', array( $this->admin, 'register_settings' ) );
	}

	/**
	 * Load translations.
	 *
	 * @return void
	 */
	public function load_textdomain(): void {
		load_plugin_textdomain(
			'gii-saas',
			false,
			dirname( plugin_basename( GII_SAAS_PATH . 'gst-invoice-inventory-saas.php' ) ) . '/languages'
		);
	}

	/**
	 * Enqueue editor assets so blocks using shortcodes preview properly.
	 *
	 * @return void
	 */
	public function enqueue_editor_assets(): void {
		wp_enqueue_style(
			'gii-saas-editor',
			GII_SAAS_URL . 'assets/css/plugin-editor.css',
			array(),
			GII_SAAS_VERSION
		);
	}

	/**
	 * Enqueue public assets for shortcodes and dashboard enhancements.
	 *
	 * @return void
	 */
	public function enqueue_public_assets(): void {
		wp_enqueue_script(
			'gii-saas-oauth',
			GII_SAAS_URL . 'assets/js/oauth.js',
			array( 'jquery' ),
			GII_SAAS_VERSION,
			true
		);

		wp_localize_script(
			'gii-saas-oauth',
			'giiSaaSAuth',
			array(
				'oauthUrl' => esc_url_raw( rest_url( 'gii/v1/oauth/google/url' ) ),
				'nonce'    => wp_create_nonce( 'wp_rest' ),
			)
		);
	}
}
