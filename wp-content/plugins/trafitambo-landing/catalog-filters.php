<?php
defined( 'ABSPATH' ) || exit;
?>
<aside class="tl-catalog-sidebar" aria-label="Filtros del catálogo" hidden>
	<details open>
		<summary>Filtros</summary>
		<form class="tl-catalog-filters">
			<label class="tl-filter-order">Ordenar por
				<select name="orden">
					<option value="familia">Familia</option>
					<option value="mas-vendidos">Más vendidos</option>
					<option value="menor-precio">Menor precio</option>
					<option value="mayor-precio">Mayor precio</option>
					<option value="nombre">Nombre de A a Z</option>
				</select>
			</label>
			<fieldset>
				<legend>Precio</legend>
				<div class="tl-filter-price">
					<label>Desde <input type="number" min="0" step="any" inputmode="decimal" name="minimo"></label>
					<label>Hasta <input type="number" min="0" step="any" inputmode="decimal" name="maximo"></label>
				</div>
			</fieldset>
			<fieldset>
				<legend>Color</legend>
				<?php foreach ( array( 'naranja' => 'Naranja', 'verde' => 'Verde', 'azul' => 'Azul', 'amarillo' => 'Amarillo' ) as $color => $name ) : ?>
					<label><input type="checkbox" name="color" value="<?php echo $color; ?>"> <?php echo $name; ?></label>
				<?php endforeach; ?>
			</fieldset>
			<fieldset>
				<legend>Familia</legend>
				<?php foreach ( $groups as $family => $group ) : ?>
					<label><input type="checkbox" name="familia" value="<?php echo trafitambo_catalog_escape( $family ); ?>"> <?php echo trafitambo_catalog_escape( $group['title'] ); ?></label>
				<?php endforeach; ?>
			</fieldset>
			<button type="submit" class="tl-button tl-button-ink">Aplicar filtros</button>
			<button type="reset" class="tl-filter-reset">Limpiar filtros</button>
		</form>
	</details>
</aside>
