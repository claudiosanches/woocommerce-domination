<?php
/**
 * Admin bar actions
 *
 * @package WooCommerce_Domination\Admin_Bar
 */

defined( 'ABSPATH' ) || exit;

class WC_Domination_Admin_Bar {

	public function __construct() {
		add_action( 'admin_bar_menu', array( $this, 'admin_bar' ), 50 );
	}

	/**
	 * @param WP_Admin_Bar $wp_admin_bar
	 */
	public function admin_bar( $wp_admin_bar ) {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			return;
		}

		$order_count       = (int) wc_processing_order_count();
		$order_menu_title  = __( 'Orders', 'woocommerce-domination' );
		$orders_menu_count = '<span class="ab-icon dashicons-list-view"></span><span class="ab-label awaiting-mod pending-count count-' . $order_count . '">' . number_format_i18n( $order_count ) . '</span>';

		if ( $order_count > 0 ) {
			/* translators: %d: amount of orders */
			$order_menu_title = sprintf( _n( '%d order pending', '%d orders pending', $order_count, 'woocommerce-domination' ), $order_count );
		}

		$wp_admin_bar->add_node(
			array(
				'id'    => 'wc-orders',
				'title' => $orders_menu_count,
				'meta'  => array( 'title' => $order_menu_title ),
				'href'  => WC_Domination::orders_admin_url(),
			)
		);

		$wp_admin_bar->add_node(
			array(
				'id'    => 'wc-reports',
				'title' => '<span class="ab-icon dashicons-chart-area"></span><span class="ab-label">' . esc_html__( 'Analytics', 'woocommerce-domination' ) . '</span>',
				'meta'  => array( 'title' => esc_attr__( 'View analytics', 'woocommerce-domination' ) ),
				'href'  => admin_url( 'admin.php?page=' . WC_Domination::ANALYTICS_MENU_SLUG ),
			)
		);

		if ( ! is_admin() ) {
			$wp_admin_bar->add_node(
				array(
					'id'     => 'wc-customers-list',
					'parent' => 'site-name',
					'title'  => __( 'Customers', 'woocommerce-domination' ),
					'href'   => admin_url( 'admin.php?page=' . WC_Domination::CUSTOMERS_MENU_SLUG ),
				)
			);
		}
	}
}

new WC_Domination_Admin_Bar();
