<?php
/**
 * Print an SVG file inline.
 *
 * @package jaws
 */

/**
 * Print an SVG from the theme inline.
 *
 * Only .svg files inside the theme directory can be printed, and the markup is
 * passed through jaws_kses_svg() so a compromised or user-supplied file cannot
 * inject scripts or event handlers.
 *
 * @param string $path Absolute path, or a path relative to the theme root (e.g. 'build/images/logo.svg').
 *
 * @return void
 */
function jaws_print_inline_svg( $path ) {
	$theme_dir = wp_normalize_path( get_template_directory() );

	if ( ! path_is_absolute( $path ) ) {
		$path = $theme_dir . '/' . ltrim( $path, '/' );
	}

	$real_path = realpath( $path );

	if (
		! $real_path
		|| 'svg' !== strtolower( pathinfo( $real_path, PATHINFO_EXTENSION ) )
		|| ! str_starts_with( wp_normalize_path( $real_path ), trailingslashit( $theme_dir ) )
	) {
		return;
	}

	// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Local file.
	$svg = file_get_contents( $real_path );

	echo jaws_kses_svg( $svg ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Sanitized by jaws_kses_svg().
}
