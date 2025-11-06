<?php
/**
 * Invoice builder template.
 *
 * @package SurajX_GII
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

?>
<div class="gii-dashboard">
	<h2 style="margin-top:0;"><?php esc_html_e( 'Create GST Invoice', 'surajx-gii' ); ?></h2>
	<form class="gii-invoice-builder" data-gii-invoice-builder>
		<?php wp_nonce_field( 'gii_invoice_builder', 'gii_invoice_nonce' ); ?>
		<div class="gii-grid gii-grid--two" style="margin-top:1.5rem;">
			<div class="gii-card">
				<h3><?php esc_html_e( 'Customer Details', 'surajx-gii' ); ?></h3>
				<label>
					<span><?php esc_html_e( 'Customer Name', 'surajx-gii' ); ?></span>
					<input type="text" name="customer_name" required>
				</label>
				<label>
					<span><?php esc_html_e( 'Customer GSTIN', 'surajx-gii' ); ?></span>
					<input type="text" name="customer_gstin" pattern="[0-9A-Z]{15}">
				</label>
				<label>
					<span><?php esc_html_e( 'Billing Address', 'surajx-gii' ); ?></span>
					<textarea name="billing_address" rows="3" required></textarea>
				</label>
			</div>
			<div class="gii-card">
				<h3><?php esc_html_e( 'Invoice Details', 'surajx-gii' ); ?></h3>
				<label>
					<span><?php esc_html_e( 'Invoice Number', 'surajx-gii' ); ?></span>
					<input type="text" name="invoice_number" required>
				</label>
				<label>
					<span><?php esc_html_e( 'Issue Date', 'surajx-gii' ); ?></span>
					<input type="date" name="issue_date" required>
				</label>
				<label>
					<span><?php esc_html_e( 'Due Date', 'surajx-gii' ); ?></span>
					<input type="date" name="due_date">
				</label>
			</div>
		</div>
		<div class="gii-card" style="margin-top:1.5rem;">
			<h3><?php esc_html_e( 'Line Items', 'surajx-gii' ); ?></h3>
			<table class="gii-table" data-gii-line-items>
				<thead>
					<tr>
						<th><?php esc_html_e( 'Product', 'surajx-gii' ); ?></th>
						<th><?php esc_html_e( 'Quantity', 'surajx-gii' ); ?></th>
						<th><?php esc_html_e( 'Price', 'surajx-gii' ); ?></th>
						<th><?php esc_html_e( 'GST %', 'surajx-gii' ); ?></th>
						<th><?php esc_html_e( 'Total', 'surajx-gii' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<tr>
						<td><input type="text" name="items[0][name]" required></td>
						<td><input type="number" min="1" name="items[0][quantity]" required></td>
						<td><input type="number" min="0" step="0.01" name="items[0][price]" required></td>
						<td><input type="number" min="0" step="0.01" name="items[0][gst]" required></td>
						<td><input type="number" min="0" step="0.01" name="items[0][total]" readonly></td>
					</tr>
				</tbody>
			</table>
			<button type="button" class="gii-button" data-gii-add-line>
				<?php esc_html_e( 'Add Item', 'surajx-gii' ); ?>
			</button>
		</div>
		<div class="gii-dashboard__actions" style="justify-content:flex-end;margin-top:1.5rem;">
			<button type="submit" class="gii-button"><?php esc_html_e( 'Generate Invoice', 'surajx-gii' ); ?></button>
		</div>
		<div role="status" aria-live="polite" data-gii-invoice-status></div>
	</form>
</div>
