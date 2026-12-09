<?php
/**
 * Restrict the blocks available in the post editor.
 *
 * @package jaws
 */

/**
 * Get the default list of allowed blocks.
 *
 * @return string[] Block names.
 */
function jaws_get_default_allowed_blocks() {
	return [
		'core/block', // Synced patterns.
		'core/button',
		'core/buttons',
		'core/column',
		'core/columns',
		'core/cover',
		'core/embed',
		'core/freeform',
		'core/group',
		'core/heading',
		'core/html',
		'core/image',
		'core/list',
		'core/list-item',
		'core/paragraph',
		'core/separator',
		'core/spacer',
		'core/table',
		'core/video',
		// Optional third-party blocks are only allowed while their plugin is active.
		'wpforms/form-selector',
	];
}

/**
 * Restrict the inserter to a curated list of blocks in the post editor.
 *
 * Every registered block in the theme's own namespace (jaws/*) is always
 * allowed. The widgets and site editors are not restricted.
 *
 * Use the `jaws_allowed_blocks` filter to change the list, or return `true`
 * from it to allow every block.
 *
 * @param bool|string[]           $allowed_blocks Allowed blocks, or true for all.
 * @param WP_Block_Editor_Context $editor_context Editor context.
 *
 * @return bool|string[] Allowed block names, or true for all.
 */
function jaws_allowed_block_types( $allowed_blocks, $editor_context ) {
	if ( empty( $editor_context->post ) ) {
		return $allowed_blocks;
	}

	/**
	 * Filters the theme's allowed blocks. Return true to allow every block.
	 *
	 * @param bool|string[]           $blocks         Allowed block names.
	 * @param WP_Block_Editor_Context $editor_context Editor context.
	 */
	$blocks = apply_filters( 'jaws_allowed_blocks', jaws_get_default_allowed_blocks(), $editor_context );

	if ( ! is_array( $blocks ) ) {
		return $allowed_blocks;
	}

	$registry = WP_Block_Type_Registry::get_instance();

	foreach ( array_keys( $registry->get_all_registered() ) as $name ) {
		if ( str_starts_with( $name, 'jaws/' ) ) {
			$blocks[] = $name;
		}
	}

	$blocks = array_filter( array_unique( $blocks ), [ $registry, 'is_registered' ] );

	return array_values( $blocks );
}
add_filter( 'allowed_block_types_all', 'jaws_allowed_block_types', 99, 2 );
