<?php
/**
 * Site footer.
 *
 * @package ElevateBusiness
 */
?>
</main>
<?php if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'footer' ) ) : ?>
	<footer class="site-footer" id="colophon">
		<div class="elevate-container">
			<div class="site-footer__grid">
				<div>
					<h2><?php bloginfo( 'name' ); ?></h2>
					<p><?php bloginfo( 'description' ); ?></p>
				</div>
				<div>
					<h3><?php esc_html_e( 'Explore', 'elevate-business' ); ?></h3>
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'footer',
							'container'      => false,
							'fallback_cb'    => false,
						)
					);
					?>
				</div>
				<div>
					<h3><?php esc_html_e( 'Start a project', 'elevate-business' ); ?></h3>
					<p><a href="mailto:hello@example.com">hello@example.com</a></p>
				</div>
			</div>
			<div class="site-footer__bottom">
				<?php
				printf(
					esc_html__( '© %1$s %2$s. Powered by WordPress.', 'elevate-business' ),
					esc_html( gmdate( 'Y' ) ),
					esc_html( get_bloginfo( 'name' ) )
				);
				?>
			</div>
		</div>
	</footer>
<?php endif; ?>
<?php wp_footer(); ?>
</body>
</html>

