<?php
/**
 * ACF block IDs.
 *
 * @package jaws
 */

/**
 * Get the ACF block ID for a block.
 *
 * @param array $attrs   Block attributes.
 * @param array $context Block context.
 *
 * @return string Block ID, or an empty string when ACF is not active.
 */
function jaws_generate_block_id( $attrs, $context ) {
	if ( ! function_exists( 'acf_get_block_id' ) ) {
		return '';
	}

	return 'block_' . acf_get_block_id( $attrs, $context );
}
