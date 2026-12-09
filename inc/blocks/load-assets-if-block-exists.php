<?php
/**
 * Load core block styles only for blocks that are on the page.
 *
 * @see https://developer.wordpress.org/reference/hooks/should_load_separate_core_block_assets/
 *
 * @package jaws
 */

add_filter( 'should_load_separate_core_block_assets', '__return_true' );
