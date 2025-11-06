<?php
/**
 * Plugin Name: GST Invoice Inventory SaaS
 * Plugin URI: https://example.com/gst-invoice-inventory-saas
 * Description: Provides GST-ready invoicing, inventory management, and OAuth services for the SurajX GII SaaS theme.
 * Version: 1.0.0
 * Requires at least: 6.0
 * Requires PHP: 8.0
 * Author: AI Generated
 * Author URI: https://example.com
 * Text Domain: gii-saas
 * Domain Path: /languages
 *
 * @package GII_SaaS
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const GII_SAAS_VERSION = '1.0.0';

define( 'GII_SAAS_PATH', plugin_dir_path( __FILE__ ) );
define( 'GII_SAAS_URL', plugin_dir_url( __FILE__ ) );

require_once GII_SAAS_PATH . 'includes/class-autoloader.php';

GII_SaaS\Autoloader::init();

/**
 * Bootstrap plugin.
 */
function gii_saas_bootstrap() {
	$plugin = new GII_SaaS\Plugin();
	$plugin->run();
}
add_action( 'plugins_loaded', 'gii_saas_bootstrap' );
