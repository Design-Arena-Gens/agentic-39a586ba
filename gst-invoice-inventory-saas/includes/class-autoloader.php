<?php
/**
 * Simple PSR-4 autoloader.
 *
 * @package GII_SaaS
 */

namespace GII_SaaS;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Autoload classes in the GII_SaaS namespace.
 */
class Autoloader {

	/**
	 * Initialize autoloader.
	 *
	 * @return void
	 */
	public static function init(): void {
		spl_autoload_register( array( self::class, 'autoload' ) );
	}

	/**
	 * Autoload callback.
	 *
	 * @param string $class Class name.
	 * @return void
	 */
	private static function autoload( string $class ): void {
		if ( 0 !== strpos( $class, __NAMESPACE__ . '\\' ) ) {
			return;
		}

		$relative_class = strtolower(
			str_replace(
				array( __NAMESPACE__ . '\\', '\\' ),
				array( '', '-' ),
				$class
			)
		);

		$path = GII_SAAS_PATH . 'includes/class-' . $relative_class . '.php';

		if ( file_exists( $path ) ) {
			require_once $path;
		}
	}
}
