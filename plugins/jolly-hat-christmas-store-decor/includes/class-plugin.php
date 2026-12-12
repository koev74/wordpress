<?php
/**
 * Main plugin bootstrap.
 *
 * @package MultisysJollyHat
 */

namespace MultisysJollyHat;

defined( 'ABSPATH' ) || exit;

/** Bootstrap plugin hooks and activation. */
final class Plugin {
	/** Register bootstrap and activation hooks. */
	public static function init() {
		add_action( 'init', array( __CLASS__, 'load_translations' ), 0 );
		add_action( 'plugins_loaded', array( __CLASS__, 'boot' ), 20 );
		add_action( 'before_woocommerce_init', array( Compatibility::class, 'declare_features' ) );
		register_activation_hook( JOLLYHAT_FILE, array( __CLASS__, 'activate' ) );
	}

	/** Register bundled translations, including on WordPress versions before 6.7. */
	public static function load_translations() {
		load_plugin_textdomain( 'jolly-hat-christmas-store-decor', false, dirname( plugin_basename( JOLLYHAT_FILE ) ) . '/languages' );
	}

	/** Boot features only when WooCommerce is supported. */
	public static function boot() {
		if ( ! Compatibility::is_supported() ) {
			Compatibility::register_admin_notice();
			return;
		}

		self::migrate_settings();
		Settings::init();
		Assets::init();
	}

	/** Validate dependencies and initialize settings on activation. */
	public static function activate() {
		if ( ! Compatibility::is_supported() ) {
			wp_die(
				esc_html__( 'Jolly Hat – Christmas Store Decor requires WooCommerce 6.0 or newer. Activate WooCommerce first, then activate this plugin.', 'jolly-hat-christmas-store-decor' ),
				esc_html__( 'Plugin activation failed', 'jolly-hat-christmas-store-decor' ),
				array( 'response' => 400 )
			);
		}

		self::migrate_settings();
	}

	/** Copy prior settings once, without modifying or deleting the old option. */
	private static function migrate_settings() {
		if ( false !== get_option( JOLLYHAT_OPTION_KEY, false ) ) {
			return;
		}
		$previous = get_option( 'csd_settings', false );
		add_option( JOLLYHAT_OPTION_KEY, is_array( $previous ) ? $previous : Settings::defaults(), '', false );
	}
}
