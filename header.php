<?php
/**
 * The header for our theme.
 *
 * Displays the <head> section, the skip link, the site header and opens <main>.
 * The matching closing tags live in footer.php.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package jaws
 */

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#main"><?php esc_html_e( 'Skip to content', 'jaws' ); ?></a>

<div class="site-wrapper">

	<header class="site-header">
		<div class="site-header__inner">

			<div class="site-branding">
				<?php if ( has_custom_logo() ) : ?>
					<?php the_custom_logo(); ?>
				<?php else : ?>
					<a class="site-title" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"<?php echo is_front_page() ? ' aria-current="page"' : ''; ?>>
						<?php bloginfo( 'name' ); ?>
					</a>
				<?php endif; ?>

				<?php if ( get_bloginfo( 'description', 'display' ) ) : ?>
					<p class="site-description"><?php bloginfo( 'description' ); ?></p>
				<?php endif; ?>
			</div>

			<?php if ( has_nav_menu( 'primary' ) ) : ?>
				<nav class="site-navigation" aria-label="<?php esc_attr_e( 'Primary', 'jaws' ); ?>">
					<button class="menu-toggle" type="button" aria-controls="primary-menu" aria-expanded="false" hidden>
						<span class="menu-toggle__icon" aria-hidden="true"></span>
						<span class="menu-toggle__label"><?php esc_html_e( 'Menu', 'jaws' ); ?></span>
					</button>

					<?php
					wp_nav_menu(
						[
							'theme_location' => 'primary',
							'menu_id'        => 'primary-menu',
							'menu_class'     => 'menu',
							'container'      => false,
							'depth'          => 2,
							'fallback_cb'    => false,
						]
					);
					?>
				</nav>
			<?php endif; ?>

		</div>
	</header>

	<main id="main" class="site-main">
