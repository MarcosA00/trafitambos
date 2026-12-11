<?php
defined( 'ABSPATH' ) || exit;

final class Trafitambo_Layout_Widget extends \Elementor\Widget_Base {
	private string $block;
	private array $source;
	private string $route;

	public function __construct( $data = array(), $args = null ) {
		$this->block  = $args['trafitambo_block'];
		$this->source = $args['trafitambo_source'];
		$this->route  = $args['trafitambo_route'];
		parent::__construct( $data, $args );
	}

	public function get_default_args( $item = null ) {
		return parent::get_default_args( $item ) + array(
			'trafitambo_block'  => $this->block,
			'trafitambo_source' => $this->source,
			'trafitambo_route'  => $this->route,
		);
	}

	public function get_name() {
		return 'trafitambo-' . $this->block;
	}

	public function get_title() {
		return $this->source['label'];
	}

	public function get_icon() {
		return 'eicon-section';
	}

	public function get_categories() {
		return array( 'trafitambo' );
	}

	protected function is_dynamic_content(): bool {
		return true;
	}

	protected function register_controls() {
		$this->start_controls_section( 'trafitambo_content', array( 'label' => 'Contenido' ) );
		$this->add_control( 'layout_route', array(
			'type'    => \Elementor\Controls_Manager::HIDDEN,
			'default' => $this->route ?: 'inicio',
		) );
		foreach ( trafitambo_layout_fields( $this->source['html'] ) as $key => $field ) {
			$this->add_control( $key, array(
				'label' => $field['label'],
				'type'  => \Elementor\Controls_Manager::TEXTAREA,
				'rows'  => 2,
			) );
		}
		foreach ( trafitambo_layout_images( $this->source['html'] ) as $label ) {
			$this->add_control( 'photo_' . sanitize_title( $label ), array(
				'label' => $label,
				'type'  => \Elementor\Controls_Manager::MEDIA,
			) );
		}
		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$key = $settings['layout_route'] ?? 'inicio';
		$route = 'inicio' === $key ? '' : $key;
		if ( array_key_exists( $route, trafitambo_layout_routes() ) ) {
			echo trafitambo_layout_render_block( $route, $this->block, $settings );
		}
	}
}
