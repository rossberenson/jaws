<?php
/**
 * Base test case.
 *
 * @package jaws
 */

namespace Jaws\Tests;

use Brain\Monkey;
use Brain\Monkey\Functions;

/**
 * Sets up Brain Monkey and common WordPress function stubs.
 */
abstract class TestCase extends \PHPUnit\Framework\TestCase {

	protected function setUp(): void {
		parent::setUp();
		Monkey\setUp();

		Functions\stubs(
			[
				'esc_attr',
				'esc_html',
				'esc_html__',
				'__',
				'sanitize_html_class',
				'untrailingslashit' => static fn( $value ) => rtrim( $value, '/\\' ),
				'wp_parse_args'     => static fn( $args, $defaults = [] ) => array_merge( $defaults, (array) $args ),
				'esc_url'           => static fn( $url ) => $url,
			]
		);
	}

	protected function tearDown(): void {
		Monkey\tearDown();
		parent::tearDown();
	}
}
