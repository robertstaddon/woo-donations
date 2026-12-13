=== Woo Donations ===
Contributors: abundantdesigns
Tags: woocommerce, donations, checkout
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Replaces WooCommerce shop language with donation language and removes shop-only cart and product presentation for sites that use WooCommerce only for donations.

== Description ==

Woo Donations changes WooCommerce shop wording to donation wording. It is meant for sites that use WooCommerce only to accept donations.

The plugin stores its replacements in PHP and applies them through domain-specific translation filters. It does not query the database, save options, or load frontend scripts or styles.

It also removes the Order Again button, related products, and cart item images.

WooCommerce Subscriptions labels such as Last Order Date and Related Orders become donation labels when that plugin is active. The WooCommerce Square place-order button becomes Donate.

Page titles, Name Your Price labels, Direct Checkout button text, account menu labels, and email subjects stay in those settings.

== Installation ==

1. Upload the plugin to `/wp-content/plugins/woo-donations/`.
2. Activate Woo Donations.
3. Keep WooCommerce active.

== Frequently Asked Questions ==

= Does this plugin include an updater? =

No. Updates are provided by Abundant Updates using the plugin Update URI.

= Can a site change the replacement text? =

Yes. Use the `woo_donations_strings` filter.

= Can a site keep Order Again, related products, or cart images? =

Yes. Return false from `woo_donations_remove_order_again`, `woo_donations_remove_related_products`, or `woo_donations_hide_cart_images`.

== Changelog ==

= 1.1.0 =
* Remove the Order Again button from order details.
* Remove related products from donation product pages.
* Hide cart and mini-cart item images.

= 1.0.0 =
* Initial release.
* Replace WooCommerce shop language with donation language using a static string map.
* Include WooCommerce Subscriptions and WooCommerce Square donation wording.
* Keep the checkout login link used when an account already exists for an email address.
