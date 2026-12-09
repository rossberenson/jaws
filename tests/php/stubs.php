<?php
/**
 * Minimal stand-ins for WordPress classes used by the code under test.
 *
 * @package jaws
 */

// phpcs:disable Generic.Files.OneObjectStructurePerFile.MultipleFound, Squiz.Commenting

if ( ! class_exists( 'WP_Block_Type_Registry' ) ) {
	class WP_Block_Type_Registry {
		public static $registered = [];

		private static $instance;

		public static function get_instance() {
			self::$instance ??= new self();
			return self::$instance;
		}

		public function get_all_registered() {
			return array_fill_keys( self::$registered, true );
		}

		public function is_registered( $name ) {
			return in_array( $name, self::$registered, true );
		}
	}
}

if ( ! class_exists( 'WP_Block_Editor_Context' ) ) {
	class WP_Block_Editor_Context {
		public $post;

		public function __construct( $post = null ) {
			$this->post = $post;
		}
	}
}
