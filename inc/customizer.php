<?php
/**
 * Customizer controls and generated design variables.
 *
 * @package ElevateBusiness
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register presentation controls.
 *
 * @param WP_Customize_Manager $customizer Manager instance.
 */
function elevate_business_customize_register( WP_Customize_Manager $customizer ): void {
	$customizer->add_section(
		'elevate_layout',
		array(
			'title'    => __( 'Elevate Theme Options', 'elevate-business' ),
			'priority' => 30,
		)
	);

	$customizer->add_setting(
		'elevate_accent_color',
		array(
			'default'           => '#0f766e',
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'refresh',
		)
	);
	$customizer->add_control(
		new WP_Customize_Color_Control(
			$customizer,
			'elevate_accent_color',
			array(
				'label'   => __( 'Accent color', 'elevate-business' ),
				'section' => 'elevate_layout',
			)
		)
	);

	$customizer->add_setting(
		'elevate_container_width',
		array(
			'default'           => 1180,
			'sanitize_callback' => 'elevate_business_sanitize_width',
		)
	);
	$customizer->add_control(
		'elevate_container_width',
		array(
			'label'       => __( 'Container width (px)', 'elevate-business' ),
			'section'     => 'elevate_layout',
			'type'        => 'number',
			'input_attrs' => array( 'min' => 960, 'max' => 1440, 'step' => 10 ),
		)
	);

	$customizer->add_setting(
		'elevate_blog_layout',
		array(
			'default'           => 'grid',
			'sanitize_callback' => 'elevate_business_sanitize_blog_layout',
		)
	);
	$customizer->add_control(
		'elevate_blog_layout',
		array(
			'label'   => __( 'Blog layout', 'elevate-business' ),
			'section' => 'elevate_layout',
			'type'    => 'select',
			'choices' => array(
				'grid' => __( 'Three-column grid', 'elevate-business' ),
				'list' => __( 'Single-column list', 'elevate-business' ),
			),
		)
	);

	$checkboxes = array(
		'elevate_sticky_header'     => array( __( 'Sticky header', 'elevate-business' ), true ),
		'elevate_transparent_header' => array( __( 'Transparent header on front page', 'elevate-business' ), false ),
		'elevate_dark_mode'         => array( __( 'Dark presentation', 'elevate-business' ), false ),
		'elevate_disable_emojis'    => array( __( 'Disable WordPress emoji assets', 'elevate-business' ), true ),
	);

	foreach ( $checkboxes as $id => $config ) {
		$customizer->add_setting(
			$id,
			array(
				'default'           => $config[1],
				'sanitize_callback' => 'elevate_business_sanitize_checkbox',
			)
		);
		$customizer->add_control(
			$id,
			array(
				'label'   => $config[0],
				'section' => 'elevate_layout',
				'type'    => 'checkbox',
			)
		);
	}
}
add_action( 'customize_register', 'elevate_business_customize_register' );

function elevate_business_sanitize_checkbox( $value ): bool {
	return (bool) $value;
}

function elevate_business_sanitize_width( $value ): int {
	return max( 960, min( 1440, absint( $value ) ) );
}

function elevate_business_sanitize_blog_layout( string $value ): string {
	return in_array( $value, array( 'grid', 'list' ), true ) ? $value : 'grid';
}

/**
 * Print small dynamic values as CSS variables.
 */
function elevate_business_customizer_css(): void {
	$accent = sanitize_hex_color( get_theme_mod( 'elevate_accent_color', '#0f766e' ) );
	$width  = elevate_business_sanitize_width( get_theme_mod( 'elevate_container_width', 1180 ) );
	?>
	<style id="elevate-customizer-css">
		:root {
			--elevate-accent: <?php echo esc_html( $accent ?: '#0f766e' ); ?>;
			--elevate-container: <?php echo esc_html( (string) $width ); ?>px;
		}
		a { color: var(--elevate-accent); }
		.wp-block-button__link,
		.elevate-button { background-color: var(--elevate-accent); }
		.elevate-blog-list .elevate-post-grid { grid-template-columns: 1fr; }
	</style>
	<?php
}
add_action( 'wp_head', 'elevate_business_customizer_css', 20 );

