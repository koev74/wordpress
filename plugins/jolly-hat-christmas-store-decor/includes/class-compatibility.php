<?php
/**
 * WooCommerce compatibility checks.
 *
 * @package MultisysJollyHat
 */

namespace MultisysJollyHat;

defined( 'ABSPATH' ) || exit;

/** WooCommerce feature and version checks. */
final class Compatibility {
	const MIN_WC_VERSION = '6.0.0';

	/** Declare compatibility with WooCommerce features. */
	public static function declare_features() {
		if ( ! class_exists( '\Automattic\\WooCommerce\\Utilities\\FeaturesUtil' ) ) {
			return;
		}

		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', JOLLYHAT_FILE, true );
	}

	/** Determine whether the active WooCommerce version is supported. */
	public static function is_supported() {
		if ( ! defined( 'WC_VERSION' ) || ! version_compare( WC_VERSION, self::MIN_WC_VERSION, '>=' ) ) {
			return false;
		}

		return true;
	}

	/** Register the unsupported WooCommerce notice. */
	public static function register_admin_notice() {
		add_action(
			'admin_notices',
			function () {
				$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
				if ( ! current_user_can( 'activate_plugins' ) || ! $screen || ! in_array( $screen->base, array( 'plugins', 'plugins-network' ), true ) ) {
					return;
				}

				$message = __( 'Jolly Hat – Christmas Store Decor requires WooCommerce 6.0 or newer. The plugin is currently inactive.', 'jolly-hat-christmas-store-decor' );
				printf( '<div class="notice notice-warning"><p>%s</p></div>', esc_html( $message ) );
			}
		);
	}
}
