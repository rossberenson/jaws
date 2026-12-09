<?php
/**
 * Print HTML attributes.
 *
 * @package jaws
 */

/**
 * Print HTML attributes built by jaws_get_attributes().
 *
 * @param array $attr Attributes, e.g. [ 'class' => [ 'a', 'b' ], 'id' => 'x' ].
 *
 * @return void
 */
function jaws_print_attributes( $attr = [] ) {
	echo jaws_get_attributes( $attr ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in jaws_get_attributes().
}
