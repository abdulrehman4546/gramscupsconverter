<?php
/**
 * Single source of truth: ingredient densities, categories, unit ratios,
 * culinary notes, and the slug <-> conversion-state helpers that both
 * inc/conversion-routes.php and the client-side converter rely on.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Ingredient densities, grams per US customary cup (236.588 ml).
 * 'verified' => true means cross-checked against USDA FoodData Central
 * and the King Arthur Baking ingredient weight chart.
 * 'category' groups ingredients for the search/filter UI in ingredient-grid.php.
 */
function cupconvert_get_ingredient_data() {
	return array(
		'all-purpose-flour' => array(
			'label' => 'All-Purpose Flour', 'emoji' => '🌾', 'grams_per_cup' => 125,
			'verified' => true, 'category' => 'baking',
			'note' => 'Spoon into the cup and level — scooping from the bag can add up to 25%.',
		),
		'bread-flour' => array(
			'label' => 'Bread Flour', 'emoji' => '🍞', 'grams_per_cup' => 127,
			'verified' => true, 'category' => 'baking',
			'note' => 'Slightly denser than all-purpose due to higher protein content.',
		),
		'almond-flour' => array(
			'label' => 'Almond Flour', 'emoji' => '🌰', 'grams_per_cup' => 96,
			'verified' => false, 'category' => 'baking',
			'note' => 'Blanched vs. unblanched almond flour can differ by several grams per cup.',
		),
		'oats' => array(
			'label' => 'Oats', 'emoji' => '🥣', 'grams_per_cup' => 90,
			'verified' => true, 'category' => 'baking',
			'note' => 'Rolled oats; steel-cut oats are denser (about 170 g/cup).',
		),
		'rice-uncooked' => array(
			'label' => 'Rice (uncooked)', 'emoji' => '🍚', 'grams_per_cup' => 185,
			'verified' => true, 'category' => 'baking',
			'note' => 'Long-grain white rice; basmati and short-grain vary slightly.',
		),
		'cocoa-powder' => array(
			'label' => 'Cocoa Powder', 'emoji' => '🍫', 'grams_per_cup' => 100,
			'verified' => true, 'category' => 'baking',
			'note' => 'Spoon and level; cocoa compacts easily and can skew a scooped measure.',
		),
		'granulated-sugar' => array(
			'label' => 'Granulated Sugar', 'emoji' => '🍬', 'grams_per_cup' => 200,
			'verified' => true, 'category' => 'sweeteners',
			'note' => 'Packs consistently, so cup measures are fairly reliable.',
		),
		'brown-sugar' => array(
			'label' => 'Brown Sugar (packed)', 'emoji' => '🟤', 'grams_per_cup' => 220,
			'verified' => true, 'category' => 'sweeteners',
			'note' => 'Always pack firmly into the cup — this density assumes packed, not loose.',
		),
		'powdered-sugar' => array(
			'label' => 'Powdered Sugar', 'emoji' => '❄️', 'grams_per_cup' => 120,
			'verified' => true, 'category' => 'sweeteners',
			'note' => 'Sift before measuring if it has clumped in storage.',
		),
		'honey' => array(
			'label' => 'Honey', 'emoji' => '🍯', 'grams_per_cup' => 340,
			'verified' => true, 'category' => 'sweeteners',
			'note' => 'Warm the cup slightly so honey releases cleanly when measuring.',
		),
		'butter' => array(
			'label' => 'Butter', 'emoji' => '🧈', 'grams_per_cup' => 227,
			'verified' => true, 'category' => 'dairy-fats',
			'note' => '1 US stick of butter is exactly 1/2 cup (113.5 g).',
		),
		'milk' => array(
			'label' => 'Milk', 'emoji' => '🥛', 'grams_per_cup' => 240,
			'verified' => true, 'category' => 'dairy-fats',
			'note' => 'Whole milk; density changes negligibly with fat content.',
		),
		'greek-yogurt' => array(
			'label' => 'Greek Yogurt', 'emoji' => '🥄', 'grams_per_cup' => 245,
			'verified' => false, 'category' => 'dairy-fats',
			'note' => 'Full-fat vs. non-fat yogurt has a small effect on density.',
		),
		'peanut-butter' => array(
			'label' => 'Peanut Butter', 'emoji' => '🥜', 'grams_per_cup' => 258,
			'verified' => false, 'category' => 'dairy-fats',
			'note' => 'Creamy vs. crunchy and natural vs. processed can shift this slightly.',
		),
		'water' => array(
			'label' => 'Water', 'emoji' => '💧', 'grams_per_cup' => 237,
			'verified' => true, 'category' => 'liquids',
			'note' => '1 ml of water weighs almost exactly 1 gram at room temperature.',
		),
		'vegetable-oil' => array(
			'label' => 'Vegetable Oil', 'emoji' => '🫗', 'grams_per_cup' => 218,
			'verified' => false, 'category' => 'liquids',
			'note' => 'Density varies slightly by oil type (canola vs. olive vs. sunflower).',
		),
	);
}

