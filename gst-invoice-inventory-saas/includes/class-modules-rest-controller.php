<?php
/**
 * REST Controller.
 *
 * @package GII_SaaS
 */

namespace GII_SaaS\Modules;

use WP_Error;
use WP_REST_Request;
use WP_REST_Response;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers public REST endpoints for the SaaS app.
 */
class Rest_Controller {

	/**
	 * Namespace.
	 *
	 * @var string
	 */
	private string $namespace = 'gii/v1';

	/**
	 * Products module.
	 *
	 * @var Products
	 */
	private Products $products;

	/**
	 * Invoices module.
	 *
	 * @var Invoices
	 */
	private Invoices $invoices;

	/**
	 * Constructor.
	 *
	 * @param Products $products Products module.
	 * @param Invoices $invoices Invoices module.
	 */
	public function __construct( Products $products, Invoices $invoices ) {
		$this->products = $products;
		$this->invoices = $invoices;
	}

	/**
	 * Register routes.
	 *
	 * @return void
	 */
	public function register_routes(): void {
		register_rest_route(
			$this->namespace,
			'/products',
			array(
				array(
					'methods'             => 'GET',
					'callback'            => array( $this, 'get_products' ),
					'permission_callback' => array( $this, 'require_auth' ),
				),
				array(
					'methods'             => 'POST',
					'callback'            => array( $this, 'create_product' ),
					'permission_callback' => array( $this, 'require_auth' ),
				),
			)
		);

		register_rest_route(
			$this->namespace,
			'/invoices',
			array(
				array(
					'methods'             => 'GET',
					'callback'            => array( $this, 'get_invoices' ),
					'permission_callback' => array( $this, 'require_auth' ),
				),
				array(
					'methods'             => 'POST',
					'callback'            => array( $this, 'create_invoice' ),
					'permission_callback' => array( $this, 'require_auth' ),
				),
			)
		);

		register_rest_route(
			$this->namespace,
			'/account',
			array(
				'methods'             => 'GET',
				'callback'            => array( $this, 'get_account' ),
				'permission_callback' => array( $this, 'require_auth' ),
			)
		);

		register_rest_route(
			$this->namespace,
			'/oauth/google/url',
			array(
				'methods'             => 'GET',
				'callback'            => array( $this, 'get_google_auth_url' ),
				'permission_callback' => '__return_true',
			)
		);
	}

	/**
	 * Ensure user authenticated.
	 *
	 * @return bool|WP_Error
	 */
	public function require_auth() {
		if ( ! is_user_logged_in() ) {
			return new WP_Error( 'gii_unauthorized', __( 'Authentication required.', 'gii-saas' ), array( 'status' => 401 ) );
		}

		return true;
	}

	/**
	 * Get products.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response
	 */
	public function get_products( WP_REST_Request $request ): WP_REST_Response {
		$per_page = (int) $request->get_param( 'per_page' ) ?: 20;
		$data     = array(
			'items' => $this->products->get_items( $per_page ),
		);

		return new WP_REST_Response( $data );
	}

	/**
	 * Create product.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response|WP_Error
	 */
	public function create_product( WP_REST_Request $request ) {
		$params = $request->get_json_params();
		$result = $this->products->upsert_product( $params ?: array() );

		if ( is_wp_error( $result ) ) {
			return $result;
		}

		return new WP_REST_Response(
			array(
				'id'      => $result,
				'message' => __( 'Product saved successfully.', 'gii-saas' ),
			),
			201
		);
	}

	/**
	 * Get invoices.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response
	 */
	public function get_invoices( WP_REST_Request $request ): WP_REST_Response {
		$per_page = (int) $request->get_param( 'per_page' ) ?: 20;
		$data     = array(
			'items' => $this->invoices->get_items( $per_page ),
		);

		return new WP_REST_Response( $data );
	}

	/**
	 * Create invoice.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response|WP_Error
	 */
	public function create_invoice( WP_REST_Request $request ) {
		$params = $request->get_json_params();
		if ( empty( $params ) ) {
			return new WP_Error( 'invalid_payload', __( 'Invalid payload.', 'gii-saas' ), array( 'status' => 400 ) );
		}

		$result = $this->invoices->create_from_payload( $params );

		if ( is_wp_error( $result ) ) {
			return $result;
		}

		return new WP_REST_Response(
			array(
				'message' => __( 'Invoice created successfully.', 'gii-saas' ),
				'invoice' => $result,
			),
			201
		);
	}

	/**
	 * Account details.
	 *
	 * @return WP_REST_Response
	 */
	public function get_account(): WP_REST_Response {
		$current_user = wp_get_current_user();

		$data = array(
			'user_id'    => $current_user->ID,
			'name'       => $current_user->display_name,
			'email'      => $current_user->user_email,
			'gst_number' => get_user_meta( $current_user->ID, '_gii_gst_number', true ),
			'plan'       => get_user_meta( $current_user->ID, '_gii_plan', true ) ?: __( 'Starter', 'gii-saas' ),
		);

		return new WP_REST_Response( $data );
	}

	/**
	 * Provide Google OAuth URL.
	 *
	 * @return WP_REST_Response
	 */
	public function get_google_auth_url(): WP_REST_Response {
		$url = apply_filters( 'gii_saas_google_oauth_url', '#' );

		return new WP_REST_Response(
			array(
				'url' => esc_url_raw( $url ),
			)
		);
	}
}
