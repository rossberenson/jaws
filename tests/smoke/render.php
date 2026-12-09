<?php
/**
 * Render one front-end URL through the real template loader and print a JSON
 * report. Used by tests/smoke/run.mjs, for example:
 *
 * Run: wp --require=tests/smoke/bootstrap.php eval-file tests/smoke/render.php /some/path/
 *
 * @package jaws
 */

// phpcs:disable WordPress.PHP.DevelopmentFunctions, WordPress.Security, WordPress.WP.GlobalVariablesOverride

$jaws_path = $args[0] ?? '/';

if ( 'BLOCKS' === $jaws_path ) {
	// Render theme blocks directly. The first post's content is replaced in
	// memory only (never saved) so has_blocks() is true, as on a real page.
	$jaws_posts = get_posts( [ 'numberposts' => 1 ] );
	if ( $jaws_posts ) {
		$GLOBALS['post']               = $jaws_posts[0];
		$GLOBALS['post']->post_content = '<!-- wp:paragraph --><p>x</p><!-- /wp:paragraph -->';
	}

	$jaws_html = do_blocks( '<!-- wp:jaws/callout --><!-- wp:paragraph --><p>Hello callout</p><!-- /wp:paragraph --><!-- /wp:jaws/callout -->' )
		. do_blocks( '<!-- wp:list --><ul class="wp-block-list"><li>One</li></ul><!-- /wp:list -->' );

	echo wp_json_encode(
		[
			'path'       => $jaws_path,
			'status'     => 200,
			'template'   => '',
			'html'       => $jaws_html,
			'errors'     => $GLOBALS['jaws_smoke_errors'],
			'registered' => array_values( array_filter( array_keys( WP_Block_Type_Registry::get_instance()->get_all_registered() ), static fn( $name ) => str_starts_with( $name, 'jaws/' ) ) ),
		]
	);
	return;
}

$parts                     = wp_parse_url( $jaws_path );
$_SERVER['REQUEST_URI']    = $jaws_path;
$_SERVER['REQUEST_METHOD'] = 'GET';
$_SERVER['HTTP_HOST']      = wp_parse_url( home_url(), PHP_URL_HOST );
$_SERVER['SERVER_NAME']    = $_SERVER['HTTP_HOST'];
$_GET                      = [];
parse_str( $parts['query'] ?? '', $_GET );

remove_action( 'template_redirect', 'redirect_canonical' );
remove_action( 'template_redirect', 'wp_redirect_admin_locations', 1000 );

if ( ! defined( 'WP_USE_THEMES' ) ) {
	define( 'WP_USE_THEMES', true );
}

$jaws_template = '';
add_filter(
	'template_include',
	static function ( $template ) use ( &$jaws_template ) {
		$jaws_template = basename( $template );
		return $template;
	},
	PHP_INT_MAX
);

wp();

ob_start();
require ABSPATH . WPINC . '/template-loader.php';
$jaws_html = ob_get_clean();

echo wp_json_encode(
	[
		'path'     => $jaws_path,
		'status'   => is_404() ? 404 : 200,
		'template' => $jaws_template,
		'html'     => $jaws_html,
		'errors'   => $GLOBALS['jaws_smoke_errors'],
	]
);
