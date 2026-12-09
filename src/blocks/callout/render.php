<?php
/**
 * Callout block front-end markup.
 *
 * @var array    $attributes Block attributes.
 * @var string   $content    Rendered inner blocks.
 * @var WP_Block $block      Block instance.
 *
 * @package jaws
 */

if ( '' === trim( wp_strip_all_tags( $content ?? '' ) ) ) {
	return;
}
?>
<div <?php echo get_block_wrapper_attributes( [ 'class' => 'jaws-callout' ] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by core. ?>>
	<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rendered inner blocks. ?>
</div>
