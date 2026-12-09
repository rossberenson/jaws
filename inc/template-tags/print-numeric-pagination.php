<?php
/**
 * Numeric pagination.
 *
 * @package jaws
 */

/**
 * Display numeric pagination on archive pages.
 *
 * @param array         $args  Optional. Arguments for paginate_links().
 * @param WP_Query|null $query Optional. A custom WP_Query; defaults to the main query.
 *
 * @return void
 */
function jaws_print_numeric_pagination( $args = [], $query = null ) {
	if ( ! $query instanceof WP_Query ) {
		global $wp_query;
		$query = $wp_query;
	}

	$total_pages = isset( $query->max_num_pages ) ? (int) $query->max_num_pages : 1;

	if ( $total_pages < 2 ) {
		return;
	}

	$defaults = [
		'prev_text'          => '<span aria-hidden="true">&laquo;</span><span class="screen-reader-text">' . esc_html__( 'Previous page', 'jaws' ) . '</span>',
		'next_text'          => '<span aria-hidden="true">&raquo;</span><span class="screen-reader-text">' . esc_html__( 'Next page', 'jaws' ) . '</span>',
		'before_page_number' => '<span class="screen-reader-text">' . esc_html__( 'Page', 'jaws' ) . ' </span>',
		'mid_size'           => 2,
		'total'              => $total_pages,
		'type'               => 'list',
	];

	$links = paginate_links( wp_parse_args( $args, $defaults ) );

	if ( empty( $links ) ) {
		return;
	}
	?>
	<nav class="pagination" aria-label="<?php esc_attr_e( 'Posts pagination', 'jaws' ); ?>">
		<?php echo wp_kses_post( $links ); ?>
	</nav>
	<?php
}
