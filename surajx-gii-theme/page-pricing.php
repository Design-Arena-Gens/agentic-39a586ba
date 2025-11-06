<?php
/**
 * Template Name: Pricing
 *
 * @package SurajX_GII
 */

get_header();
?>
<section class="gii-wrapper" style="padding:4rem 0 2rem;">
	<h1 style="text-align:center;font-size:2.5rem;"><?php esc_html_e( 'Flexible plans for every business', 'surajx-gii' ); ?></h1>
	<p style="text-align:center;max-width:680px;margin:1rem auto 3rem;">
		<?php esc_html_e( 'Choose a GST invoicing plan that fits your growth stage. Upgrade or downgrade anytime.', 'surajx-gii' ); ?>
	</p>
	<div class="gii-pricing-grid">
		<div class="gii-card gii-pricing-plan">
			<h2><?php esc_html_e( 'Starter', 'surajx-gii' ); ?></h2>
			<p class="gii-pricing-plan__price">₹1,499<span style="font-size:1rem;">/<?php esc_html_e( 'month', 'surajx-gii' ); ?></span></p>
			<ul class="gii-feature-list">
				<li><span>📄</span> <?php esc_html_e( 'Up to 200 GST invoices', 'surajx-gii' ); ?></li>
				<li><span>👥</span> <?php esc_html_e( '2 team members', 'surajx-gii' ); ?></li>
				<li><span>📦</span> <?php esc_html_e( 'Inventory sync (daily)', 'surajx-gii' ); ?></li>
			</ul>
			<a class="gii-button" href="<?php echo esc_url( home_url( '/register' ) ); ?>"><?php esc_html_e( 'Start Trial', 'surajx-gii' ); ?></a>
		</div>
		<div class="gii-card gii-pricing-plan" style="border:2px solid #2563eb;">
			<h2><?php esc_html_e( 'Growth', 'surajx-gii' ); ?></h2>
			<p class="gii-pricing-plan__price">₹3,999<span style="font-size:1rem;">/<?php esc_html_e( 'month', 'surajx-gii' ); ?></span></p>
			<ul class="gii-feature-list">
				<li><span>⚙️</span> <?php esc_html_e( 'Unlimited invoices', 'surajx-gii' ); ?></li>
				<li><span>🔗</span> <?php esc_html_e( 'ERP integrations', 'surajx-gii' ); ?></li>
				<li><span>🛡️</span> <?php esc_html_e( 'Advanced compliance guardrails', 'surajx-gii' ); ?></li>
			</ul>
			<a class="gii-button" href="<?php echo esc_url( home_url( '/register' ) ); ?>"><?php esc_html_e( 'Choose Growth', 'surajx-gii' ); ?></a>
		</div>
		<div class="gii-card gii-pricing-plan">
			<h2><?php esc_html_e( 'Enterprise', 'surajx-gii' ); ?></h2>
			<p class="gii-pricing-plan__price"><?php esc_html_e( 'Custom', 'surajx-gii' ); ?></p>
			<ul class="gii-feature-list">
				<li><span>🏢</span> <?php esc_html_e( 'Dedicated compliance officer', 'surajx-gii' ); ?></li>
				<li><span>🌎</span> <?php esc_html_e( 'Multi-company support', 'surajx-gii' ); ?></li>
				<li><span>🔐</span> <?php esc_html_e( 'SAML SSO & granular roles', 'surajx-gii' ); ?></li>
			</ul>
			<a class="gii-button" href="<?php echo esc_url( home_url( '/contact' ) ); ?>"><?php esc_html_e( 'Book a demo', 'surajx-gii' ); ?></a>
		</div>
	</div>
</section>
<?php
get_footer();
