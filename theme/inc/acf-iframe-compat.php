<?php
/**
 * ACF Block Iframe Compatibility for WordPress 7.1+
 *
 * Forces the WordPress block editor to render without an iframe canvas,
 * allowing ACF Blocks (V2) to display and edit form fields directly in the editor canvas
 * rather than being relegated into the sidebar.
 *
 * @package gnws
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enqueue the iframe canvas compatibility script as early as possible.
 */
function gnws_enqueue_acf_iframe_compat_script() {
	$script_rel_path = '/assets/js/force-iframeless-canvas.js';
	$script_path     = get_template_directory() . $script_rel_path;
	$script_uri      = get_template_directory_uri() . $script_rel_path;

	if ( file_exists( $script_path ) ) {
		wp_enqueue_script(
			'gnws-force-iframeless-canvas',
			$script_uri,
			array( 'wp-element', 'wp-blocks' ),
			filemtime( $script_path ),
			false // Load in <head> so React/wp.element is patched before editor canvas mounts
		);
	}
}
add_action( 'enqueue_block_editor_assets', 'gnws_enqueue_acf_iframe_compat_script', 1 );

/**
 * Ensure default ACF block version is set to 2 (ACF Blocks V2).
 */
add_filter( 'acf/blocks/default_block_version', function ( $version ) {
	return 2;
} );

/**
 * Ensure block registration arguments support in-canvas inline editing.
 * Forces ACF Blocks to version 2 & API version 2, and enables mode switching.
 */
add_filter( 'acf/register_block_type_args', function ( $block ) {
	// Force V2 so ACF renders the inline canvas form and does not isolate to sidebar
	$block['acf_block_version'] = 2;
	$block['api_version']       = 2;

	if ( ! isset( $block['supports'] ) || ! is_array( $block['supports'] ) ) {
		$block['supports'] = array();
	}
	$block['supports']['mode'] = true;

	if ( empty( $block['mode'] ) ) {
		$block['mode'] = 'auto';
	}

	return $block;
}, 20 );
