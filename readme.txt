=== DOMINATION! Let WooCommerce take control of your dashboard ===
Contributors: claudiosanches
Donate link: https://claudiosanches.com/doacoes/
Tags: woocommerce, admin, hpos
Requires at least: 6.5
Tested up to: 6.8
Requires PHP: 7.4
WC requires at least: 8.2
WC tested up to: 9.8
Stable tag: 2.0.0
License: GPLv3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.html

Allows WooCommerce to take control of your WordPress admin.

== Description ==

This plugin puts WooCommerce first in the WordPress admin: it surfaces Orders, Analytics, Customers, Products and Coupons as top-level menu items and adds matching shortcuts to the admin bar.

The plugin is fully compatible with WooCommerce **High-Performance Order Storage (HPOS / Custom Order Tables)** and links the Analytics / Customers menus into the modern WooCommerce Admin (`wc-admin`) screens.

= Contribute =

You can contribute to the source code on our [GitHub](https://github.com/claudiosanches/woocommerce-domination) page.

== Installation ==

* Upload plugin files to your plugins folder, or install using WordPress' built-in Add New Plugin installer;
* Activate the plugin.

== Screenshots ==

1. WordPress admin.

== Changelog ==

= 2.0.0 - 2026-05-10 =

* Declared compatibility with WooCommerce High-Performance Order Storage (HPOS / Custom Order Tables).
* Orders menu and admin-bar links now switch automatically between the HPOS screen (`admin.php?page=wc-orders`) and the legacy CPT screen.
* Replaced the legacy WooCommerce Reports page with a top-level **Analytics** entry that links into `wc-admin`.
* Replaced the deprecated `WC_Report_Customer_List` page with a top-level **Customers** entry linking into the `wc-admin` Customers screen.
* Removed dependency on the private `WC_Admin_Menus` class.
* Added HPOS-aware menu highlighting (handles `admin.php?page=wc-orders`).
* Menu reordering now merges with the existing menu instead of replacing it, preserving items added by other plugins (Analytics, Marketing, etc.).
* Enabled `custom_menu_order` (fixes a long-standing bug where the `menu_order` filter was a no-op).
* Raised minimum WooCommerce version to 8.2 and minimum PHP version to 7.4.
* Updated capability checks, admin notice markup, and broken `wordpress.org/extend/plugins/...` link.
* Fixed mismatched `<h1>...</h2>` tag and "active" / "activate" typo.

= 1.2.0 - 2019/09/20 =

* Changed plugin's name from "WooCommerce Domination" to "DOMINATION! Let WooCommerce take control of your dashboard".

= 1.1.6 - 2018/05/11 =

* Fixed plugin text domain.

= 1.1.5 - 2018/05/11 =

* Confirmed support for any version of WooCommerce 3.x (including 3.4).

= 1.1.4 - 2015/08/18 =

* Confirmed support for WooCommerce 2.4
* Fixed plugin load.

= 1.1.3 - 2015/02/17 =

* Added support to WooCommerce 2.3.

= 1.1.2 - 2014/10/11 =

* Prevent errors when trying to re-order the menu items.

= 1.1.1 - 2014/09/17 =

* Fixed the menu.css path.
* Load the menu.css in WordPress admin.

= 1.1.0 - 2014/09/11 =

* Fixed WooCommerce 2.2 support.
* Improved the customers page.

= 1.0.0 =

* Initial Release.

== Upgrade Notice ==

= 2.0.0 =

Major update: declares HPOS compatibility, replaces the removed legacy Reports / Customers pages with WooCommerce Analytics links, fixes long-standing menu-reorder bugs, and raises requirements to WooCommerce 8.2+ / PHP 7.4+.
