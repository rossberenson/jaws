<?php
/**
 * PHPUnit bootstrap: unit tests run without WordPress. WordPress functions are
 * mocked per test with Brain Monkey.
 *
 * @package jaws
 */

// Composer autoloader, base test case and WordPress class stand-ins.
require_once dirname( __DIR__, 2 ) . '/vendor/autoload.php';
require_once __DIR__ . '/TestCase.php';
require_once __DIR__ . '/stubs.php';

define( 'ABSPATH', sys_get_temp_dir() . '/' );

$jaws_theme_dir = dirname( __DIR__, 2 );

// Files under test. They only declare functions and add hooks, which Brain Monkey records.
foreach (
	[
		'inc/functions/get-attributes.php',
		'inc/functions/get-formatted-args.php',
		'inc/functions/get-block-classes.php',
		'inc/functions/setup-block-defaults.php',
		'inc/functions/get-sprite-svg.php',
		'inc/functions/get-asset-relative-url.php',
		'inc/functions/maybe-get.php',
		'inc/functions/is-block-style.php',
		'inc/functions/is-block-variation.php',
		'inc/blocks/allowed-blocks.php',
		'inc/blocks/wrap-core-blocks.php',
		'inc/hooks/custom-mime-types.php',
		'inc/hooks/remove-archive-title-prefix.php',
		'inc/hooks/security.php',
	] as $jaws_file
) {
	\Brain\Monkey\setUp();
	require_once $jaws_theme_dir . '/' . $jaws_file;
	\Brain\Monkey\tearDown();
}
