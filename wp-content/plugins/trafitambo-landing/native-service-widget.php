<?php
defined( 'ABSPATH' ) || exit;

final class Trafitambo_Service_Widget extends \Elementor\Widget_Base {
	public function get_name() {
		return 'trafitambo-service-form';
	}

	public function get_title() {
		return 'Formulario de Trafitambos';
	}

	public function get_icon() {
		return 'eicon-form-horizontal';
	}

	public function get_categories() {
		return array( 'trafitambo' );
	}

	protected function is_dynamic_content(): bool {
		return true;
	}

	protected function register_controls() {
		$this->start_controls_section( 'tl_form', array( 'label' => 'Formulario' ) );
		$this->add_control( 'form_type', array(
			'label' => 'Tipo',
			'type' => \Elementor\Controls_Manager::SELECT,
			'options' => array( 'contacto' => 'Contacto', 'rastreo' => 'Rastreo de pedidos' ),
			'default' => 'contacto',
		) );
		$this->end_controls_section();
	}

	protected function render() {
		$form = 'rastreo' === $this->get_settings_for_display( 'form_type' ) ? 'rastreo' : 'contacto';
		$route = 'rastreo' === $form ? 'envios-internacionales' : 'contacto';
		$dom = trafitambo_service_dom( trafitambo_layout_source( $route ) );
		$xpath = new DOMXPath( $dom );
		$node = $xpath->query( '//*[@data-tl-service-fragment="' . $form . '"]' )->item( 0 );
		if ( $node ) {
			echo trafitambo_prepare_wp_markup( $dom->saveHTML( $node ) );
		}
	}
}
