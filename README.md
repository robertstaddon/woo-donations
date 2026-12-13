# Woo Donations

Woo Donations replaces WooCommerce shop language with donation language. It is for sites that use WooCommerce only for donations.

The plugin keeps a fixed map of strings in PHP and swaps matching text as WooCommerce translates it. There is no settings screen, no database table, and no frontend script.

## Why it is fast

A general string-replacement plugin loads saved replacements from the database or object cache, then checks translations as they are requested. Woo Donations does less work on every request:

- The replacement map lives in PHP and is loaded once.
- Only WooCommerce, WooCommerce Subscriptions, and WooCommerce Square translations are checked.
- Lookups use the original string and its context.
- No options, queries, styles, or scripts are registered.

## Requirements

- WordPress 6.5 or newer
- PHP 7.4 or newer
- WooCommerce

WooCommerce Subscriptions and WooCommerce Square are optional. Their donation wording is applied only when those plugins translate their own strings.

## Installation

1. Copy the `woocommerce-donations` folder into `wp-content/plugins/`.
2. Activate **Woo Donations** on the Plugins screen.
3. Leave WooCommerce active. If WooCommerce is inactive, administrators see a notice and no replacements run.

Updates are delivered by Abundant Updates from:

`https://manage.abundantdesigns.com/wp-json/update-server/woocommerce-donations/`

This plugin does not include its own update client.

## What changes

Customer-facing shop wording becomes donation wording, including:

| Original | Donation wording |
| --- | --- |
| Cart | Donation list |
| View cart | Edit donation list |
| Update cart | Update donation list |
| Your cart is currently empty. | Your donation list is currently empty. |
| Return to shop | Make a donation |
| Your order | Your donation |
| Place order | Donate |
| Order received | Donation received |
| Order details | Donation details |
| Orders | Donations |
| Order notes | Donation notes |
| Order number: | Donation number: |
| Thank you. Your order has been received. | Thank you. Your donation has been received. |
| Last Order Date | Last Donation Date |
| Related Orders | Related Donations |

Add-to-cart notices say the item was added to the donation list. Account pages refer to donations and recent donations. Order confirmation text refers to donation numbers.

Completed-order emails use the site name:

- Thank you for your recent donation to {site name}.
- Thank you for your recurring donation to {site name}.
- You have successfully changed your recurring donation on {site name}.

The checkout message for an email address that already has an account includes a login link.

## Custom wording

Use the `woo_donations_strings` filter to change or add replacements. Register the filter before translations run. The map is keyed by text domain, original string, and context. Use an empty string for context when the original string has none.

```php
add_filter(
	'woo_donations_strings',
	static function ( array $strings ): array {
		$strings['woocommerce']['Place order'][''] = 'Give now';
		return $strings;
	}
);
```

## Settings that stay in place

Woo Donations changes translated plugin strings. It does not rewrite content stored in settings or in the database. Keep donation wording in those places if the site already uses it:

- Page titles such as Donations, Donation List, and My Donations Account
- Name Your Price labels
- Direct Checkout button text
- My Account menu labels
- Menu items
- Email subjects and headings

## Compatibility

- WooCommerce cart, checkout, account, notices, and emails
- WooCommerce Subscriptions labels and related-order text
- WooCommerce Square place-order button
- Name Your Price and Direct Checkout, which keep their own saved labels
- WooCommerce High-Performance Order Storage

## Changelog

See [CHANGELOG.md](CHANGELOG.md).

## License

GPL-2.0-or-later. See [LICENSE](LICENSE).

Author: [Abundant Designs](https://www.abundantdesigns.com)
