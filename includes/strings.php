<?php
/**
 * Default donation string replacements.
 *
 * Map shape: domain => original string => context => replacement.
 * An empty context key matches strings translated without context.
 *
 * @package WooDonations
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'woocommerce'               => array(
		'%s has been added to your cart.'                    => array(
			'' => '%s has been added to your donation list.',
		),
		'%s have been added to your cart.'                   => array(
			'' => '%s have been added to your donation list.',
		),
		'&ldquo;%s&rdquo; has been added to your cart'       => array(
			'' => '&ldquo;%s&rdquo; has been added to your donation list',
		),
		'View cart'                                          => array(
			'' => 'Edit donation list',
		),
		'Your cart is currently empty.'                      => array(
			'' => 'Your donation list is currently empty.',
		),
		'Your cart is currently empty!'                      => array(
			'' => 'Your donation list is currently empty.',
		),
		'Return to shop'                                     => array(
			'' => 'Make a donation',
		),
		'Your order'                                         => array(
			'' => 'Your donation',
		),
		'Hi there. Your recent order on %s has been completed. Your order details are shown below for your reference:' => array(
			'' => 'Thank you for your recent donation to %s. Your donation details are shown below for your reference:',
		),
		'Hi there. Your subscription renewal order with %s has been completed. Your order details are shown below for your reference:' => array(
			'' => 'Thank you for your recurring donation to %s. Your donation details are shown below for your reference:',
		),
		'Hi there. You have successfully changed your subscription items on %s. Your new order and subscription details are shown below for your reference:' => array(
			'' => 'You have successfully changed your recurring donation on %s. Your new recurring donation details are shown below for your reference:',
		),
		'Update cart'                                        => array(
			'' => 'Update donation list',
		),
		'Cart totals'                                        => array(
			'' => 'Totals',
		),
		'Thank you. Your order has been received.'           => array(
			'' => 'Thank you. Your donation has been received.',
		),
		'Order received'                                     => array(
			'' => 'Donation received',
		),
		'Order details'                                      => array(
			'' => 'Donation details',
		),
		'Orders'                                             => array(
			'' => 'Donations',
		),
		'From your account dashboard you can view your <a href="%1$s">recent orders</a>, manage your <a href="%2$s">shipping and billing addresses</a> and <a href="%3$s">edit your password and account details</a>.' => array(
			'' => 'From your account dashboard you can view your <a href="%1$s">recent donations</a>, manage your <a href="%2$s">shipping and billing addresses</a> and <a href="%3$s">edit your password and account details</a>.',
		),
		'Order #%s'                                          => array(
			'' => 'Donation #%s',
		),
		'Order #%1$s was placed on %2$s and is currently %3$s.' => array(
			'' => 'Donation #%1$s was placed on %2$s and is currently %3$s.',
		),
		'Place order'                                        => array(
			'' => 'Donate',
		),
		'Order notes'                                        => array(
			'' => 'Donation notes',
		),
		'Notes about your order, e.g. special notes for delivery.' => array(
			'' => 'Notes about your donation',
		),
		'Order number:'                                      => array(
			'' => 'Donation number:',
		),
		'An account is already registered with your email address. Please login.' => array(
			'' => 'An account is already registered with your email address. <a href="#" class="showlogin">Click here to login</a>.',
		),
	),
	'woocommerce-subscriptions' => array(
		'Last Order Date'              => array(
			''              => 'Last Donation Date',
			'table heading' => 'Last Donation Date',
		),
		'Related Orders'               => array(
			'' => 'Related Donations',
		),
		'%1$sOrder #%3$s%2$s (%4$s)'   => array(
			'Used in email notification' => '%1$sDonation #%3$s%2$s (%4$s)',
		),
	),
	'woocommerce-square'        => array(
		'Place order' => array(
			'' => 'Donate',
		),
	),
);
