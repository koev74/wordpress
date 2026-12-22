<?php
/**
 * Frontend assets and markup.
 *
 * @package MultisysJollyHat
 */

namespace MultisysJollyHat;

defined( 'ABSPATH' ) || exit;

/** Enqueue and render seasonal effects. */
final class Assets {
	/** Whether markup has already been rendered.
	 *
	 * @var bool
	 */
	private static $rendered = false;

	/** Register frontend and admin hooks. */
	public static function init() {
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue' ) );
		add_action( 'wp_body_open', array( __CLASS__, 'render_markup' ) );
		add_action( 'wp_footer', array( __CLASS__, 'render_markup' ), 1 );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue_admin' ) );
	}

	/** Enqueue assets for the settings screen.
	 *
	 * @param string $hook_suffix Current admin screen hook.
	 */
	public static function enqueue_admin( $hook_suffix ) {
		if ( 'woocommerce_page_jollyhat-settings' !== $hook_suffix ) {
			return;
		}

		wp_enqueue_style( 'jollyhat-admin', JOLLYHAT_URL . 'assets/css/admin.css', array(), JOLLYHAT_VERSION );
		wp_enqueue_script( 'jollyhat-admin', JOLLYHAT_URL . 'assets/js/admin.js', array(), JOLLYHAT_VERSION, true );
	}

	/** Enqueue frontend assets when display rules permit. */
	public static function enqueue() {
		$settings = Settings::get_all();
		if ( ! self::should_render( $settings ) ) {
			return;
		}

		wp_enqueue_style( 'jollyhat-frontend', JOLLYHAT_URL . 'assets/css/frontend.css', array(), JOLLYHAT_VERSION );
		$primary      = sanitize_hex_color( $settings['primary_color'] );
		$secondary    = sanitize_hex_color( $settings['secondary_color'] );
		$ribbon_color = sanitize_hex_color( $settings['ribbon_text_color'] );
		$defaults     = Settings::defaults();
		wp_add_inline_style( 'jollyhat-frontend', ':root{--csd-primary-color:' . ( $primary ? $primary : $defaults['primary_color'] ) . ';--csd-secondary-color:' . ( $secondary ? $secondary : $defaults['secondary_color'] ) . ';--csd-ribbon-text-color:' . ( $ribbon_color ? $ribbon_color : $defaults['ribbon_text_color'] ) . ';}' );
		wp_enqueue_script( 'jollyhat-frontend', JOLLYHAT_URL . 'assets/js/frontend.js', array(), JOLLYHAT_VERSION, true );
		wp_add_inline_script(
			'jollyhat-frontend',
			'window.JollyHatSettings=' . wp_json_encode(
				array(
					'snowfall'        => ! empty( $settings['snowfall'] ),
					'snowDensity'     => $settings['snow_density'],
					'snowSpeed'       => $settings['snow_speed'],
					'productSnowfall' => ! empty( $settings['product_snowfall'] ),
					'logoHat'         => in_array( $settings['logo_hat'], array( 'santa', 'green', 'grinch' ), true ) ? $settings['logo_hat'] : 'none',
					'logoSelector'    => sanitize_text_field( $settings['logo_selector'] ),
					'logoHatSize'     => max( 15, min( 100, (int) $settings['logo_hat_size'] ) ),
					'logoHatX'        => max( -100, min( 100, (int) $settings['logo_hat_x'] ) ),
					'logoHatY'        => max( -100, min( 100, (int) $settings['logo_hat_y'] ) ),
					'logoHatOpacity'  => max( 0, min( 100, (int) $settings['logo_hat_opacity'] ) ),
					'logoHatMirror'   => ! empty( $settings['logo_hat_mirror'] ),
					'logoHatRotation' => max( -90, min( 90, (int) $settings['logo_hat_rotation'] ) ),
					'lights'          => ! empty( $settings['lights'] ),
					'countdown'       => ! empty( $settings['countdown_enabled'] ),
					'countdownDate'   => $settings['countdown_date'],
					'daysLabel'       => __( 'd', 'jolly-hat-christmas-store-decor' ),
					'hoursLabel'      => __( 'h', 'jolly-hat-christmas-store-decor' ),
					'minutesLabel'    => __( 'm', 'jolly-hat-christmas-store-decor' ),
					'secondsLabel'    => __( 's', 'jolly-hat-christmas-store-decor' ),
					'reducedMotion'   => ! empty( $settings['reduced_motion'] ),
				),
				JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
			),
			'before'
		);
	}

