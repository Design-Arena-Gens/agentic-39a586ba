<?php
/**
 * Theme functions and definitions.
 *
 * @package SurajX_GII
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

define( 'SURAJX_GII_VERSION', '1.0.0' );
define( 'SURAJX_GII_DIR', trailingslashit( get_template_directory() ) );
define( 'SURAJX_GII_URI', trailingslashit( get_template_directory_uri() ) );

if ( ! function_exists( 'surajx_gii_setup' ) ) {
	/**
	 * Theme setup.
	 */
	function surajx_gii_setup() {
		load_theme_textdomain( 'surajx-gii', SURAJX_GII_DIR . 'languages' );

		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption' ) );

		register_nav_menus(
			array(
				'primary' => __( 'Primary Menu', 'surajx-gii' ),
				'footer'  => __( 'Footer Menu', 'surajx-gii' ),
			)
		);
	}
}
add_action( 'after_setup_theme', 'surajx_gii_setup' );

/**
 * Enqueue assets.
 */
function surajx_gii_enqueue_assets() {
	wp_enqueue_style(
		'surajx-gii',
		SURAJX_GII_URI . 'assets/css/main.css',
		array(),
		SURAJX_GII_VERSION
	);

	wp_enqueue_script(
		'surajx-gii',
		SURAJX_GII_URI . 'assets/js/main.js',
		array( 'wp-i18n', 'wp-element' ),
		SURAJX_GII_VERSION,
		true
	);

	wp_localize_script(
		'surajx-gii',
		'giiTheme',
		array(
			'restUrl'    => esc_url_raw( rest_url( 'gii/v1/' ) ),
			'nonce'      => wp_create_nonce( 'wp_rest' ),
			'isLoggedIn' => is_user_logged_in(),
			'i18n'       => array(
				'products' => esc_html__( 'Products', 'surajx-gii' ),
				'invoices' => esc_html__( 'Invoices', 'surajx-gii' ),
				'account'  => esc_html__( 'Account', 'surajx-gii' ),
			),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'surajx_gii_enqueue_assets' );

/**
 * Google OAuth button markup helper.
 *
 * @return string
 */
function surajx_gii_google_button() {
	$oauth_url = apply_filters( 'gii_saas_google_oauth_url', '#' );
	return sprintf(
		'<a href="%1$s" class="gii-google-btn" data-gii-oauth="google"><span aria-hidden="true">🔐</span>%2$s</a>',
		esc_url( $oauth_url ),
		esc_html__( 'Continue with Google', 'surajx-gii' )
	);
}

/**
 * Customer dashboard shortcode.
 *
 * @return string
 */
function surajx_gii_shortcode_customer_dashboard() {
	if ( ! is_user_logged_in() ) {
		$login_url = esc_url( wp_login_url( get_permalink() ) );
		return sprintf(
			'<div class="gii-dashboard gii-dashboard--guest"><p>%1$s</p><p><a href="%2$s" class="gii-button">%3$s</a></p></div>',
			esc_html__( 'Please log in to access your dashboard.', 'surajx-gii' ),
			$login_url,
			esc_html__( 'Login', 'surajx-gii' )
		);
	}

	ob_start();
	get_template_part( 'templates/dashboard', null, array( 'context' => 'customer' ) );
	return (string) ob_get_clean();
}
add_shortcode( 'gii_customer_dashboard', 'surajx_gii_shortcode_customer_dashboard' );

/**
 * Invoice builder shortcode.
 *
 * @return string
 */
function surajx_gii_shortcode_invoice_builder() {
	if ( ! is_user_logged_in() ) {
		return '<div class="gii-dashboard gii-dashboard--guest">' .
			'<p>' . esc_html__( 'Login required to build invoices.', 'surajx-gii' ) . '</p>' .
			'<p>' . surajx_gii_google_button() . '</p>' .
			'</div>';
	}

	ob_start();
	get_template_part( 'templates/invoice-builder' );
	return (string) ob_get_clean();
}
add_shortcode( 'gii_invoice_builder', 'surajx_gii_shortcode_invoice_builder' );

/**
 * Register dashboard scripts for block editor compatibility.
 */
function surajx_gii_editor_assets() {
	wp_enqueue_style( 'surajx-gii-editor', SURAJX_GII_URI . 'assets/css/main.css', array(), SURAJX_GII_VERSION );
}
add_action( 'enqueue_block_editor_assets', 'surajx_gii_editor_assets' );

/**
 * Modify login screen branding.
 */
function surajx_gii_login_logo() {
	wp_enqueue_style(
		'surajx-gii-login',
		SURAJX_GII_URI . 'assets/css/main.css',
		array(),
		SURAJX_GII_VERSION
	);
}
add_action( 'login_enqueue_scripts', 'surajx_gii_login_logo' );
