<?php
/**
 * Wrap core video elements in a .video-container element.
 *
 * @package jaws
 */

/**
 * Wrap the <video> element of core/video blocks.
 *
 * @param string $block_content Rendered block content.
 * @param array  $block         Parsed block.
 *
 * @return string Block content.
 */
function jaws_wrap_core_video( $block_content, $block ) {
	if ( 'core/video' !== ( $block['blockName'] ?? null ) ) {
		return $block_content;
	}

	$wrapped = preg_replace( '/<video\b[^>]*>.*?<\/video>/s', '<div class="video-container">$0</div>', (string) $block_content );

	return is_string( $wrapped ) ? $wrapped : $block_content;
}
add_filter( 'render_block', 'jaws_wrap_core_video', 10, 2 );
