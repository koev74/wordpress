<?php
/**
 * Settings API integration.
 *
 * @package MultisysJollyHat
 */

namespace MultisysJollyHat;

defined( 'ABSPATH' ) || exit;

/** Register, validate and display settings. */
final class Settings {
	/** Register the settings hooks. */
	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'add_menu' ) );
		add_action( 'admin_init', array( __CLASS__, 'register' ) );
		add_filter( 'option_page_capability_jollyhat_settings_group', array( __CLASS__, 'settings_capability' ) );
	}

	/** Return the capability required to save settings. */
	public static function settings_capability() {
		return 'manage_woocommerce';
	}

	/** Return default settings. */
	public static function defaults() {
		return array(
			'enabled'               => 1,
			'theme'                 => 'classic',
			'snowfall'              => 1,
			'snow_density'          => 'normal',
			'snow_speed'            => 'normal',
			'lights_style'          => 'warm',
			'lights_motion'         => 0,
			'ribbon_enabled'        => 0,
			'ribbon_text'           => __( 'Happy New Year!', 'jolly-hat-christmas-store-decor' ),
			'ribbon_text_color'     => '#ffffff',
			'logo_hat'              => 'none',
			'logo_selector'         => '',
			'logo_hat_size'         => 40,
			'logo_hat_x'            => 0,
			'logo_hat_y'            => 0,
			'logo_hat_opacity'      => 100,
			'logo_hat_mirror'       => 0,
			'logo_hat_rotation'     => 0,
			'product_snowfall'      => 0,
			'lights'                => 1,
			'banner_enabled'        => 0,
			'banner_text'           => __( 'Merry Christmas!', 'jolly-hat-christmas-store-decor' ),
			'countdown_enabled'     => 0,
			'countdown_date'        => '',
			'exclude_account_flows' => 1,
			'homepage_only'         => 0,
			'primary_color'         => '#a71930',
			'secondary_color'       => '#17633a',
			'start_date'            => '',
			'end_date'              => '',
			'reduced_motion'        => 0,
		);
	}

	/** Return available theme presets. */
	public static function themes() {
		return array(
			'premium' => array(
				'label'     => __( 'Premium Black & Gold', 'jolly-hat-christmas-store-decor' ),
				'primary'   => '#c49a46',
				'secondary' => '#101010',
			),
			'newyear' => array(
				'label'     => __( 'New Year Gold', 'jolly-hat-christmas-store-decor' ),
				'primary'   => '#8a651c',
				'secondary' => '#101b31',
			),
			'berry'   => array(
				'label'     => __( 'Festive Berry', 'jolly-hat-christmas-store-decor' ),
				'primary'   => '#851c3b',
				'secondary' => '#263f36',
			),
			'classic' => array(
				'label'     => __( 'Classic Christmas', 'jolly-hat-christmas-store-decor' ),
				'primary'   => '#a71930',
				'secondary' => '#17633a',
			),
			'elegant' => array(
				'label'     => __( 'Elegant Gold', 'jolly-hat-christmas-store-decor' ),
				'primary'   => '#7a531b',
				'secondary' => '#1e293b',
			),
			'snowy'   => array(
				'label'     => __( 'Snowy Minimal', 'jolly-hat-christmas-store-decor' ),
				'primary'   => '#245b75',
				'secondary' => '#526777',
			),
			'custom'  => array(
				'label'     => __( 'Custom colors', 'jolly-hat-christmas-store-decor' ),
				'primary'   => '#a71930',
				'secondary' => '#17633a',
			),
		);
	}

	/** Return saved settings merged with defaults. */
	public static function get_all() {
		$settings = get_option( JOLLYHAT_OPTION_KEY, array() );
		return wp_parse_args( is_array( $settings ) ? $settings : array(), self::defaults() );
	}

	/** Add the WooCommerce settings page. */
	public static function add_menu() {
		add_submenu_page(
			'woocommerce',
			__( 'Jolly Hat – Christmas Store Decor', 'jolly-hat-christmas-store-decor' ),
			__( 'Jolly Hat – Christmas Store Decor', 'jolly-hat-christmas-store-decor' ),
			'manage_woocommerce',
			'jollyhat-settings',
			array( __CLASS__, 'render_page' )
		);
	}

	/** Register the settings group and fields. */
	public static function register() {
		register_setting(
			'jollyhat_settings_group',
			JOLLYHAT_OPTION_KEY,
			array(
				'sanitize_callback' => array( __CLASS__, 'sanitize' ),
				'auth_callback'     => array( __CLASS__, 'can_manage' ),
				'show_in_rest'      => false,
				'default'           => self::defaults(),
			)
		);

		add_settings_section( 'jollyhat_main', __( 'Storefront decorations', 'jolly-hat-christmas-store-decor' ), '__return_false', 'jollyhat-settings' );

		$fields = array(
			'enabled'               => __( 'Enable decorations', 'jolly-hat-christmas-store-decor' ),
			'theme'                 => __( 'Theme preset', 'jolly-hat-christmas-store-decor' ),
			'snowfall'              => __( 'Snowfall', 'jolly-hat-christmas-store-decor' ),
			'product_snowfall'      => __( 'Snowfall on product images', 'jolly-hat-christmas-store-decor' ),
			'lights'                => __( 'Christmas lights', 'jolly-hat-christmas-store-decor' ),
			'banner_enabled'        => __( 'Show banner', 'jolly-hat-christmas-store-decor' ),
			'banner_text'           => __( 'Banner text', 'jolly-hat-christmas-store-decor' ),
			'countdown_enabled'     => __( 'Show Christmas countdown', 'jolly-hat-christmas-store-decor' ),
			'countdown_date'        => __( 'Countdown target date', 'jolly-hat-christmas-store-decor' ),
			'exclude_account_flows' => __( 'Exclude cart, checkout and My Account', 'jolly-hat-christmas-store-decor' ),
			'homepage_only'         => __( 'Show decorations only on the homepage', 'jolly-hat-christmas-store-decor' ),
			'primary_color'         => __( 'Primary color', 'jolly-hat-christmas-store-decor' ),
			'secondary_color'       => __( 'Secondary color', 'jolly-hat-christmas-store-decor' ),
			'start_date'            => __( 'Start date', 'jolly-hat-christmas-store-decor' ),
			'end_date'              => __( 'End date', 'jolly-hat-christmas-store-decor' ),
			'reduced_motion'        => __( 'Reduce animations', 'jolly-hat-christmas-store-decor' ),
		);

		foreach ( $fields as $key => $label ) {
			add_settings_field( 'jollyhat_' . $key, $label, array( __CLASS__, 'render_field' ), 'jollyhat-settings', 'jollyhat_main', array( 'key' => $key ) );
		}
	}

	/** Sanitize and validate submitted settings.
	 *
	 * @param mixed $input Submitted settings.
	 * @return array
	 */
	public static function sanitize( $input ) {
		$input    = is_array( $input ) ? $input : array();
		$defaults = self::defaults();
		$output   = $defaults;

		foreach ( array( 'enabled', 'snowfall', 'product_snowfall', 'lights', 'lights_motion', 'ribbon_enabled', 'banner_enabled', 'countdown_enabled', 'exclude_account_flows', 'homepage_only', 'reduced_motion', 'logo_hat_mirror' ) as $key ) {
			$output[ $key ] = empty( $input[ $key ] ) ? 0 : 1;
		}

		$themes          = self::themes();
		$theme           = isset( $input['theme'] ) && is_scalar( $input['theme'] ) ? sanitize_key( $input['theme'] ) : $defaults['theme'];
		$output['theme'] = isset( $themes[ $theme ] ) ? $theme : $defaults['theme'];

		$output['banner_text']       = isset( $input['banner_text'] ) ? sanitize_text_field( $input['banner_text'] ) : $defaults['banner_text'];
		$output['ribbon_text']       = isset( $input['ribbon_text'] ) ? sanitize_text_field( $input['ribbon_text'] ) : $defaults['ribbon_text'];
		$output['ribbon_text_color'] = self::sanitize_color( isset( $input['ribbon_text_color'] ) ? $input['ribbon_text_color'] : '', $defaults['ribbon_text_color'] );
		$hat                         = isset( $input['logo_hat'] ) && is_scalar( $input['logo_hat'] ) ? sanitize_key( $input['logo_hat'] ) : 'none';
		$output['logo_hat']          = in_array( $hat, array( 'none', 'santa', 'green', 'grinch' ), true ) ? $hat : 'none';
		$output['logo_selector']     = isset( $input['logo_selector'] ) && is_scalar( $input['logo_selector'] ) ? sanitize_text_field( $input['logo_selector'] ) : '';
		foreach ( array(
			'logo_hat_size'     => array( 15, 100 ),
			'logo_hat_x'        => array( -100, 100 ),
			'logo_hat_y'        => array( -100, 100 ),
			'logo_hat_opacity'  => array( 0, 100 ),
			'logo_hat_rotation' => array( -90, 90 ),
		) as $key => $limits ) {
			$value          = isset( $input[ $key ] ) && is_scalar( $input[ $key ] ) && is_numeric( $input[ $key ] ) ? (int) $input[ $key ] : $defaults[ $key ];
			$output[ $key ] = max( $limits[0], min( $limits[1], $value ) );
		}
		foreach ( array(
			'snow_density' => array( 'light', 'normal', 'heavy' ),
			'snow_speed'   => array( 'slow', 'normal', 'fast' ),
			'lights_style' => array( 'warm', 'multicolor', 'ice' ),
		) as $key => $allowed ) {
			$value          = isset( $input[ $key ] ) && is_scalar( $input[ $key ] ) ? sanitize_key( $input[ $key ] ) : $defaults[ $key ];
			$output[ $key ] = in_array( $value, $allowed, true ) ? $value : $defaults[ $key ];
		}
		$output['primary_color']   = self::sanitize_color( isset( $input['primary_color'] ) ? $input['primary_color'] : '', $defaults['primary_color'] );
		$output['secondary_color'] = self::sanitize_color( isset( $input['secondary_color'] ) ? $input['secondary_color'] : '', $defaults['secondary_color'] );
		if ( 'custom' !== $output['theme'] ) {
			$output['primary_color']   = $themes[ $output['theme'] ]['primary'];
			$output['secondary_color'] = $themes[ $output['theme'] ]['secondary'];
		}

		foreach ( array( 'countdown_date', 'start_date', 'end_date' ) as $key ) {
			$value = isset( $input[ $key ] ) ? sanitize_text_field( $input[ $key ] ) : '';
			if ( '' === $value || self::valid_date( $value ) ) {
				$output[ $key ] = $value;
			} else {
				$output[ $key ] = '';
				add_settings_error( JOLLYHAT_OPTION_KEY, 'invalid_' . $key, __( 'One of the supplied dates was invalid and has been cleared.', 'jolly-hat-christmas-store-decor' ) );
			}
		}

		if ( '' !== $output['start_date'] && '' !== $output['end_date'] && $output['start_date'] > $output['end_date'] ) {
			$output['end_date'] = '';
			add_settings_error( JOLLYHAT_OPTION_KEY, 'invalid_date_range', __( 'The end date must be on or after the start date. The end date was cleared.', 'jolly-hat-christmas-store-decor' ) );
		}

		return $output;
	}

	/** Check whether the current user can manage settings. */
	public static function can_manage() {
		return current_user_can( 'manage_woocommerce' );
	}

	/** Validate an ISO date.
	 *
	 * @param string $value Date to validate.
	 * @return bool
	 */
	private static function valid_date( $value ) {
		if ( ! preg_match( '/^\\d{4}-\\d{2}-\\d{2}$/', $value ) ) {
			return false;
		}

		$date   = \DateTimeImmutable::createFromFormat( '!Y-m-d', $value );
		$errors = \DateTimeImmutable::getLastErrors();

		return $date instanceof \DateTimeImmutable
			&& ( false === $errors || ( 0 === $errors['warning_count'] && 0 === $errors['error_count'] ) )
			&& $date->format( 'Y-m-d' ) === $value;
	}

	/** Sanitize a color and return a fallback when invalid.
	 *
	 * @param string $value Color to sanitize.
	 * @param string $fallback Default color.
	 * @return string
	 */
	private static function sanitize_color( $value, $fallback ) {
		$color = sanitize_hex_color( sanitize_text_field( $value ) );
		return $color ? $color : $fallback;
	}

	/** Render one settings field.
	 *
	 * @param array $args Field arguments.
	 */
	public static function render_field( $args ) {
		$settings = self::get_all();
		$key      = sanitize_key( $args['key'] );
		$value    = $settings[ $key ];

		if ( in_array( $key, array( 'enabled', 'snowfall', 'product_snowfall', 'lights', 'lights_motion', 'ribbon_enabled', 'banner_enabled', 'countdown_enabled', 'exclude_account_flows', 'homepage_only', 'reduced_motion', 'logo_hat_mirror' ), true ) ) {
			printf( '<label><input type="checkbox" name="%1$s[%2$s]" value="1" %3$s /> %4$s</label>', esc_attr( JOLLYHAT_OPTION_KEY ), esc_attr( $key ), checked( 1, $value, false ), esc_html__( 'Enabled', 'jolly-hat-christmas-store-decor' ) );
			return;
		}

		$choices             = array(
			'snow_density' => array(
				'light'  => __( 'Light', 'jolly-hat-christmas-store-decor' ),
				'normal' => __( 'Normal', 'jolly-hat-christmas-store-decor' ),
				'heavy'  => __( 'Heavy', 'jolly-hat-christmas-store-decor' ),
			),
			'snow_speed'   => array(
				'slow'   => __( 'Slow', 'jolly-hat-christmas-store-decor' ),
				'normal' => __( 'Normal', 'jolly-hat-christmas-store-decor' ),
				'fast'   => __( 'Fast', 'jolly-hat-christmas-store-decor' ),
			),
			'lights_style' => array(
				'warm'       => __( 'Warm white', 'jolly-hat-christmas-store-decor' ),
				'multicolor' => __( 'Multicolor', 'jolly-hat-christmas-store-decor' ),
				'ice'        => __( 'Ice blue', 'jolly-hat-christmas-store-decor' ),
			),
		);
		$choices['logo_hat'] = array(
			'none'   => __( 'None', 'jolly-hat-christmas-store-decor' ),
			'santa'  => __( 'Santa hat', 'jolly-hat-christmas-store-decor' ),
			'green'  => __( 'Green festive hat', 'jolly-hat-christmas-store-decor' ),
			'grinch' => __( 'Festive wreath frame', 'jolly-hat-christmas-store-decor' ),
		);
		if ( isset( $choices[ $key ] ) ) {
			printf( '<select name="%1$s[%2$s]">', esc_attr( JOLLYHAT_OPTION_KEY ), esc_attr( $key ) );
			foreach ( $choices[ $key ] as $choice => $label ) {
				printf( '<option value="%1$s" %2$s>%3$s</option>', esc_attr( $choice ), selected( $value, $choice, false ), esc_html( $label ) );
			}
			echo '</select>';
			return;
		}

		if ( 'theme' === $key ) {
			printf( '<select name="%1$s[%2$s]">', esc_attr( JOLLYHAT_OPTION_KEY ), esc_attr( $key ) );
			foreach ( self::themes() as $theme_key => $theme ) {
				printf( '<option value="%1$s" %2$s>%3$s</option>', esc_attr( $theme_key ), selected( $value, $theme_key, false ), esc_html( $theme['label'] ) );
			}
			echo '</select>';
			return;
		}

		$type = in_array( $key, array( 'countdown_date', 'start_date', 'end_date' ), true ) ? 'date' : 'text';
		if ( in_array( $key, array( 'logo_hat_size', 'logo_hat_x', 'logo_hat_y', 'logo_hat_opacity', 'logo_hat_rotation' ), true ) ) {
			$min = 'logo_hat_size' === $key ? 15 : ( 'logo_hat_opacity' === $key ? 0 : ( 'logo_hat_rotation' === $key ? -90 : -100 ) );
			$max = 'logo_hat_rotation' === $key ? 90 : 100;
			printf( '<input type="number" name="%1$s[%2$s]" value="%3$s" min="%4$s" max="%5$s" step="1" />', esc_attr( JOLLYHAT_OPTION_KEY ), esc_attr( $key ), esc_attr( $value ), esc_attr( $min ), esc_attr( $max ) );
			return;
		}
		if ( in_array( $key, array( 'primary_color', 'secondary_color', 'ribbon_text_color' ), true ) ) {
			$type = 'color';
		}
		printf( '<input class="regular-text" type="%1$s" name="%2$s[%3$s]" value="%4$s" />', esc_attr( $type ), esc_attr( JOLLYHAT_OPTION_KEY ), esc_attr( $key ), esc_attr( $value ) );
		if ( 'logo_selector' === $key ) {
			printf( '<p class="description">%s</p>', esc_html__( 'If the logo is not detected on the storefront, enter a CSS selector for your logo image.', 'jolly-hat-christmas-store-decor' ) );
		}
	}

	/** Render the WooCommerce settings page. */
	public static function render_page() {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			return;
		}
		?>
		<div class="wrap csd-admin-page">
			<div class="csd-admin-hero">
				<div>
					<span class="csd-admin-kicker"><?php echo esc_html__( 'WooCommerce seasonal design', 'jolly-hat-christmas-store-decor' ); ?></span>
					<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
					<p><?php echo esc_html__( 'Create a polished Christmas storefront in minutes, with performance and accessibility controls built in.', 'jolly-hat-christmas-store-decor' ); ?></p>
				</div>
				<div class="csd-admin-hero-mark" aria-hidden="true">✦</div>
			</div>
			<p class="csd-admin-preview-link"><a class="button" href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html__( 'Preview storefront', 'jolly-hat-christmas-store-decor' ); ?></a></p>
			<p><a href="<?php echo esc_url( 'https://multisys.gr/plugins' ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'multisys plugins', 'jolly-hat-christmas-store-decor' ); ?></a></p>
			<section class="csd-admin-card" aria-label="<?php esc_attr_e( 'Live preview', 'jolly-hat-christmas-store-decor' ); ?>"><h2><?php esc_html_e( 'Live preview', 'jolly-hat-christmas-store-decor' ); ?></h2><p><?php esc_html_e( 'Changes appear here before saving.', 'jolly-hat-christmas-store-decor' ); ?></p><div class="csd-preview" id="csd-live-preview"><div class="csd-preview-lights"></div><span class="csd-preview-ribbon"></span><div class="csd-preview-snow" aria-hidden="true">&#10052; &#183; &#10052; &#183; &#10052; &#183; &#10052;</div><strong><?php esc_html_e( 'Your festive storefront', 'jolly-hat-christmas-store-decor' ); ?></strong><p class="csd-preview-banner"></p></div></section>
			<?php settings_errors( JOLLYHAT_OPTION_KEY ); ?>
			<form method="post" action="options.php">
				<?php
				settings_fields( 'jollyhat_settings_group' );
				self::render_sections();
				submit_button();
				?>
			</form>
		</div>
		<?php
	}

	/** Render the settings sections and logo preview. */
	private static function render_sections() {
		$sections = array(
			'csd_appearance' => array(
				'title'  => __( 'Appearance', 'jolly-hat-christmas-store-decor' ),
				'fields' => array( 'theme', 'primary_color', 'secondary_color', 'banner_enabled', 'banner_text', 'ribbon_enabled', 'ribbon_text', 'ribbon_text_color' ),
			),
			'csd_effects'    => array(
				'title'  => __( 'Seasonal effects', 'jolly-hat-christmas-store-decor' ),
				'fields' => array( 'enabled', 'snowfall', 'snow_density', 'snow_speed', 'product_snowfall', 'lights', 'lights_style', 'lights_motion', 'countdown_enabled', 'countdown_date' ),
			),
			'csd_logo'       => array(
				'title'  => __( 'Logo decoration', 'jolly-hat-christmas-store-decor' ),
				'fields' => array( 'logo_hat', 'logo_selector', 'logo_hat_size', 'logo_hat_x', 'logo_hat_y', 'logo_hat_opacity', 'logo_hat_mirror', 'logo_hat_rotation' ),
			),
			'csd_display'    => array(
				'title'  => __( 'Display rules', 'jolly-hat-christmas-store-decor' ),
				'fields' => array( 'start_date', 'end_date', 'homepage_only', 'exclude_account_flows', 'reduced_motion' ),
			),
		);

		foreach ( $sections as $section_key => $section ) {
			echo '<section class="csd-admin-card">';
			printf( '<h2>%s</h2>', esc_html( $section['title'] ) );
			if ( 'csd_logo' === $section_key ) {
				echo '<div class="csd-logo-layout">';
				$logo_id = (int) get_theme_mod( 'custom_logo' );
				$logo    = $logo_id ? wp_get_attachment_image(
					$logo_id,
					'full',
					false,
					array(
						'id'  => 'csd-logo-preview-image',
						'alt' => __( 'Current site logo', 'jolly-hat-christmas-store-decor' ),
					)
				) : '';
				echo '<div class="csd-logo-preview-panel"><h3>' . esc_html__( 'Logo live preview', 'jolly-hat-christmas-store-decor' ) . '</h3>';
				echo '<p>' . esc_html__( 'Changes are visible to visitors only after saving.', 'jolly-hat-christmas-store-decor' ) . '</p>';
				if ( $logo ) {
					echo '<div class="csd-logo-preview-stage"><span class="csd-logo-preview-host">' . $logo . '<span id="csd-logo-preview-hat" aria-hidden="true"></span></span></div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image escapes generated markup.
				} else {
					echo '<p>' . esc_html__( 'Add a site logo in Appearance → Customize → Site Identity to preview this decoration.', 'jolly-hat-christmas-store-decor' ) . '</p>';
				}
				echo '</div>';
				echo '<div class="csd-logo-controls">';
			}
			foreach ( $section['fields'] as $key ) {
				$field = array( 'key' => $key );
				printf( '<div class="csd-admin-field"><div class="csd-admin-field-label">%s</div><div class="csd-admin-field-control">', esc_html( self::field_label( $key ) ) );
				self::render_field( $field );
				echo '</div></div>';
			}
			if ( 'csd_logo' === $section_key ) {
				echo '</div></div>';
			}
			echo '</section>';
		}
	}

	/** Return the translated label for a field.
	 *
	 * @param string $key Field key.
	 * @return string
	 */
	private static function field_label( $key ) {
		$labels = array(
			'logo_hat'              => __( 'Logo hat style', 'jolly-hat-christmas-store-decor' ),
			'logo_selector'         => __( 'Logo CSS selector', 'jolly-hat-christmas-store-decor' ),
			'logo_hat_size'         => __( 'Hat size (% of logo width)', 'jolly-hat-christmas-store-decor' ),
			'logo_hat_x'            => __( 'Horizontal offset (% of logo width)', 'jolly-hat-christmas-store-decor' ),
			'logo_hat_y'            => __( 'Vertical offset (% of logo height)', 'jolly-hat-christmas-store-decor' ),
			'logo_hat_opacity'      => __( 'Decoration opacity (%)', 'jolly-hat-christmas-store-decor' ),
			'logo_hat_mirror'       => __( 'Mirror decoration horizontally', 'jolly-hat-christmas-store-decor' ),
			'logo_hat_rotation'     => __( 'Decoration angle (degrees)', 'jolly-hat-christmas-store-decor' ),
			'snow_density'          => __( 'Snow density', 'jolly-hat-christmas-store-decor' ),
			'snow_speed'            => __( 'Snow speed', 'jolly-hat-christmas-store-decor' ),
			'lights_style'          => __( 'Lights color', 'jolly-hat-christmas-store-decor' ),
			'lights_motion'         => __( 'Twinkling lights', 'jolly-hat-christmas-store-decor' ),
			'ribbon_enabled'        => __( 'Show festive ribbon', 'jolly-hat-christmas-store-decor' ),
			'ribbon_text'           => __( 'Ribbon message', 'jolly-hat-christmas-store-decor' ),
			'ribbon_text_color'     => __( 'Ribbon text color', 'jolly-hat-christmas-store-decor' ),
			'enabled'               => __( 'Enable decorations', 'jolly-hat-christmas-store-decor' ),
			'theme'                 => __( 'Theme preset', 'jolly-hat-christmas-store-decor' ),
			'primary_color'         => __( 'Primary color', 'jolly-hat-christmas-store-decor' ),
			'secondary_color'       => __( 'Secondary color', 'jolly-hat-christmas-store-decor' ),
			'banner_enabled'        => __( 'Show banner', 'jolly-hat-christmas-store-decor' ),
			'banner_text'           => __( 'Banner text', 'jolly-hat-christmas-store-decor' ),
			'snowfall'              => __( 'Snowfall', 'jolly-hat-christmas-store-decor' ),
			'product_snowfall'      => __( 'Snowfall on product images', 'jolly-hat-christmas-store-decor' ),
			'lights'                => __( 'Christmas lights', 'jolly-hat-christmas-store-decor' ),
			'countdown_enabled'     => __( 'Show Christmas countdown', 'jolly-hat-christmas-store-decor' ),
			'countdown_date'        => __( 'Countdown target date', 'jolly-hat-christmas-store-decor' ),
			'start_date'            => __( 'Start date', 'jolly-hat-christmas-store-decor' ),
			'end_date'              => __( 'End date', 'jolly-hat-christmas-store-decor' ),
			'homepage_only'         => __( 'Homepage only', 'jolly-hat-christmas-store-decor' ),
			'exclude_account_flows' => __( 'Protect checkout flows', 'jolly-hat-christmas-store-decor' ),
			'reduced_motion'        => __( 'Reduce animations', 'jolly-hat-christmas-store-decor' ),
		);
		return isset( $labels[ $key ] ) ? $labels[ $key ] : $key;
	}
}

