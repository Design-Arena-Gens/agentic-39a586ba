<?php
/**
 * Template Name: Register
 *
 * @package SurajX_GII
 */

if ( is_user_logged_in() ) {
	wp_safe_redirect( home_url( '/account' ) );
	exit;
}

get_header();
?>
<section class="gii-auth-card">
	<h1 style="text-align:center;"><?php esc_html_e( 'Create your account', 'surajx-gii' ); ?></h1>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<?php wp_nonce_field( 'gii_register_user', 'gii_register_nonce' ); ?>
		<input type="hidden" name="action" value="gii_register_user">
		<label>
			<span><?php esc_html_e( 'Full Name', 'surajx-gii' ); ?></span>
			<input type="text" name="gii_full_name" required>
		</label>
		<label>
			<span><?php esc_html_e( 'Email', 'surajx-gii' ); ?></span>
			<input type="email" name="gii_email" required>
		</label>
		<label>
			<span><?php esc_html_e( 'Password', 'surajx-gii' ); ?></span>
			<input type="password" name="gii_password" minlength="6" required>
		</label>
		<button type="submit" class="gii-button"><?php esc_html_e( 'Sign Up', 'surajx-gii' ); ?></button>
	</form>
	<div style="text-align:center;margin:1rem 0;">
		<?php echo surajx_gii_google_button(); ?>
	</div>
	<div class="gii-auth-switch">
		<span><?php esc_html_e( 'Already have an account?', 'surajx-gii' ); ?></span>
		<a href="<?php echo esc_url( home_url( '/login' ) ); ?>"><?php esc_html_e( 'Login', 'surajx-gii' ); ?></a>
	</div>
</section>
<?php
get_footer();
