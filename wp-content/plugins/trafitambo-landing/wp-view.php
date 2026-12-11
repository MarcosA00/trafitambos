<?php
defined( 'ABSPATH' ) || exit;

function trafitambo_prepare_wp_markup( $html ) {
	$html = preg_replace( '/<!-- trafitambo-standalone -->.*?<!-- \/trafitambo-standalone -->/s', '', $html );
	$html = preg_replace_callback(
		'/\b((?:data-)?src|href)="assets\/([a-z0-9][a-z0-9.-]*)"/i',
		static fn( $match ) => $match[1] . '="' . esc_url( trafitambo_asset_url( $match[2] ) ) . '"',
		$html
	);
	$html = preg_replace_callback(
		'/<div class="tl-purchase" data-preview-sku="([A-Z0-9-]+)"(?: data-wc-skus="([A-Z0-9,-]+)")?><\/div>/',
		static function ( $match ) {
			$sku     = $match[1];
			$aliases = isset( $match[2] ) ? explode( ',', $match[2] ) : array();
			ob_start();
			require __DIR__ . '/purchase.php';
			return ob_get_clean();
		},
		$html
	);

	$home = esc_url( home_url( '/' ) );
	return strtr(
		$html,
		array(
			'<!-- trafitambo-wp-cart -->'   => str_contains( $html, '<!-- trafitambo-wp-cart -->' ) ? trafitambo_landing_cart_link() : '',
			'href="./'                     => 'href="' . $home,
			'href="?linea='                 => 'href="' . $home . '?linea=',
			'href="https://trafitambo.com.mx/' => 'href="' . $home,
		)
	);
}

function trafitambo_uses_elementor_home() {
	if ( ! defined( 'ELEMENTOR_VERSION' ) || ! is_front_page() || get_query_var( 'linea' ) ) {
		return false;
	}
	$id = get_queried_object_id();
	return $id && 'elementor_canvas' === get_page_template_slug( $id )
		&& str_contains( (string) get_post_meta( $id, '_elementor_data', true ), '[trafitambo_inicio]' );
}

function trafitambo_enqueue_home_assets() {
	wp_enqueue_style( 'trafitambo-landing', trafitambo_asset_url( 'landing.css' ), array(), null );
	wp_enqueue_script( 'trafitambo-landing', trafitambo_asset_url( 'landing.js' ), array(), null, true );
	wp_enqueue_script( 'trafitambo-commerce', trafitambo_asset_url( 'commerce.js' ), array(), null, true );
	if ( wp_script_is( 'wc-cart-fragments', 'registered' ) ) {
		wp_enqueue_script( 'wc-cart-fragments' );
	}
}

add_action(
	'wp_enqueue_scripts',
	static function () {
		if ( trafitambo_uses_elementor_home() ) {
			trafitambo_enqueue_home_assets();
		}
	},
	20
);

add_shortcode(
	'trafitambo_inicio',
	static function () {
		list( $html ) = trafitambo_catalog_page( '' );
		if ( ! preg_match( '/(<div class="tl-page" id="inicio">.*)<!-- trafitambo-wp-footer -->/s', $html, $match ) ) {
			return '';
		}
		trafitambo_enqueue_home_assets();
		return trafitambo_prepare_wp_markup( $match[1] );
	}
);
