<?php
defined( 'ABSPATH' ) || exit;

$product_id = 0;
if ( function_exists( 'wc_get_product_id_by_sku' ) ) {
	foreach ( array_merge( array( $sku ), $aliases ) as $candidate ) {
		$product_id = wc_get_product_id_by_sku( $candidate );
		if ( $product_id ) {
			break;
		}
	}
}
$product    = $product_id ? wc_get_product( $product_id ) : false;
$product    = $product && 'publish' === $product->get_status() && ! post_password_required( $product_id ) ? $product : false;
$price      = $product ? $product->get_price_html() : '';
$filter_price = $product ? $product->get_price() : '';
$in_stock   = $product && $product->is_in_stock();
$can_add    = $in_stock && $product->is_type( 'simple' ) && $product->is_purchasable();
$variations = array();
$other_options = false;
if ( $in_stock && $product->is_type( 'variable' ) ) {
	foreach ( $product->get_available_variations( 'objects' ) as $variation ) {
		if ( ! $variation->variation_is_active() || ! $variation->is_purchasable() || ! $variation->is_in_stock() ) {
			continue;
		}
		$attributes = $variation->get_variation_attributes();
		if ( ! $attributes || in_array( '', $attributes, true ) ) {
			$other_options = true;
			continue;
		}
		$limits = wc_get_quantity_input_args( array(), $variation );
		$variation_price = $variation->get_price_html();
		$variations[] = array(
			'id' => $variation->get_id(),
			'label' => wp_strip_all_tags( wc_get_formatted_variation( $variation, true, false ) ),
			'data' => array(
				'attributes' => $attributes,
				'price' => wp_kses_post( '' === $variation_price ? $price : $variation_price ),
				'min' => $limits['min_value'],
				'max' => $limits['max_value'],
				'step' => $limits['step'],
			),
		);
	}
}
?>
<div class="tl-purchase"<?php if ( is_numeric( $filter_price ) ) : ?> data-catalog-price="<?php echo esc_attr( $filter_price ); ?>"<?php endif; ?>>
	<p class="tl-price"><?php echo '' !== $price ? wp_kses_post( $price ) : 'Precio a consultar'; ?></p>
	<?php if ( $can_add ) : ?>
		<?php
		$input_id = wp_unique_id( 'tl-qty-' );
		$minimum  = $product->get_min_purchase_quantity();
		$maximum  = $product->get_max_purchase_quantity();
		$fixed    = $minimum > 0 && (float) $minimum === (float) $maximum;
		?>
		<form class="tl-purchase-form" action="<?php echo esc_url( wc_get_cart_url() ); ?>" method="post">
			<div class="tl-quantity">
				<?php if ( $fixed ) : ?>
					<span>Cantidad</span>
					<span class="tl-quantity-value"><?php echo esc_html( $minimum ); ?></span>
				<?php else : ?>
					<label for="<?php echo esc_attr( $input_id ); ?>">Cantidad</label>
				<?php endif; ?>
				<?php woocommerce_quantity_input( array( 'input_id' => $input_id ), $product ); ?>
			</div>
			<button type="submit" name="add-to-cart" value="<?php echo esc_attr( $product_id ); ?>" class="tl-button tl-button-orange">Agregar al carrito</button>
		</form>
	<?php elseif ( $variations ) : ?>
		<form class="tl-purchase-form" action="<?php echo esc_url( wc_get_cart_url() ); ?>" method="post" data-variation-form>
			<label class="tl-variation">
				Variación
				<select name="variation_id" required>
					<option value="">Selecciona una variación</option>
					<?php foreach ( $variations as $option ) : ?>
						<option value="<?php echo esc_attr( $option['id'] ); ?>" data-variation="<?php echo esc_attr( wp_json_encode( $option['data'] ) ); ?>"><?php echo esc_html( $option['label'] ); ?></option>
					<?php endforeach; ?>
				</select>
			</label>
			<label class="tl-quantity">
				Cantidad
				<input name="quantity" type="number" inputmode="numeric" min="1" value="1" required disabled>
			</label>
			<button name="add-to-cart" value="<?php echo esc_attr( $product_id ); ?>" class="tl-button tl-button-orange" type="submit" disabled>Agregar al carrito</button>
			<span data-variation-fields hidden></span>
		</form>
		<?php if ( $other_options ) : ?>
			<a href="<?php echo esc_url( $product->get_permalink() ); ?>">Más opciones en la ficha</a>
		<?php endif; ?>
		<noscript><a href="<?php echo esc_url( $product->get_permalink() ); ?>">Elegir opciones en la ficha</a></noscript>
	<?php elseif ( $in_stock && ( $other_options || '' !== $price ) && ! $product->is_type( 'simple' ) ) : ?>
		<a class="tl-button tl-button-orange" href="<?php echo esc_url( $product->get_permalink() ); ?>">Elegir opciones</a>
	<?php else : ?>
		<div class="tl-purchase-form">
			<label class="tl-quantity">
				Cantidad
				<input type="number" value="1" disabled>
			</label>
			<button type="button" class="tl-button tl-button-orange" disabled><?php echo $product && ! $in_stock ? 'Agotado' : 'Agregar al carrito'; ?></button>
		</div>
	<?php endif; ?>
</div>
