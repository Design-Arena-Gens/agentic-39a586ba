<?php
/**
 * Products module.
 *
 * @package GII_SaaS
 */

namespace GII_SaaS\Modules;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Handles Product CPT.
 */
class Products {

	/**
	 * Custom post type slug.
	 *
	 * @var string
	 */
	private string $post_type = 'gii_product';

	/**
	 * Register product post type.
	 *
	 * @return void
	 */
	public function register_post_type(): void {
		$labels = array(
			'name'               => __( 'Products', 'gii-saas' ),
			'singular_name'      => __( 'Product', 'gii-saas' ),
			'add_new'            => __( 'Add New', 'gii-saas' ),
			'add_new_item'       => __( 'Add New Product', 'gii-saas' ),
			'edit_item'          => __( 'Edit Product', 'gii-saas' ),
			'new_item'           => __( 'New Product', 'gii-saas' ),
			'view_item'          => __( 'View Product', 'gii-saas' ),
			'search_items'       => __( 'Search Products', 'gii-saas' ),
			'not_found'          => __( 'No products found', 'gii-saas' ),
			'not_found_in_trash' => __( 'No products found in trash', 'gii-saas' ),
			'menu_name'          => __( 'Products', 'gii-saas' ),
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
	 * Get products for REST responses.
	 *
	 * @param int $limit Items to retrieve.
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
			$items[] = array(
				'id'       => (int) $post->ID,
				'name'     => get_the_title( $post ),
				'sku'      => get_post_meta( $post->ID, '_gii_sku', true ),
				'gst_rate' => (float) get_post_meta( $post->ID, '_gii_gst_rate', true ),
				'price'    => (float) get_post_meta( $post->ID, '_gii_price', true ),
				'stock'    => (int) get_post_meta( $post->ID, '_gii_stock', true ),
			);
		}

		wp_reset_postdata();
		return $items;
	}

	/**
	 * Create or update a product.
	 *
	 * @param array $data Product data.
	 * @return int|\WP_Error
	 */
	public function upsert_product( array $data ) {
		$title = sanitize_text_field( $data['name'] ?? '' );
		if ( empty( $title ) ) {
			return new \WP_Error( 'missing_name', __( 'Product name is required.', 'gii-saas' ), array( 'status' => 400 ) );
		}

		$post_args = array(
			'post_type'   => $this->post_type,
			'post_title'  => $title,
			'post_status' => 'publish',
			'post_author' => get_current_user_id(),
		);

		if ( ! empty( $data['id'] ) ) {
			$post_args['ID'] = (int) $data['id'];
			$product_id      = wp_update_post( $post_args, true );
		} else {
			$product_id = wp_insert_post( $post_args, true );
		}

		if ( is_wp_error( $product_id ) ) {
			return $product_id;
		}

		update_post_meta( $product_id, '_gii_sku', sanitize_text_field( $data['sku'] ?? '' ) );
		update_post_meta( $product_id, '_gii_gst_rate', (float) ( $data['gst_rate'] ?? 0 ) );
		update_post_meta( $product_id, '_gii_price', (float) ( $data['price'] ?? 0 ) );
		update_post_meta( $product_id, '_gii_stock', (int) ( $data['stock'] ?? 0 ) );

		return $product_id;
	}
}
