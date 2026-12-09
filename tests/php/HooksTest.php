<?php
/**
 * Hook callback tests.
 *
 * @package jaws
 */

namespace Jaws\Tests;

use Brain\Monkey\Filters;
use Brain\Monkey\Functions;
use WP_Block_Editor_Context;
use WP_Block_Type_Registry;

/**
 * Tests filter callbacks registered by the theme.
 */
class HooksTest extends TestCase {

	protected function setUp(): void {
		parent::setUp();
		WP_Block_Type_Registry::$registered = [ 'core/paragraph', 'core/heading', 'core/block', 'jaws/callout', 'jaws/acf-section', 'acme/other' ];
	}

	public function test_allowed_blocks_only_restricts_post_editor(): void {
		$this->assertTrue( jaws_allowed_block_types( true, new WP_Block_Editor_Context() ) );
	}

	public function test_allowed_blocks_includes_theme_blocks_and_drops_unregistered(): void {
		$allowed = jaws_allowed_block_types( true, new WP_Block_Editor_Context( (object) [ 'ID' => 1 ] ) );

		$this->assertContains( 'core/paragraph', $allowed );
		$this->assertContains( 'core/block', $allowed );
		$this->assertContains( 'jaws/callout', $allowed );
		$this->assertContains( 'jaws/acf-section', $allowed );
		$this->assertNotContains( 'wpforms/form-selector', $allowed, 'Inactive plugin blocks are removed.' );
		$this->assertNotContains( 'acme/other', $allowed );
		$this->assertSame( array_values( $allowed ), $allowed );
	}

	public function test_allowed_blocks_filter_can_allow_everything(): void {
		Filters\expectApplied( 'jaws_allowed_blocks' )->once()->andReturn( true );

		$this->assertTrue( jaws_allowed_block_types( true, new WP_Block_Editor_Context( (object) [ 'ID' => 1 ] ) ) );
	}

	public function test_svg_uploads_require_unfiltered_html(): void {
		Functions\when( 'current_user_can' )->justReturn( false );
		$this->assertArrayNotHasKey( 'svg', jaws_upload_mimes( [] ) );

		Functions\when( 'current_user_can' )->justReturn( true );
		$this->assertSame( 'image/svg+xml', jaws_upload_mimes( [] )['svg'] );
	}

	public function test_archive_prefix_removed_for_terms_only(): void {
		Functions\when( 'is_category' )->justReturn( true );
		Functions\when( 'is_tag' )->justReturn( false );
		Functions\when( 'is_tax' )->justReturn( false );
		$this->assertSame( '', jaws_archive_title_prefix( 'Category:' ) );

		Functions\when( 'is_category' )->justReturn( false );
		$this->assertSame( 'Author:', jaws_archive_title_prefix( 'Author:' ) );
	}

	public function test_pingback_header_removed(): void {
		$this->assertSame(
			[ 'A' => 'b' ],
			jaws_remove_pingback_header(
				[
					'A'          => 'b',
					'X-Pingback' => 'x',
				]
			)
		);
	}

	public function test_core_blocks_wrapped_in_div_not_span(): void {
		Functions\when( 'has_blocks' )->justReturn( true );

		$this->assertSame(
			'<div class="wp-block-list"><ul><li>x</li></ul></div>',
			jaws_wrap_core_blocks( '<ul><li>x</li></ul>', [ 'blockName' => 'core/list' ] )
		);
		$this->assertSame(
			'<div class="wp-block-freeform"><p>Classic</p></div>',
			jaws_wrap_core_blocks( '<p>Classic</p>', [ 'blockName' => null ] )
		);
		$this->assertSame( "\n\n", jaws_wrap_core_blocks( "\n\n", [ 'blockName' => null ] ) );
		$this->assertSame( '<h2>x</h2>', jaws_wrap_core_blocks( '<h2>x</h2>', [ 'blockName' => 'core/heading' ] ) );
	}
}
