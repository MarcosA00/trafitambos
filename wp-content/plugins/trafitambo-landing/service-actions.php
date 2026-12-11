<?php
defined( 'ABSPATH' ) || exit;

function trafitambo_service_route() {
	global $wp;
	$route = trim( $wp->request ?? '', '/' );
	return in_array( $route, array( 'envios-internacionales', 'contacto' ), true ) ? $route : '';
}

function trafitambo_service_field( $key ) {
	return is_string( $_POST[ $key ] ?? null ) ? wp_unslash( $_POST[ $key ] ) : '';
}

function trafitambo_service_limit_reached( $route ) {
	$key   = 'tl_form_' . wp_hash( $route . '|' . ( $_SERVER['REMOTE_ADDR'] ?? '' ) );
	$count = (int) get_transient( $key );
	$limit = 'contacto' === $route ? 5 : 12;
	if ( $count >= $limit ) {
		return true;
	}
	set_transient( $key, $count + 1, 15 * MINUTE_IN_SECONDS );
	return false;
}

function trafitambo_track_order() {
	$id    = ltrim( trim( trafitambo_service_field( 'pedido' ) ), '#' );
	$email = strtolower( trim( trafitambo_service_field( 'correo' ) ) );
	$order = ctype_digit( $id ) && is_email( $email ) && function_exists( 'wc_get_order' ) ? wc_get_order( (int) $id ) : false;
	if ( ! $order instanceof WC_Order || ! hash_equals( strtolower( $order->get_billing_email() ), $email ) ) {
		return array( 'error' => 'No encontramos un pedido con esos datos. Revisa el número y el correo de la compra.' );
	}

	$status = $order->get_status();
	$labels = array(
		'pending'    => 'Pendiente de pago',
		'on-hold'    => 'En espera de confirmación de pago',
		'processing' => 'Pedido en preparación',
		'completed'  => 'Pedido completado',
		'cancelled'  => 'Pedido cancelado',
		'refunded'   => 'Pedido reembolsado',
		'failed'     => 'Pago fallido',
	);
	$stages = array( 'pending' => 0, 'on-hold' => 0, 'processing' => 1, 'completed' => 2 );
	return array(
		'status' => $labels[ $status ] ?? wc_get_order_status_name( $status ),
		'stage'  => $stages[ $status ] ?? null,
	);
}

function trafitambo_send_contact() {
	$fields = array(
		'nombre'  => sanitize_text_field( trafitambo_service_field( 'nombre' ) ),
		'correo'  => sanitize_email( trafitambo_service_field( 'correo' ) ),
		'telefono' => sanitize_text_field( trafitambo_service_field( 'telefono' ) ),
		'asunto'  => sanitize_text_field( trafitambo_service_field( 'asunto' ) ),
		'mensaje' => sanitize_textarea_field( trafitambo_service_field( 'mensaje' ) ),
	);
	$result = array( 'fields' => $fields );
	if ( '' === $fields['nombre'] || ! is_email( $fields['correo'] ) || '' === $fields['asunto'] || '' === $fields['mensaje'] ) {
		return $result + array( 'error' => 'Completa el nombre, el correo, el asunto y el mensaje.' );
	}
	if ( strlen( $fields['mensaje'] ) > 6000 || strlen( $fields['nombre'] ) > 300 || strlen( $fields['asunto'] ) > 360 || strlen( $fields['telefono'] ) > 120 ) {
		return $result + array( 'error' => 'Acorta los datos del formulario e inténtalo de nuevo.' );
	}
	$recipient = 'info@trafitambo.com.mx';
	$body = "Nombre: {$fields['nombre']}\nCorreo: {$fields['correo']}\nTeléfono: {$fields['telefono']}\n\n{$fields['mensaje']}";
	if ( ! wp_mail( $recipient, 'Contacto Trafitambos – ' . $fields['asunto'], $body, array( 'Reply-To: ' . $fields['correo'] ) ) ) {
		return $result + array( 'error' => 'No pudimos enviar tu mensaje. Escríbenos a info@trafitambo.com.mx.' );
	}
	wp_safe_redirect( trafitambo_service_link( 'contacto' ) . '?mensaje=enviado#formulario' );
	exit;
}

function trafitambo_service_result( $route ) {
	if ( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) ) {
		return array();
	}
	if ( ! wp_verify_nonce( trafitambo_service_field( 'tl_nonce' ), 'trafitambo_' . $route ) ) {
		return array( 'error' => 'La sesión del formulario venció. Vuelve a intentarlo.' );
	}
	if ( '' !== trafitambo_service_field( 'sitio_web' ) || trafitambo_service_limit_reached( $route ) ) {
		return array( 'error' => 'Espera unos minutos antes de intentarlo de nuevo.' );
	}
	return 'contacto' === $route ? trafitambo_send_contact() : trafitambo_track_order();
}

add_action(
	'template_redirect',
	static function () {
		if ( trafitambo_service_route() ) {
			nocache_headers();
		}
	},
	0
);
