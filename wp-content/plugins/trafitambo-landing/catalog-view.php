<?php
defined( 'ABSPATH' ) || exit;

const TRAFITAMBO_GREEN_ROUTE = 'verde/trafitambo-verde';
const TRAFITAMBO_GREEN_PATH = 'producto/trafitambo-verde/';

function trafitambo_catalog_escape( $value ) {
	return htmlspecialchars( $value, ENT_QUOTES, 'UTF-8' );
}

function trafitambo_catalog_link( $route ) {
	$path = TRAFITAMBO_GREEN_ROUTE === $route ? TRAFITAMBO_GREEN_PATH : '?linea=' . rawurlencode( $route );
	return trafitambo_catalog_root( $path );
}

function trafitambo_catalog_is_legacy_segment( $route ) {
	return in_array( $route, array( 'solares', 'verde', 'estandar' ), true );
}

function trafitambo_catalog_root( $path = '' ) {
	return function_exists( 'home_url' ) ? home_url( '/' . $path ) : '/' . $path;
}

function trafitambo_asset_url( $file ) {
	if ( ! function_exists( 'plugins_url' ) ) {
		return '/assets/' . $file;
	}

	$url  = plugins_url( 'assets/' . $file, __FILE__ );
	$home = home_url();
	if ( wp_parse_url( $url, PHP_URL_HOST ) === wp_parse_url( $home, PHP_URL_HOST ) ) {
		$url = set_url_scheme( $url, wp_parse_url( $home, PHP_URL_SCHEME ) );
	}

	if ( preg_match( '/\.(?:css|js)$/', $file ) ) {
		$path = __DIR__ . '/assets/' . $file;
		if ( is_file( $path ) ) {
			$url = add_query_arg( 'ver', substr( hash_file( 'sha256', $path ), 0, 12 ), $url );
		}
	}
	return $url;
}

function trafitambo_service_link( $route ) {
	$id = function_exists( 'trafitambo_native_service_document' ) ? trafitambo_native_service_document( $route ) : 0;
	if ( $id ) {
		return get_permalink( $id );
	}
	return function_exists( 'home_url' ) ? trafitambo_catalog_root( $route . '/' ) : trafitambo_catalog_link( $route );
}

function trafitambo_catalog_purchase( $item ) {
	$aliases = empty( $item[9] ) ? '' : ' data-wc-skus="' . trafitambo_catalog_escape( implode( ',', $item[9] ) ) . '"';
	echo '<div class="tl-purchase" data-preview-sku="' . trafitambo_catalog_escape( $item[0] ) . '"' . $aliases . '></div>';
}

function trafitambo_catalog_cards( $key, $group, $show_rank = false ) {
	$ranks = array( 'TSP-112-S' => 1, 'TSL-112F' => 2 );
	$colors = array( 'green' => 'verde', 'blue' => 'azul', 'yellow' => 'amarillo' );
	foreach ( $group['items'] as $slug => $item ) {
		list( $sku, $name, $image, $tone, $label, $summary ) = array_map( 'trafitambo_catalog_escape', array_slice( $item, 0, 6 ) );
		$rank = $show_rank ? ( $ranks[ $sku ] ?? 0 ) : 0;
		?>
		<article class="tl-product" data-color="<?php echo $colors[ $tone ] ?? 'naranja'; ?>"<?php if ( $rank ) : ?> data-rank="<?php echo $rank; ?>"<?php endif; ?>>
			<div class="tl-product-image tl-product-image-<?php echo $tone; ?><?php echo $rank ? ' tl-product-image-ranked' : ''; ?>">
				<span class="tl-product-label"><?php echo $label; ?></span>
				<img src="assets/<?php echo $image; ?>" alt="" loading="lazy" decoding="async">
				<?php if ( $rank ) : ?>
					<span class="tl-product-rank"><?php echo 1 === $rank ? 'Más vendido' : '#2 más vendido'; ?></span>
				<?php endif; ?>
			</div>
			<div class="tl-product-info">
				<p class="tl-sku"><?php echo $sku; ?></p>
				<h3><?php echo $name; ?></h3>
				<p><?php echo $summary; ?></p>
				<?php trafitambo_catalog_purchase( $item ); ?>
				<a class="tl-product-open" href="<?php echo trafitambo_catalog_link( "$key/$slug" ); ?>" aria-label="Ver ficha de <?php echo $name; ?>">Ver ficha</a>
			</div>
		</article>
		<?php
	}
}

