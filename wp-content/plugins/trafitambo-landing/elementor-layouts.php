<?php
defined( 'ABSPATH' ) || exit;

/**
 * Keep the layouts in Elementor documents. Each widget renders a section of the
 * PHP view, so forms, product data and accessibility hooks stay in one place.
 */
function trafitambo_layout_routes() {
	$routes = array(
		''                       => 'Inicio',
		'todos'                  => 'Catálogo',
		'envios-internacionales' => 'Envíos internacionales',
		'contacto'               => 'Contacto',
	);
	foreach ( require __DIR__ . '/catalog.php' as $family => $group ) {
		foreach ( $group['items'] as $slug => $product ) {
			$routes[ "$family/$slug" ] = $product[1];
		}
	}
	return $routes;
}

function trafitambo_layout_source( $route ) {
	static $views = array();
	return $views[ $route ] ??= trafitambo_catalog_page( $route )[0];
}

function trafitambo_layout_blocks( $html ) {
	preg_match_all( '/<!-- tl-layout:([a-z0-9-]+) ([^>]+) -->(.*?)<!-- \/tl-layout -->/s', $html, $matches, PREG_SET_ORDER );
	$blocks = array();
	foreach ( $matches as $match ) {
		$blocks[ $match[1] ] = array( 'label' => $match[2], 'html' => trim( $match[3] ) );
	}
	return $blocks;
}

function trafitambo_layout_fields( $html ) {
	preg_match_all( '/<(h[1-6]|p|span|em|a|li|dt|dd|strong|summary|figcaption)\b[^>]*?\sdata-tl-text="([^"]+)"[^>]*>(.*?)<\/\1>/s', $html, $matches, PREG_SET_ORDER );
	$fields = array();
	foreach ( $matches as $match ) {
		$key = 'copy_' . sanitize_title( $match[2] );
		$fields[ $key ] = array( 'label' => $match[2], 'value' => trim( $match[3] ) );
	}
	return $fields;
}

function trafitambo_layout_images( $html ) {
	preg_match_all( '/<img\b[^>]*?\sdata-tl-image="([^"]+)"[^>]*>/s', $html, $matches, PREG_SET_ORDER );
	return array_column( $matches, 1 );
}

function trafitambo_layout_render_block( $route, $block, $settings ) {
	$blocks = trafitambo_layout_blocks( trafitambo_layout_source( $route ) );
	$html = $blocks[ $block ]['html'] ?? '';
	$html = preg_replace_callback(
		'/(<(h[1-6]|p|span|em|a|li|dt|dd|strong|summary|figcaption)\b[^>]*?\sdata-tl-text="([^"]+)"[^>]*>)(.*?)(<\/\2>)/s',
		static function ( $match ) use ( $settings ) {
			$text = $settings[ 'copy_' . sanitize_title( $match[3] ) ] ?? '';
			if ( ! is_string( $text ) || '' === trim( $text ) || trim( $match[4] ) === trim( $text ) ) {
				return $match[0];
			}
			return $match[1] . wp_kses( $text, array( 'br' => array(), 'em' => array(), 'strong' => array() ) ) . $match[5];
		},
		$html
	);
	$html = preg_replace_callback(
		'/<img\b[^>]*?\sdata-tl-image="([^"]+)"[^>]*>/s',
		static function ( $match ) use ( $settings ) {
			$image = $settings[ 'photo_' . sanitize_title( $match[1] ) ] ?? array();
			$attachment = (int) ( $image['id'] ?? 0 );
			$url = $attachment ? wp_get_attachment_image_url( $attachment, 'full' ) : '';
			$url = esc_url( $url ?: ( $image['url'] ?? '' ) );
			if ( ! $url ) {
				return $match[0];
			}
			$tag = new WP_HTML_Tag_Processor( $match[0] );
			$tag->next_tag( 'IMG' );
			$tag->set_attribute( 'src', $url );
			if ( $attachment ) {
				$tag->set_attribute( 'alt', get_post_meta( $attachment, '_wp_attachment_image_alt', true ) ?: $tag->get_attribute( 'alt' ) );
			}
			return $tag->get_updated_html();
		},
		$html
	);
	return trafitambo_prepare_wp_markup( $html );
}

function trafitambo_layout_documents( $refresh = false ) {
	static $documents;
	if ( isset( $documents ) && ! $refresh ) {
		return $documents;
	}
	$documents = array();
	$front = (int) get_option( 'page_on_front' );
	if ( $front && 'inicio' === get_post_meta( $front, '_trafitambo_layout_route', true ) ) {
		$documents[''] = $front;
	}
	foreach ( get_posts( array(
		'post_type'      => 'elementor_library',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'orderby'        => 'ID',
		'order'          => 'ASC',
		'meta_key'       => '_trafitambo_layout_route',
	) ) as $post ) {
		$key = get_post_meta( $post->ID, '_trafitambo_layout_route', true );
		$route = 'inicio' === $key ? '' : $key;
		$documents[ $route ] ??= $post->ID;
	}
	foreach ( TRAFITAMBO_NATIVE_SERVICES as $route ) {
		$id = trafitambo_native_service_document( $route );
		if ( $id ) {
			$documents[ $route ] = $id;
		}
	}
	return $documents;
}

