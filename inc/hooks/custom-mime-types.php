<?php
/**
 * Allow SVG uploads for trusted users.
 *
 * SVG files can contain scripts. They are only allowed for users who can
 * already publish unfiltered HTML (administrators on single sites, super
 * admins on multisite). Install a sanitizing plugin before widening this.
 *
 * @package jaws
 */

/**
 * Allow SVG uploads for users with the unfiltered_html capability.
 *
 * @param array $mimes Allowed mime types.
 *
 * @return array Mime types.
 */
function jaws_upload_mimes( $mimes ) {
	if ( current_user_can( 'unfiltered_html' ) ) {
		$mimes['svg'] = 'image/svg+xml';
	}

	return $mimes;
}
add_filter( 'upload_mimes', 'jaws_upload_mimes' );
