<?php
/**
 * Read build asset metadata.
 *
 * @package jaws
 */

/**
 * Get the dependencies and version for a webpack entry in /build.
 *
 * @param string $entry Entry name, e.g. 'index' for build/index.js.
 *
 * @return array{dependencies: string[], version: string}
 */
function jaws_get_asset_data( $entry ) {
	$asset_file = get_theme_file_path( "build/{$entry}.asset.php" );

	if ( is_readable( $asset_file ) ) {
		return require $asset_file;
	}

	return [
		'dependencies' => [],
		'version'      => wp_get_theme( get_template() )->get( 'Version' ),
	];
}

/**
 * Whether a built file exists in /build.
 *
 * @param string $file File path relative to /build.
 *
 * @return bool
 */
function jaws_build_file_exists( $file ) {
	return file_exists( get_theme_file_path( 'build/' . $file ) );
}
