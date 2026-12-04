<?php
/**
 * Generic (non-ingredient-specific) unit-to-unit evergreen pages — the
 * competitor pattern of /grams-to-cups/, /pounds-to-grams/, /cups-to-ml/
 * etc. Distinct from inc/conversion-routes.php (which is always for one
 * named ingredient) and inc/evergreen-pages.php's one-off hand-written
 * pages: these are data-driven and share a single template,
 * page-unit-pair.php, via the '_cupconvert_pair_key' postmeta set in
 * cupconvert_seed_unit_pairs().
 *
 * Two modes:
 * - 'fixed': both units are the same physical quantity (both volume, or
 *   both mass) so the ratio is constant regardless of ingredient — e.g.
 *   cups-to-tablespoons, pounds-to-grams. No ingredient table needed.
 * - 'density': one unit is volume (cup/tbsp/tsp) and the other is mass
 *   (g/oz/lb), so the real-world answer depends entirely on what's being
 *   measured. These pages show a by-ingredient table instead of a single
 *   number — the same honest approach as page-tablespoon-grams.php, and
 *   exactly the nuance generic competitor converters skip.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Fixed mass<->mass or volume<->volume ratio, independent of any
 * ingredient. Returns false if the two units aren't the same dimension
 * (that pairing belongs in 'density' mode instead).
 */
function cupconvert_convert_fixed_ratio( $amount, $from_unit, $to_unit ) {
	$rates = array(
		// mass, relative to 1 gram
		'g'   => array( 'mass', 1 ),
		'oz'  => array( 'mass', 28.3495 ),
		'lb'  => array( 'mass', 453.592 ),
		// volume, relative to 1 ml
		'ml'   => array( 'volume', 1 ),
		'cup'  => array( 'volume', 236.588 ),
		'tbsp' => array( 'volume', 14.7868 ),
		'tsp'  => array( 'volume', 4.92892 ),
	);
	if ( ! isset( $rates[ $from_unit ], $rates[ $to_unit ] ) ) {
		return false;
	}
	if ( $rates[ $from_unit ][0] !== $rates[ $to_unit ][0] ) {
		return false;
	}
	$grams_or_ml = (float) $amount * $rates[ $from_unit ][1];
	return round( $grams_or_ml / $rates[ $to_unit ][1], 4 );
}

/**
 * The reference ingredient set shown on every 'density' mode page — the
 * same honest, multi-ingredient answer page-tablespoon-grams.php pioneered,
 * generalized so it doesn't need rewriting per unit pair.
 */
function cupconvert_unit_pair_default_ingredients() {
	return array( 'water', 'milk', 'granulated-sugar', 'brown-sugar', 'powdered-sugar', 'honey', 'maple-syrup', 'butter', 'all-purpose-flour', 'peanut-butter', 'vegetable-oil', 'cocoa-powder' );
}

