<?php
defined( 'ABSPATH' ) || exit;

const TRAFITAMBO_NATIVE_SERVICES = array( 'envios-internacionales', 'contacto' );
const TRAFITAMBO_NATIVE_BACKUP = '_trafitambo_native_service_v1_backup';

function trafitambo_native_service_document( $route ) {
	if ( ! in_array( $route, TRAFITAMBO_NATIVE_SERVICES, true ) ) {
		return 0;
	}
	$page = get_page_by_path( $route, OBJECT, array( 'page' ) );
	return $page && 'publish' === $page->post_status && '1' === get_post_meta( $page->ID, '_trafitambo_native_service', true ) ? $page->ID : 0;
}

function trafitambo_service_dom( $html ) {
	$dom = new DOMDocument();
	$dom->loadHTML(
		'<!DOCTYPE html><html><head><meta charset="utf-8"></head><body>' . $html . '</body></html>',
		LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING
	);
	return $dom;
}

function trafitambo_native_service_content( $route, $source_id ) {
	$view = trafitambo_layout_source( $route );
	$blocks = trafitambo_layout_blocks( $view );
	$previous = json_decode( (string) get_post_meta( $source_id, '_elementor_data', true ), true );
	$sections = array();
	foreach ( $blocks as $block => $info ) {
		$settings = array();
		foreach ( (array) $previous as $section ) {
			$widget = $section['elements'][0]['elements'][0] ?? array();
			if ( 'trafitambo-' . $block === ( $widget['widgetType'] ?? '' ) ) {
				$settings = $widget['settings'];
				break;
			}
		}
		$dom = trafitambo_service_dom( trafitambo_layout_render_block( $route, $block, $settings ) );
		foreach ( $dom->getElementsByTagName( 'body' )->item( 0 )->childNodes as $node ) {
			if ( $node instanceof DOMElement ) {
				$sections[] = trafitambo_service_element( $node, "$route/$block", $info['label'] );
			}
		}
	}
	return $sections;
}

function trafitambo_service_element( DOMElement $node, $path, $name = '' ) {
	$id = substr( md5( $path ), 0, 7 );
	$tag = $node->tagName;
	$classes = trim( $node->getAttribute( 'class' ) );
	$original_id = $node->getAttribute( 'id' );
	$item = array( 'id' => $id, 'elType' => 'widget', 'elements' => array(), 'settings' => array() );
	$settings = array(
		'_css_classes' => trim( 'tl-native-widget ' . $classes ),
		'_element_id'  => $original_id,
	);
	$inner_html = '';
	foreach ( $node->childNodes as $child ) {
		$inner_html .= $node->ownerDocument->saveHTML( $child );
	}

	if ( $node->hasAttribute( 'data-tl-service-fragment' ) ) {
		$type = 'trafitambo-service-form';
		$settings = array( 'form_type' => $node->getAttribute( 'data-tl-service-fragment' ), '_css_classes' => 'tl-native-widget' );
	} elseif ( preg_match( '/^h[1-6]$/', $tag ) ) {
		$type = 'heading';
		$settings += array( 'title' => $inner_html, 'header_size' => $tag );
	} elseif ( 'img' === $tag ) {
		$type = 'image';
		$src = $node->getAttribute( 'src' );
		if ( str_starts_with( $src, home_url( '/' ) ) ) {
			$src = wp_make_link_relative( $src );
		}
		$settings += array(
			'image'      => array( 'url' => $src, 'id' => 0 ),
			'image_size' => 'full',
			'tl_alt'     => $node->getAttribute( 'alt' ),
		);
	} elseif ( 'a' === $tag && str_contains( $classes, 'tl-button' ) ) {
		$type = 'button';
		$link = $node->getAttribute( 'href' );
		$settings += array(
			'text'     => $node->textContent,
			'link'     => array( 'url' => str_starts_with( $link, home_url( '/' ) ) ? wp_make_link_relative( $link ) : $link ),
			'button_type' => '',
		);
	} elseif ( in_array( $tag, array( 'p', 'dl', 'a' ), true ) ) {
		$type = 'text-editor';
		$settings['_css_classes'] = 'tl-native-widget';
		$settings['editor'] = $node->ownerDocument->saveHTML( $node );
	} else {
		$children = array();
		foreach ( $node->childNodes as $index => $child ) {
			if ( $child instanceof DOMElement ) {
				$children[] = trafitambo_service_element( $child, "$path/$index" );
			}
		}
		return array(
			'id'       => $id,
			'elType'   => 'container',
			'settings' => array(
				'_title'        => $name,
				'content_width' => 'full',
				'html_tag'      => in_array( $tag, array( 'section', 'article' ), true ) ? $tag : 'div',
				'css_classes'   => trim( 'tl-native-container ' . $classes ),
				'css_id'        => $original_id,
				'tl_labelledby' => $node->getAttribute( 'aria-labelledby' ),
			),
			'elements' => $children,
		);
	}
	$item['widgetType'] = $type;
	$item['settings'] = $settings;
	return $item;
}