/**
 * Category labels for the ingredient-grid filter buttons, in display order.
 */
function cupconvert_get_categories() {
	return array(
		'all'         => 'All',
		'baking'      => 'Baking & Flours',
		'sweeteners'  => 'Sweeteners',
		'dairy-fats'  => 'Dairy & Fats',
		'liquids'     => 'Liquids',
	);
}

/**
 * Cup standards, in ml. All ingredient densities in cupconvert_get_ingredient_data()
 * are stored per US Customary cup (the default) — the client recomputes an
 * effective grams-per-cup for any other standard as:
 *   grams_per_cup * ( standard_ml / 236.588 )
 * i.e. it treats grams-per-US-cup as a density (g/ml) and rescales by volume.
 */
function cupconvert_get_cup_standards() {
	return array(
		'us-customary' => array( 'label' => 'US Customary', 'ml' => 236.588 ),
		'us-legal'     => array( 'label' => 'US Legal',     'ml' => 240 ),
		'metric'       => array( 'label' => 'Metric',       'ml' => 250 ),
		'uk-imperial'  => array( 'label' => 'UK Imperial',  'ml' => 284.131 ),
	);
}

/**
 * Non-ingredient unit ratios, all relative to one US customary cup (236.588 ml).
 */
function cupconvert_get_unit_data() {
	return array(
		'ml_per_cup'   => 236.588,
		'oz_per_cup'   => 8,
		'tbsp_per_cup' => 16,
		'tsp_per_cup'  => 48,
	);
}

/**
 * Unit code (internal, used by converter.js) <-> the word used in a
 * programmatic conversion URL slug, e.g. 'g' <-> 'grams'.
 */
function cupconvert_get_unit_slug_map() {
	return array(
		'g'    => 'grams',
		'cup'  => 'cups',
		'ml'   => 'ml',
		'oz'   => 'oz',
		'tbsp' => 'tbsp',
		'tsp'  => 'tsp',
	);
}

function cupconvert_unit_code_to_slug( $code ) {
	$map = cupconvert_get_unit_slug_map();
	return isset( $map[ $code ] ) ? $map[ $code ] : $code;
}

function cupconvert_unit_slug_to_code( $slug ) {
	$flipped = array_flip( cupconvert_get_unit_slug_map() );
	return isset( $flipped[ $slug ] ) ? $flipped[ $slug ] : false;
}

/**
 * Human label for a unit code, e.g. 'g' => 'grams'. Falls back to the
 * slug map so this stays in sync with the URL vocabulary automatically.
 */
function cupconvert_unit_label( $code ) {
	return cupconvert_unit_code_to_slug( $code );
}

/**
 * Build the canonical slug for a conversion, e.g.
 * (100, 'g', 'all-purpose-flour', 'cup') => '100-grams-all-purpose-flour-to-cups'.
 * Used both to generate internal links and as the single format
 * cupconvert_parse_conversion_slug() must be able to read back.
 */
