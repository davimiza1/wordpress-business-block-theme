<?php
/**
 * Site header.
 *
 * @package ElevateBusiness
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'header' ) ) : ?>
	<?php
	$header_classes = array( 'site-header' );
	if ( get_theme_mod( 'elevate_sticky_header', true ) ) {
		$header_classes[] = 'is-sticky';
	}
	if ( is_front_page() && get_theme_mod( 'elevate_transparent_header', false ) ) {
		$header_classes[] = 'is-transparent';
	}
	?>
	<header class="<?php echo esc_attr( implode( ' ', $header_classes ) ); ?>">
		<div class="elevate-container site-header__inner">
			<div class="site-branding">
				<?php if ( has_custom_logo() ) : ?>
					<?php the_custom_logo(); ?>
				<?php else : ?>
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
					<span><?php bloginfo( 'name' ); ?></span>
					</a>
				<?php endif; ?>
			</div>
			<button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-menu">
				<span class="screen-reader-text"><?php esc_html_e( 'Toggle navigation', 'elevate-business' ); ?></span>
				<span aria-hidden="true">☰</span>
			</button>
			<nav class="primary-navigation" aria-label="<?php esc_attr_e( 'Primary navigation', 'elevate-business' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'menu_id'        => 'primary-menu',
						'menu_class'     => 'primary-menu',
						'container'      => false,
						'fallback_cb'    => 'wp_page_menu',
					)
				);
				?>
			</nav>
		</div>
	</header>
<?php endif; ?>
<main id="primary" class="site-main">
