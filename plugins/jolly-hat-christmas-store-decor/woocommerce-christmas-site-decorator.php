<?php
/**
 * Plugin Name: Jolly Hat – Christmas Store Decor
 * Description: Free, secure and lightweight Christmas decorations for WooCommerce storefronts by multisys.
 * Version: 1.9.7
 * Requires at least: 5.8
 * Requires PHP: 7.4
 * Requires Plugins: woocommerce
 * WC requires at least: 6.0
 * WC tested up to: 11.3.1
 * Author: multisys
 * Author URI: https://multisys.gr/plugins
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: jolly-hat-christmas-store-decor
 * Domain Path: /languages
 *
 * @package MultisysJollyHat
 */

defined( 'ABSPATH' ) || exit;

// The previous demo release uses the same classes and options. Require a safe switch.
if ( array_intersect( array_diff( array( 'christmas-site-decorator/woocommerce-christmas-site-decorator.php', 'christmas-glow/woocommerce-christmas-site-decorator.php', 'christmas-glow-decor/woocommerce-christmas-site-decorator.php' ), array( plugin_basename( __FILE__ ) ) ), array_merge( (array) get_option( 'active_plugins', array() ), is_multisite() ? array_keys( (array) get_site_option( 'active_sitewide_plugins', array() ) ) : array() ) ) ) {
	register_activation_hook(
		__FILE__,
		static function () {
			wp_die( esc_html__( 'Deactivate the previous Christmas Glow or Christmas Site Decorator plugin before activating Jolly Hat – Christmas Store Decor. Your settings will be preserved.', 'jolly-hat-christmas-store-decor' ), '', array( 'response' => 400 ) );
		}
	);
	add_action(
		'admin_notices',
		static function () {
			$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
			if ( current_user_can( 'activate_plugins' ) && $screen && in_array( $screen->base, array( 'plugins', 'plugins-network' ), true ) ) {
				printf( '<div class="notice notice-warning"><p>%s</p></div>', esc_html__( 'Deactivate the previous Christmas Glow or Christmas Site Decorator plugin before activating Jolly Hat – Christmas Store Decor. Your settings will be preserved.', 'jolly-hat-christmas-store-decor' ) );
			}
		}
	);
	return;
}

define( 'JOLLYHAT_VERSION', '1.9.7' );
define( 'JOLLYHAT_FILE', __FILE__ );
define( 'JOLLYHAT_PATH', plugin_dir_path( __FILE__ ) );
define( 'JOLLYHAT_URL', plugin_dir_url( __FILE__ ) );
define( 'JOLLYHAT_OPTION_KEY', 'jollyhat_settings' );

require_once JOLLYHAT_PATH . 'includes/class-settings.php';
require_once JOLLYHAT_PATH . 'includes/class-compatibility.php';
require_once JOLLYHAT_PATH . 'includes/class-assets.php';
require_once JOLLYHAT_PATH . 'includes/class-plugin.php';

\MultisysJollyHat\Plugin::init();
