<?php
/**
 * Register the theme's blocks.
 *
 * @package jaws
 */

/**
 * Register every block found in build/blocks.
 *
 * Blocks that declare an "acf" key are skipped when ACF PRO's block API is not
 * available, so the editor never shows a block that cannot render.
 *
 * @return void
 */
function jaws_register_blocks() {
	foreach ( glob( get_theme_file_path( 'build/blocks/*/block.json' ) ) as $json_path ) {
		$metadata = wp_json_file_decode( $json_path, [ 'associative' => true ] );

		if ( isset( $metadata['acf'] ) && ! function_exists( 'acf_register_block_type' ) ) {
			continue;
		}

		register_block_type( dirname( $json_path ) );
	}
}
add_action( 'init', 'jaws_register_blocks' );
