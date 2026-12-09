<?php
/**
 * Find a block's parent.
 *
 * @package jaws
 */

/**
 * Get the name of the top-level block that contains an ACF block.
 *
 * @param int    $post_id        Post ID.
 * @param array  $context        Block context.
 * @param string $child_block_id ACF block ID of the child block.
 *
 * @return string|null|false Parent block name, null when not found, false when the post has no blocks.
 */
function jaws_get_block_parent( $post_id, $context, $child_block_id = '' ) {
	if ( ! has_blocks( $post_id ) ) {
		return false;
	}

	foreach ( parse_blocks( get_post_field( 'post_content', $post_id ) ) as $block ) {
		foreach ( $block['innerBlocks'] ?? [] as $inner_block ) {
			if ( jaws_generate_block_id( $inner_block['attrs'], $context ) === $child_block_id ) {
				return $block['blockName'];
			}
		}
	}

	return null;
}
