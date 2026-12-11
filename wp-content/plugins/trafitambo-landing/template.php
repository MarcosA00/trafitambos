<?php
defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/catalog-view.php';

$trafitambo_service = trafitambo_service_route();
$trafitambo_route = $trafitambo_service ?: get_query_var( 'linea', '' );
$trafitambo_route = is_string( $trafitambo_route ) ? $trafitambo_route : '';
list( $trafitambo_html, $trafitambo_title, $trafitambo_intro, $trafitambo_found ) = trafitambo_catalog_page( $trafitambo_route );

$trafitambo_layout_id = $trafitambo_found && did_action( 'elementor/loaded' ) ? ( trafitambo_layout_documents()[ $trafitambo_route ] ?? 0 ) : 0;
if ( $trafitambo_layout_id ) {
	// Preserve the head, navigation and route-specific main element.
	$trafitambo_builder = \Elementor\Plugin::$instance->frontend->get_builder_content( $trafitambo_layout_id, true );
	if ( '' !== $trafitambo_builder ) {
		$trafitambo_html = preg_replace_callback(
			'/(<main\b[^>]*>).*?(<\/main>)/s',
			static fn( $match ) => $match[1] . $trafitambo_builder . $match[2],
			$trafitambo_html,
			1
		);
	}
}

add_filter( 'hello_elementor_enqueue_style', '__return_false' );
add_filter( 'hello_elementor_enqueue_theme_style', '__return_false' );
if ( $trafitambo_layout_id ) {
	add_action( 'wp_enqueue_scripts', static function () {
		\Elementor\Plugin::$instance->frontend->enqueue_styles();
		\Elementor\Plugin::$instance->frontend->enqueue_scripts();
		wp_enqueue_style( 'trafitambo-elementor-layouts', trafitambo_asset_url( 'elementor-layouts.css' ), array(), null );
	}, 30 );
} else {
	add_action(
		'wp_enqueue_scripts',
		static function () {
			foreach ( wp_styles()->queue as $handle ) {
				if ( 'elementor-frontend' === $handle || str_starts_with( $handle, 'elementor-post-' ) ) {
					wp_dequeue_style( $handle );
				}
			}
		},
		PHP_INT_MAX
	);
}

if ( str_contains( $trafitambo_html, '<!-- trafitambo-wp-cart -->' ) ) {
	add_action(
		'wp_enqueue_scripts',
		static function () {
			if ( wp_script_is( 'wc-cart-fragments', 'registered' ) ) {
				wp_enqueue_script( 'wc-cart-fragments' );
			}
		},
		20
	);
}

if ( ! $trafitambo_found ) {
	status_header( 404 );
} elseif ( '' !== $trafitambo_title ) {
	if ( $trafitambo_service ) {
		status_header( 200 );
	}
	$trafitambo_page_title = $trafitambo_title . ' | Multiseñal';
	$trafitambo_canonical  = $trafitambo_service ? trafitambo_service_link( $trafitambo_service ) : trafitambo_catalog_link( $trafitambo_route );
	add_filter( 'pre_get_document_title', static fn() => $trafitambo_page_title );
	add_filter( 'wpseo_title', static fn() => $trafitambo_page_title );
	add_filter( 'wpseo_metadesc', static fn() => $trafitambo_intro );
	add_filter( 'wpseo_canonical', static fn() => $trafitambo_canonical );
	add_filter( 'get_canonical_url', static fn() => $trafitambo_canonical );
}

if ( current_theme_supports( 'title-tag' ) || defined( 'WPSEO_VERSION' ) ) {
	$trafitambo_html = preg_replace( '/<!-- trafitambo-preview-head -->.*?<!-- \/trafitambo-preview-head -->/s', '', $trafitambo_html );
}

if ( $trafitambo_found && TRAFITAMBO_GREEN_ROUTE === $trafitambo_route ) {
	trafitambo_green_product_disable_duplicate_seo();
}

$trafitambo_html = trafitambo_prepare_wp_markup( $trafitambo_html );

ob_start();
wp_head();
$trafitambo_head = ob_get_clean();

ob_start();
wp_body_open();
$trafitambo_body = ob_get_clean();

ob_start();
wp_footer();
$trafitambo_footer = ob_get_clean();

$trafitambo_body_classes = array_filter( get_body_class( 'tl-body' ), static fn( $class ) => ! str_starts_with( $class, 'elementor-kit-' ) );

echo strtr(
	$trafitambo_html,
	array(
		'<html lang="es-MX">' => '<html class="tl-document" ' . get_language_attributes() . '>',
		'class="tl-body"' => 'class="' . esc_attr( implode( ' ', $trafitambo_body_classes ) ) . '"',
		'<!-- trafitambo-wp-head -->' => $trafitambo_head,
		'<!-- trafitambo-wp-body -->' => $trafitambo_body,
		'<!-- trafitambo-wp-footer -->' => $trafitambo_footer,
	)
);
