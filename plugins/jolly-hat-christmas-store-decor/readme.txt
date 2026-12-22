=== Jolly Hat – Christmas Store Decor ===
Contributors: multisys
Tags: woocommerce, christmas, snow, seasonal, decorations
Requires at least: 5.8
Tested up to: 7.2
Requires PHP: 7.4
Requires Plugins: woocommerce
Stable tag: 1.9.6
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Lightweight, optional Christmas decorations for WooCommerce storefronts.

== Description ==

Adds local, optional Christmas decorations without external services, tracking, or remote assets. Cart, checkout, and My Account are excluded by default to protect critical customer flows.

Choose a theme and adjust seasonal effects from **WooCommerce > Jolly Hat – Christmas Store Decor**. Available features include snowfall, optional frost and snowfall on product images, lights, a festive ribbon, a countdown, and logo decorations. Preview logo decoration adjustments in the settings before saving them.

You can schedule decorations by date, limit them to the homepage, adjust colors, and reduce animation. Logo decorations can be resized, repositioned, rotated, mirrored, and made more transparent.

== Installation ==

1. Install and activate WooCommerce 6.0 or later.
2. Upload and activate the plugin through the WordPress Plugins screen.
3. Open **WooCommerce > Jolly Hat – Christmas Store Decor**, choose your settings, and save.
4. Check the storefront with your active theme and adjust the decoration settings as needed.

If you are switching from an earlier Christmas Glow or Christmas Site Decorator release, deactivate it before activating Jolly Hat. Existing settings are copied on activation. Back up your settings before deleting the previous plugin.

== Frequently Asked Questions ==

= Does the plugin require an account? =

No account is required to use the plugin.

= Can I keep decorations away from checkout? =

Yes. The cart, checkout, and My Account exclusion is enabled by default and can be changed in the settings.

= Can I choose when decorations appear? =

Yes. Set a start and end date in the plugin settings, or enable and disable decorations manually.

= Will the logo decoration fit every theme automatically? =

Logo markup and available header space vary by theme. Use the preview and placement controls, then check the result on desktop and mobile.

== Compatibility ==

Requires WooCommerce 6.0 or newer. Decorations depend on theme markup and should be tested with the active theme. The plugin does not modify orders, products, checkout, or customer data.

== Privacy ==

This plugin does not collect, transmit, or store personal data and does not make external network requests.

== Support ==

For assistance, contact multisys at info@multisys.gr. Please report suspected security vulnerabilities privately to this address and avoid including passwords or customer data.

== Changelog ==

= Unreleased =
* Fix: logo hat not displayed on themes with non-standard logo markup (Kadence, Astra and others); new optional logo selector setting.

= 1.9.6 =
* Renamed the plugin to Jolly Hat – Christmas Store Decor and aligned the translation domain and package slug.
* Preserved previous settings during the transition and tested with WordPress 7.2.

= 1.9.4 =
* Added a private contact for support and security reports.

= 1.9.3 =
* Added the multisys author and plugin information link in the administration area.

= 1.9.2 =
* Improved the previous-version compatibility check.

= 1.9.1 =
* Aligned the plugin name and improved compatibility checks for the previous demo release.

= 1.9.0 =
* Renamed the plugin to Christmas Glow and updated translations and WooCommerce compatibility metadata.

= 1.8.5 =
* Added the tested WordPress version to the plugin readme.

= 1.8.4 =
* Added Greek translations and localized the remaining controls and countdown labels.

= 1.8.3 =
* Improved installation and feature documentation.

= 1.8.2 =
* Aligned WooCommerce settings permissions and improved release packaging and coding standards.

= 1.8.0 =
* Replaced the third-party-inspired logo frame with an original festive wreath design.

= 1.6.2 =
* Replaced the lights strip with individual decorative bulbs and optional staggered twinkling.

= 1.6.1 =
* Improved settings validation, reduced-motion handling and countdown behavior.
* Fixed settings tests so they execute outside WordPress.

= 1.6.0 =
* Added snow and lights controls, seasonal ribbon, new themes and an admin preview.

= 1.4.1 =
* Restored WooCommerce product-image pointer zoom compatibility and added the visible product frame.

= 1.4.0 =
* Replaced product-image canvas animation with a lightweight CSS snow layer to prevent image repaint or flashing.

= 1.3.1 =
* Restricted frost to the product-image corners so the product image keeps its original brightness.

= 1.3.0 =
* Added visible frosted-glass snow accumulation in the product-image corners and edges.

= 1.2.2 =
* Tuned product-image snowfall for clear product visibility with a lighter, more natural overlay.

= 1.2.1 =
* Improved product-image snowfall sizing after lazy image loading and responsive layout changes.
* Removed the bright inner glow so snow remains clearly visible without making the image flash.

= 0.1.0 =
* Initial production foundation.

= 0.1.1 =
* Added production validation, HPOS declaration, checkout exclusions, countdown, and validated theme colors.

= 0.1.2 =
* Added automated settings contract tests and release validation integration.

= 0.1.3 =
* Fixed release packaging so generated ZIP files and build artifacts are excluded.

= 0.1.4 =
* Added safe activation guard for missing or unsupported WooCommerce versions.

= 0.1.5 =
* Excluded development tests and diagnostics from production ZIP packages.

= 0.1.6 =
* Added optional homepage-only display scope.

= 0.1.7 =
* Added translation template for WordPress localization workflows.

= 0.1.8 =
* Added WordPress Coding Standards configuration for review and CI workflows.

= 0.1.9 =
* Added reproducible Composer tooling for PHPCS and WordPress Coding Standards.

= 0.1.10 =
* Added CI workflow for PHP matrix, Composer validation, syntax checks, and coding standards.

= 1.0.0 =
* Completed the WooCommerce MVP with three theme presets and custom color mode.

= 1.1.0 =
* Added production admin experience and responsive premium storefront styling.

= 1.1.1 =
* Added direct storefront preview from the WooCommerce settings screen.

= 1.2.0 =
* Added optional snowfall and premium frosted frame overlay inside WooCommerce product images.

