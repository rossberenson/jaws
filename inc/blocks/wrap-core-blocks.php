<?php
/**
 * Wrap selected core blocks with a .wp-block-* element.
 *
 * Paragraph, list, custom HTML and classic (freeform) blocks don't always
 * render a wp-block-* class. The theme's SCSS targets these wrappers
 * (e.g. `.wp-block-list ul`), so the content is wrapped in a <div>.
 *
 * @package jaws
 */

/**
 * Wrap selected core blocks.
 *
 * @param string $block_content Rendered block content.
 * @param array  $block         Parsed block.
 *
 * @return string Block content.
 */
function jaws_wrap_core_blocks( $block_content, $block ) {
	if ( '' === trim( $block_content ) || ! has_blocks() ) {
		return $block_content;
	}

	$blocks_to_wrap = [
		'core/paragraph' => 'paragraph',
		'core/html'      => 'html',
		'core/list'      => 'list',
	];

	$name = $block['blockName'];

	if ( null === $name ) {
		// Classic content between/around blocks has no block name.
		$class = 'freeform';
	} elseif ( isset( $blocks_to_wrap[ $name ] ) ) {
		$class = $blocks_to_wrap[ $name ];
	} else {
		return $block_content;
	}

	return '<div class="wp-block-' . esc_attr( $class ) . '">' . $block_content . '</div>';
}
add_filter( 'render_block', 'jaws_wrap_core_blocks', 10, 2 );
