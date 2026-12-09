<?php
/**
 * Open Graph and description meta tags.
 *
 * Basic social sharing metadata for sites without an SEO plugin. Output is
 * skipped automatically when a known SEO plugin is active, and can be turned
 * off with `add_filter( 'jaws_enable_og_tags', '__return_false' );`.
 *
 * @package jaws
 */

/**
 * Whether a known SEO plugin that outputs its own social metadata is active.
 *
 * @return bool
 */
function jaws_seo_plugin_active() {
	return defined( 'WPSEO_VERSION' )            // Yoast SEO.
		|| defined( 'RANK_MATH_VERSION' )         // Rank Math.
		|| defined( 'AIOSEO_VERSION' )            // All in One SEO.
		|| defined( 'SEOPRESS_VERSION' )          // SEOPress.
		|| defined( 'THE_SEO_FRAMEWORK_VERSION' ) // The SEO Framework.
		|| defined( 'SLIM_SEO_VER' );             // Slim SEO.
}

/**
 * Get image data for Open Graph from an attachment.
 *
 * @param int $attachment_id Attachment ID.
 *
 * @return array{url: string, width: int, height: int, alt: string}|null
 */
function jaws_get_og_image( $attachment_id ) {
	if ( ! $attachment_id || ! wp_attachment_is_image( $attachment_id ) ) {
		return null;
	}

	$image = wp_get_attachment_image_src( $attachment_id, 'large' );

	if ( ! $image ) {
		return null;
	}

	return [
		'url'    => $image[0],
		'width'  => (int) $image[1],
		'height' => (int) $image[2],
		'alt'    => (string) get_post_meta( $attachment_id, '_wp_attachment_image_alt', true ),
	];
}

/**
 * Build the Open Graph data for the current request.
 *
 * @return array{title: string, site_name: string, description: string, url: string, type: string, image: array|null}
 */
function jaws_get_og_data() {
	$site_name   = get_bloginfo( 'name' );
	$description = get_bloginfo( 'description' );
	$title       = wp_get_document_title();
	$url         = '';
	$type        = 'website';
	$image       = jaws_get_og_image( (int) get_theme_mod( 'custom_logo' ) );

	if ( is_front_page() ) {
		$url = home_url( '/' );
	} elseif ( is_home() ) {
		$posts_page = (int) get_option( 'page_for_posts' );
		$url        = $posts_page ? get_permalink( $posts_page ) : home_url( '/' );
	} elseif ( is_singular() ) {
		$post = get_queried_object();
		$url  = get_permalink( $post );
		$type = 'article';

		if ( $post instanceof WP_Post && ! post_password_required( $post ) ) {
			$text = has_excerpt( $post ) ? $post->post_excerpt : excerpt_remove_blocks( strip_shortcodes( $post->post_content ) );
			$text = wp_trim_words( wp_strip_all_tags( $text ), 30, '…' );

			if ( $text ) {
				$description = $text;
			}
		}

		if ( is_attachment() ) {
			$image = jaws_get_og_image( get_queried_object_id() ) ?? $image;
		} elseif ( has_post_thumbnail( $post ) ) {
			$image = jaws_get_og_image( (int) get_post_thumbnail_id( $post ) ) ?? $image;
		}
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$term      = get_queried_object();
		$term_link = $term instanceof WP_Term ? get_term_link( $term ) : '';
		$url       = is_wp_error( $term_link ) ? '' : $term_link;

		if ( $term instanceof WP_Term && $term->description ) {
			$description = wp_trim_words( wp_strip_all_tags( $term->description ), 30, '…' );
		}
	} elseif ( is_post_type_archive() ) {
		$post_type = get_query_var( 'post_type' );
		$post_type = is_array( $post_type ) ? reset( $post_type ) : $post_type;
		$url       = (string) get_post_type_archive_link( $post_type );
	} elseif ( is_author() ) {
		$url = get_author_posts_url( get_queried_object_id() );
	} elseif ( is_search() ) {
		$url = get_search_link();
	}

	return [
		'title'       => $title,
		'site_name'   => $site_name,
		'description' => $description,
		'url'         => $url,
		'type'        => $type,
		'image'       => $image,
	];
}

/**
 * Print Open Graph and description meta tags.
 *
 * @return void
 */
function jaws_print_og_tags() {
	/**
	 * Filters whether the theme prints Open Graph tags.
	 *
	 * @param bool $enabled Default true unless a known SEO plugin is active.
	 */
	if ( is_404() || ! apply_filters( 'jaws_enable_og_tags', ! jaws_seo_plugin_active() ) ) {
		return;
	}

	$data = jaws_get_og_data();

	printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( $data['title'] ) );
	printf( '<meta property="og:site_name" content="%s">' . "\n", esc_attr( $data['site_name'] ) );
	printf( '<meta property="og:type" content="%s">' . "\n", esc_attr( $data['type'] ) );
	printf( '<meta property="og:locale" content="%s">' . "\n", esc_attr( get_locale() ) );

	if ( $data['url'] ) {
		printf( '<meta property="og:url" content="%s">' . "\n", esc_url( $data['url'] ) );
	}

	if ( $data['description'] ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $data['description'] ) );
		printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( $data['description'] ) );
	}

	if ( ! empty( $data['image']['url'] ) ) {
		printf( '<meta property="og:image" content="%s">' . "\n", esc_url( $data['image']['url'] ) );

		if ( ! empty( $data['image']['width'] ) && ! empty( $data['image']['height'] ) ) {
			printf( '<meta property="og:image:width" content="%d">' . "\n", (int) $data['image']['width'] );
			printf( '<meta property="og:image:height" content="%d">' . "\n", (int) $data['image']['height'] );
		}

		if ( ! empty( $data['image']['alt'] ) ) {
			printf( '<meta property="og:image:alt" content="%s">' . "\n", esc_attr( $data['image']['alt'] ) );
		}
	}

	printf( '<meta name="twitter:card" content="%s">' . "\n", empty( $data['image']['url'] ) ? 'summary' : 'summary_large_image' );
}
add_action( 'wp_head', 'jaws_print_og_tags', 5 );
