<?php
/**
 * Argument merging for template elements.
 *
 * @package jaws
 */

/**
 * Merges the element defaults with the passed args.
 *
 * @param array $defaults Array of default settings for the element.
 * @param array $args Array of settings passed to the element.
 *
 * @return array
 */
function jaws_get_formatted_args( $defaults, $args = [] ) {
	$default_classes = (array) ( $defaults['class'] ?? [] );
	$classes         = $args['class'] ?? [];

	// Allow class to be passed as a string or an array.
	if ( is_string( $classes ) ) {
		$classes = preg_split( '/\s+/', trim( $classes ), -1, PREG_SPLIT_NO_EMPTY );
	}

	$formatted_args          = wp_parse_args( $args, $defaults );
	$formatted_args['class'] = array_merge( $default_classes, (array) $classes );

	return $formatted_args;
}
