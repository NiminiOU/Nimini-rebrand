<?php
/**
 * Helpers for dynamic strings that need WPML String Translation support.
 *
 * @package Nimini_Custom
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register and translate a dynamic string through WPML String Translation.
 *
 * Static strings should still use WordPress gettext functions such as __().
 * This helper is for Customizer values and other database-backed text.
 *
 * @param string $value   Original string value.
 * @param string $name    Human-readable string name in WPML.
 * @param string $context WPML string context/domain.
 * @return string
 */
function nimini_custom_translate_string( $value, $name, $context = 'nimini-custom' ) {
	if ( ! is_string( $value ) || '' === $value ) {
		return $value;
	}

	if ( has_action( 'wpml_register_single_string' ) ) {
		do_action( 'wpml_register_single_string', $context, $name, $value );
	}

	if ( has_filter( 'wpml_translate_single_string' ) ) {
		$value = apply_filters( 'wpml_translate_single_string', $value, $context, $name );
	}

	return $value;
}

/**
 * Get a Customizer setting and make it available to WPML String Translation.
 *
 * @param string $setting Theme mod setting key.
 * @param string $default Default value.
 * @param string $name    Optional WPML string name.
 * @return string
 */
function nimini_custom_translate_theme_mod( $setting, $default = '', $name = '' ) {
	$value = get_theme_mod( $setting, $default );
	$name  = $name ? $name : 'Theme mod - ' . $setting;

	return nimini_custom_translate_string( $value, $name );
}

/**
 * Get active WPML languages for the header language switcher.
 *
 * @return array
 */
function nimini_custom_get_wpml_languages() {
	if ( ! has_filter( 'wpml_active_languages' ) ) {
		return array();
	}

	$languages = apply_filters(
		'wpml_active_languages',
		null,
		array(
			'skip_missing' => 0,
			'orderby'      => 'custom',
		)
	);

	return is_array( $languages ) ? $languages : array();
}

/**
 * Normalize a WPML language array into a short visible code.
 *
 * @param array $language WPML language data.
 * @return string
 */
function nimini_custom_language_code( $language ) {
	$code = isset( $language['language_code'] ) ? $language['language_code'] : '';

	return strtoupper( sanitize_key( $code ) );
}
