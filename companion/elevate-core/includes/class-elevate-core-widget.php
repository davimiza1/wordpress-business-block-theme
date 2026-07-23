<?php

if ( ! defined( 'ABSPATH' ) || ! class_exists( '\Elementor\Widget_Base' ) ) {
	exit;
}

final class Elevate_Core_Widget extends \Elementor\Widget_Base {
	public function get_name(): string {
		return 'elevate-content-grid';
	}

	public function get_title(): string {
		return esc_html__( 'Elevate Content Grid', 'elevate-core' );
	}

	public function get_icon(): string {
		return 'eicon-posts-grid';
	}

	public function get_categories(): array {
		return array( 'general' );
	}

	protected function register_controls(): void {
		$this->start_controls_section( 'content', array( 'label' => esc_html__( 'Content', 'elevate-core' ) ) );
		$this->add_control(
			'post_type',
			array(
				'label'   => esc_html__( 'Content type', 'elevate-core' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'elevate_service',
				'options' => array(
					'elevate_service'     => esc_html__( 'Services', 'elevate-core' ),
					'elevate_portfolio'   => esc_html__( 'Portfolio', 'elevate-core' ),
					'elevate_testimonial' => esc_html__( 'Testimonials', 'elevate-core' ),
				),
			)
		);
		$this->add_control(
			'count',
			array(
				'label'   => esc_html__( 'Items', 'elevate-core' ),
				'type'    => \Elementor\Controls_Manager::NUMBER,
				'default' => 3,
				'min'     => 1,
				'max'     => 12,
			)
		);
		$this->add_responsive_control(
			'columns',
			array(
				'label'     => esc_html__( 'Columns', 'elevate-core' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => '3',
				'options'   => array( '1' => '1', '2' => '2', '3' => '3', '4' => '4' ),
				'selectors' => array( '{{WRAPPER}} .elevate-core-grid' => 'grid-template-columns: repeat({{VALUE}}, minmax(0, 1fr));' ),
			)
		);
		$this->end_controls_section();

		$this->start_controls_section(
			'style',
			array(
				'label' => esc_html__( 'Cards', 'elevate-core' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);
		$this->add_control(
			'accent',
			array(
				'label'     => esc_html__( 'Accent', 'elevate-core' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#0f766e',
				'selectors' => array( '{{WRAPPER}} .elevate-core-card a' => 'color: {{VALUE}};' ),
			)
		);
		$this->end_controls_section();
	}

	protected function render(): void {
		$settings = $this->get_settings_for_display();
		echo do_shortcode( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			sprintf(
				'[elevate_content_grid type="%s" count="%d"]',
				esc_attr( $settings['post_type'] ),
				absint( $settings['count'] )
			)
		);
	}
}

