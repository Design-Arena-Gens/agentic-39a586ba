<?php
/**
 * Front page template.
 *
 * @package SurajX_GII
 */

get_header();
?>
<section class="gii-hero gii-wrapper">
	<div>
		<p class="gii-pill"><?php esc_html_e( 'GST Invoice Intelligence', 'surajx-gii' ); ?></p>
		<h1 class="gii-hero__headline"><?php esc_html_e( 'Automate GST invoicing and inventory in minutes.', 'surajx-gii' ); ?></h1>
		<p style="margin-bottom:1.5rem;max-width:520px;">
			<?php esc_html_e( 'Centralize billing, inventory, and compliance with a secure SaaS built for Indian SMB teams.', 'surajx-gii' ); ?>
		</p>
		<div style="display:flex;gap:1rem;flex-wrap:wrap;">
			<a class="gii-button" href="<?php echo esc_url( home_url( '/pricing' ) ); ?>"><?php esc_html_e( 'View Pricing', 'surajx-gii' ); ?></a>
			<?php echo surajx_gii_google_button(); ?>
		</div>
	</div>
	<div class="gii-hero__image">
		<div class="gii-hero__card">
			<h3><?php esc_html_e( 'Last Invoice', 'surajx-gii' ); ?></h3>
			<p style="font-weight:600;margin:0;"><?php esc_html_e( 'GII-INV-2045', 'surajx-gii' ); ?></p>
			<p style="margin:0.5rem 0 0;"><?php esc_html_e( '₹82,430 • Filed', 'surajx-gii' ); ?></p>
			<hr style="margin:1.25rem 0;border:none;border-bottom:1px solid #e2e8f0;">
			<div>
				<p style="margin:0;font-weight:600;"><?php esc_html_e( 'Realtime Inventory', 'surajx-gii' ); ?></p>
				<p style="margin:0.35rem 0 0;"><?php esc_html_e( '127 units • 8 product SKUs', 'surajx-gii' ); ?></p>
			</div>
		</div>
	</div>
</section>

<section class="gii-section" style="background:#fff;">
	<div class="gii-wrapper">
		<h2 style="text-align:center;font-size:2.25rem;"><?php esc_html_e( 'Why teams choose GII SaaS', 'surajx-gii' ); ?></h2>
		<div class="gii-grid gii-grid--two" style="margin-top:2.5rem;">
			<div class="gii-card">
				<h3><?php esc_html_e( 'Compliance ready', 'surajx-gii' ); ?></h3>
				<ul class="gii-feature-list">
					<li><span>✅</span> <?php esc_html_e( 'E-invoicing and GST reporting automation', 'surajx-gii' ); ?></li>
					<li><span>🔒</span> <?php esc_html_e( 'Bank-grade security with audit trails', 'surajx-gii' ); ?></li>
					<li><span>🌐</span> <?php esc_html_e( 'Multi-language customer portals', 'surajx-gii' ); ?></li>
				</ul>
			</div>
			<div class="gii-card">
				<h3><?php esc_html_e( 'Built for scale', 'surajx-gii' ); ?></h3>
				<ul class="gii-feature-list">
					<li><span>⚡</span> <?php esc_html_e( 'Lightning fast invoice builder', 'surajx-gii' ); ?></li>
					<li><span>📊</span> <?php esc_html_e( 'Inventory snapshots & GST analytics', 'surajx-gii' ); ?></li>
					<li><span>🤝</span> <?php esc_html_e( 'Team roles with granular permissions', 'surajx-gii' ); ?></li>
				</ul>
			</div>
		</div>
	</div>
</section>

<section class="gii-section">
	<div class="gii-wrapper">
		<div class="gii-dashboard">
			<div class="gii-dashboard__header">
				<div>
					<h2 style="margin:0 0 0.25rem;"><?php esc_html_e( 'Customer Dashboard', 'surajx-gii' ); ?></h2>
					<p style="margin:0;"><?php esc_html_e( 'Empower customers with GST-ready invoices & realtime inventory snapshots.', 'surajx-gii' ); ?></p>
				</div>
				<div class="gii-dashboard__actions">
					<span class="gii-chip"><?php esc_html_e( 'API-first', 'surajx-gii' ); ?></span>
					<span class="gii-chip"><?php esc_html_e( 'Secure OAuth', 'surajx-gii' ); ?></span>
				</div>
			</div>
			<?php echo do_shortcode( '[gii_customer_dashboard]' ); ?>
		</div>
	</div>
</section>

<section class="gii-cta">
	<div class="gii-wrapper">
		<h2><?php esc_html_e( 'Get GST compliant in under 24 hours.', 'surajx-gii' ); ?></h2>
		<p><?php esc_html_e( 'Start your trial with automated inventory sync, invoice templates, and compliance insights.', 'surajx-gii' ); ?></p>
		<div style="margin-top:1.5rem;">
			<?php echo surajx_gii_google_button(); ?>
		</div>
	</div>
</section>
<?php
get_footer();