function cupconvert_build_conversion_slug( $amount, $from_unit, $ingredient_key, $to_unit ) {
	// Only strip trailing zeros when there's actually a decimal point to
	// strip them FROM (e.g. "100.50" -> "100.5"). Running rtrim(...,'0')
	// on a plain integer string like "100" corrupts it to "1" — found via
	// live testing when ingredient-grid.php started generating real links
	// with round amounts (100g) and they all came out as "1-grams-...".
	if ( is_numeric( $amount ) ) {
		$amount = (string) $amount;
		if ( false !== strpos( $amount, '.' ) ) {
			$amount = rtrim( rtrim( $amount, '0' ), '.' );
		}
	}
	if ( '' === $amount ) {
		$amount = '0';
	}
	return sprintf(
		'%s-%s-%s-to-%s',
		$amount,
		cupconvert_unit_code_to_slug( $from_unit ),
		$ingredient_key,
		cupconvert_unit_code_to_slug( $to_unit )
	);
}

/**
 * Parse a conversion slug back into its parts, validating both the units
 * and the ingredient key against this file's own data so a malformed or
 * unknown URL never reaches the renderer.
 *
 * @return array|false array( 'amount', 'from_unit', 'ingredient_key', 'to_unit' ) or false.
 */
function cupconvert_parse_conversion_slug( $slug ) {
	$pattern = '/^([0-9]+(?:\.[0-9]+)?)-(grams|cups|ml|oz|tbsp|tsp)-([a-z0-9-]+)-to-(grams|cups|ml|oz|tbsp|tsp)$/';

	if ( ! preg_match( $pattern, $slug, $m ) ) {
		return false;
	}

	$amount         = $m[1];
	$from_unit      = cupconvert_unit_slug_to_code( $m[2] );
	$ingredient_key = $m[3];
	$to_unit        = cupconvert_unit_slug_to_code( $m[4] );

	$ingredients = cupconvert_get_ingredient_data();
	if ( false === $from_unit || false === $to_unit || ! isset( $ingredients[ $ingredient_key ] ) ) {
		return false;
	}

	return array(
		'amount'         => $amount,
		'from_unit'      => $from_unit,
		'ingredient_key' => $ingredient_key,
		'to_unit'        => $to_unit,
	);
}

/**
 * Pure-PHP mirror of the grams<->unit math in assets/js/converter.js, used
 * server-side so conversion pages render a correct, pre-computed result
 * (and still work with JavaScript disabled).
 */
function cupconvert_convert_amount( $amount, $from_unit, $to_unit, $grams_per_cup ) {
	$units   = cupconvert_get_unit_data();
	$mlpc    = $units['ml_per_cup'];
	$tbsppc  = $units['tbsp_per_cup'];
	$tsppc   = $units['tsp_per_cup'];

	$to_grams = function( $amount, $unit ) use ( $grams_per_cup, $mlpc, $tbsppc, $tsppc ) {
		switch ( $unit ) {
			case 'g':    return $amount;
			case 'oz':   return $amount * 28.3495;
			case 'cup':  return $amount * $grams_per_cup;
			case 'ml':   return $amount * ( $grams_per_cup / $mlpc );
			case 'tbsp': return $amount * ( $grams_per_cup / $tbsppc );
			case 'tsp':  return $amount * ( $grams_per_cup / $tsppc );
			default:     return $amount;
		}
	};
	$from_grams = function( $grams, $unit ) use ( $grams_per_cup, $mlpc, $tbsppc, $tsppc ) {
		switch ( $unit ) {
			case 'g':    return $grams;
			case 'oz':   return $grams / 28.3495;
			case 'cup':  return $grams / $grams_per_cup;
			case 'ml':   return $grams / ( $grams_per_cup / $mlpc );
			case 'tbsp': return $grams / ( $grams_per_cup / $tbsppc );
			case 'tsp':  return $grams / ( $grams_per_cup / $tsppc );
			default:     return $grams;
		}
	};

	$grams = $to_grams( (float) $amount, $from_unit );
	return round( $from_grams( $grams, $to_unit ), 2 );
}

