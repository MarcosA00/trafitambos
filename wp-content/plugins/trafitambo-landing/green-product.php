<?php
defined( 'ABSPATH' ) || exit;

$green_sku = trafitambo_catalog_escape( $item[0] );
$green_quote = 'https://wa.me/5215588112082';
?>
<header class="tl-header tl-green-header">
	<div class="tl-shell tl-header-inner">
		<a class="tl-green-wordmark" href="./" aria-label="Trafitambos, volver a la portada">
			<span class="tl-green-slashes" aria-hidden="true"></span>
			<strong>TRAFITAMBO</strong>
			<span>CDMX · Tránsito</span>
		</a>
		<button class="tl-menu-toggle" type="button" aria-expanded="false" aria-controls="tl-navigation" hidden>Menú</button>
		<nav class="tl-navigation" id="tl-navigation" aria-label="Navegación del Trafitambo Verde">
			<a href="./">Inicio</a>
			<a href="#caracteristicas">Características</a>
			<a href="#uso-cdmx">Uso en CDMX</a>
			<a href="#especificaciones">Especificaciones</a>
			<a href="#contacto">Contacto</a>
			<a class="tl-button tl-green-outline" href="#contacto">Cotizar ahora</a>
		</nav>
	</div>
</header>

<main class="tl-green-interior" id="contenido">
	<!-- tl-layout:green-features Portada y características del Trafitambo Verde -->
	<section class="tl-green-product-hero" aria-labelledby="tl-detail-title">
		<div class="tl-green-feature-scroll">
			<span class="tl-green-feature-anchor" aria-hidden="true"></span>
			<span class="tl-green-spec-anchor" aria-hidden="true"></span>
			<div class="tl-green-feature-stage">
				<div class="tl-shell tl-green-hero-layout">
					<div class="tl-green-product-copy">
						<p class="tl-green-edition">Edición CDMX · Tránsito</p>
						<h1 id="tl-detail-title"><span data-tl-text="Título principal">TRAFITAMBO</span> <em data-tl-text="Título en verde">VERDE</em></h1>
						<p class="tl-green-product-lead" data-tl-text="Subtítulo">Señalización para tránsito y control vial.</p>
						<p class="tl-green-product-description" data-tl-text="Descripción">Delimita carriles, accesos y zonas de trabajo con un cuerpo verde de alto contraste y bandas reflejantes.</p>
						<div class="tl-green-product-actions">
							<a class="tl-button tl-green-primary" href="#contacto">Cotizar ahora</a>
							<a class="tl-button tl-green-outline" href="#caracteristicas">Ver características</a>
						</div>
					</div>
				</div>
				<p class="tl-shell tl-scroll-hint tl-green-scroll-hint">Desliza para recorrer las fichas <span aria-hidden="true">↓</span></p>
				<div class="tl-shell tl-green-features" id="caracteristicas" role="region" aria-label="Características">
					<article class="tl-green-feature">
						<span class="tl-green-feature-icon tl-green-icon-eye" aria-hidden="true"></span>
						<div><h2 data-tl-text="Título de visibilidad">Alta visibilidad</h2><p data-tl-text="Descripción de visibilidad">Color verde de alto contraste para señalizar zonas de trabajo.</p></div>
					</article>
					<article class="tl-green-feature">
						<span class="tl-green-feature-icon tl-green-icon-shield" aria-hidden="true"></span>
						<div><h2 data-tl-text="Título de resistencia">Cuerpo resistente</h2><p data-tl-text="Descripción de resistencia">Polietileno de alta densidad para uso a la intemperie.</p></div>
					</article>
					<article class="tl-green-feature">
						<span class="tl-green-feature-icon tl-green-icon-bands" aria-hidden="true"></span>
						<div><h2 data-tl-text="Título de bandas">Bandas reflejantes</h2><p data-tl-text="Descripción de bandas">Las bandas devuelven la luz de los faros al caer la noche.</p></div>
					</article>
					<article class="tl-green-feature">
						<span class="tl-green-feature-icon tl-green-icon-pin" aria-hidden="true"></span>
						<div><h2 data-tl-text="Título de aplicación">Uso en CDMX</h2><p data-tl-text="Descripción de aplicación">Para delimitar carriles, desvíos y accesos en entornos urbanos.</p></div>
					</article>
				</div>
				<section class="tl-shell tl-green-product-panel tl-green-use-panel" id="uso-cdmx" aria-labelledby="tl-green-use-title">
					<div>
						<p class="tl-kicker">Uso en CDMX</p>
						<h2 id="tl-green-use-title" data-tl-text="Título de uso en CDMX">Control vial en la ciudad.</h2>
						<p data-tl-text="Descripción de uso en CDMX">Organiza la circulación alrededor de reparaciones urbanas, estacionamientos y cierres temporales.</p>
					</div>
					<ul class="tl-green-use-list">
						<li>Delimitación de zonas de obra</li>
						<li>Canalización de carriles y desvíos</li>
						<li>Control de accesos y estacionamientos</li>
					</ul>
				</section>
				<section class="tl-shell tl-green-product-panel tl-green-spec-panel" id="especificaciones" aria-labelledby="tl-green-specs-title">
					<div class="tl-green-spec-copy">
						<p class="tl-kicker">Especificaciones</p>
						<h2 id="tl-green-specs-title" data-tl-text="Título de especificaciones">Configura tu trafitambo.</h2>
						<a href="<?php echo trafitambo_catalog_escape( $item[6] ); ?>">Ver ficha del fabricante</a>
					</div>
					<dl class="tl-green-spec-list">
						<div><dt>Modelo</dt><dd><?php echo $green_sku; ?></dd></div>
						<div><dt>Material</dt><dd>Polietileno de alta densidad</dd></div>
						<div><dt>Reflejante</dt><dd>Configuración de 2 a 5 bandas</dd></div>
						<div><dt>Base</dt><dd>Contrapeso desmontable opcional</dd></div>
					</dl>
				</section>
			</div>
		</div>
	</section>
	<!-- /tl-layout -->

	<!-- tl-layout:green-quote Galería y cotización del Trafitambo Verde -->
	<div class="tl-shell tl-green-product-sections">
		<section class="tl-green-product-panel tl-green-contact" id="contacto" aria-labelledby="tl-green-contact-title">
			<figure class="tl-green-gallery" data-tl-autoplay aria-label="Trafitambo Verde en la Ciudad de México">
				<div class="tl-gallery-track">
					<img class="tl-gallery-photo" src="assets/verde-carrusel-02.webp" width="1280" height="720" alt="Tres trafitambos verdes en Ciudad Universitaria al atardecer" loading="lazy" decoding="async">
					<img class="tl-gallery-photo" src="assets/verde-carrusel-03.webp" width="1280" height="720" alt="Un trafitambo verde con tres bandas reflejantes frente a Bellas Artes" loading="lazy" decoding="async" hidden>
					<img class="tl-gallery-photo" src="assets/verde-carrusel-04.webp" width="1280" height="720" alt="Fila de trafitambos verdes en una avenida con la Torre Latinoamericana al fondo" loading="lazy" decoding="async" hidden>
					<img class="tl-gallery-photo" src="assets/verde-carrusel-05.webp" width="1280" height="720" alt="Trafitambos verdes junto a una fuente iluminada de noche" loading="lazy" decoding="async" hidden>
				</div>
			</figure>
			<div class="tl-green-quote-content">
				<p class="tl-kicker">Contacto</p>
				<h2 id="tl-green-contact-title" data-tl-text="Título">Cotiza el Trafitambo Verde.</h2>
				<p data-tl-text="Descripción">Elige la cantidad, las bandas reflejantes y la base para preparar tu cotización.</p>
				<form class="tl-green-quote-form" action="<?php echo trafitambo_catalog_escape( $green_quote ); ?>" method="get" target="_blank" rel="noopener" data-sku="<?php echo $green_sku; ?>">
					<input type="hidden" name="text" value="Hola, me interesa cotizar el Trafitambo Verde (<?php echo $green_sku; ?>).">
					<div class="tl-green-quote-field">
						<label for="tl-green-quote-quantity">Cantidad</label>
						<div class="tl-green-stepper">
							<button type="button" class="tl-green-step" data-step="-1" aria-label="Restar una pieza" disabled>−</button>
							<input type="number" id="tl-green-quote-quantity" min="1" step="1" value="1" inputmode="numeric" required>
							<button type="button" class="tl-green-step" data-step="1" aria-label="Agregar una pieza">+</button>
						</div>
					</div>
					<div class="tl-green-quote-field">
						<label for="tl-green-quote-bands">Bandas reflejantes</label>
						<select id="tl-green-quote-bands" required>
							<option value="">Selecciona la cantidad de bandas</option>
							<option value="2">2 bandas</option>
							<option value="3">3 bandas</option>
							<option value="4">4 bandas</option>
							<option value="5">5 bandas</option>
						</select>
					</div>
					<div class="tl-green-quote-field">
						<label for="tl-green-quote-base">Base</label>
						<select id="tl-green-quote-base" required>
							<option value="">Selecciona el tipo de base</option>
							<option value="Sin base de contrapeso">Sin base de contrapeso</option>
							<option value="Con base de contrapeso">Con base de contrapeso</option>
						</select>
					</div>
					<button class="tl-button tl-green-primary" type="submit">Cotizar por WhatsApp</button>
				</form>
				<a class="tl-button tl-green-outline" href="?linea=todos">Ver más modelos</a>
			</div>
		</section>
	</div>
	<!-- /tl-layout -->
</main>