	/** Render decorative markup once per page. */
	public static function render_markup() {
		if ( self::$rendered ) {
			return;
		}

		$settings = Settings::get_all();
		if ( ! self::should_render( $settings ) ) {
			return;
		}

		self::$rendered = true;

		if ( ! empty( $settings['lights'] ) ) {
			printf( '<div class="csd-lights csd-lights--%s%s" aria-hidden="true">', esc_attr( in_array( $settings['lights_style'], array( 'warm', 'multicolor', 'ice' ), true ) ? $settings['lights_style'] : 'warm' ), ! empty( $settings['lights_motion'] ) && empty( $settings['reduced_motion'] ) ? ' csd-lights--twinkle' : '' );
			echo '<svg class="csd-light-wire" viewBox="0 0 1000 70" preserveAspectRatio="none" focusable="false"><path d="M0 3 Q500 39 1000 3" fill="none" stroke="currentColor" stroke-width="1" vector-effect="non-scaling-stroke"/></svg>';
			for ( $bulb = 0; $bulb <= 24; ++$bulb ) {
				$position = $bulb / 24;
				printf( '<span class="csd-light-bulb" style="left:%1$s%%;top:%2$spx"></span>', esc_attr( sprintf( '%.4F', 100 * $position ) ), esc_attr( sprintf( '%.2F', 3 + 72 * $position * ( 1 - $position ) ) ) );
			}
			echo '</div>';
		}
		if ( ! empty( $settings['ribbon_enabled'] ) && '' !== $settings['ribbon_text'] ) {
			printf( '<div class="csd-ribbon%3$s"><span class="csd-ribbon-text" title="%1$s">%2$s</span></div>', esc_attr( $settings['ribbon_text'] ), esc_html( $settings['ribbon_text'] ), 'premium' === $settings['theme'] ? ' csd-ribbon--premium' : '' );
		}

		if ( ! empty( $settings['banner_enabled'] ) && '' !== $settings['banner_text'] ) {
			printf( '<div class="csd-banner" role="status">%s</div>', esc_html( $settings['banner_text'] ) );
		}

		if ( ! empty( $settings['countdown_enabled'] ) ) {
			echo '<div class="csd-countdown" data-csd-countdown aria-live="polite"></div>';
		}
	}

	/** Check whether the current date is in the configured range.
	 *
	 * @param array $settings Plugin settings.
	 * @return bool
	 */
	private static function is_in_date_window( $settings ) {
		$today = current_time( 'Y-m-d' );
		if ( ! empty( $settings['start_date'] ) && $today < $settings['start_date'] ) {
			return false;
		}
		if ( ! empty( $settings['end_date'] ) && $today > $settings['end_date'] ) {
			return false;
		}
		return true;
	}

	/** Check whether decorations are permitted for the current page.
	 *
	 * @param array $settings Plugin settings.
	 * @return bool
	 */
	private static function should_render( $settings ) {
		if ( empty( $settings['enabled'] ) || ! self::is_in_date_window( $settings ) ) {
			return false;
		}

		if ( ! empty( $settings['homepage_only'] ) && function_exists( 'is_front_page' ) && ! is_front_page() && ! is_home() ) {
			return false;
		}

		if ( ! empty( $settings['exclude_account_flows'] ) && function_exists( 'is_cart' ) ) {
			return ! is_cart() && ! is_checkout() && ! is_account_page();
		}

		return true;
	}
}
