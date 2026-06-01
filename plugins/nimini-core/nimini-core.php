<?php
/**
 * Plugin Name: Nimini Core
 * Description: Core assets and shared helpers for the Nimini site.
 * Version: 1.0.0
 * Author: Nimini
 * Text Domain: nimini-core
 *
 * @package Nimini_Core
 */

defined( 'ABSPATH' ) || exit;

define( 'NIMINI_CORE_VERSION', '1.0.0' );
define( 'NIMINI_CORE_FILE', __FILE__ );
define( 'NIMINI_CORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'NIMINI_CORE_URL', plugin_dir_url( __FILE__ ) );

/**
 * Return a Nimini Core asset filesystem path.
 *
 * @param string $relative_path Asset path relative to this plugin root.
 * @return string
 */
function nimini_core_asset_path( $relative_path ) {
	return NIMINI_CORE_DIR . ltrim( $relative_path, '/' );
}

/**
 * Return a Nimini Core asset URL.
 *
 * @param string $relative_path Asset path relative to this plugin root.
 * @return string
 */
function nimini_core_asset_url( $relative_path ) {
	return NIMINI_CORE_URL . ltrim( $relative_path, '/' );
}

/**
 * Check whether a Nimini Core asset exists.
 *
 * @param string $relative_path Asset path relative to this plugin root.
 * @return bool
 */
function nimini_core_asset_exists( $relative_path ) {
	return file_exists( nimini_core_asset_path( $relative_path ) );
}
