<?php
/**
 * Authentication helpers.
 *
 * @package GII_SaaS
 */

namespace GII_SaaS\Modules;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Handles registration flow and OAuth urls.
 */
class Auth {

	/**
	 * Generate Google OAuth URL.
	 *
	 * @return string
	 */
	public function get_google_oauth_url(): string {
		$client_id     = get_option( 'gii_saas_google_client_id', '' );
		$redirect_uri  = get_option( 'gii_saas_google_redirect_uri', home_url( '/oauth/google/callback' ) );
		$state_payload = wp_json_encode(
			array(
				'nonce' => wp_create_nonce( 'gii_google_oauth' ),
				'time'  => time(),
			)
		);

		$params = array(
			'client_id'     => $client_id,
			'redirect_uri'  => $redirect_uri,
			'response_type' => 'code',
			'scope'         => 'openid email profile',
			'access_type'   => 'offline',
			'state'         => rawurlencode( base64_encode( $state_payload ) ),
		);

		return add_query_arg( $params, 'https://accounts.google.com/o/oauth2/v2/auth' );
	}

	/**
	 * Handle registration submission.
	 *
	 * @return void
	 */
	public function handle_registration(): void {
		if ( ! isset( $_POST['gii_register_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['gii_register_nonce'] ) ), 'gii_register_user' ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
			wp_safe_redirect( add_query_arg( 'gii_error', 'nonce', wp_get_referer() ?: home_url( '/register' ) ) );
			exit;
		}

		$email      = isset( $_POST['gii_email'] ) ? sanitize_email( wp_unslash( $_POST['gii_email'] ) ) : '';
		$password   = isset( $_POST['gii_password'] ) ? wp_unslash( $_POST['gii_password'] ) : '';
		$full_name  = isset( $_POST['gii_full_name'] ) ? sanitize_text_field( wp_unslash( $_POST['gii_full_name'] ) ) : '';
		$redirect   = home_url( '/account' );
		$errors     = array();

		if ( empty( $email ) || ! is_email( $email ) ) {
			$errors[] = __( 'A valid email address is required.', 'gii-saas' );
		}

		if ( empty( $password ) || strlen( $password ) < 6 ) {
			$errors[] = __( 'Password must be at least 6 characters.', 'gii-saas' );
		}

		if ( ! empty( $errors ) ) {
			wp_safe_redirect(
				add_query_arg(
					array(
						'gii_error' => rawurlencode( implode( ' ', $errors ) ),
					),
					wp_get_referer() ?: home_url( '/register' )
				)
			);
			exit;
		}

		if ( email_exists( $email ) ) {
			wp_safe_redirect(
				add_query_arg(
					array(
						'gii_error' => rawurlencode( __( 'Email already registered.', 'gii-saas' ) ),
					),
					wp_get_referer() ?: home_url( '/register' )
				)
			);
			exit;
		}

		$user_id = wp_create_user( $email, $password, $email );

		if ( is_wp_error( $user_id ) ) {
			wp_safe_redirect(
				add_query_arg(
					array(
						'gii_error' => rawurlencode( $user_id->get_error_message() ),
					),
					wp_get_referer() ?: home_url( '/register' )
				)
			);
			exit;
		}

		wp_update_user(
			array(
				'ID'           => $user_id,
				'display_name' => $full_name,
				'first_name'   => $full_name,
			)
		);

		update_user_meta( $user_id, '_gii_plan', 'Starter' );

		wp_set_current_user( $user_id );
		wp_set_auth_cookie( $user_id );

		wp_safe_redirect( $redirect );
		exit;
	}
}
