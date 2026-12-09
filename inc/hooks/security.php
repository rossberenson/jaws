<?php
/**
 * Hardening.
 *
 * @package jaws
 */

// Remove the WordPress version generator meta tag.
add_filter( 'the_generator', '__return_empty_string' );
remove_action( 'wp_head', 'wp_generator' );

// Disable XML-RPC. Remove these lines if the site needs Jetpack, the mobile apps or pingbacks.
add_filter( 'xmlrpc_enabled', '__return_false' );
remove_action( 'wp_head', 'rsd_link' );

/**
 * Remove the X-Pingback header, which advertises the disabled XML-RPC endpoint.
 *
 * @param array $headers Response headers.
 *
 * @return array Headers.
 */
function jaws_remove_pingback_header( $headers ) {
	unset( $headers['X-Pingback'] );

	return $headers;
}
add_filter( 'wp_headers', 'jaws_remove_pingback_header' );
