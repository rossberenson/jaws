<?php
/**
 * JAWS functions and definitions.
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package jaws
 */

/**
 * Load the theme's PHP includes.
 *
 * Directories load every *.php file they contain, in alphabetical order.
 * Files in these directories only declare functions and register hooks, so
 * the load order between directories does not matter. Missing directories
 * (for example after deleting an unused one) are skipped instead of causing
 * a fatal error.
 *
 * @return void
 */
function jaws_require_files() {
	$paths = [
		'inc/functions',     // Helper functions that act independently of templates.
		'inc/template-tags', // Functions that print markup.
		'inc/hooks',         // Filters and actions.
		'inc/blocks',        // Block registration and block filters.
		'inc/post-layouts',  // Custom post types and taxonomies.
		'inc/setup',         // Theme setup, assets and support.
		'inc/shortcodes',    // Shortcodes.
		'tgmpa/plugins.php', // Recommended plugins (admin only).
	];

	$theme_dir = get_template_directory();

	foreach ( $paths as $path ) {
		$full_path = $theme_dir . '/' . $path;

		if ( is_dir( $full_path ) ) {
			$files = glob( $full_path . '/*.php' );
			sort( $files );

			foreach ( $files as $file ) {
				require_once $file;
			}
		} elseif ( is_readable( $full_path ) ) {
			require_once $full_path;
		}
	}
}

jaws_require_files();
