<?php
/**
 * Wrap core embeds in a .video-container element.
 *
 * @package jaws
 */

/**
 * Wrap core/embed output and optionally append query args to the iframe src.
 *
 * Player query args (for example `controls=0`) are opt-in through the
 * `jaws_embed_query_args` filter. Hiding controls by default prevents keyboard
 * and screen reader users from pausing media.
 *
 * @param string $block_content Rendered block content.
 * @param array  $block         Parsed block.
 *
 * @return string Block content.
 */
function jaws_wrap_core_embed( $block_content, $block ) {
	if ( 'core/embed' !== $block['blockName'] || '' === trim( $block_content ) ) {
		return $block_content;
	}

	/**
	 * Filters query args appended to embedded iframe URLs.
	 *
	 * @param array $query_args Query args, e.g. [ 'controls' => 0 ].
	 * @param array $block      Parsed block.
	 */
	$query_args = apply_filters( 'jaws_embed_query_args', [], $block );

	if ( $query_args ) {
		$processor = new WP_HTML_Tag_Processor( $block_content );

		while ( $processor->next_tag( 'iframe' ) ) {
			$src = $processor->get_attribute( 'src' );

			if ( is_string( $src ) && '' !== $src ) {
				$processor->set_attribute( 'src', add_query_arg( $query_args, $src ) );
			}
		}

		$block_content = $processor->get_updated_html();
	}

	return '<div class="video-container wp-block-core-embed">' . $block_content . '</div>';
}
add_filter( 'render_block', 'jaws_wrap_core_embed', 10, 2 );