function cupconvert_get_unit_pairs() {
	$ingredients = cupconvert_unit_pair_default_ingredients();

	return array(
		// ---------- Fixed ratio (volume <-> volume, mass <-> mass) ----------
		'cups-to-tablespoons' => array(
			'mode' => 'fixed', 'from_unit' => 'cup', 'to_unit' => 'tbsp',
			'title' => 'Cups to Tablespoons Converter', 'focus_keyword' => 'cups to tablespoons',
			'fact' => '1 US cup is always exactly 16 tablespoons, regardless of what\'s in the cup — this is a fixed volume ratio, not an ingredient-dependent one.',
		),
		'tablespoons-to-cups' => array(
			'mode' => 'fixed', 'from_unit' => 'tbsp', 'to_unit' => 'cup',
			'title' => 'Tablespoons to Cups Converter', 'focus_keyword' => 'tablespoons to cups',
			'fact' => '16 tablespoons make 1 US cup, always — a fixed volume ratio that holds for every ingredient.',
		),
		'cups-to-ml' => array(
			'mode' => 'fixed', 'from_unit' => 'cup', 'to_unit' => 'ml',
			'title' => 'Cups to ML Converter', 'focus_keyword' => 'cups to ml',
			'fact' => '1 US customary cup is 236.588 ml. The UK imperial cup and metric cup use different volumes — select a cup standard in the converter above if you need one of those instead.',
		),
		'ml-to-cups' => array(
			'mode' => 'fixed', 'from_unit' => 'ml', 'to_unit' => 'cup',
			'title' => 'ML to Cups Converter', 'focus_keyword' => 'ml to cups',
			'fact' => '236.588 ml makes 1 US customary cup. This is a pure volume conversion — it holds the same no matter what you\'re measuring.',
		),

		// ---------- Density-dependent (volume <-> mass) ----------
		'grams-to-cups' => array(
			'mode' => 'density', 'from_unit' => 'g', 'to_unit' => 'cup',
			'title' => 'Grams to Cups Converter', 'focus_keyword' => 'grams to cups',
			'default_ingredient' => 'all-purpose-flour', 'ingredients' => $ingredients,
		),
		'cups-to-grams' => array(
			'mode' => 'density', 'from_unit' => 'cup', 'to_unit' => 'g',
			'title' => 'Cups to Grams Converter', 'focus_keyword' => 'cups to grams',
			'default_ingredient' => 'all-purpose-flour', 'ingredients' => $ingredients,
		),
		'grams-to-tablespoons' => array(
			'mode' => 'density', 'from_unit' => 'g', 'to_unit' => 'tbsp',
			'title' => 'Grams to Tablespoons Converter', 'focus_keyword' => 'grams to tablespoons',
			'default_ingredient' => 'granulated-sugar', 'ingredients' => $ingredients,
		),
		'tablespoons-to-grams' => array(
			'mode' => 'density', 'from_unit' => 'tbsp', 'to_unit' => 'g',
			'title' => 'Tablespoons to Grams Converter', 'focus_keyword' => 'tablespoons to grams',
			'default_ingredient' => 'granulated-sugar', 'ingredients' => $ingredients,
		),
		'grams-to-teaspoons' => array(
			'mode' => 'density', 'from_unit' => 'g', 'to_unit' => 'tsp',
			'title' => 'Grams to Teaspoons Converter', 'focus_keyword' => 'grams to teaspoons',
			'default_ingredient' => 'granulated-sugar', 'ingredients' => $ingredients,
		),
		'teaspoons-to-grams' => array(
			'mode' => 'density', 'from_unit' => 'tsp', 'to_unit' => 'g',
			'title' => 'Teaspoons to Grams Converter', 'focus_keyword' => 'teaspoons to grams',
			'default_ingredient' => 'granulated-sugar', 'ingredients' => $ingredients,
		),
		'pounds-to-grams' => array(
			'mode' => 'fixed', 'from_unit' => 'lb', 'to_unit' => 'g',
			'title' => 'Pounds to Grams Converter', 'focus_keyword' => 'pounds to grams',
			'fact' => '1 pound is always 453.592 grams. Unlike cups or tablespoons, pounds and grams are both units of mass, so this ratio never changes by ingredient.',
		),
		'ounces-to-grams' => array(
			'mode' => 'fixed', 'from_unit' => 'oz', 'to_unit' => 'g',
			'title' => 'Ounces to Grams Converter', 'focus_keyword' => 'ounces to grams',
			'fact' => '1 ounce (weight) is always 28.3495 grams. This is the weight ounce used on nutrition labels and kitchen scales, not the fluid ounce used for liquid volume.',
		),
		'grams-to-ounces' => array(
			'mode' => 'fixed', 'from_unit' => 'g', 'to_unit' => 'oz',
			'title' => 'Grams to Ounces Converter', 'focus_keyword' => 'grams to ounces',
			'fact' => '28.3495 grams makes 1 ounce (weight). A fixed mass ratio — true for every ingredient, unlike grams-to-cups.',
		),
	);
}
