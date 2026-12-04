<?php
/**
 * Two-column split converter: input controls (left) + live visual output
 * (right), plus formula/how-to-measure accordions directly below.
 *
 * get_template_part()'s $args is NOT auto-extracted into named variables
 * by WordPress core (load_template() only extracts $wp_query->query_vars)
 * — it arrives here as the single array $args. Confirmed against
 * wp-includes/template.php during live testing.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$args = isset( $args ) && is_array( $args ) ? $args : array();

$ingredients   = isset( $args['ingredients'] ) ? $args['ingredients'] : cupconvert_get_ingredient_data();
$cup_standards = cupconvert_get_cup_standards();
$preset_keys   = array( 'all-purpose-flour', 'granulated-sugar', 'butter', 'water', 'brown-sugar', 'rice-uncooked' );
$amount_chips  = array( 100, 200, 250, 300, 400, 500 );

// Programmatic conversion pages (single-conversion.php) pass these so the
// calculator opens already showing that exact conversion server-side —
// the client-side URL-state in converter.js only covers the ?query= form.
$initial_ingredient = isset( $args['initial_ingredient'] ) ? $args['initial_ingredient'] : 'all-purpose-flour';
$initial_amount     = isset( $args['initial_amount'] ) ? $args['initial_amount'] : 100;
$initial_from       = isset( $args['initial_from'] ) ? $args['initial_from'] : 'g';
$initial_to         = isset( $args['initial_to'] ) ? $args['initial_to'] : 'cup';
?>
<div class="converter-card" id="converter">

	<div class="converter-col-input">

		<div class="field">
			<label for="cc-ingredient"><?php esc_html_e( 'Ingredient', 'cupconvert' ); ?></label>
			<div class="ingredient-select-wrap">
				<select id="cc-ingredient">
					<?php foreach ( $ingredients as $key => $data ) : ?>
						<option value="<?php echo esc_attr( $key ); ?>" data-category="<?php echo esc_attr( $data['category'] ); ?>" data-verified="<?php echo $data['verified'] ? '1' : '0'; ?>" <?php selected( $key, $initial_ingredient ); ?>><?php echo esc_html( $data['emoji'] . ' ' . $data['label'] ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="ingredient-meta" id="cc-ingredient-meta">
				<span class="badge" id="cc-ingredient-category"></span>
				<span id="cc-ingredient-verified"></span>
				<span class="ingredient-sources" id="cc-ingredient-sources"></span>
			</div>
		</div>

		<div class="field">
			<label for="cc-amount"><?php esc_html_e( 'Amount', 'cupconvert' ); ?></label>
			<div class="amount-stepper">
				<button type="button" class="stepper-btn" id="cc-amount-minus" aria-label="<?php esc_attr_e( 'Decrease amount', 'cupconvert' ); ?>">&minus;</button>
				<input type="number" id="cc-amount" inputmode="decimal" value="<?php echo esc_attr( $initial_amount ); ?>" min="0" step="any">
				<button type="button" class="stepper-btn" id="cc-amount-plus" aria-label="<?php esc_attr_e( 'Increase amount', 'cupconvert' ); ?>">&plus;</button>
			</div>
			<div class="amount-chips" aria-label="<?php esc_attr_e( 'Quick amounts', 'cupconvert' ); ?>">
				<?php foreach ( $amount_chips as $amt ) : ?>
					<button type="button" class="chip amount-chip" data-amount="<?php echo esc_attr( $amt ); ?>"><?php echo esc_html( $amt ); ?>g</button>
				<?php endforeach; ?>
			</div>
		</div>

		<div class="unit-direction-row">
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
			<button type="button" class="swap-btn" id="cc-swap" aria-label="<?php esc_attr_e( 'Swap units', 'cupconvert' ); ?>">⇄</button>
			<div class="field">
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
		</div>

		<div class="field">
			<label for="cc-cup-standard"><?php esc_html_e( 'Cup standard', 'cupconvert' ); ?></label>
			<select id="cc-cup-standard">
				<?php foreach ( $cup_standards as $key => $standard ) : ?>
					<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $key, 'us-customary' ); ?>>
						<?php echo esc_html( $standard['label'] . ' (' . $standard['ml'] . 'ml)' ); ?>
					</option>
				<?php endforeach; ?>
			</select>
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

	</div><!-- /.converter-col-input -->

	<div class="converter-col-output">

		<div class="result-readout">
			<p class="result-lead" id="cc-result-lead"><?php esc_html_e( '100 g of All-Purpose Flour is', 'cupconvert' ); ?></p>
			<div class="result-fraction" id="cc-result-fraction">1 <span class="result-unit-accent">cup</span></div>
			<div class="result-decimal" id="cc-result-secondary-line">
				<strong id="cc-sec-cups">1.00</strong> US cups · <strong id="cc-sec-tbsp">16.0</strong> tbsp · <strong id="cc-sec-ml">189.3</strong> ml ·
				<a href="#cc-formula-body" id="cc-density-link">125 g per cup</a>
			</div>

			<div class="measure-help" id="cc-measure-help">
				<p class="measure-label"><?php esc_html_e( 'To measure it', 'cupconvert' ); ?> · <span id="cc-measure-method">Spoon and level</span></p>
				<div class="cup-breakdown" id="cc-cup-breakdown">
					<span class="cup-breakdown-math" id="cc-cup-breakdown-math">1 cup</span>
				</div>
			</div>
		</div>

		<a href="#recipe-scaler" class="cta-recipe"><?php esc_html_e( 'Convert a whole recipe', 'cupconvert' ); ?></a>

		<div class="result-actions">
			<button type="button" class="copy-btn" id="cc-copy"><?php esc_html_e( 'Copy Result', 'cupconvert' ); ?></button>
			<button type="button" class="share-btn" id="cc-share"><?php esc_html_e( 'Copy Share Link', 'cupconvert' ); ?></button>
		</div>

		<p class="accuracy-note" id="cc-accuracy-note">
			<?php esc_html_e( 'Spoon-and-level measuring is assumed. Scooping flour directly from the bag can pack in up to 25% more than this result.', 'cupconvert' ); ?>
		</p>

	</div><!-- /.converter-col-output -->

</div><!-- /.converter-card -->

<div class="accordion-group">
	<details class="accordion-item">
		<summary><?php esc_html_e( 'Conversion Formula & Math', 'cupconvert' ); ?></summary>
		<div class="accordion-body" id="cc-formula-body">
			<?php esc_html_e( 'Grams are converted to a volume unit by dividing by that ingredient\'s density (grams per cup), then converting through milliliters for the selected cup standard. The reverse direction multiplies instead of divides.', 'cupconvert' ); ?>
		</div>
	</details>
	<details class="accordion-item">
		<summary><?php esc_html_e( 'How to Measure Accurately', 'cupconvert' ); ?></summary>
		<div class="accordion-body">
			<?php esc_html_e( 'Spoon the ingredient into the cup rather than scooping from the bag, then level the top with a flat edge. For precise baking (bread, macarons, laminated dough), weigh on a kitchen scale instead of using cup measures at all.', 'cupconvert' ); ?>
		</div>
	</details>
</div>
