<?php
/**
 * Print an icon from the SVG sprite.
 *
 * @package jaws
 */

/**
 * Print an icon from the SVG sprite.
 *
 * @see jaws_get_sprite_svg() for the accepted arguments.
 *
 * @param array $args Icon arguments.
 *
 * @return void
 */
function jaws_print_sprite_svg( $args = [] ) {
	echo jaws_kses_svg( jaws_get_sprite_svg( $args ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Sanitized by jaws_kses_svg().
}
