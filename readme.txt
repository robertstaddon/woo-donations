=== Woo Donations ===
Contributors: abundantdesigns
Tags: woocommerce, donations, checkout
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Replaces WooCommerce shop language with donation language for sites that use WooCommerce only for donations.

== Description ==

Woo Donations changes WooCommerce shop wording to donation wording. It is meant for sites that use WooCommerce only to accept donations.

The plugin stores its replacements in PHP and applies them through domain-specific translation filters. It does not query the database, save options, or load frontend scripts or styles.

WooCommerce Subscriptions labels such as Last Order Date and Related Orders become donation labels when that plugin is active. The WooCommerce Square place-order button becomes Donate.

Page titles, Name Your Price labels, Direct Checkout button text, account menu labels, and email subjects stay in those settings.

== Installation ==

1. Upload the plugin to `/wp-content/plugins/woocommerce-donations/`.
2. Activate Woo Donations.
3. Keep WooCommerce active.

== Frequently Asked Questions ==

= Does this plugin include an updater? =

No. Updates are provided by Abundant Updates using the plugin Update URI.

= Can a site change the replacement text? =

Yes. Use the `woo_donations_strings` filter.

== Changelog ==

= 1.0.0 =
* Initial release.
* Replace WooCommerce shop language with donation language using a static string map.
* Include WooCommerce Subscriptions and WooCommerce Square donation wording.
* Keep the checkout login link used when an account already exists for an email address.
