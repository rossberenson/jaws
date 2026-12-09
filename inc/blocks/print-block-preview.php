<?php
/**
 * Print a block preview image.
 *
 * @package jaws
 */

/**
 * Print a block's inserter preview image.
 *
 * Use it in an ACF block template when `$block['data']['_is_preview']` is set
 * and the block folder ships a preview image (copied to build/blocks/{dir}/).
 *
 * @param string $block_directory Block directory name inside build/blocks.
 * @param string $alt             Alt text for the image.
 * @param string $filename        Optional. Image filename. Default 'preview.jpg'.
 *
 * @return void
 */
function jaws_print_block_preview( $block_directory, $alt, $filename = 'preview.jpg' ) {
	$relative = 'build/blocks/' . sanitize_file_name( $block_directory ) . '/' . sanitize_file_name( $filename );

	if ( ! file_exists( get_theme_file_path( $relative ) ) ) {
		return;
	}
	?>
	<figure class="jaws-block-preview">
		<img src="<?php echo esc_url( get_theme_file_uri( $relative ) ); ?>" alt="<?php echo esc_attr( $alt ); ?>">
	</figure>
	<?php
}
