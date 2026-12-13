<?php
/**
 * Donation presentation adjustments.
 *
 * @package WooDonations
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Removes shop-oriented cart and product presentation on donation sites.
 */
class Woo_Donations_Presentation {

	/**
	 * Register presentation changes used on donation-only sites.
	 */
	public static function init(): void {
		add_action( 'init', array( __CLASS__, 'remove_shop_actions' ), 20 );
		add_action( 'wp', array( __CLASS__, 'remove_shop_actions' ) );
		add_filter( 'woocommerce_cart_item_thumbnail', array( __CLASS__, 'hide_cart_item_thumbnail' ), 10, 3 );
		add_filter( 'woocommerce_related_products', array( __CLASS__, 'empty_related_products' ) );
	}

	/**
	 * Remove the Order Again button and related products output.
	 */
	public static function remove_shop_actions(): void {
		if ( self::remove_order_again() ) {
			remove_action( 'woocommerce_order_details_after_order_table', 'woocommerce_order_again_button' );
		}

		if ( self::remove_related_products() ) {
			remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20 );
		}
	}

	/**
	 * Hide the cart item thumbnail.
	 *
	 * @param string $thumbnail     Thumbnail HTML.
	 * @param array  $cart_item     Cart item data.
	 * @param string $cart_item_key Cart item key.
	 * @return string
	 */
	public static function hide_cart_item_thumbnail( $thumbnail, $cart_item = array(), $cart_item_key = '' ) {
		unset( $cart_item, $cart_item_key );

		if ( ! self::hide_cart_images() ) {
			return (string) $thumbnail;
		}

		return '';
	}

	/**
	 * Return no related products.
	 *
	 * @param mixed $related_products Related product IDs.
	 * @return mixed
	 */
	public static function empty_related_products( $related_products ) {
		if ( ! self::remove_related_products() ) {
			return $related_products;
		}

		return array();
	}

	/**
	 * Whether the Order Again button should be removed.
	 */
	private static function remove_order_again(): bool {
		/**
		 * Filters whether Woo Donations removes the Order Again button.
		 *
		 * @param bool $remove Whether to remove the button.
		 */
		return (bool) apply_filters( 'woo_donations_remove_order_again', true );
	}

	/**
	 * Whether related products should be removed.
	 */
	private static function remove_related_products(): bool {
		/**
		 * Filters whether Woo Donations removes related products.
		 *
		 * @param bool $remove Whether to remove related products.
		 */
		return (bool) apply_filters( 'woo_donations_remove_related_products', true );
	}

	/**
	 * Whether cart item images should be hidden.
	 */
	private static function hide_cart_images(): bool {
		/**
		 * Filters whether Woo Donations hides cart item images.
		 *
		 * @param bool $hide Whether to hide cart images.
		 */
		return (bool) apply_filters( 'woo_donations_hide_cart_images', true );
	}
}
