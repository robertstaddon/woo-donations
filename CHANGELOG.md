# Changelog

All notable changes to Woo Donations are recorded here.

## 1.1.0 - 2026-12-12

- Remove the Order Again button from order details on donation sites.
- Remove related products from donation product pages.
- Hide cart and mini-cart item images.

## 1.0.0 - 2026-12-12

Initial release.

- Replace WooCommerce shop language with donation language using a static string map.
- Apply replacements through domain-specific gettext filters for WooCommerce, WooCommerce Subscriptions, and WooCommerce Square.
- Change cart, checkout, order, account, and email wording to donation wording.
- Include plural add-to-cart notices and the empty-cart message used by the cart block.
- Keep the checkout login link used when an account already exists for an email address.
- Use the site name in completed-order and recurring-donation email sentences.
- Allow sites to override replacements with the `woo_donations_strings` filter.
- Declare compatibility with WooCommerce High-Performance Order Storage.
- Leave page titles, Name Your Price labels, Direct Checkout button text, account menu labels, and email subjects in their existing settings.
- Rename the plugin slug, text domain, and update path to `woo-donations`.
