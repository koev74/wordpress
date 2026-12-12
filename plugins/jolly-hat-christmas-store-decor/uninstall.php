<?php
/**
 * Uninstall handler.
 *
 * @package MultisysJollyHat
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

delete_option( 'jollyhat_settings' );
