<?php
/**
 * Debug helpers. They do nothing unless WP_DEBUG is enabled, so a stray call
 * left in a template can never print data on a production site.
 *
 * @package jaws
 */

/**
 * Pretty print data to the page.
 *
 * @param mixed $data Data to print.
 *
 * @return void
 */
function jaws_pretty_print( $data ) {
	if ( ! WP_DEBUG ) {
		return;
	}

	// phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_print_r -- Debug helper.
	echo '<pre class="jaws-debug"><code>' . esc_html( print_r( $data, true ) ) . '</code></pre>';
}

/**
 * Write data to the PHP error log (wp-content/debug.log when WP_DEBUG_LOG is on).
 *
 * @param mixed $data Data to log.
 *
 * @return void
 */
function jaws_write_log( $data ) {
	if ( ! WP_DEBUG ) {
		return;
	}

	// phpcs:ignore WordPress.PHP.DevelopmentFunctions -- Debug helper.
	error_log( is_scalar( $data ) ? (string) $data : print_r( $data, true ) );
}
