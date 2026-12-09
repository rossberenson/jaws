<?php
/**
 * Archive title prefixes.
 *
 * @package jaws
 */

/**
 * Remove the "Category:", "Tag:" and taxonomy prefixes from archive titles.
 *
 * @param string $prefix Archive title prefix.
 *
 * @return string Prefix.
 */
function jaws_archive_title_prefix( $prefix ) {
	if ( is_category() || is_tag() || is_tax() ) {
		return '';
	}

	return $prefix;
}
add_filter( 'get_the_archive_title_prefix', 'jaws_archive_title_prefix' );
