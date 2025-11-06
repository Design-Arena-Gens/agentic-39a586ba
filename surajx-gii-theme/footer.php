<?php
/**
 * Footer template.
 *
 * @package SurajX_GII
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
</main>
<footer class="gii-footer" style="background:#0f172a;color:#e2e8f0;padding:2.5rem 0;margin-top:4rem;">
	<div class="gii-wrapper" style="display:grid;gap:2rem;">
		<div class="gii-footer__top" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:2rem;">
			<div>
				<h3 style="margin-bottom:0.75rem;"><?php bloginfo( 'name' ); ?></h3>
				<p><?php bloginfo( 'description' ); ?></p>
			</div>
			<div>
				<h4 style="margin-bottom:0.75rem;"><?php esc_html_e( 'Quick Links', 'surajx-gii' ); ?></h4>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'menu_id'        => 'footer-menu',
						'fallback_cb'    => false,
					)
				);
				?>
			</div>
			<div>
				<h4 style="margin-bottom:0.75rem;"><?php esc_html_e( 'Get Started', 'surajx-gii' ); ?></h4>
				<p><?php esc_html_e( 'Join businesses automating their GST invoicing.', 'surajx-gii' ); ?></p>
				<?php echo surajx_gii_google_button(); ?>
			</div>
		</div>
		<div class="gii-footer__bottom" style="display:flex;flex-wrap:wrap;gap:1rem;justify-content:space-between;">
			<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All rights reserved.', 'surajx-gii' ); ?></p>
			<div class="gii-footer__legal" style="display:flex;gap:1rem;">
				<a href="<?php echo esc_url( get_privacy_policy_url() ); ?>" style="color:#bfdbfe;">
					<?php esc_html_e( 'Privacy Policy', 'surajx-gii' ); ?>
				</a>
				<a href="<?php echo esc_url( home_url( '/terms' ) ); ?>" style="color:#bfdbfe;">
					<?php esc_html_e( 'Terms', 'surajx-gii' ); ?>
				</a>
			</div>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