add_action( 'elementor/element/image/section_image/after_section_end', static function ( $widget ) {
	$widget->start_controls_section( 'tl_image_accessibility', array( 'label' => 'Accesibilidad' ) );
	$widget->add_control( 'tl_alt', array( 'label' => 'Texto alternativo', 'type' => \Elementor\Controls_Manager::TEXT ) );
	$widget->end_controls_section();
} );

add_action( 'elementor/frontend/container/before_render', static function ( $element ) {
	$label = $element->get_settings( 'tl_labelledby' );
	if ( $label ) {
		$element->add_render_attribute( '_wrapper', 'aria-labelledby', $label );
	}
} );

add_filter( 'elementor/widget/render_content', static function ( $content, $widget ) {
	$classes = (string) $widget->get_settings( '_css_classes' );
	if ( ! str_contains( $classes, 'tl-native-widget' ) ) {
		return $content;
	}
	$tag = new WP_HTML_Tag_Processor( $content );
	if ( 'image' === $widget->get_name() && $tag->next_tag( 'IMG' ) ) {
		$alt = (string) $widget->get_settings( 'tl_alt' );
		if ( '' !== $alt ) {
			$tag->set_attribute( 'alt', $alt );
		}
	}
	if ( 'button' === $widget->get_name() && $tag->next_tag( 'A' ) ) {
		foreach ( explode( ' ', $classes ) as $class ) {
			if ( str_starts_with( $class, 'tl-button' ) ) {
				$tag->add_class( $class );
			}
		}
	}
	return $tag->get_updated_html();
}, 10, 2 );

add_action( 'elementor/widgets/register', static function ( $manager ) {
	require_once __DIR__ . '/native-service-widget.php';
	$manager->register( new Trafitambo_Service_Widget() );
} );

function trafitambo_native_service_migrate( $route ) {
	if ( ! in_array( $route, TRAFITAMBO_NATIVE_SERVICES, true ) || ! class_exists( 'DOMDocument' ) ) {
		return new WP_Error( 'trafitambo_route', 'La vista o la extensión DOM de PHP no está disponible.' );
	}
	if ( ! \Elementor\Plugin::$instance->experiments->is_feature_active( 'container' ) ) {
		return new WP_Error( 'trafitambo_container', 'Activa Contenedor en Elementor antes de migrar.' );
	}
	$id = trafitambo_native_service_document( $route );
	if ( $id ) {
		return $id;
	}
	$data = trafitambo_native_service_content( $route, trafitambo_layout_documents()[ $route ] ?? 0 );
	if ( 2 !== count( $data ) ) {
		return new WP_Error( 'trafitambo_data', 'La vista de origen no contiene las dos secciones esperadas.' );
	}
	$page = get_page_by_path( $route, OBJECT, array( 'page' ) );
	$created = $page && '1' === get_post_meta( $page->ID, '_trafitambo_native_created', true );
	if ( $page && 'publish' !== $page->post_status && ! ( $created && 'draft' === $page->post_status ) ) {
		return new WP_Error( 'trafitambo_status', 'La página existente requiere revisión porque no está publicada.' );
	}
	$id = $page ? $page->ID : wp_insert_post( array(
		'post_title' => trafitambo_layout_routes()[ $route ],
		'post_name'  => $route,
		'post_type'  => 'page',
		'post_status' => 'draft',
	), true );
	if ( is_wp_error( $id ) ) {
		return $id;
	}
	$saved = (string) get_post_meta( $id, '_trafitambo_native_service_saved', true );
	$meta = array(
		'_elementor_data'          => $saved ?: wp_json_encode( $data, JSON_UNESCAPED_UNICODE ),
		'_elementor_edit_mode'     => 'builder',
		'_wp_page_template'        => 'elementor_canvas',
		'_trafitambo_layout_route' => $route,
	);
	$backup = array( 'created' => ! $page || $created, 'meta' => array() );
	foreach ( $meta as $key => $value ) {
		$backup['meta'][ $key ] = get_post_meta( $id, $key );
	}
	if ( ! add_post_meta( $id, TRAFITAMBO_NATIVE_BACKUP, wp_slash( $backup ), true ) ) {
		return new WP_Error( 'trafitambo_backup', 'Ya existe un respaldo de migración para esa página.' );
	}
	if ( $backup['created'] ) {
		update_post_meta( $id, '_trafitambo_native_created', '1' );
	}
	foreach ( $meta as $key => $value ) {
		update_post_meta( $id, $key, wp_slash( $value ) );
	}
	$published = wp_update_post( array( 'ID' => $id, 'post_status' => 'publish' ), true );
	if ( is_wp_error( $published ) ) {
		trafitambo_restore_service_meta( $id, $backup['meta'] );
		delete_post_meta( $id, TRAFITAMBO_NATIVE_BACKUP );
		return $published;
	}
	update_post_meta( $id, '_trafitambo_native_service', '1' );
	\Elementor\Core\Files\CSS\Post::create( $id )->delete();
	return $id;
}

