<?php
/**
 * Plugin Name:       Scaboo for WooCommerce
 * Plugin URI:        https://scaboo.com/integrazioni/siti-web/woocommerce
 * Description:       Connect your WooCommerce store to Scaboo and sell its products on marketplaces and price comparison sites, or bring supplier catalogues into your store. Shows the connection status and lets you revoke Scaboo's access.
 * Version:           1.1.0
 * Requires at least: 6.2
 * Requires PHP:      7.4
 * Requires Plugins:  woocommerce
 * Author:            Scaboo S.r.l.
 * Author URI:        https://scaboo.com
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       scaboo-for-woocommerce
 * WC requires at least: 7.0
 * WC tested up to:   11.3
 *
 * @package Scaboo_For_WooCommerce
 */

defined( 'ABSPATH' ) || exit;

define( 'SCABOO_WC_VERSION', '1.1.0' );
define( 'SCABOO_WC_FILE', __FILE__ );

require_once __DIR__ . '/includes/class-scaboo-wc-connection.php';
require_once __DIR__ . '/includes/class-scaboo-wc-admin.php';

// Compatible with WooCommerce order tables (HPOS): the plugin never reads or writes orders.
add_action(
	'before_woocommerce_init',
	function () {
		if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', SCABOO_WC_FILE, true );
		}
	}
);

add_action(
	'plugins_loaded',
	function () {
		if ( is_admin() ) {
			new Scaboo_WC_Admin( new Scaboo_WC_Connection() );
		}
	}
);
