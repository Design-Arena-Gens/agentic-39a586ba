<?php
/**
 * Header template.
 *
 * @package SurajX_GII
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="gii-header">
	<div class="gii-wrapper">
		<div class="gii-header__inner" style="display:flex;align-items:center;justify-content:space-between;gap:1.5rem;padding:1.5rem 0;">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="gii-logo" style="font-weight:700;font-size:1.35rem;text-decoration:none;color:#1e293b;">
				<?php bloginfo( 'name' ); ?>
			</a>
			<nav class="gii-nav" aria-label="<?php esc_attr_e( 'Primary navigation', 'surajx-gii' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'menu_id'        => 'primary-menu',
						'fallback_cb'    => false,
					)
				);
				?>
			</nav>
			<div class="gii-header__cta" style="display:flex;gap:1rem;align-items:center;">
				<?php
				if ( is_user_logged_in() ) {
					printf(
						'<a class="gii-button" href="%s">%s</a>',
						esc_url( get_permalink( get_page_by_path( 'account' ) ) ),
						esc_html__( 'My Account', 'surajx-gii' )
					);
					echo '<a class="gii-google-btn" href="' . esc_url( wp_logout_url( home_url() ) ) . '">' . esc_html__( 'Logout', 'surajx-gii' ) . '</a>';
				} else {
					echo '<a class="gii-button" href="' . esc_url( wp_login_url() ) . '">' . esc_html__( 'Sign In', 'surajx-gii' ) . '</a>';
				}
				?>
			</div>
		</div>
	</div>
</header>
<main class="gii-main">