function trafitambo_layout_route_for_post( $post_id ) {
	$key = get_post_meta( $post_id, '_trafitambo_layout_route', true );
	$route = 'inicio' === $key ? '' : $key;
	return $key && array_key_exists( $route, trafitambo_layout_routes() ) ? $route : null;
}

function trafitambo_layout_sections( $route ) {
	$sections = array();
	foreach ( trafitambo_layout_blocks( trafitambo_layout_source( $route ) ) as $block => $info ) {
		$id = substr( md5( $route . '/' . $block ), 0, 7 );
		$settings = array( 'layout_route' => $route ?: 'inicio' );
		foreach ( trafitambo_layout_fields( $info['html'] ) as $key => $field ) {
			$settings[ $key ] = $field['value'];
		}
		$sections[] = array(
			'id'       => $id,
			'elType'   => 'section',
			'settings' => array( 'layout' => 'full_width', 'gap' => 'no' ),
			'elements' => array(
				array(
					'id'       => substr( md5( $id . '/col' ), 0, 7 ),
					'elType'   => 'column',
					'settings' => array( '_column_size' => 100 ),
					'elements' => array(
						array(
							'id'         => substr( md5( $id . '/widget' ), 0, 7 ),
							'elType'     => 'widget',
							'widgetType' => 'trafitambo-' . $block,
							'settings'   => $settings,
							'elements'   => array(),
						),
					),
				),
			),
		);
	}
	return $sections;
}

function trafitambo_install_layouts() {
	if ( ! post_type_exists( 'elementor_library' ) ) {
		return;
	}
	$documents = trafitambo_layout_documents();
	foreach ( trafitambo_layout_routes() as $route => $title ) {
		if ( isset( $documents[ $route ] ) ) {
			continue;
		}
		$key = $route ?: 'inicio';
		$front = '' === $route ? (int) get_option( 'page_on_front' ) : 0;
		$data = $front ? json_decode( (string) get_post_meta( $front, '_elementor_data', true ), true ) : null;
		$widgets = $data[0]['elements'][0]['elements'] ?? array();
		$legacy_home = 1 === count( (array) $data ) && 1 === count( $data[0]['elements'] ?? array() )
			&& 1 === count( $widgets ) && 'shortcode' === ( $widgets[0]['widgetType'] ?? '' )
			&& '[trafitambo_inicio]' === ( $widgets[0]['settings']['shortcode'] ?? '' );
		// Keep previously authored Elementor content, including a customized Inicio.
		$id = $front && ( empty( $data ) || $legacy_home ) ? $front : 0;
		if ( ! $id ) {
			$id = wp_insert_post( array(
				'post_title'  => 'Trafitambos · ' . $title,
				'post_name'   => 'trafitambos-' . sanitize_title( str_replace( '/', '-', $key ) ),
				'post_type'   => 'elementor_library',
				'post_status' => 'publish',
				'meta_input'  => array( '_elementor_template_type' => 'page' ),
			), true );
			if ( is_wp_error( $id ) ) {
				continue;
			}
			wp_set_object_terms( $id, 'page', 'elementor_library_type' );
		}
		update_post_meta( $id, '_wp_page_template', 'elementor_canvas' );
		update_post_meta( $id, '_elementor_edit_mode', 'builder' );
		update_post_meta( $id, '_elementor_data', wp_slash( wp_json_encode( trafitambo_layout_sections( $route ), JSON_UNESCAPED_UNICODE ) ) );
		update_post_meta( $id, '_trafitambo_layout_route', $key );
		\Elementor\Core\Files\CSS\Post::create( $id )->delete();
	}
	return count( array_intersect_key( trafitambo_layout_documents( true ), trafitambo_layout_routes() ) ) === count( trafitambo_layout_routes() );
}

add_action(
	'admin_init',
	static function () {
		if ( ! current_user_can( 'manage_options' ) || wp_doing_ajax() || '1' === get_option( 'trafitambo_elementor_layouts' ) || ! post_type_exists( 'elementor_library' ) ) {
			return;
		}
		if ( trafitambo_install_layouts() ) {
			update_option( 'trafitambo_elementor_layouts', '1', false );
		}
	}
);

add_action(
	'elementor/widgets/register',
	static function ( $manager ) {
		require_once __DIR__ . '/elementor-layout-widget.php';
		$samples = array( '', 'todos', TRAFITAMBO_GREEN_ROUTE, 'solares/base-de-llanta-solar', 'estandar/clasico', 'envios-internacionales', 'contacto' );
		foreach ( $samples as $route ) {
			foreach ( trafitambo_layout_blocks( trafitambo_layout_source( $route ) ) as $key => $block ) {
				$manager->register( new Trafitambo_Layout_Widget( array(), array(
					'trafitambo_block'  => $key,
					'trafitambo_source' => $block,
					'trafitambo_route'  => $route,
				) ) );
			}
		}
	}
);

