<?php
defined( 'ABSPATH' ) || exit;

function trafitambo_transfer_settings( $settings ) {
	return array_replace(
		array( 'title' => 'Transferencia bancaria' ),
		is_array( $settings ) ? $settings : array(),
		array( 'enabled' => 'yes' )
	);
}

add_filter( 'option_woocommerce_bacs_settings', 'trafitambo_transfer_settings' );
add_filter( 'default_option_woocommerce_bacs_settings', 'trafitambo_transfer_settings' );

add_filter(
	'woocommerce_available_payment_gateways',
	static function ( $gateways ) {
		return is_admin() && ! wp_doing_ajax() ? $gateways : array_intersect_key( $gateways, array( 'bacs' => true ) );
	},
	100
);

add_filter(
	'gettext_woocommerce',
	static function ( $translation, $original ) {
		return 'Proceed to checkout' === $original && function_exists( 'is_cart' ) && did_action( 'wp' ) && is_cart()
			? 'Comprar' : $translation;
	},
	10,
	2
);

add_action(
	'wp_enqueue_scripts',
	static function () {
		if ( function_exists( 'is_cart' ) && is_cart() && wp_script_is( 'wc-blocks-checkout', 'registered' ) ) {
			wp_enqueue_script(
				'trafitambo-checkout',
				trafitambo_asset_url( 'checkout.js' ),
				array( 'wc-blocks-checkout' ),
				null,
				true
			);
		}
	},
	30
);
