<?php
/**
 * ACF block classes.
 *
 * @package jaws
 */

/**
 * Build the class list for an ACF block from its editor settings.
 *
 * @param array $block ACF block settings.
 *
 * @return string[] Classes.
 */
function jaws_get_block_classes( $block ) {
	$classes = [];

	if ( ! empty( $block['className'] ) ) {
		$classes = array_merge( $classes, preg_split( '/\s+/', trim( $block['className'] ) ) );
	}

	if ( ! empty( $block['backgroundColor'] ) ) {
		$classes[] = 'has-background';
		$classes[] = 'has-' . sanitize_html_class( $block['backgroundColor'] ) . '-background-color';
	}

	if ( ! empty( $block['gradient'] ) ) {
		$classes[] = 'has-background';
		$classes[] = 'has-' . sanitize_html_class( $block['gradient'] ) . '-gradient-background';
	}

	if ( ! empty( $block['textColor'] ) ) {
		$classes[] = 'has-text-color';
		$classes[] = 'has-' . sanitize_html_class( $block['textColor'] ) . '-color';
	}

	if ( ! empty( $block['align'] ) ) {
		$classes[] = 'align' . sanitize_html_class( $block['align'] );
		$classes[] = 'is-' . sanitize_html_class( $block['align'] );
	}

	return array_values( array_unique( array_filter( $classes ) ) );
}
