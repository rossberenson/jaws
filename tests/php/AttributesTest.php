<?php
/**
 * Attribute and class helper tests.
 *
 * @package jaws
 */

namespace Jaws\Tests;

/**
 * Tests jaws_get_attributes(), jaws_get_formatted_args(), jaws_get_block_classes() and jaws_setup_block_defaults().
 */
class AttributesTest extends TestCase {

	public function test_attributes_join_arrays_and_skip_internal_keys(): void {
		$html = jaws_get_attributes(
			[
				'class'    => [ 'a', 'b' ],
				'id'       => 'x',
				'fields'   => [ 'ignored' ],
				'tabindex' => 0,
				'hidden'   => '',
				'alt'      => '',
			]
		);

		$this->assertSame( 'class="a b" id="x" tabindex="0" hidden alt=""', $html );
	}

	public function test_formatted_args_merge_string_classes(): void {
		$args = jaws_get_formatted_args(
			[
				'class' => [ 'section' ],
				'id'    => '',
			],
			[
				'class' => 'one  two',
				'id'    => 'anchor',
			]
		);

		$this->assertSame( [ 'section', 'one', 'two' ], $args['class'] );
		$this->assertSame( 'anchor', $args['id'] );
	}

	public function test_formatted_args_without_default_class(): void {
		$args = jaws_get_formatted_args( [], [ 'class' => [ 'x' ] ] );

		$this->assertSame( [ 'x' ], $args['class'] );
	}

	public function test_block_classes_from_editor_settings(): void {
		$classes = jaws_get_block_classes(
			[
				'className'       => 'custom  is-style-dark',
				'backgroundColor' => 'purple',
				'textColor'       => 'white',
				'align'           => 'full',
			]
		);

		$this->assertSame(
			[ 'custom', 'is-style-dark', 'has-background', 'has-purple-background-color', 'has-text-color', 'has-white-color', 'alignfull', 'is-full' ],
			$classes
		);
		$this->assertTrue( jaws_is_block_style( 'dark', $classes ) );
		$this->assertTrue( jaws_is_block_variation( 'custom', [ 'class' => $classes ] ) );
	}

	public function test_setup_block_defaults_returns_defaults_and_attributes(): void {
		[ $defaults, $atts ] = jaws_setup_block_defaults(
			[
				'class' => [ 'jaws-acf-section' ],
				'id'    => 'intro',
			],
			[],
			[ 'align' => 'wide' ]
		);

		$this->assertSame( [ 'jaws-acf-section', 'alignwide', 'is-wide' ], $defaults['class'] );
		$this->assertSame( 'class="jaws-acf-section alignwide is-wide" id="intro"', $atts );
	}

	public function test_relative_url_and_maybe_get(): void {
		\Brain\Monkey\Functions\when( 'site_url' )->justReturn( 'https://example.test' );

		$this->assertSame( 'wp-content/x.svg', jaws_get_asset_relative_url( 'https://example.test/wp-content/x.svg' ) );
		$this->assertSame( 'https://cdn.test/x.svg', jaws_get_asset_relative_url( 'https://cdn.test/x.svg' ) );
		$this->assertSame( 'd', jaws_maybe_get( [], 'missing', 'd' ) );
	}
}
