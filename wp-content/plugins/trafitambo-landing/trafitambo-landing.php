<?php
/**
 * Plugin Name: Trafitambo Landing
 * Description: Portada de Trafitambos con una demostración del modelo Solar vinculada al desplazamiento.
 * Version: 1.3.0
 * Text Domain: trafitambo-landing
 */

defined( 'ABSPATH' ) || exit;
require_once __DIR__ . '/catalog-view.php';
require_once __DIR__ . '/checkout.php';
require_once __DIR__ . '/service-actions.php';
require_once __DIR__ . '/wp-view.php';
require_once __DIR__ . '/elementor-layouts.php';
require_once __DIR__ . '/native-services.php';

function trafitambo_landing_cart_link() {
	if ( ! function_exists( 'wc_get_cart_url' ) ) {
		return '';
	}

	$cart  = WC()->cart;
	$count = $cart ? $cart->get_cart_contents_count() : 0;
	return '<a class="tl-woo-cart tl-cart-control" href="' . esc_url( wc_get_cart_url() ) .
		'" aria-label="' . esc_attr( 'Carrito (' . $count . ')' ) . '"><span class="tl-cart-icon" aria-hidden="true"></span>' .
		'<span class="tl-cart-count" aria-hidden="true">' . esc_html( $count ) . '</span></a>';
}

add_filter(
	'woocommerce_add_to_cart_fragments',
	static function ( $fragments ) {
		$fragments['a.tl-woo-cart'] = trafitambo_landing_cart_link();
		return $fragments;
	}
);

add_filter(
	'query_vars',
	static function ( $vars ) {
		$vars[] = 'linea';
		return $vars;
	}
);

add_filter(
	'request',
	static function ( $vars ) {
		global $wp;
		if ( trim( $wp->request, '/' ) === trim( TRAFITAMBO_GREEN_PATH, '/' ) ) {
			return array( 'linea' => TRAFITAMBO_GREEN_ROUTE );
		}
		return $vars;
	}
);

add_action(
	'template_redirect',
	static function () {
		if ( ! in_array( $_SERVER['REQUEST_METHOD'] ?? '', array( 'GET', 'HEAD' ), true ) || is_feed() || is_preview() || is_customize_preview() ) {
			return;
		}
		$route = get_query_var( 'linea' );
		$category = trafitambo_catalog_is_legacy_segment( $route );
		if ( $category || ( function_exists( 'is_shop' ) && ( is_shop() || is_product_category() ) ) ) {
			$destination = trafitambo_catalog_link( 'todos' );
			if ( $category ) {
				$destination = add_query_arg( 'familia', $route, $destination );
			}
			if ( wp_safe_redirect( $destination, 301 ) ) {
				exit;
			}
			return;
		}
		if ( TRAFITAMBO_GREEN_ROUTE !== $route ) {
			return;
		}
		$url = trafitambo_catalog_link( TRAFITAMBO_GREEN_ROUTE );
		$path = wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ?? '' ), PHP_URL_PATH );
		if ( $path !== wp_parse_url( $url, PHP_URL_PATH ) && wp_safe_redirect( $url, 301 ) ) {
			exit;
		}
	},
	1
);

add_filter(
	'redirect_canonical',
	static function ( $url ) {
		return trafitambo_service_route() || ( ( is_front_page() || is_home() ) && get_query_var( 'linea' ) ) ? false : $url;
	}
);

add_filter(
	'template_include',
	static function ( $template ) {
		if ( isset( $_GET['elementor-preview'] ) || is_preview() ) {
			return $template;
		}
		$native_service = trafitambo_native_service_document( trafitambo_service_route() );
		if ( $native_service && $native_service === get_queried_object_id() ) {
			return $template;
		}
		if ( trafitambo_uses_elementor_home() && ! isset( trafitambo_layout_documents()[''] ) ) {
			return $template;
		}
		$catalog = get_query_var( 'linea' ) && is_home() && ! is_paged();
		if ( ( is_front_page() || $catalog || trafitambo_service_route() ) && ! is_feed() && ! is_embed() ) {
			return __DIR__ . '/template.php';
		}

		return $template;
	},
	99
);
