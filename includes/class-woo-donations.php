<?php
/**
 * Donation string replacements.
 *
 * @package WooDonations
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Replaces WooCommerce shop strings with donation wording.
 */
class Woo_Donations {

	/**
	 * Replacement map keyed by domain, original string, and context.
	 *
	 * @var array<string, array<string, array<string, string>>>|null
	 */
	private static $strings = null;

	/**
	 * Register domain-specific translation filters.
	 */
	public static function init(): void {
		$strings = self::strings();

		foreach ( array_keys( $strings ) as $domain ) {
			if ( ! is_string( $domain ) || '' === $domain ) {
				continue;
			}

			add_filter( 'gettext_' . $domain, array( __CLASS__, 'gettext' ), 20, 3 );
			add_filter( 'ngettext_' . $domain, array( __CLASS__, 'ngettext' ), 20, 5 );
			add_filter( 'gettext_with_context_' . $domain, array( __CLASS__, 'gettext_with_context' ), 20, 4 );
			add_filter( 'ngettext_with_context_' . $domain, array( __CLASS__, 'ngettext_with_context' ), 20, 6 );
		}

		require_once WOO_DONATIONS_DIR . 'includes/class-woo-donations-presentation.php';
		Woo_Donations_Presentation::init();
	}

	/**
	 * Replace a translated string without context.
	 *
	 * @param string $translated Translated text.
	 * @param string $original   Original text.
	 * @param string $domain     Text domain.
	 * @return string
	 */
	public static function gettext( $translated, $original, $domain ) {
		return self::replace( (string) $translated, (string) $original, '', (string) $domain );
	}

	/**
	 * Replace a translated string with context.
	 *
	 * @param string $translated Translated text.
	 * @param string $original   Original text.
	 * @param string $context    Translation context.
	 * @param string $domain     Text domain.
	 * @return string
	 */
	public static function gettext_with_context( $translated, $original, $context, $domain ) {
		return self::replace( (string) $translated, (string) $original, (string) $context, (string) $domain );
	}

	/**
	 * Replace a pluralized translation without context.
	 *
	 * @param string $translated Translated text.
	 * @param string $single     Singular original text.
	 * @param string $plural     Plural original text.
	 * @param int    $number     Number used to choose the form.
	 * @param string $domain     Text domain.
	 * @return string
	 */
	public static function ngettext( $translated, $single, $plural, $number, $domain ) {
		$original = ( 1 === (int) $number ) ? (string) $single : (string) $plural;

		return self::replace( (string) $translated, $original, '', (string) $domain );
	}

	/**
	 * Replace a pluralized translation with context.
	 *
	 * @param string $translated Translated text.
	 * @param string $single     Singular original text.
	 * @param string $plural     Plural original text.
	 * @param int    $number     Number used to choose the form.
	 * @param string $context    Translation context.
	 * @param string $domain     Text domain.
	 * @return string
	 */
	public static function ngettext_with_context( $translated, $single, $plural, $number, $context, $domain ) {
		$original = ( 1 === (int) $number ) ? (string) $single : (string) $plural;

		return self::replace( (string) $translated, $original, (string) $context, (string) $domain );
	}

	/**
	 * Return the donation replacement when one is mapped.
	 *
	 * @param string $translated Current translation.
	 * @param string $original   Original string.
	 * @param string $context    Translation context.
	 * @param string $domain     Text domain.
	 * @return string
	 */
	private static function replace( string $translated, string $original, string $context, string $domain ): string {
		$strings = self::strings();

		if ( isset( $strings[ $domain ][ $original ][ $context ] ) ) {
			return (string) $strings[ $domain ][ $original ][ $context ];
		}

		return $translated;
	}

	/**
	 * Load the replacement map once.
	 *
	 * @return array<string, array<string, array<string, string>>>
	 */
	private static function strings(): array {
		if ( null !== self::$strings ) {
			return self::$strings;
		}

		$strings = include WOO_DONATIONS_DIR . 'includes/strings.php';
		if ( ! is_array( $strings ) ) {
			$strings = array();
		}

		/**
		 * Filters the donation string replacement map.
		 *
		 * @param array $strings Map of domain => original => context => replacement.
		 */
		$filtered = apply_filters( 'woo_donations_strings', $strings );

		self::$strings = is_array( $filtered ) ? $filtered : $strings;

		return self::$strings;
	}
}
