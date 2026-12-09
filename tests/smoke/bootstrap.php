<?php
/**
 * WP-CLI --require file for smoke tests.
 *
 * Loads THIS theme for the current WP-CLI process only (via pre_option filters;
 * nothing is written to the database) and records every PHP notice, warning
 * and deprecation raised while rendering.
 *
 * @package jaws
 */

// phpcs:disable WordPress.PHP.DevelopmentFunctions, WordPress.PHP.DiscouragedPHPFunctions, WordPress.Security.EscapeOutput

$jaws_smoke_theme = basename( dirname( __DIR__, 2 ) );

WP_CLI::add_wp_hook( 'pre_option_template', static fn() => $jaws_smoke_theme );
WP_CLI::add_wp_hook( 'pre_option_stylesheet', static fn() => $jaws_smoke_theme );

$GLOBALS['jaws_smoke_errors'] = [];

set_error_handler(
	static function ( $errno, $errstr, $errfile, $errline ) {
		$GLOBALS['jaws_smoke_errors'][] = sprintf( '[%d] %s in %s:%d', $errno, $errstr, $errfile, $errline );
		return true;
	}
);
