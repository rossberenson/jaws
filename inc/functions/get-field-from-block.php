<?php
/**
 * Read an ACF field stored in another post's block.
 *
 * @package jaws
 */

/**
 * Get a field value saved in the first matching block of another post.
 *
 * @param string $field_name ACF field name.
 * @param int    $post_id    Post ID.
 * @param string $block_name Block name, e.g. 'jaws/acf-example'.
 *
 * @return mixed Field value, or false when the block or field is not found.
 */
function jaws_get_field_from_block( $field_name, $post_id, $block_name ) {
	if ( ! has_blocks( $post_id ) ) {
		return false;
	}

	foreach ( parse_blocks( get_post_field( 'post_content', $post_id ) ) as $block ) {
		if ( isset( $block['blockName'] ) && $block_name === $block['blockName'] ) {
			return $block['attrs']['data'][ $field_name ] ?? false;
		}
	}

	return false;
}
