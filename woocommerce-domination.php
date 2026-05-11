<?php
/**
 * Plugin Name:          DOMINATION! Let WooCommerce take control of your dashboard
 * Plugin URI:           https://github.com/claudiosanches/woocommerce-domination
 * Description:          Allows WooCommerce to take control of your WordPress admin.
 * Author:               Claudio Sanches
 * Author URI:           https://claudiosanches.com
 * Version:              2.0.0
 * License:              GPL-3.0-or-later
 * License URI:          https://www.gnu.org/licenses/gpl-3.0.html
 * Text Domain:          woocommerce-domination
 * Domain Path:          /languages
 * Requires at least:    6.5
 * Requires PHP:         7.4
 * WC requires at least: 8.2
 * WC tested up to:      9.8
 *
 * DOMINATION! Let WooCommerce take control of your dashboard is free software:
 * you can redistribute it and/or modify it under the terms of the
 * GNU General Public License as published by the Free Software Foundation,
 * either version 3 of the License, or any later version.
 *
 * DOMINATION! Let WooCommerce take control of your dashboard is distributed in
 * the hope that it will be useful, but WITHOUT ANY WARRANTY; without even the
 * implied warranty of MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
 * See the GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with DOMINATION! Let WooCommerce take control of your dashboard.
 * If not, see <https://www.gnu.org/licenses/gpl-3.0.txt>.
 *
 * @package WooCommerce_Domination
 */

defined( 'ABSPATH' ) || exit;

define( 'WC_DOMINATION_VERSION', '2.0.0' );
define( 'WC_DOMINATION_PLUGIN_FILE', __FILE__ );

// Declare High-Performance Order Storage (HPOS / custom_order_tables) compatibility.
add_action(
	'before_woocommerce_init',
	function () {
		if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
		}
	}
);

if ( ! class_exists( 'WC_Domination' ) ) {
	include_once dirname( __FILE__ ) . '/includes/class-wc-domination.php';

	add_action( 'plugins_loaded', array( 'WC_Domination', 'init' ) );
}
