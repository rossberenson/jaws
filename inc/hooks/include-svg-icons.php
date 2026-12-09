<?php
/**
 * Print the SVG sprite.
 *
 * @package jaws
 */

/**
 * Inline the SVG sprite so icons can reference it with <use href="#icon">.
 *
 * Printed on the front end and in the block editor (for the React Icon
 * component). Nothing is printed when the theme has no icons.
 *
 * @return void
 */
function jaws_include_svg_icons() {
	if ( is_admin() ) {
		$screen = get_current_screen();

		if ( ! $screen || ! $screen->is_block_editor() ) {
			return;
		}
	}

	$sprite = get_theme_file_path( 'build/images/icons/sprite.svg' );

	if ( ! is_readable( $sprite ) ) {
		return;
	}

	// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Local file.
	$markup = jaws_kses_svg( file_get_contents( $sprite ) );

	echo '<div class="svg-sprite-wrapper" hidden>' . $markup . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Sanitized by jaws_kses_svg().
}
add_action( 'wp_footer', 'jaws_include_svg_icons', 9999 );
add_action( 'admin_footer', 'jaws_include_svg_icons', 9999 );
