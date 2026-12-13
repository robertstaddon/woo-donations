<?php
/**
 * Plugin Name: Woo Donations
 * Description: Replaces WooCommerce shop language with donation language and removes shop-only cart and product presentation for sites that use WooCommerce only for donations.
 * Version: 1.1.0
 * Author: Abundant Designs
 * Author URI: https://www.abundantdesigns.com
 * Requires at least: 6.5
 * Requires PHP: 7.4
 * Requires Plugins: woocommerce
 * Text Domain: woo-donations
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Update URI: https://manage.abundantdesigns.com/wp-json/update-server/woo-donations/
 *
 * @package WooDonations
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'WOO_DONATIONS_VERSION', '1.1.0' );
define( 'WOO_DONATIONS_FILE', __FILE__ );
define( 'WOO_DONATIONS_DIR', plugin_dir_path( __FILE__ ) );

/**
 * Declare compatibility with WooCommerce High-Performance Order Storage.
 */
function woo_donations_declare_compatibility(): void {
	if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', WOO_DONATIONS_FILE, true );
	}
}
add_action( 'before_woocommerce_init', 'woo_donations_declare_compatibility' );

/**
 * Show an admin notice when WooCommerce is not active.
 */
function woo_donations_missing_woocommerce_notice(): void {
	if ( ! current_user_can( 'activate_plugins' ) ) {
		return;
	}

	echo '<div class="notice notice-error"><p>';
	echo esc_html__( 'Woo Donations requires WooCommerce to be installed and active.', 'woo-donations' );
	echo '</p></div>';
}

/**
 * Load donation wording and presentation changes when WooCommerce is available.
 */
function woo_donations_boot(): void {
	if ( ! class_exists( 'WooCommerce' ) ) {
		add_action( 'admin_notices', 'woo_donations_missing_woocommerce_notice' );
		return;
	}

	require_once WOO_DONATIONS_DIR . 'includes/class-woo-donations.php';
	Woo_Donations::init();
}
add_action( 'plugins_loaded', 'woo_donations_boot', 20 );
