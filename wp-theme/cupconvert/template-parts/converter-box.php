<?php
/**
 * Reusable grams <-> cups <-> oz <-> ml <-> tbsp <-> tsp converter UI.
 * Reads the shared $ingredients array; expects it to already be in scope
 * (front-page.php sets it before calling get_template_part()).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! isset( $ingredients ) ) {
	$ingredients = cupconvert_get_ingredient_data();
}
$preset_keys = array( 'all-purpose-flour', 'granulated-sugar', 'butter', 'water', 'brown-sugar', 'rice-uncooked' );
?>
<div class="converter-card" id="converter">
	<div class="field ingredient-row">
		<label for="cc-ingredient"><?php esc_html_e( 'Ingredient', 'cupconvert' ); ?></label>
		<select id="cc-ingredient">
			<?php foreach ( $ingredients as $key => $data ) : ?>
				<option value="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $data['emoji'] . ' ' . $data['label'] ); ?></option>
			<?php endforeach; ?>
		</select>
	</div>

	<div class="converter-grid">
		<div class="field">
			<label for="cc-amount"><?php esc_html_e( 'Amount', 'cupconvert' ); ?></label>
			<input type="number" id="cc-amount" inputmode="decimal" value="100" min="0" step="any">
		</div>

		<button type="button" class="swap-btn" id="cc-swap" aria-label="<?php esc_attr_e( 'Swap units', 'cupconvert' ); ?>">⇄</button>

		<div class="field">
			<label for="cc-from-unit"><?php esc_html_e( 'From unit', 'cupconvert' ); ?></label>
			<select id="cc-from-unit">
				<option value="g">grams (g)</option>
				<option value="cup">cups</option>
				<option value="ml">milliliters (ml)</option>
				<option value="oz">ounces (oz)</option>
				<option value="tbsp">tablespoons (tbsp)</option>
				<option value="tsp">teaspoons (tsp)</option>
			</select>
		</div>
	</div>

	<div class="field" style="margin-top:14px">
		<label for="cc-to-unit"><?php esc_html_e( 'Convert to', 'cupconvert' ); ?></label>
		<select id="cc-to-unit">
			<option value="cup">cups</option>
			<option value="g">grams (g)</option>
			<option value="ml">milliliters (ml)</option>
			<option value="oz">ounces (oz)</option>
			<option value="tbsp">tablespoons (tbsp)</option>
			<option value="tsp">teaspoons (tsp)</option>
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
