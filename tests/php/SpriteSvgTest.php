<?php
/**
 * SVG sprite markup tests.
 *
 * @package jaws
 */

namespace Jaws\Tests;

use Brain\Monkey\Functions;

/**
 * Tests jaws_get_sprite_svg().
 */
class SpriteSvgTest extends TestCase {

	protected function setUp(): void {
		parent::setUp();
		Functions\when( 'is_admin' )->justReturn( false );
		Functions\when( 'wp_unique_id' )->alias( static fn( $prefix ) => $prefix . '1' );
	}

	public function test_decorative_icon_is_hidden_and_has_valid_attributes(): void {
		$svg = jaws_get_sprite_svg(
			[
				'icon'   => 'arrow',
				'width'  => 24,
				'height' => 24,
			]
		);

		$this->assertSame( '<svg class="icon icon-arrow" height="24" width="24" aria-hidden="true" focusable="false"><use href="#arrow"></use></svg>', $svg );
		$this->assertStringNotContainsString( '&quot;', $svg );
		$this->assertStringNotContainsString( 'role=', $svg );
	}

	public function test_titled_icon_is_labelled_image(): void {
		$svg = jaws_get_sprite_svg(
			[
				'icon'  => 'search',
				'title' => 'Search',
				'desc'  => 'Magnifying glass',
			]
		);

		$this->assertStringContainsString( 'role="img"', $svg );
		$this->assertStringContainsString( 'aria-labelledby="icon-search-1-title icon-search-1-desc"', $svg );
		$this->assertStringContainsString( '<title id="icon-search-1-title">Search</title>', $svg );
		$this->assertStringNotContainsString( 'aria-hidden', $svg );
	}

	public function test_missing_icon_returns_empty_string(): void {
		Functions\expect( '_doing_it_wrong' )->once();

		$this->assertSame( '', jaws_get_sprite_svg( [] ) );
	}
}
