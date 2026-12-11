<?php
defined( 'ABSPATH' ) || exit;

$shipping = 'envios-internacionales' === $route;
$checkout = 'pago' === $route;
$title    = $shipping ? 'Envíos internacionales' : ( $checkout ? 'Pago' : 'Contacto' );
$intro    = $shipping ? 'Cotiza el envío de trafitambos desde México y consulta el estado de tu pedido.'
	: ( $checkout ? 'Paga tu pedido por transferencia bancaria.' : 'Solicita una cotización o contacta al equipo de Multiseñal.' );
$live     = function_exists( 'wp_nonce_field' );
$result   = $live ? trafitambo_service_result( $route ) : array();
$fields   = $result['fields'] ?? array();
$link     = trafitambo_catalog_escape( trafitambo_service_link( $route ) );
$contact  = trafitambo_catalog_escape( trafitambo_service_link( 'contacto' ) );
?>
<main id="contenido" class="tl-service">
	<?php if ( $checkout ) : ?>
		<div class="tl-shell tl-service-content">
			<p class="tl-kicker">Carrito de prueba</p>
			<h1>Pago</h1>
			<section class="tl-service-card" aria-labelledby="tl-payment">
				<h2 id="tl-payment">Transferencia bancaria</h2>
				<p id="tl-preview-checkout-total"></p>
				<p>Vista previa del pago. Los datos bancarios aparecen al confirmar un pedido en la tienda.</p>
				<a class="tl-button tl-button-ink" href="<?php echo trafitambo_catalog_escape( trafitambo_catalog_link( 'todos' ) ); ?>">Volver al catálogo</a>
			</section>
		</div>
	<?php else : ?>
		<!-- tl-layout:<?php echo $shipping ? 'shipping-hero Portada de envíos' : 'contact-hero Portada de contacto'; ?> -->
		<section class="tl-service-hero" aria-labelledby="tl-service-title">
			<div class="tl-shell tl-service-hero-grid">
				<div>
					<p class="tl-kicker"><?php echo trafitambo_catalog_escape( $title ); ?></p>
					<h1 id="tl-service-title" data-tl-text="Título"><?php echo $shipping ? 'Envíos desde México.' : 'Solicita tu cotización.'; ?></h1>
					<p data-tl-text="Descripción"><?php echo $shipping ? 'Envíanos el modelo, la cantidad y el destino para cotizar tus trafitambos y su envío internacional.'
						: 'Cuéntanos qué necesitas para tu obra. Atendemos cotizaciones, pedidos por volumen y consultas de producto.'; ?></p>
					<div class="tl-service-actions">
						<?php if ( $shipping ) : ?>
							<a class="tl-button tl-button-orange" href="<?php echo $contact; ?>#formulario">Cotizar envío</a>
							<a class="tl-button tl-button-outline" href="#rastreo">Rastrear pedido ↓</a>
						<?php else : ?>
							<a class="tl-button tl-button-orange" href="#formulario">Escribir un mensaje</a>
							<a class="tl-button tl-button-outline" href="tel:+525553991908">Llamar al 55 5399 1908</a>
						<?php endif; ?>
					</div>
				</div>
				<?php if ( $shipping ) : ?>
					<figure class="tl-service-warehouse">
						<img src="assets/fabricacion-almacen.webp" alt="Trafitambos almacenados en las instalaciones de Multiseñal" fetchpriority="high" data-tl-image="Imagen">
					</figure>
				<?php else : ?>
					<figure class="tl-service-model">
						<img src="assets/modelo-solar.webp" alt="Trafitambo naranja con luz solar" fetchpriority="high" data-tl-image="Imagen">
					</figure>
				<?php endif; ?>
			</div>
		</section>
		<!-- /tl-layout -->
		<?php if ( $shipping ) : ?>
			<!-- tl-layout:tracking Rastreo de pedidos -->
			<section class="tl-shell tl-service-content tl-service-columns" id="rastreo" aria-labelledby="tl-tracking-title">
				<div>
					<p class="tl-kicker">Seguimiento de pedidos</p>
					<h2 id="tl-tracking-title" data-tl-text="Título">Rastrea tu pedido.</h2>
					<p data-tl-text="Instrucciones">Ten a la mano el número de pedido y el correo que usaste al comprar. Encontrarás ambos en la confirmación del pedido.</p>
					<div class="tl-service-help">
						<h3>Atención para exportaciones</h3>
						<a href="tel:+525553999033;ext=185">55 5399 9033, ext. 185</a>
					</div>
				</div>
				<div class="tl-service-card" data-tl-service-fragment="rastreo">
					<?php if ( isset( $result['status'] ) ) : ?>
						<div class="tl-service-message" role="status">
							<p>Estado actual</p>
							<strong><?php echo trafitambo_catalog_escape( $result['status'] ); ?></strong>
							<?php if ( null !== $result['stage'] ) : ?>
								<ol class="tl-tracking-stages">
									<?php foreach ( array( 'Recibido', 'En preparación', 'Completado' ) as $stage => $label ) : ?>
										<li<?php echo $stage === $result['stage'] ? ' aria-current="step"' : ''; ?>><?php echo trafitambo_catalog_escape( $label ); ?></li>
									<?php endforeach; ?>
								</ol>
							<?php endif; ?>
						</div>
					<?php endif; ?>
					<?php if ( isset( $result['error'] ) ) : ?><p class="tl-service-error" role="alert"><?php echo trafitambo_catalog_escape( $result['error'] ); ?></p><?php endif; ?>
					<form class="tl-service-form" action="<?php echo $link; ?>#rastreo" method="post">
						<?php if ( $live ) { wp_nonce_field( 'trafitambo_' . $route, 'tl_nonce', false ); } ?>
						<label>Número de pedido<input name="pedido" inputmode="numeric" maxlength="20" placeholder="Ej. 12345" required></label>
						<label>Correo de la compra<input name="correo" type="email" maxlength="254" autocomplete="email" required></label>
						<div hidden><label>Sitio web<input name="sitio_web" autocomplete="off" tabindex="-1"></label></div>
						<button class="tl-button tl-button-orange" type="submit"<?php echo $live && function_exists( 'wc_get_order' ) ? '' : ' disabled'; ?>>Consultar pedido</button>
						<?php if ( ! $live || ! function_exists( 'wc_get_order' ) ) : ?><p>La consulta de pedidos está disponible con WooCommerce activo.</p><?php endif; ?>
					</form>
				</div>
			</section>
			<!-- /tl-layout -->
		<?php else : ?>
			<!-- tl-layout:contact-form Formulario y atención al cliente -->
			<section class="tl-shell tl-service-content tl-service-columns tl-contact-columns" id="formulario" aria-labelledby="tl-contact-title">
				<div class="tl-service-card">
					<h2 id="tl-contact-title" data-tl-text="Título del formulario">Escríbenos.</h2>
					<div class="tl-service-form-content" data-tl-service-fragment="contacto">
					<?php if ( $live && 'enviado' === ( $_GET['mensaje'] ?? '' ) ) : ?><p class="tl-service-message" role="status">Recibimos tu mensaje.</p><?php endif; ?>
					<?php if ( isset( $result['error'] ) ) : ?><p class="tl-service-error" role="alert"><?php echo trafitambo_catalog_escape( $result['error'] ); ?></p><?php endif; ?>
					<form class="tl-service-form" action="<?php echo $link; ?>#formulario" method="post">
						<?php if ( $live ) { wp_nonce_field( 'trafitambo_' . $route, 'tl_nonce', false ); } ?>
						<div class="tl-service-fields">
							<label>Nombre<input name="nombre" maxlength="100" autocomplete="name" value="<?php echo trafitambo_catalog_escape( $fields['nombre'] ?? '' ); ?>" required></label>
							<label>Correo electrónico<input name="correo" type="email" maxlength="254" autocomplete="email" value="<?php echo trafitambo_catalog_escape( $fields['correo'] ?? '' ); ?>" required></label>
							<label>Teléfono (opcional)<input name="telefono" type="tel" maxlength="40" autocomplete="tel" value="<?php echo trafitambo_catalog_escape( $fields['telefono'] ?? '' ); ?>"></label>
							<label>Asunto<input name="asunto" maxlength="120" value="<?php echo trafitambo_catalog_escape( $fields['asunto'] ?? '' ); ?>" required></label>
						</div>
						<label>Mensaje<textarea name="mensaje" rows="5" maxlength="2000" placeholder="Indica el modelo, la cantidad y el destino de entrega" required><?php echo trafitambo_catalog_escape( $fields['mensaje'] ?? '' ); ?></textarea></label>
						<div hidden><label>Sitio web<input name="sitio_web" autocomplete="off" tabindex="-1"></label></div>
						<button class="tl-button tl-button-orange" type="submit"<?php echo $live ? '' : ' disabled'; ?>>Enviar mensaje</button>
						<?php if ( ! $live ) : ?><p>El envío del formulario está disponible en WordPress.</p><?php endif; ?>
					</form>
					</div>
				</div>
				<div class="tl-contact-info">
					<p class="tl-kicker">Multiseñal</p>
					<h2 data-tl-text="Título de atención al cliente">Atención al cliente.</h2>
					<dl>
						<div><dt>Correo electrónico</dt><dd><a href="mailto:info@trafitambo.com.mx">info@trafitambo.com.mx</a></dd></div>
						<div><dt>Ubicación</dt><dd data-tl-text="Ubicación">Lago Ayarza 88-A, C. P. 11290<br>Miguel Hidalgo, Ciudad de México</dd></div>
						<div><dt>Horario</dt><dd data-tl-text="Horario">Lunes a viernes, 8:00 a 18:00</dd></div>
					</dl>
					<a href="<?php echo trafitambo_catalog_escape( trafitambo_service_link( 'envios-internacionales' ) ); ?>#rastreo">Consulta el estado de tu pedido →</a>
				</div>
			</section>
			<!-- /tl-layout -->
		<?php endif; ?>
	<?php endif; ?>
</main>
