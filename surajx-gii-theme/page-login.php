<?php
/**
 * Template Name: Login
 *
 * @package SurajX_GII
 */

get_header();
?>
<section class="gii-auth-card">
	<h1 style="text-align:center;"><?php esc_html_e( 'Login', 'surajx-gii' ); ?></h1>
	<?php
	$login_args = array(
		'echo'           => false,
		'remember'       => true,
		'form_id'        => 'gii-loginform',
		'label_username' => esc_html__( 'Email', 'surajx-gii' ),
		'label_password' => esc_html__( 'Password', 'surajx-gii' ),
		'label_log_in'   => esc_html__( 'Sign In', 'surajx-gii' ),
		'redirect'       => esc_url( home_url( '/account' ) ),
	);

	echo wp_kses_post( wp_login_form( $login_args ) );
	?>
	<div style="text-align:center;margin:1rem 0;">
		<?php echo surajx_gii_google_button(); ?>
	</div>
	<div class="gii-auth-switch">
		<span><?php esc_html_e( 'New to GII?', 'surajx-gii' ); ?></span>
		<a href="<?php echo esc_url( home_url( '/register' ) ); ?>"><?php esc_html_e( 'Create account', 'surajx-gii' ); ?></a>
	</div>
	<div class="gii-auth-switch">
		<a href="<?php echo esc_url( home_url( '/forgot-password' ) ); ?>"><?php esc_html_e( 'Forgot password?', 'surajx-gii' ); ?></a>
	</div>
</section>
<?php
get_footer();
