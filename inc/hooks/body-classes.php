<?php
/**
 * Body classes.
 *
 * @package jaws
 */

/**
 * Add custom body classes.
 *
 * @param string[] $classes Body classes.
 *
 * @return string[] Body classes.
 */
function jaws_body_classes( $classes ) {
	// Give every page a slug-based class, e.g. page-about.
	if ( is_page() ) {
		$slug = get_post_field( 'post_name', get_queried_object_id() );

		if ( $slug ) {
			$classes[] = 'page-' . sanitize_html_class( $slug );
		}
	}

	if ( ! is_singular() ) {
		$classes[] = 'hfeed';
	}

	if ( is_multi_author() ) {
		$classes[] = 'group-blog';
	}

	// Swapped for "js" by jaws_print_js_class_script() before first paint.
	$classes[] = 'no-js';

	return $classes;
}
add_filter( 'body_class', 'jaws_body_classes' );

/**
 * Replace the "no-js" body class with "js" before the page renders, so
 * JavaScript-dependent styles apply without a flash of unstyled content.
 *
 * @return void
 */
function jaws_print_js_class_script() {
	wp_print_inline_script_tag( "document.body.classList.replace('no-js','js');" );
}
add_action( 'wp_body_open', 'jaws_print_js_class_script', 1 );
