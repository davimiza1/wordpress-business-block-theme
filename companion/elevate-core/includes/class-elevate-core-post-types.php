<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Elevate_Core_Post_Types {
	public function hooks(): void {
		add_action( 'init', array( $this, 'register' ) );
		add_shortcode( 'elevate_content_grid', array( $this, 'shortcode' ) );
	}

	public function register(): void {
		$types = array(
			'elevate_service'     => array( 'Services', 'Service', 'dashicons-admin-tools' ),
			'elevate_portfolio'   => array( 'Portfolio', 'Project', 'dashicons-portfolio' ),
			'elevate_testimonial' => array( 'Testimonials', 'Testimonial', 'dashicons-format-quote' ),
		);

		foreach ( $types as $slug => $config ) {
			register_post_type(
				$slug,
				array(
					'labels'       => array(
						'name'          => __( $config[0], 'elevate-core' ), // phpcs:ignore WordPress.WP.I18n.NonSingularStringLiteralText
						'singular_name' => __( $config[1], 'elevate-core' ), // phpcs:ignore WordPress.WP.I18n.NonSingularStringLiteralText
						'add_new_item'  => sprintf( __( 'Add New %s', 'elevate-core' ), $config[1] ),
						'edit_item'     => sprintf( __( 'Edit %s', 'elevate-core' ), $config[1] ),
					),
					'public'       => true,
					'show_in_rest' => true,
					'menu_icon'    => $config[2],
					'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
					'has_archive'  => true,
					'rewrite'      => array( 'slug' => str_replace( 'elevate_', '', $slug ) ),
				)
			);
		}
	}

	/**
	 * Render a portable content grid.
	 *
	 * @param array<string,mixed> $attributes Shortcode attributes.
	 */
	public function shortcode( array $attributes ): string {
		$attributes = shortcode_atts(
			array(
				'type'  => 'elevate_service',
				'count' => 3,
			),
			$attributes,
			'elevate_content_grid'
		);
		$allowed    = array( 'elevate_service', 'elevate_portfolio', 'elevate_testimonial' );
		$post_type  = in_array( $attributes['type'], $allowed, true ) ? $attributes['type'] : 'elevate_service';
		$query      = new WP_Query(
			array(
				'post_type'      => $post_type,
				'posts_per_page' => max( 1, min( 12, absint( $attributes['count'] ) ) ),
				'no_found_rows'  => true,
			)
		);

		ob_start();
		?>
		<div class="elevate-core-grid">
			<?php while ( $query->have_posts() ) : $query->the_post(); ?>
				<article class="elevate-core-card">
					<?php if ( has_post_thumbnail() ) : ?><a href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'large' ); ?></a><?php endif; ?>
					<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
					<?php the_excerpt(); ?>
				</article>
			<?php endwhile; ?>
		</div>
		<?php
		wp_reset_postdata();
		return (string) ob_get_clean();
	}
}

