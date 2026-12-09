<?php
/**
 * Excerpt "read more" link.
 *
 * @package jaws
 */

/**
 * Replace the default [&hellip;] with an accessible "Read more" link.
 *
 * @param string $more Default more string.
 *
 * @return string Read more link.
 */
function jaws_excerpt_more( $more ) {
	if ( is_admin() ) {
		return $more;
	}

	return sprintf(
		'&hellip; <a class="more-link" href="%1$s">%2$s</a>',
		esc_url( get_permalink() ),
		sprintf(
			/* translators: %s: post title, only visible to screen readers. */
			esc_html__( 'Read more %s', 'jaws' ),
			'<span class="screen-reader-text">' . esc_html( get_the_title() ) . '</span>'
		)
	);
}
add_filter( 'excerpt_more', 'jaws_excerpt_more' );