function trafitambo_catalog_page( $route ) {
	if ( trafitambo_catalog_is_legacy_segment( $route ) ) {
		$route = 'todos';
	}
	$groups = require __DIR__ . '/catalog.php';
	$html   = file_get_contents( __DIR__ . '/index.html' );
	$parts  = explode( '/', $route, 2 );
	$key    = $parts[0];
	$slug   = $parts[1] ?? '';
	$group  = $groups[ $key ] ?? null;
	$item   = $group['items'][ $slug ] ?? null;
	$html = str_replace(
		'href="?linea=verde%2Ftrafitambo-verde"',
		'href="' . trafitambo_catalog_escape( trafitambo_catalog_link( TRAFITAMBO_GREEN_ROUTE ) ) . '"',
		$html
	);
	foreach ( array( 'envios-internacionales', 'contacto' ) as $service ) {
		$html = str_replace( 'href="https://trafitambo.com.mx/' . $service . '/"', 'href="' . trafitambo_catalog_escape( trafitambo_service_link( $service ) ) . '"', $html );
	}

	if ( in_array( $route, array( 'envios-internacionales', 'contacto' ), true ) || ( 'pago' === $route && ! function_exists( 'home_url' ) ) ) {
		ob_start();
		require __DIR__ . '/service-view.php';
		$content = ob_get_clean();
		$html = preg_replace_callback( '/<main id="contenido">.*?<\/main>/s', static fn() => $content, $html, 1 );
		$html = str_replace(
			array( '<link rel="stylesheet" href="assets/landing.css">', 'href="#inicio"', 'href="?linea=todos"' ),
			array(
				'<link rel="stylesheet" href="assets/landing.css">' . "\n  " . '<link rel="stylesheet" href="assets/service.css">',
				'href="' . trafitambo_catalog_escape( trafitambo_catalog_root() ) . '"',
				'href="' . trafitambo_catalog_escape( trafitambo_catalog_link( 'todos' ) ) . '"',
			),
			$html
		);
		$html = preg_replace_callback(
			'/<!-- trafitambo-preview-head -->.*?<!-- \/trafitambo-preview-head -->/s',
			static fn() => '<!-- trafitambo-preview-head --><title>' . trafitambo_catalog_escape( $title )
				. ' | Multiseñal</title><meta name="description" content="' . trafitambo_catalog_escape( $intro )
				. '"><!-- /trafitambo-preview-head -->',
			$html
		);
		$current = 'href="' . trafitambo_catalog_escape( trafitambo_service_link( $route ) ) . '"';
		$html = preg_replace_callback( '/<nav class="tl-navigation".*?<\/nav>/s', static fn( $match ) => str_replace( $current, $current . ' aria-current="page"', $match[0] ), $html, 1 );
		$root = trafitambo_catalog_escape( trafitambo_catalog_root() );
		$html = strtr( $html, array( 'href="./' => 'href="' . $root, 'href="?linea=' => 'href="' . $root . '?linea=', 'href="#fabricacion"' => 'href="' . $root . '#fabricacion"' ) );
		return array( $html, $title, $intro, true );
	}

	if ( '' === $route ) {
		ob_start();
		trafitambo_catalog_cards( 'solares', $groups['solares'] );
		return array( str_replace( '<!-- trafitambo-home-products -->', ob_get_clean(), $html ), '', '', true );
	}

	$all   = 'todos' === $route;
	$valid = $all || (bool) $item;
	$title = $item[1] ?? ( $all ? 'Todos los trafitambos' : 'Producto no encontrado' );
	$intro = $item[5] ?? ( $group['intro'] ?? 'Explora las tres líneas de trafitambos para encontrar el modelo adecuado para tu proyecto.' );
	$green = TRAFITAMBO_GREEN_ROUTE === $route && $item;
	if ( $green ) {
		$title = $item[1] . ' ' . $item[0] . ' para control vial';
		$intro = 'Señaliza obras, accesos y carriles con el Trafitambo Verde TSL-109-V de Multiseñal. Elige de 2 a 5 bandas reflejantes y cotiza con o sin base.';
	}

	$html  = strtr( $html, array( 'href="#inicio"' => 'href="./"', 'href="#productos"' => 'href="./#productos"', 'href="#fabricacion"' => 'href="./#fabricacion"' ) );
	$html  = preg_replace_callback(
		'/<title>.*?<\/title>\s*<meta name="description" content="[^"]*">/s',
		static fn() => '<title>' . trafitambo_catalog_escape( $title ) . ' | Multiseñal</title>' .
			( $green ? '' : '<meta name="description" content="' . trafitambo_catalog_escape( $intro ) . '">' ),
		$html,
		1
	);

	if ( $green ) {
		require_once __DIR__ . '/green-product-seo.php';
		$head = trafitambo_green_product_head( $item, $route, $title . ' | Multiseñal', $intro );
		$html = str_replace( '<!-- /trafitambo-preview-head -->', "<!-- /trafitambo-preview-head -->\n" . $head, $html );
		ob_start();
		require __DIR__ . '/green-product.php';
		$content = ob_get_clean();
		$html = preg_replace_callback( '/<header class="tl-header">.*?<\/main>/s', static fn() => $content, $html, 1 );
		$html = preg_replace( '/<!-- trafitambo-standalone -->.*?<!-- \/trafitambo-standalone -->/s', '', $html );
		$html = str_replace(
			array( '<div class="tl-page" id="inicio">', '<link rel="stylesheet" href="assets/landing.css">' ),
			array(
				'<div class="tl-page tl-green-product" id="inicio">',
				'<link rel="preload" href="assets/trafitambo-verde-monumento.webp" as="image">' . "\n" .
				'  <link rel="preload" href="assets/rubik-glitch-latin.woff2" as="font" type="font/woff2" crossorigin>' . "\n" .
				'  <link rel="stylesheet" href="assets/landing.css">' . "\n" .
				'  <link rel="stylesheet" href="assets/green-product.css">' . "\n" .
				'  <script src="assets/green-product.js" defer></script>',
			),
			$html
		);
		$root = trafitambo_catalog_escape( trafitambo_catalog_root() );
		$links = array( 'href="./' => 'href="' . $root, 'href="?linea=' => 'href="' . $root . '?linea=' );
		if ( ! function_exists( 'plugin_dir_url' ) ) {
			$links += array( 'href="assets/' => 'href="/assets/', 'src="assets/' => 'src="/assets/' );
		}
		$html = strtr( $html, $links );
		return array( $html, $title, $intro, $valid );
	}

	ob_start();
	?>
	<main id="contenido">
	<?php if ( $item ) : ?>
		<?php list( $sku, $name, $image, $tone, $label, $summary, $source ) = array_map( 'trafitambo_catalog_escape', array_slice( $item, 0, 7 ) ); ?>
		<?php $solar_demo = 'solares/base-de-llanta-solar' === $route; ?>
		<!-- tl-layout:<?php echo $solar_demo ? 'solar-detail Demostración y ficha del 112 S' : 'product-detail Ficha de producto'; ?> -->
		<section class="tl-detail<?php echo $solar_demo ? ' tl-solar-detail' : ''; ?>" aria-labelledby="tl-detail-title">
			<div class="tl-shell">
				<nav class="tl-breadcrumb" aria-label="Ubicación en el catálogo">
					<a href="<?php echo trafitambo_catalog_link( 'todos' ); ?>">Catálogo</a>
					<span><?php echo trafitambo_catalog_escape( $group['title'] ); ?></span>
				</nav>
				<div class="tl-detail-grid">
					<div>
						<p class="tl-kicker"><?php echo $sku; ?></p>
						<h1 id="tl-detail-title" data-tl-text="Título"><?php echo $name; ?></h1>
						<p class="tl-detail-intro" data-tl-text="Descripción breve"><?php echo $summary; ?></p>
						<?php if ( ! $solar_demo && ! empty( $item[7] ) ) : ?>
							<ul class="tl-detail-specs">
							<?php foreach ( $item[7] as $feature ) : ?>
								<li><?php echo trafitambo_catalog_escape( $feature ); ?></li>
							<?php endforeach; ?>
							</ul>
						<?php endif; ?>
						<?php trafitambo_catalog_purchase( $item ); ?>
						<div class="tl-detail-actions">
							<a class="tl-button <?php echo $solar_demo ? 'tl-button-orange' : 'tl-button-ink'; ?>" href="https://wa.me/5215588112082?text=<?php echo rawurlencode( 'Hola, me interesa cotizar ' . $item[1] . ' (' . $item[0] . ').' ); ?>">Cotizar este modelo</a>
							<a href="<?php echo $source; ?>"><?php echo trafitambo_catalog_escape( $item[8] ?? 'Ficha del fabricante' ); ?></a>
						</div>
					</div>
					<?php if ( $solar_demo ) : ?>
						<figure class="tl-solar-visual" aria-label="Simulación de día y noche del Trafitambo 112 S">
							<figcaption><?php echo $label; ?></figcaption>
							<div class="tl-solar-art">
								<img src="assets/solar-dia.webp" width="540" height="738" alt="<?php echo $name; ?>" fetchpriority="high">
								<img class="tl-solar-lit" src="assets/solar-noche.webp" width="540" height="738" alt="">
								<span class="tl-band-reflection" aria-hidden="true"></span>
							</div>
							<div class="tl-solar-control">
								<label class="tl-sr-only" for="tl-solar-lighting">Simular iluminación de día y noche</label>
								<span aria-hidden="true">Día</span>
								<input type="range" id="tl-solar-lighting" min="0" max="100" value="0" aria-valuetext="Día">
								<span aria-hidden="true">Noche</span>
							</div>
							<output class="tl-solar-state" for="tl-solar-lighting">Día</output>
						</figure>
					<?php else : ?>
					<figure class="tl-detail-image tl-product-image-<?php echo $tone; ?>">
						<img src="assets/<?php echo $image; ?>" alt="<?php echo $name; ?>" fetchpriority="high" data-tl-image="Imagen del modelo">
						<figcaption data-tl-text="Pie de imagen"><?php echo $label; ?></figcaption>
					</figure>
					<?php endif; ?>
				</div>
				<?php if ( $solar_demo ) : ?>
					<?php require __DIR__ . '/solar-detail-info.php'; ?>
					<script src="assets/solar-detail.js" defer></script>
				<?php endif; ?>
			</div>
		</section>
		<!-- /tl-layout -->
	<?php else : ?>
		<!-- tl-layout:catalog Catálogo y filtros -->
		<section class="tl-lines" aria-labelledby="tl-lines-title">
			<div class="tl-shell">
				<p class="tl-kicker">Catálogo</p>
				<h1 id="tl-lines-title" data-tl-text="Título"><?php echo trafitambo_catalog_escape( $title ); ?></h1>
				<p class="tl-detail-intro" data-tl-text="Descripción"><?php echo trafitambo_catalog_escape( $intro ); ?></p>
			<?php if ( $all ) : ?>
				<div class="tl-catalog-browser">
					<?php require __DIR__ . '/catalog-filters.php'; ?>
					<script src="assets/catalog-filters.js" defer></script>
					<div class="tl-catalog-results">
						<p class="tl-results-count" role="status" hidden></p>
						<?php foreach ( $groups as $line => $entry ) : ?>
							<section class="tl-line-group" data-family="<?php echo trafitambo_catalog_escape( $line ); ?>" aria-label="<?php echo trafitambo_catalog_escape( $entry['title'] ); ?>">
								<h2><?php echo trafitambo_catalog_escape( $entry['title'] ); ?></h2>
								<div class="tl-product-grid"><?php trafitambo_catalog_cards( $line, $entry, true ); ?></div>
							</section>
						<?php endforeach; ?>
						<div class="tl-product-grid tl-catalog-sorted" hidden></div>
					</div>
					</div>
			<?php else : ?>
				<a class="tl-button tl-button-ink" href="<?php echo trafitambo_catalog_link( 'todos' ); ?>">Ver todos los trafitambos</a>
			<?php endif; ?>
			</div>
		</section>
		<!-- /tl-layout -->
	<?php endif; ?>
	</main>
	<?php
	$content = ob_get_clean();
	$html = preg_replace_callback( '/<main id="contenido">.*?<\/main>/s', static fn() => $content, $html, 1 );
	return array( $html, $title, $intro, $valid );
}
