<?php
/**
 * Admin actions
 *
 * @package WooCommerce_Domination\Admin
 */

defined( 'ABSPATH' ) || exit;

class WC_Domination_Admin {

	public function __construct() {
		add_action( 'admin_menu', array( $this, 'admin_menu' ), 999 );
		add_filter( 'custom_menu_order', '__return_true' );
		add_filter( 'menu_order', array( $this, 'menu_order' ), 999 );

		add_filter( 'woocommerce_register_post_type_shop_order', array( $this, 'custom_post_type_shop_order' ) );
		add_filter( 'woocommerce_register_post_type_shop_coupon', array( $this, 'custom_post_type_shop_coupon' ) );

		add_action( 'admin_head', array( $this, 'menu_highlight' ), 999 );
	}

	public function admin_menu() {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			return;
		}

		global $menu;

		// Remove WC's Analytics top-level entry so ours replaces it cleanly.
		remove_menu_page( WC_Domination::ANALYTICS_MENU_SLUG );

		$menu[] = array( '', 'read', 'separator-wc-domination1', '', 'wp-not-current-submenu wp-menu-separator' );
		$menu[] = array( '', 'read', 'separator-wc-domination2', '', 'wp-not-current-submenu wp-menu-separator' );

		$orders_menu_name = _x( 'Orders', 'Admin menu name', 'woocommerce-domination' );
		$order_count      = (int) wc_processing_order_count();

		if ( $order_count > 0 ) {
			$orders_menu_name .= ' <span class="awaiting-mod update-plugins count-' . $order_count . '"><span class="processing-count">' . number_format_i18n( $order_count ) . '</span></span>';
		}

		// The Orders slug already contains the rendered URL form (it has `?`), so WP
		// uses it as-is for the href. Passing a callback here would make WP register a
		// hook → has_action() true → menu-header.php would prepend `admin.php?page=`,
		// producing a doubly-prefixed broken URL. Leave the callback empty.
		add_menu_page(
			$orders_menu_name,
			$orders_menu_name,
			'manage_woocommerce',
			WC_Domination::orders_menu_slug(),
			'',
			'dashicons-list-view'
		);

		// For the wc-admin slugs (no `?` in them), a non-empty callback is required so
		// add_menu_page calls add_action() — without it, has_action() is false and
		// menu-header.php skips the `admin.php?page=` prefix, breaking the href. The
		// callback never fires: admin.php routes by $_GET['page'] (which is `wc-admin`,
		// not our full slug), dispatching to WooCommerce's own hook.
		add_menu_page(
			__( 'Analytics', 'woocommerce-domination' ),
			__( 'Analytics', 'woocommerce-domination' ),
			'view_woocommerce_reports',
			WC_Domination::ANALYTICS_MENU_SLUG,
			'__return_false',
			'dashicons-chart-area'
		);

		add_menu_page(
			__( 'Customers', 'woocommerce-domination' ),
			__( 'Customers', 'woocommerce-domination' ),
			'manage_woocommerce',
			WC_Domination::CUSTOMERS_MENU_SLUG,
			'__return_false',
			'dashicons-groups'
		);
	}

	// Under HPOS, leave show_in_menu alone: wc_get_order_types('admin-menu') filters
	// by show_in_menu === 'woocommerce' (see wc-order-functions.php), so flipping it
	// to false would remove shop_order from that list and skip WC's wc-orders submenu
	// registration entirely — breaking admin.php?page=wc-orders.
	public function custom_post_type_shop_order( $args ) {
		if ( WC_Domination::is_hpos_enabled() ) {
			return $args;
		}
		$args['show_in_menu'] = false;
		return $args;
	}

	public function custom_post_type_shop_coupon( $args ) {
		$args['show_in_menu'] = true;
		$args['menu_icon']    = 'dashicons-tag';
		return $args;
	}

	public function menu_highlight() {
		global $parent_file, $submenu_file, $post_type, $menu, $_wp_real_parent_file;

		if ( isset( $post_type ) && in_array( $post_type, array( 'shop_order', 'shop_coupon' ), true ) ) {
			$submenu_file = 'edit.php?post_type=' . $post_type;
			$parent_file  = 'edit.php?post_type=' . $post_type;
			return;
		}

		// WC registers wc-orders as a submenu of `woocommerce`, so menu-header.php's
		// get_admin_page_parent() forces $parent_file = 'woocommerce' — overriding any
		// direct assignment. Workaround: inject a phantom top-level $menu entry whose
		// slug matches $plugin_page so get_admin_page_parent's first $menu loop matches
		// (and returns) before reaching the $submenu fallback, plus a _wp_real_parent_file
		// alias that remaps it to our visible top-level Orders slug. Cap `do_not_allow`
		// keeps the phantom from rendering.
		if ( isset( $GLOBALS['plugin_page'] ) && WC_Domination::HPOS_ORDERS_PAGE === $GLOBALS['plugin_page'] ) {
			$menu[]                                                 = array( '', 'do_not_allow', WC_Domination::HPOS_ORDERS_PAGE, '', '' );
			$_wp_real_parent_file[ WC_Domination::HPOS_ORDERS_PAGE ] = WC_Domination::orders_menu_slug();
		}
	}

	public function menu_order( $menu_order ) {
		global $submenu;

		// Pin WooCommerce parent (0) and Settings (1) to the top of WooCommerce's submenu.
		if ( isset( $submenu['woocommerce'] ) ) {
			$submenu_items = array();
			$position      = 2;
			foreach ( $submenu['woocommerce'] as $items ) {
				if ( in_array( 'wc-settings', $items, true ) ) {
					$submenu_items[1] = $items;
				} elseif ( in_array( 'woocommerce', $items, true ) ) {
					$submenu_items[0] = $items;
				} else {
					$submenu_items[ $position++ ] = $items;
				}
			}
			ksort( $submenu_items );
			$submenu['woocommerce'] = array_values( $submenu_items );
		}

		$desired = array(
			'index.php',
			'separator1',
			WC_Domination::orders_menu_slug(),
			WC_Domination::ANALYTICS_MENU_SLUG,
			WC_Domination::CUSTOMERS_MENU_SLUG,
			'separator-wc-domination1',
			'edit.php?post_type=product',
			'edit.php?post_type=shop_coupon',
			'separator-wc-domination2',
			'edit.php?post_type=page',
			'upload.php',
			'edit.php',
			'edit-comments.php',
		);

		$ordered = array();
		foreach ( $desired as $slug ) {
			if ( in_array( $slug, $menu_order, true ) ) {
				$ordered[] = $slug;
			}
		}
		foreach ( $menu_order as $slug ) {
			if ( ! in_array( $slug, $ordered, true ) ) {
				$ordered[] = $slug;
			}
		}

		return $ordered;
	}
}

new WC_Domination_Admin();
