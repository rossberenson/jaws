<?php
/**
 * ACF field helpers.
 *
 * @package jaws
 */

/**
 * Get several ACF field values at once.
 *
 * @param string[]        $fields Field names, e.g. [ 'heading', 'content' ].
 * @param int|string|bool $id     Optional. Post ID, 'options', or an ACF block ID ($block['id']). Defaults to the current post.
 *
 * @return array|false Field values keyed by name, or false when ACF is not active.
 */
function jaws_get_acf_fields( $fields = [], $id = false ) {
	if ( ! function_exists( 'get_field' ) ) {
		return false;
	}

	$id     = $id ? $id : get_the_ID();
	$values = [];

	foreach ( (array) $fields as $field ) {
		$values[ $field ] = get_field( $field, $id );
	}

	return $values;
}
