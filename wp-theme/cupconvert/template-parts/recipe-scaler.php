<?php
/**
 * Mini "Scale a Whole Recipe" widget: a small, editable list of
 * ingredient + amount + unit rows that all scale together when a batch
 * multiplier (0.5x–3x) is picked. Pure client-side (assets/js/converter.js);
 * rows can be edited, added, or removed — nothing is sent to the server.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$default_rows = array(
	array( 'name' => 'All-Purpose Flour', 'amount' => 250, 'unit' => 'g' ),
	array( 'name' => 'Granulated Sugar', 'amount' => 100, 'unit' => 'g' ),
	array( 'name' => 'Butter', 'amount' => 115, 'unit' => 'g' ),
);
$multipliers = array( 0.5, 1, 1.5, 2, 3 );
?>
<section class="section container" id="recipe-scaler">
	<div class="recipe-scaler">
		<h2><?php esc_html_e( 'Scale a Whole Recipe', 'cupconvert' ); ?></h2>
		<p style="color:var(--color-text-muted);margin-top:-8px">
			<?php esc_html_e( 'Enter your recipe\'s ingredients once, then pick a batch size — every row scales together.', 'cupconvert' ); ?>
		</p>

		<div class="scale-multiplier-row" role="group" aria-label="<?php esc_attr_e( 'Batch multiplier', 'cupconvert' ); ?>">
			<?php foreach ( $multipliers as $m ) : ?>
				<button type="button" class="chip scale-multiplier<?php echo ( 1 === $m ) ? ' is-active' : ''; ?>" data-multiplier="<?php echo esc_attr( $m ); ?>"><?php echo esc_html( $m ); ?>x</button>
			<?php endforeach; ?>
		</div>

		<div id="cc-scale-rows">
			<?php foreach ( $default_rows as $i => $row ) : ?>
				<div class="scale-row" data-base-amount="<?php echo esc_attr( $row['amount'] ); ?>">
					<input type="text" class="scale-ingredient-name" value="<?php echo esc_attr( $row['name'] ); ?>" aria-label="<?php esc_attr_e( 'Ingredient name', 'cupconvert' ); ?>">
					<input type="number" class="scale-base-amount" value="<?php echo esc_attr( $row['amount'] ); ?>" min="0" step="any" aria-label="<?php esc_attr_e( 'Base amount', 'cupconvert' ); ?>">
					<select class="scale-unit" aria-label="<?php esc_attr_e( 'Unit', 'cupconvert' ); ?>">
						<option value="g" <?php selected( $row['unit'], 'g' ); ?>>g</option>
						<option value="cup" <?php selected( $row['unit'], 'cup' ); ?>>cup</option>
						<option value="ml" <?php selected( $row['unit'], 'ml' ); ?>>ml</option>
						<option value="tbsp" <?php selected( $row['unit'], 'tbsp' ); ?>>tbsp</option>
						<option value="tsp" <?php selected( $row['unit'], 'tsp' ); ?>>tsp</option>
					</select>
					<span class="scaled-output"><?php echo esc_html( $row['amount'] ); ?> <?php echo esc_html( $row['unit'] ); ?></span>
				</div>
			<?php endforeach; ?>
		</div>

		<button type="button" class="chip scale-add-row" id="cc-scale-add-row"><?php esc_html_e( '+ Add ingredient', 'cupconvert' ); ?></button>
	</div>
</section>
