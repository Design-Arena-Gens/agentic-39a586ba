<?php
/**
 * Dashboard layout template.
 *
 * @package SurajX_GII
 *
 * @param array $args Template arguments.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$current_user = wp_get_current_user();
?>
<div class="gii-dashboard__tabs" data-gii-dashboard>
	<div class="gii-tabs" role="tablist" aria-label="<?php esc_attr_e( 'Dashboard Tabs', 'surajx-gii' ); ?>">
		<button type="button" class="gii-tab" data-gii-tab-target="products" role="tab">
			<?php esc_html_e( 'Products', 'surajx-gii' ); ?>
		</button>
		<button type="button" class="gii-tab" data-gii-tab-target="invoices" role="tab">
			<?php esc_html_e( 'Invoices', 'surajx-gii' ); ?>
		</button>
		<button type="button" class="gii-tab" data-gii-tab-target="account" role="tab">
			<?php esc_html_e( 'Account', 'surajx-gii' ); ?>
		</button>
	</div>
	<div class="gii-dashboard__panel" data-gii-panel="products">
		<div class="gii-dashboard__panel-inner">
			<table class="gii-table">
				<thead>
					<tr>
						<th><?php esc_html_e( 'Name', 'surajx-gii' ); ?></th>
						<th><?php esc_html_e( 'SKU', 'surajx-gii' ); ?></th>
						<th><?php esc_html_e( 'GST Rate', 'surajx-gii' ); ?></th>
						<th><?php esc_html_e( 'Price', 'surajx-gii' ); ?></th>
						<th><?php esc_html_e( 'Stock', 'surajx-gii' ); ?></th>
					</tr>
				</thead>
				<tbody data-gii-products>
					<tr>
						<td colspan="5"><?php esc_html_e( 'Fetching products…', 'surajx-gii' ); ?></td>
					</tr>
				</tbody>
			</table>
		</div>
	</div>
	<div class="gii-dashboard__panel" data-gii-panel="invoices">
		<div class="gii-dashboard__panel-inner">
			<table class="gii-table">
				<thead>
					<tr>
						<th><?php esc_html_e( 'Invoice #', 'surajx-gii' ); ?></th>
						<th><?php esc_html_e( 'Customer', 'surajx-gii' ); ?></th>
						<th><?php esc_html_e( 'Total (₹)', 'surajx-gii' ); ?></th>
						<th><?php esc_html_e( 'Status', 'surajx-gii' ); ?></th>
						<th><?php esc_html_e( 'Created', 'surajx-gii' ); ?></th>
					</tr>
				</thead>
				<tbody data-gii-invoices>
					<tr>
						<td colspan="5"><?php esc_html_e( 'Fetching invoices…', 'surajx-gii' ); ?></td>
					</tr>
				</tbody>
			</table>
		</div>
	</div>
	<div class="gii-dashboard__panel" data-gii-panel="account">
		<div class="gii-dashboard__panel-inner gii-grid gii-grid--two">
			<div class="gii-card">
				<h3><?php esc_html_e( 'Profile', 'surajx-gii' ); ?></h3>
				<p><strong><?php esc_html_e( 'Name:', 'surajx-gii' ); ?></strong> <?php echo esc_html( $current_user->display_name ); ?></p>
				<p><strong><?php esc_html_e( 'Email:', 'surajx-gii' ); ?></strong> <?php echo esc_html( $current_user->user_email ); ?></p>
				<p><strong><?php esc_html_e( 'GST Number:', 'surajx-gii' ); ?></strong> <span data-gii-account-gst><?php esc_html_e( 'Loading…', 'surajx-gii' ); ?></span></p>
			</div>
			<div class="gii-card">
				<h3><?php esc_html_e( 'Subscription', 'surajx-gii' ); ?></h3>
				<p><strong><?php esc_html_e( 'Plan:', 'surajx-gii' ); ?></strong> <span data-gii-account-plan><?php esc_html_e( 'Loading…', 'surajx-gii' ); ?></span></p>
				<p><?php esc_html_e( 'Manage your billing preferences and update payment methods securely.', 'surajx-gii' ); ?></p>
				<a class="gii-button" href="<?php echo esc_url( home_url( '/pricing' ) ); ?>">
					<?php esc_html_e( 'Upgrade Plan', 'surajx-gii' ); ?>
				</a>
			</div>
		</div>
	</div>
</div>
