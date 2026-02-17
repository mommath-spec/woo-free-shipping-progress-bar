=== Free Shipping Progress Bar for WooCommerce ===
Contributors: krzysztofslonina
Tags: woocommerce, shipping, free shipping, cart, checkout
Requires at least: 6.0
Tested up to: 6.6
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A lightweight WooCommerce plugin that displays a progress bar in cart and checkout to show how much is left to unlock free shipping.

== Description ==

Free Shipping Progress Bar for WooCommerce adds a clear, conversion-friendly message to cart and checkout:
"Add X more to get free shipping."

When customers cross the configured threshold, the plugin switches to:
"You have free shipping!"

Features:

* Progress bar on cart and checkout pages.
* Configurable free shipping threshold.
* Customizable messages (with %amount% placeholder).
* Translation-ready strings and clean WordPress coding style.

Threshold is calculated against WooCommerce displayed subtotal (`WC()->cart->get_displayed_subtotal()`), so it follows your store tax display mode.

== Installation ==

1. Upload the `woo-free-shipping-progress-bar` folder to `/wp-content/plugins/`.
2. Activate the plugin through the **Plugins** screen in WordPress.
3. Go to **WooCommerce -> Free Shipping Progress**.
4. Set your free shipping threshold and messages.
5. Visit cart or checkout to see the progress bar.

== Frequently Asked Questions ==

= How is the remaining amount calculated? =

The plugin uses WooCommerce displayed subtotal from `WC()->cart->get_displayed_subtotal()`, then compares it with your configured threshold.

= Can I customize the text? =

Yes. You can customize both messages in plugin settings, including `%amount%` placeholder for remaining value.

= Does it work on both cart and checkout? =

Yes. The bar is rendered in both places via WooCommerce hooks.

== Screenshots ==

1. Progress bar on cart page before reaching free shipping threshold.
2. Success message and full bar after threshold is reached.
3. Admin settings page for threshold and messages.

== Changelog ==

= 1.0.0 =
* Initial release.