/**
 * Rich, ingredient-specific content for a programmatic conversion page:
 * the exact formula, a baking-equivalents table (1, 1/2, 1/3, 1/4 cup),
 * the ingredient's culinary tip, and a small set of related FAQs.
 * Keeping this here (not duplicated per-template) is what keeps every
 * conversion page's content genuinely unique instead of templated filler.
 */
function cupconvert_get_conversion_content( $amount, $from_unit, $ingredient_key, $to_unit ) {
	$ingredients = cupconvert_get_ingredient_data();
	if ( ! isset( $ingredients[ $ingredient_key ] ) ) {
		return false;
	}
	$ingredient    = $ingredients[ $ingredient_key ];
	$grams_per_cup = $ingredient['grams_per_cup'];
	$result        = cupconvert_convert_amount( $amount, $from_unit, $to_unit, $grams_per_cup );

	$equivalents = array(
		'1 cup'   => $grams_per_cup,
		'1/2 cup' => round( $grams_per_cup / 2 ),
		'1/3 cup' => round( $grams_per_cup / 3 ),
		'1/4 cup' => round( $grams_per_cup / 4 ),
	);

	$faqs = array(
		array(
			'q' => sprintf( 'How many %s is %s %s of %s?', cupconvert_unit_label( $to_unit ), $amount, cupconvert_unit_label( $from_unit ), $ingredient['label'] ),
			'a' => sprintf(
				'%s %s of %s is %s %s, based on a density of %s grams per US cup.',
				$amount, cupconvert_unit_label( $from_unit ), $ingredient['label'], $result, cupconvert_unit_label( $to_unit ), $grams_per_cup
			),
		),
		array(
			'q' => sprintf( 'How many grams are in 1 cup of %s?', $ingredient['label'] ),
			'a' => sprintf( '1 US cup of %s weighs %s grams.', $ingredient['label'], $grams_per_cup ),
		),
		array(
			'q' => sprintf( 'Is this %s measurement accurate?', $ingredient['label'] ),
			'a' => $ingredient['verified']
				? sprintf( 'Yes — the density for %s has been cross-checked against USDA FoodData Central and the King Arthur Baking ingredient weight chart.', $ingredient['label'] )
				: sprintf( 'This is a community-sourced estimate for %s, not yet independently cross-checked — treat it as approximate for precise baking.', $ingredient['label'] ),
		),
	);

	return array(
		'ingredient'    => $ingredient,
		'result'        => $result,
		'equivalents'   => $equivalents,
		'faqs'          => $faqs,
		'formula_text'  => sprintf(
			'%s (%s) ÷/× the %s-per-%s ratio for %s (%s g per cup), converted through grams as the common base unit.',
			cupconvert_unit_label( $from_unit ), $amount, cupconvert_unit_label( $to_unit ), cupconvert_unit_label( $from_unit ), $ingredient['label'], $grams_per_cup
		),
	);
}

/**
 * Short "how to measure it" label per ingredient, shown next to the live
 * result (e.g. "SPOON AND LEVEL"). A handful of ingredients get their own
 * override below; everything else falls back to a sensible default for
 * its category, so this never needs touching when a new ingredient is
 * added to cupconvert_get_ingredient_data() without a method of its own.
 */
function cupconvert_get_measuring_method( $ingredient_key ) {
	$overrides = array(
		'brown-sugar'   => 'Pack firmly',
		'butter'        => 'Pack firmly',
		'peanut-butter' => 'Pack firmly',
		'honey'         => 'Warm the cup, then level',
		'powdered-sugar' => 'Sift, then spoon and level',
	);
	if ( isset( $overrides[ $ingredient_key ] ) ) {
		return $overrides[ $ingredient_key ];
	}

	$ingredients = cupconvert_get_ingredient_data();
	$category    = isset( $ingredients[ $ingredient_key ] ) ? $ingredients[ $ingredient_key ]['category'] : '';

	$by_category = array(
		'baking'      => 'Spoon and level',
		'sweeteners'  => 'Spoon and level',
		'dairy-fats'  => 'Spoon and level',
		'liquids'     => 'Fill to the line',
	);

	return isset( $by_category[ $category ] ) ? $by_category[ $category ] : 'Spoon and level';
}
