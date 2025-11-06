<?php
/**
 * Invoices module.
 *
 * @package GII_SaaS
 */

namespace GII_SaaS\Modules;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Handles invoice post type and related helpers.
 */
class Invoices {

	/**
	 * Post type slug.
	 *
	 * @var string
	 */
	private string $post_type = 'gii_invoice';

	/**
	 * Register post type.
	 *
	 * @return void
	 */
	public function register_post_type(): void {
		$labels = array(
			'name'               => __( 'Invoices', 'gii-saas' ),
			'singular_name'      => __( 'Invoice', 'gii-saas' ),
			'add_new_item'       => __( 'Create Invoice', 'gii-saas' ),
			'edit_item'          => __( 'Edit Invoice', 'gii-saas' ),
			'new_item'           => __( 'New Invoice', 'gii-saas' ),
			'menu_name'          => __( 'Invoices', 'gii-saas' ),
			'search_items'       => __( 'Search Invoices', 'gii-saas' ),
			'not_found'          => __( 'No invoices found', 'gii-saas' ),
			'not_found_in_trash' => __( 'No invoices found in Trash', 'gii-saas' ),
		);

		$args = array(
			'labels'             => $labels,
			'public'             => false,
			'show_ui'            => true,
			'show_in_menu'       => false,
			'supports'           => array( 'title', 'editor', 'custom-fields' ),
			'capability_type'    => 'post',
			'has_archive'        => false,
			'rewrite'            => false,
		);

		register_post_type( $this->post_type, $args );
	}

	/**
	 * Fetch invoices.
	 *
	 * @param int $limit Limit.
	 * @return array
	 */
	public function get_items( int $limit = 20 ): array {
		$items = array();

		$query = new \WP_Query(
			array(
				'post_type'      => $this->post_type,
				'posts_per_page' => $limit,
				'post_status'    => 'publish',
			)
		);

		foreach ( $query->posts as $post ) {
			$total_with_tax = (float) get_post_meta( $post->ID, '_gii_total_with_tax', true );
			$items[]        = array(
				'id'             => (int) $post->ID,
				'number'         => get_post_meta( $post->ID, '_gii_invoice_number', true ),
				'customer_name'  => get_post_meta( $post->ID, '_gii_customer_name', true ),
				'total_with_tax' => number_format_i18n( $total_with_tax, 2 ),
				'status'         => get_post_meta( $post->ID, '_gii_status', true ) ?: __( 'Draft', 'gii-saas' ),
				'created_at'     => get_post_time( get_option( 'date_format' ), false, $post, true ),
			);
		}

		wp_reset_postdata();

		return $items;
	}

	/**
	 * Create invoice from API payload.
	 *
	 * @param array $data Invoice data.
	 * @return array|\WP_Error
	 */
	public function create_from_payload( array $data ) {
		$invoice_number = sanitize_text_field( $data['invoice_number'] ?? '' );
		$customer_name  = sanitize_text_field( $data['customer_name'] ?? '' );

		if ( empty( $invoice_number ) ) {
			return new \WP_Error( 'missing_invoice_number', __( 'Invoice number is required.', 'gii-saas' ), array( 'status' => 400 ) );
		}

		if ( empty( $customer_name ) ) {
			return new \WP_Error( 'missing_customer_name', __( 'Customer name is required.', 'gii-saas' ), array( 'status' => 400 ) );
		}

		$post_args = array(
			'post_type'   => $this->post_type,
			'post_title'  => sprintf( 'Invoice %s', $invoice_number ),
			'post_status' => 'publish',
			'post_author' => get_current_user_id(),
		);

		$invoice_id = wp_insert_post( $post_args, true );

		if ( is_wp_error( $invoice_id ) ) {
			return $invoice_id;
		}

		$total = 0;
		$items = array();

		if ( ! empty( $data['items'] ) && is_array( $data['items'] ) ) {
			foreach ( $data['items'] as $item ) {
				$name     = sanitize_text_field( $item['name'] ?? '' );
				$quantity = max( 1, (int) ( $item['quantity'] ?? 1 ) );
				$price    = (float) ( $item['price'] ?? 0 );
				$gst      = (float) ( $item['gst'] ?? 0 );
				$subtotal = $price * $quantity;
				$gst_amt  = $subtotal * ( $gst / 100 );
				$total   += $subtotal + $gst_amt;

				$items[] = array(
					'name'     => $name,
					'quantity' => $quantity,
					'price'    => $price,
					'gst'      => $gst,
					'total'    => $subtotal + $gst_amt,
				);
			}
		}

		update_post_meta( $invoice_id, '_gii_invoice_number', $invoice_number );
		update_post_meta( $invoice_id, '_gii_customer_name', $customer_name );
		update_post_meta( $invoice_id, '_gii_customer_gstin', sanitize_text_field( $data['customer_gstin'] ?? '' ) );
		update_post_meta( $invoice_id, '_gii_billing_address', sanitize_textarea_field( $data['billing_address'] ?? '' ) );
		update_post_meta( $invoice_id, '_gii_issue_date', sanitize_text_field( $data['issue_date'] ?? '' ) );
		update_post_meta( $invoice_id, '_gii_due_date', sanitize_text_field( $data['due_date'] ?? '' ) );
		update_post_meta( $invoice_id, '_gii_total_with_tax', $total );
		update_post_meta( $invoice_id, '_gii_items', wp_json_encode( $items ) );
		update_post_meta( $invoice_id, '_gii_status', 'Filed' );

		return array(
			'id'             => $invoice_id,
			'number'         => $invoice_number,
			'total_with_tax' => number_format_i18n( $total, 2 ),
		);
	}
}