add_action( 'elementor/elements/categories_registered', static function ( $manager ) {
	$manager->add_category( 'trafitambo', array( 'title' => 'Trafitambos', 'icon' => 'eicon-section' ) );
} );

function trafitambo_layout_preview_parts() {
	static $parts;
	if ( isset( $parts ) ) {
		return $parts;
	}
	$route = trafitambo_layout_route_for_post( get_queried_object_id() );
	if ( null === $route ) {
		return $parts = array();
	}
	$html = trafitambo_layout_source( $route );
	preg_match( '/(<div class="tl-page[^"]*" id="inicio">.*?<main\b[^>]*>).*?(<\/main>.*)<!-- trafitambo-wp-footer -->/s', $html, $match );
	return $parts = $match ? array(
		'before' => trafitambo_prepare_wp_markup( $match[1] ),
		'after'  => trafitambo_prepare_wp_markup( $match[2] ),
		'html'   => $html,
	) : array();
}

add_action( 'wp_enqueue_scripts', static function () {
	$id = get_queried_object_id();
	$native_service = $id && '1' === get_post_meta( $id, '_trafitambo_native_service', true );
	if ( ! is_singular() || ( ! $native_service && ! isset( $_GET['elementor-preview'] ) && ! is_preview() && ! is_singular( 'elementor_library' ) ) ) {
		return;
	}
	$parts = trafitambo_layout_preview_parts();
	if ( ! $parts ) {
		return;
	}
	preg_match_all( '/<link rel="stylesheet" href="assets\/([^"]+)"/', $parts['html'], $styles );
	foreach ( $styles[1] as $file ) {
		wp_enqueue_style( 'trafitambo-' . $file, trafitambo_asset_url( $file ), array(), null );
	}
	wp_enqueue_style( 'trafitambo-elementor-layouts', trafitambo_asset_url( 'elementor-layouts.css' ), array(), null );
	if ( $native_service ) {
		wp_enqueue_style( 'trafitambo-native-services', trafitambo_asset_url( 'native-services.css' ), array( 'trafitambo-service.css' ), null );
		wp_enqueue_script( 'trafitambo-landing', trafitambo_asset_url( 'landing.js' ), array(), null, true );
	}
	add_filter( 'body_class', static fn( $classes ) => array_merge( $classes, array( 'tl-body' ) ) );
}, 30 );

add_action( 'elementor/page_templates/canvas/before_content', static function () {
	echo trafitambo_layout_preview_parts()['before'] ?? '';
} );

add_action( 'elementor/page_templates/canvas/after_content', static function () {
	echo trafitambo_layout_preview_parts()['after'] ?? '';
} );

function trafitambo_layout_public_url( $route ) {
	if ( '' === $route ) {
		return home_url( '/' );
	}
	return in_array( $route, array( 'envios-internacionales', 'contacto' ), true ) ? trafitambo_service_link( $route ) : trafitambo_catalog_link( $route );
}

add_action( 'admin_menu', static function () {
	if ( did_action( 'elementor/loaded' ) ) {
		add_management_page( 'Diseños de Trafitambos', 'Diseños de Trafitambos', 'edit_pages', 'trafitambo-layouts', 'trafitambo_layout_admin' );
	}
} );

function trafitambo_layout_admin() {
	echo '<div class="wrap"><h1>Diseños de Trafitambos</h1><table class="widefat striped"><thead><tr><th>Vista</th><th>Editor</th></tr></thead><tbody>';
	$documents = trafitambo_layout_documents();
	foreach ( trafitambo_layout_routes() as $route => $title ) {
		$id = $documents[ $route ] ?? 0;
		echo '<tr><td><a href="' . esc_url( trafitambo_layout_public_url( $route ) ) . '">' . esc_html( $title ) . '</a></td><td>';
		if ( $id && current_user_can( 'edit_post', $id ) ) {
			echo '<a href="' . esc_url( admin_url( "post.php?post=$id&action=elementor" ) ) . '">Editar con Elementor</a>';
		}
		echo '</td></tr>';
	}
	echo '</tbody></table></div>';
}

add_action( 'admin_bar_menu', static function ( $bar ) {
	if ( is_admin() || ! did_action( 'elementor/loaded' ) ) {
		return;
	}
	$route = trafitambo_service_route() ?: ( get_query_var( 'linea' ) ?: ( is_front_page() ? '' : null ) );
	if ( null === $route ) {
		return;
	}
	$id = trafitambo_layout_documents()[ $route ] ?? 0;
	if ( $id && current_user_can( 'edit_post', $id ) ) {
		$bar->remove_node( 'elementor_edit_page' );
		$bar->add_node( array(
			'id'    => 'trafitambo-elementor',
			'title' => 'Editar esta vista con Elementor',
			'href'  => admin_url( "post.php?post=$id&action=elementor" ),
		) );
	}
}, 1000 );
