<?php
/**
 * Plugin's main class
 *
 * @package WooCommerce_Domination
 */

defined( 'ABSPATH' ) || exit;

class WC_Domination {

	const MIN_WC_VERSION = '8.2';

	// WC's HPOS Orders page slug — used in the rendered URL (admin.php?page=wc-orders)
	// and as the matching key for menu_highlight()'s parent_file workaround.
	const HPOS_ORDERS_PAGE = 'wc-orders';

	// WooCommerce Admin (wc-admin) registers Analytics with this exact menu slug,
	// without the `admin.php?page=` prefix. Matching it lets remove_menu_page()
	// find WC's entry and lets menu_order() reference the same identifier.
	const ANALYTICS_MENU_SLUG = 'wc-admin&path=/analytics/overview';
	const CUSTOMERS_MENU_SLUG = 'wc-admin&path=/customers';

	public static function init() {
		add_action( 'init', array( __CLASS__, 'load_plugin_textdomain' ) );

		if ( ! defined( 'WC_VERSION' ) || version_compare( WC_VERSION, self::MIN_WC_VERSION, '<' ) ) {
			add_action( 'admin_notices', array( __CLASS__, 'woocommerce_missing_notice' ) );
			return;
		}

		self::includes();

		if ( is_admin() && ( ! defined( 'DOING_AJAX' ) || ! DOING_AJAX ) ) {
			self::admin_includes();
		}

		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue_scripts' ), 999 );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue_scripts' ), 999 );
	}

	public static function load_plugin_textdomain() {
		load_plugin_textdomain( 'woocommerce-domination', false, dirname( plugin_basename( WC_DOMINATION_PLUGIN_FILE ) ) . '/languages/' );
	}

	private static function includes() {
		include_once dirname( __FILE__ ) . '/class-wc-domination-admin-bar.php';
	}

	private static function admin_includes() {
		include_once dirname( __FILE__ ) . '/admin/class-wc-domination-admin.php';
	}

	public static function enqueue_scripts() {
		wp_enqueue_style( 'woocommerce-domination-menus', plugins_url( 'assets/css/menus.css', WC_DOMINATION_PLUGIN_FILE ), array(), WC_DOMINATION_VERSION );
	}

	public static function woocommerce_missing_notice() {
		$message = sprintf(
			/* translators: 1: WooCommerce link, 2: required version */
			__( 'You must install and activate %1$s %2$s or later for DOMINATION! to work.', 'woocommerce-domination' ),
			'<a href="https://wordpress.org/plugins/woocommerce/">' . esc_html__( 'WooCommerce', 'woocommerce-domination' ) . '</a>',
			esc_html( self::MIN_WC_VERSION )
		);

		echo '<div class="notice notice-error"><p><strong>' . esc_html__( 'DOMINATION! is inactive.', 'woocommerce-domination' ) . '</strong> ' . wp_kses_post( $message ) . '</p></div>';
	}

	public static function is_hpos_enabled() {
		static $enabled = null;
		if ( null === $enabled ) {
			$enabled = \Automattic\WooCommerce\Utilities\OrderUtil::custom_orders_table_usage_is_enabled();
		}
		return $enabled;
	}

	public static function orders_admin_url() {
		return admin_url( self::orders_menu_slug() );
	}

	// WordPress treats menu slugs that contain `?` as direct URLs, so the HPOS
	// form `admin.php?page=wc-orders` works as both menu identifier and link.
	public static function orders_menu_slug() {
		return self::is_hpos_enabled() ? 'admin.php?page=' . self::HPOS_ORDERS_PAGE : 'edit.php?post_type=shop_order';
	}
}
