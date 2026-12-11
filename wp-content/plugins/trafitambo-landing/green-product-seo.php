<?php
defined( 'ABSPATH' ) || exit;

function trafitambo_green_product_head( $item, $route, $title, $description ) {
	$wordpress = function_exists( 'home_url' );
	$page_url = trafitambo_catalog_link( $route );
	$photo_url = trafitambo_asset_url( 'trafitambo-verde-monumento.webp' );
	$page_id = $page_url . '#webpage';
	$product_id = $page_url . '#producto';
	$photo_alt = 'Tres trafitambos verdes con bandas reflejantes en la Ciudad de México de noche.';

	$open_graph = array(
		'og:locale'       => 'es_MX',
		'og:type'         => 'product',
		'og:site_name'    => 'Multiseñal',
		'og:title'        => $title,
		'og:description'  => $description,
		'og:url'          => $page_url,
		'og:image'        => $photo_url,
		'og:image:type'   => 'image/webp',
		'og:image:width'  => '1672',
		'og:image:height' => '941',
		'og:image:alt'    => $photo_alt,
	);

	$schema = array(
		'@context' => 'https://schema.org',
		'@graph'   => array(
			array(
				'@type'       => 'WebPage',
				'@id'         => $page_id,
				'url'         => $page_url,
				'name'        => $title,
				'description' => $description,
				'inLanguage'  => 'es-MX',
				'mainEntity'  => array( '@id' => $product_id ),
			),
			array(
				'@type'            => 'Product',
				'@id'              => $product_id,
				'url'              => $page_url,
				'name'             => $item[1],
				'sku'              => $item[0],
				'image'            => array( trafitambo_asset_url( $item[2] ), $photo_url ),
				'description'      => $description,
				'brand'            => array( '@type' => 'Brand', 'name' => 'Multiseñal' ),
				'category'         => 'Señalización vial',
				'color'            => 'Verde',
				'material'         => 'Polietileno de alta densidad',
				'mainEntityOfPage' => array( '@id' => $page_id ),
				'additionalProperty' => array(
					array( '@type' => 'PropertyValue', 'name' => 'Bandas reflejantes', 'value' => 'De 2 a 5 bandas' ),
					array( '@type' => 'PropertyValue', 'name' => 'Base', 'value' => 'Contrapeso desmontable opcional' ),
				),
			),
		),
	);

	ob_start();
	?>
	<meta name="description" content="<?php echo trafitambo_catalog_escape( $description ); ?>">
	<link rel="canonical" href="<?php echo trafitambo_catalog_escape( $page_url ); ?>">
	<?php if ( ! $wordpress ) : ?>
		<meta name="robots" content="noindex">
	<?php endif; ?>
	<?php foreach ( $open_graph as $property => $value ) : ?>
		<meta property="<?php echo trafitambo_catalog_escape( $property ); ?>" content="<?php echo trafitambo_catalog_escape( $value ); ?>">
	<?php endforeach; ?>
	<meta name="twitter:card" content="summary_large_image">
	<script type="application/ld+json"><?php echo json_encode( $schema, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); ?></script>
	<?php
	return ob_get_clean();
}

function trafitambo_green_product_disable_duplicate_seo() {
	remove_action( 'wp_head', 'rel_canonical' );

	add_filter(
		'wpseo_frontend_presenter_classes',
		static function ( $presenters ) {
			$namespace = 'Yoast\WP\SEO\Presenters\\';
			$replaced = array(
				$namespace . 'Canonical_Presenter',
				$namespace . 'Meta_Description_Presenter',
				$namespace . 'Schema_Presenter',
			);
			return array_values(
				array_filter(
					$presenters,
					static fn( $presenter ) => ! in_array( $presenter, $replaced, true )
						&& ! str_starts_with( $presenter, $namespace . 'Open_Graph\\' )
						&& ! str_starts_with( $presenter, $namespace . 'Twitter\\' )
				)
			);
		}
	);
}
