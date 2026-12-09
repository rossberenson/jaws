<?php
/**
 * Relative asset URLs.
 *
 * @package jaws
 */

/**
 * Convert an absolute URL on this site to a path relative to the site root.
 *
 * @param string $url Absolute URL.
 *
 * @return string Relative URL without a leading slash, or the original value when it is not a URL on this site.
 */
function jaws_get_asset_relative_url( $url ) {
	$site_url = untrailingslashit( site_url() );

	if ( ! str_starts_with( (string) $url, $site_url ) ) {
		return (string) $url;
	}

	return ltrim( substr( $url, strlen( $site_url ) ), '/' );
}
