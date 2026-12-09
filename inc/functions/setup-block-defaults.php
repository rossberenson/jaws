<?php
/**
 * ACF block defaults.
 *
 * @package jaws
 */

/**
 * Merge block defaults with passed args and editor classes.
 *
 * @param array      $defaults Block defaults. Must contain a 'class' array.
 * @param array      $args     Optional. Arguments passed to the block template.
 * @param array|null $block    Optional. The ACF block settings array.
 *
 * @return array{0: array, 1: string} The merged defaults and an escaped attribute string.
 */
function jaws_setup_block_defaults( $defaults, $args = [], $block = null ) {
	$defaults['class'] = (array) ( $defaults['class'] ?? [] );

	if ( ! empty( $args ) && is_array( $args ) ) {
		$defaults = jaws_get_formatted_args( $defaults, $args );
	}

	if ( is_array( $block ) ) {
		$defaults['class'] = array_merge( $defaults['class'], jaws_get_block_classes( $block ) );
	}

	return [ $defaults, jaws_get_attributes( $defaults ) ];
}
