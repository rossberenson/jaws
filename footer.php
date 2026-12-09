<?php
/**
 * The template for displaying the footer.
 *
 * Closes <main> and .site-wrapper opened in header.php.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package jaws
 */

?>
	</main>

	<footer class="site-footer">
		<div class="site-footer__inner">

			<?php if ( has_nav_menu( 'footer' ) ) : ?>
				<nav class="footer-navigation" aria-label="<?php esc_attr_e( 'Footer', 'jaws' ); ?>">
					<?php
					wp_nav_menu(
						[
							'theme_location' => 'footer',
							'menu_class'     => 'menu',
							'container'      => false,
							'depth'          => 1,
							'fallback_cb'    => false,
						]
					);
					?>
				</nav>
			<?php endif; ?>

			<p class="site-info">
				<?php
				printf(
					/* translators: 1: current year, 2: site name. */
					esc_html__( '&copy; %1$s %2$s', 'jaws' ),
					esc_html( wp_date( 'Y' ) ),
					esc_html( get_bloginfo( 'name' ) )
				);
				?>
			</p>

		</div>
	</footer>

</div><!-- .site-wrapper -->

<?php wp_footer(); ?>

</body>
</html>