function trafitambo_native_service_rollback( $route ) {
	$id = trafitambo_native_service_document( $route );
	$backup = $id ? get_post_meta( $id, TRAFITAMBO_NATIVE_BACKUP, true ) : false;
	if ( ! is_array( $backup ) || ! isset( $backup['meta'] ) ) {
		return new WP_Error( 'trafitambo_backup', 'No existe un respaldo para esta vista.' );
	}
	// Keep a copy of editorial changes made after the migration.
	update_post_meta( $id, '_trafitambo_native_service_saved', wp_slash( (string) get_post_meta( $id, '_elementor_data', true ) ) );
	delete_post_meta( $id, '_trafitambo_native_service' );
	trafitambo_restore_service_meta( $id, $backup['meta'] );
	wp_update_post( array( 'ID' => $id, 'post_status' => $backup['created'] ? 'draft' : 'publish' ) );
	delete_post_meta( $id, TRAFITAMBO_NATIVE_BACKUP );
	\Elementor\Core\Files\CSS\Post::create( $id )->delete();
	return $id;
}

function trafitambo_restore_service_meta( $id, $meta ) {
	foreach ( $meta as $key => $values ) {
		delete_post_meta( $id, $key );
		foreach ( $values as $value ) {
			add_post_meta( $id, $key, wp_slash( $value ) );
		}
	}
}

add_action( 'template_redirect', static function () {
	$id = trafitambo_native_service_document( trafitambo_service_route() );
	if ( $id && $id === get_queried_object_id() ) {
		add_filter( 'hello_elementor_enqueue_style', '__return_false' );
		add_filter( 'hello_elementor_enqueue_theme_style', '__return_false' );
	}
}, 2 );

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command( 'trafitambo servicios', static function ( $args ) {
		list( $action, $route ) = array_pad( $args, 2, '' );
		if ( ! in_array( $action, array( 'inspeccionar', 'migrar', 'revertir' ), true ) ||
			! in_array( $route, TRAFITAMBO_NATIVE_SERVICES, true ) || ! did_action( 'elementor/loaded' ) ) {
			WP_CLI::error( 'Con Elementor activo, usa wp trafitambo servicios inspeccionar|migrar|revertir contacto|envios-internacionales.' );
		}
		if ( 'inspeccionar' === $action ) {
			$page = get_page_by_path( $route, OBJECT, array( 'page' ) );
			$source = trafitambo_layout_documents()[ $route ] ?? 0;
			WP_CLI::log( $page ? "Página existente $page->ID ($page->post_status)." : 'Se crearía una página.' );
			WP_CLI::log( $source ? "Documento de origen $source." : 'Contenido de origen del plugin.' );
			WP_CLI::log( trafitambo_native_service_document( $route ) ? 'Migración aplicada.' : 'Migración disponible.' );
			return;
		}
		$result = 'migrar' === $action ? trafitambo_native_service_migrate( $route ) : trafitambo_native_service_rollback( $route );
		if ( is_wp_error( $result ) ) {
			WP_CLI::error( $result->get_error_message() );
		}
		WP_CLI::success( 'Página ' . $result . ' actualizada.' );
	} );
}
