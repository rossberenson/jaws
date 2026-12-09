<?php
/**
 * ACF Section block template.
 *
 * Variables provided by ACF:
 *
 * @var array  $block      Block settings and attributes.
 * @var string $content    Inner block content (unused).
 * @var bool   $is_preview True while rendering in the editor.
 * @var int    $post_id    Current post ID.
 *
 * @package jaws
 */

$block      = $block ?? [];
$is_preview = $is_preview ?? false;
$fields     = jaws_get_acf_fields( [ 'heading', 'content' ], $block['id'] ?? false );
$heading    = is_array( $fields ) ? (string) $fields['heading'] : '';
$text       = is_array( $fields ) ? (string) $fields['content'] : '';

if ( ! $heading && ! $text && ! $is_preview ) {
	return;
}

[ , $atts ] = jaws_setup_block_defaults(
	[
		'class' => [ 'jaws-acf-section' ],
		'id'    => $block['anchor'] ?? '',
	],
	$args ?? [],
	$block
);
?>
<section <?php echo $atts; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in jaws_get_attributes(). ?>>
	<div class="jaws-acf-section__inner">
		<?php if ( $heading ) : ?>
			<h2 class="jaws-acf-section__heading"><?php echo esc_html( $heading ); ?></h2>
		<?php endif; ?>

		<?php if ( $text ) : ?>
			<div class="jaws-acf-section__content"><?php echo wp_kses_post( wpautop( $text ) ); ?></div>
		<?php endif; ?>

		<?php if ( $is_preview && ! $heading && ! $text ) : ?>
			<p class="jaws-acf-section__placeholder"><?php esc_html_e( 'Add a heading and text in the block settings.', 'jaws' ); ?></p>
		<?php endif; ?>
	</div>
</section>
