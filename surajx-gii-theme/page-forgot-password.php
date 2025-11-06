<?php
/**
 * Template Name: Forgot Password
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
	<h1 style="text-align:center;"><?php esc_html_e( 'Reset your password', 'surajx-gii' ); ?></h1>
	<form method="post" action="<?php echo esc_url( wp_lostpassword_url() ); ?>">
		<label>
			<span><?php esc_html_e( 'Email', 'surajx-gii' ); ?></span>
			<input type="email" name="user_login" required>
		</label>
		<button type="submit" class="gii-button"><?php esc_html_e( 'Send Reset Link', 'surajx-gii' ); ?></button>
	</form>
	<div class="gii-auth-switch">
		<a href="<?php echo esc_url( home_url( '/login' ) ); ?>"><?php esc_html_e( 'Back to login', 'surajx-gii' ); ?></a>
	</div>
</section>
<?php
get_footer();
