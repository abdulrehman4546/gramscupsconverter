<?php
/**
 * Reusable grams <-> cups <-> oz <-> ml <-> tbsp <-> tsp converter UI.
 *
 * get_template_part()'s third argument does NOT get extracted into named
 * variables by WordPress core (load_template() only extracts
 * $wp_query->query_vars) — it arrives here as the single array $args.
 * Confirmed against wp-includes/template.php during live testing; an
 * earlier version of this file assumed individually-extracted variables
 * and silently always fell back to its defaults.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$args = isset( $args ) && is_array( $args ) ? $args : array();

$ingredients = isset( $args['ingredients'] ) ? $args['ingredients'] : cupconvert_get_ingredient_data();
$preset_keys = array( 'all-purpose-flour', 'granulated-sugar', 'butter', 'water', 'brown-sugar', 'rice-uncooked' );

// Programmatic conversion pages (single-conversion.php) pass these so the
// calculator opens already showing that exact conversion server-side —
// the client-side URL-state in converter.js only covers the ?query= form.
$initial_ingredient = isset( $args['initial_ingredient'] ) ? $args['initial_ingredient'] : 'all-purpose-flour';
$initial_amount     = isset( $args['initial_amount'] ) ? $args['initial_amount'] : 100;
$initial_from       = isset( $args['initial_from'] ) ? $args['initial_from'] : 'g';
$initial_to         = isset( $args['initial_to'] ) ? $args['initial_to'] : 'cup';
?>
<div class="converter-card" id="converter">
	<div class="field ingredient-row">
		<label for="cc-ingredient"><?php esc_html_e( 'Ingredient', 'cupconvert' ); ?></label>
		<select id="cc-ingredient">
			<?php foreach ( $ingredients as $key => $data ) : ?>
				<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $key, $initial_ingredient ); ?>><?php echo esc_html( $data['emoji'] . ' ' . $data['label'] ); ?></option>
			<?php endforeach; ?>
		</select>
	</div>

	<div class="converter-grid">
		<div class="field">
			<label for="cc-amount"><?php esc_html_e( 'Amount', 'cupconvert' ); ?></label>
			<input type="number" id="cc-amount" inputmode="decimal" value="<?php echo esc_attr( $initial_amount ); ?>" min="0" step="any">
		</div>

		<button type="button" class="swap-btn" id="cc-swap" aria-label="<?php esc_attr_e( 'Swap units', 'cupconvert' ); ?>">⇄</button>

		<div class="field">
			<label for="cc-from-unit"><?php esc_html_e( 'From unit', 'cupconvert' ); ?></label>
			<select id="cc-from-unit">
				<option value="g" <?php selected( $initial_from, 'g' ); ?>>grams (g)</option>
				<option value="cup" <?php selected( $initial_from, 'cup' ); ?>>cups</option>
				<option value="ml" <?php selected( $initial_from, 'ml' ); ?>>milliliters (ml)</option>
				<option value="oz" <?php selected( $initial_from, 'oz' ); ?>>ounces (oz)</option>
				<option value="tbsp" <?php selected( $initial_from, 'tbsp' ); ?>>tablespoons (tbsp)</option>
				<option value="tsp" <?php selected( $initial_from, 'tsp' ); ?>>teaspoons (tsp)</option>
			</select>
		</div>
	</div>

	<div class="field" style="margin-top:14px">
		<label for="cc-to-unit"><?php esc_html_e( 'Convert to', 'cupconvert' ); ?></label>
		<select id="cc-to-unit">
			<option value="cup" <?php selected( $initial_to, 'cup' ); ?>>cups</option>
			<option value="g" <?php selected( $initial_to, 'g' ); ?>>grams (g)</option>
			<option value="ml" <?php selected( $initial_to, 'ml' ); ?>>milliliters (ml)</option>
			<option value="oz" <?php selected( $initial_to, 'oz' ); ?>>ounces (oz)</option>
			<option value="tbsp" <?php selected( $initial_to, 'tbsp' ); ?>>tablespoons (tbsp)</option>
			<option value="tsp" <?php selected( $initial_to, 'tsp' ); ?>>teaspoons (tsp)</option>
		</select>
	</div>

	<div class="result-box">
		<div>
			<span class="result-value" id="cc-result">0.8</span>
			<span class="result-unit" id="cc-result-unit">cups of all-purpose flour</span>
		</div>
		<button type="button" class="copy-btn" id="cc-copy"><?php esc_html_e( 'Copy Result', 'cupconvert' ); ?></button>
	</div>

	<div class="preset-chips" aria-label="<?php esc_attr_e( 'Popular ingredients', 'cupconvert' ); ?>">
		<?php foreach ( $preset_keys as $key ) : ?>
			<?php if ( isset( $ingredients[ $key ] ) ) : ?>
				<button type="button" class="chip" data-ingredient="<?php echo esc_attr( $key ); ?>">
					<?php echo esc_html( $ingredients[ $key ]['emoji'] . ' ' . $ingredients[ $key ]['label'] ); ?>
				</button>
			<?php endif; ?>
		<?php endforeach; ?>
	</div>
</div>
