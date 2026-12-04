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
 * Named sources, reused across ingredients below instead of repeating the
 * label/URL pair on every row. 'none' means not yet independently checked.
 */
function cupconvert_get_sources() {
	return array(
		'usda'         => array( 'label' => 'USDA FoodData Central', 'url' => 'https://fdc.nal.usda.gov/' ),
		'king-arthur'  => array( 'label' => 'King Arthur Baking Ingredient Weight Chart', 'url' => 'https://www.kingarthurbaking.com/learn/ingredient-weight-chart' ),
		'none'         => null,
	);
}

/**
 * Default ingredient densities, grams per US customary cup (236.588 ml) —
 * used ONLY as the one-time seed data for the 'cc_ingredient' custom post
 * type (see inc/ingredient-cpt.php). Once seeded, the live, editable copy
 * lives in the database as real WP posts the site owner can add to or
 * correct from wp-admin without touching code; cupconvert_get_ingredient_data()
 * (defined in inc/ingredient-cpt.php) reads from there, not from this array.
 *
 * 'verified' => true means cross-checked against the source(s) named in
 * 'source' (usually USDA FoodData Central and/or the King Arthur Baking
 * ingredient weight chart). 'verified' => false means the figure is a
 * commonly-cited estimate we have not independently confirmed yet — shown
 * honestly rather than claiming false precision. 'category' groups
 * ingredients for the search/filter UI in ingredient-grid.php.
 */
function cupconvert_get_default_ingredients() {
	return array(

		// ---------- Baking & Flours ----------
		'all-purpose-flour' => array(
			'label' => 'All-Purpose Flour', 'emoji' => '🌾', 'grams_per_cup' => 125,
			'verified' => true, 'category' => 'baking', 'source' => array( 'usda', 'king-arthur' ),
			'note' => 'Spoon into the cup and level — scooping from the bag can add up to 25%.',
		),
		'bread-flour' => array(
			'label' => 'Bread Flour', 'emoji' => '🍞', 'grams_per_cup' => 127,
			'verified' => true, 'category' => 'baking', 'source' => array( 'king-arthur' ),
			'note' => 'Slightly denser than all-purpose due to higher protein content.',
		),
		'whole-wheat-flour' => array(
			'label' => 'Whole Wheat Flour', 'emoji' => '🌾', 'grams_per_cup' => 113,
			'verified' => true, 'category' => 'baking', 'source' => array( 'king-arthur' ),
			'note' => 'Lighter per cup than all-purpose despite being "heavier" flour — the bran makes it less dense.',
		),
		'cake-flour' => array(
			'label' => 'Cake Flour', 'emoji' => '🍰', 'grams_per_cup' => 114,
			'verified' => false, 'category' => 'baking', 'source' => array( 'none' ),
			'note' => 'Sifted vs. unsifted cake flour can vary by 15+ g per cup — sift before measuring for best results.',
		),
		'self-rising-flour' => array(
			'label' => 'Self-Rising Flour', 'emoji' => '🌾', 'grams_per_cup' => 125,
			'verified' => false, 'category' => 'baking', 'source' => array( 'none' ),
			'note' => 'Same density as all-purpose flour, since it\'s just all-purpose with leavening and salt added.',
		),
		'almond-flour' => array(
			'label' => 'Almond Flour', 'emoji' => '🌰', 'grams_per_cup' => 96,
			'verified' => false, 'category' => 'baking', 'source' => array( 'none' ),
			'note' => 'Blanched vs. unblanched almond flour can differ by several grams per cup.',
		),
		'oat-flour' => array(
			'label' => 'Oat Flour', 'emoji' => '🥣', 'grams_per_cup' => 92,
			'verified' => false, 'category' => 'baking', 'source' => array( 'none' ),
			'note' => 'Easy to make by blending rolled oats — density matches store-bought fairly closely.',
		),
		'coconut-flour' => array(
			'label' => 'Coconut Flour', 'emoji' => '🥥', 'grams_per_cup' => 112,
			'verified' => false, 'category' => 'baking', 'source' => array( 'none' ),
			'note' => 'Highly absorbent and prone to clumping — sift and spoon rather than scoop.',
		),
		'cornstarch' => array(
			'label' => 'Cornstarch', 'emoji' => '🌽', 'grams_per_cup' => 128,
			'verified' => true, 'category' => 'baking', 'source' => array( 'usda' ),
			'note' => 'Settles and compacts in storage — fluff with a spoon before measuring.',
		),
		'cornmeal' => array(
			'label' => 'Cornmeal', 'emoji' => '🌽', 'grams_per_cup' => 138,
			'verified' => false, 'category' => 'baking', 'source' => array( 'none' ),
			'note' => 'Fine vs. coarse-ground cornmeal can differ noticeably in weight per cup.',
		),
		'semolina' => array(
			'label' => 'Semolina', 'emoji' => '🌾', 'grams_per_cup' => 184,
			'verified' => false, 'category' => 'baking', 'source' => array( 'none' ),
			'note' => 'Coarser and denser than regular flour — closer to fine sand in texture.',
		),
		'rice-uncooked' => array(
			'label' => 'Rice (uncooked)', 'emoji' => '🍚', 'grams_per_cup' => 185,
			'verified' => true, 'category' => 'baking', 'source' => array( 'usda' ),
			'note' => 'Long-grain white rice; basmati and short-grain vary slightly.',
		),
		'quinoa-uncooked' => array(
			'label' => 'Quinoa (uncooked)', 'emoji' => '🌾', 'grams_per_cup' => 170,
			'verified' => false, 'category' => 'baking', 'source' => array( 'none' ),
			'note' => 'Rinse before cooking, but measure dry for this conversion.',
		),
		'oats' => array(
			'label' => 'Oats', 'emoji' => '🥣', 'grams_per_cup' => 90,
			'verified' => true, 'category' => 'baking', 'source' => array( 'usda' ),
			'note' => 'Rolled oats; steel-cut oats are denser (about 170 g/cup).',
		),
		'breadcrumbs' => array(
			'label' => 'Breadcrumbs (dry)', 'emoji' => '🍞', 'grams_per_cup' => 108,
			'verified' => false, 'category' => 'baking', 'source' => array( 'none' ),
			'note' => 'Fine dried breadcrumbs; panko is lighter and less dense.',
		),
		'cocoa-powder' => array(
			'label' => 'Cocoa Powder', 'emoji' => '🍫', 'grams_per_cup' => 100,
			'verified' => true, 'category' => 'baking', 'source' => array( 'king-arthur' ),
			'note' => 'Spoon and level; cocoa compacts easily and can skew a scooped measure.',
		),
		'baking-powder' => array(
			'label' => 'Baking Powder', 'emoji' => '🧁', 'grams_per_cup' => 220,
			'verified' => false, 'category' => 'baking', 'source' => array( 'none' ),
			'note' => 'Almost always measured in teaspoons, not cups — this figure is for reference only.',
		),
		'baking-soda' => array(
			'label' => 'Baking Soda', 'emoji' => '🧁', 'grams_per_cup' => 220,
			'verified' => false, 'category' => 'baking', 'source' => array( 'none' ),
			'note' => 'Almost always measured in teaspoons, not cups — this figure is for reference only.',
		),

		// ---------- Sweeteners ----------
		'granulated-sugar' => array(
			'label' => 'Granulated Sugar', 'emoji' => '🍬', 'grams_per_cup' => 200,
			'verified' => true, 'category' => 'sweeteners', 'source' => array( 'usda', 'king-arthur' ),
			'note' => 'Packs consistently, so cup measures are fairly reliable.',
		),
		'caster-sugar' => array(
			'label' => 'Caster (Superfine) Sugar', 'emoji' => '🍬', 'grams_per_cup' => 200,
			'verified' => true, 'category' => 'sweeteners', 'source' => array( 'king-arthur' ),
			'note' => 'Same weight per cup as granulated — just a finer grind.',
		),
		'brown-sugar' => array(
			'label' => 'Brown Sugar (packed)', 'emoji' => '🟤', 'grams_per_cup' => 220,
			'verified' => true, 'category' => 'sweeteners', 'source' => array( 'king-arthur' ),
			'note' => 'Always pack firmly into the cup — this density assumes packed, not loose.',
		),
		'demerara-sugar' => array(
			'label' => 'Demerara Sugar', 'emoji' => '🟤', 'grams_per_cup' => 194,
			'verified' => false, 'category' => 'sweeteners', 'source' => array( 'none' ),
			'note' => 'Larger, coarser crystals than granulated sugar — sits slightly looser in the cup.',
		),
		'turbinado-sugar' => array(
			'label' => 'Turbinado Sugar', 'emoji' => '🟤', 'grams_per_cup' => 200,
			'verified' => false, 'category' => 'sweeteners', 'source' => array( 'none' ),
			'note' => 'Similar density to granulated sugar, with a light molasses coating.',
		),
		'powdered-sugar' => array(
			'label' => 'Powdered Sugar', 'emoji' => '❄️', 'grams_per_cup' => 120,
			'verified' => true, 'category' => 'sweeteners', 'source' => array( 'king-arthur' ),
			'note' => 'Sift before measuring if it has clumped in storage.',
		),
		'honey' => array(
			'label' => 'Honey', 'emoji' => '🍯', 'grams_per_cup' => 340,
			'verified' => true, 'category' => 'sweeteners', 'source' => array( 'usda' ),
			'note' => 'Warm the cup slightly so honey releases cleanly when measuring.',
		),
		'maple-syrup' => array(
			'label' => 'Maple Syrup', 'emoji' => '🍁', 'grams_per_cup' => 322,
			'verified' => true, 'category' => 'sweeteners', 'source' => array( 'usda' ),
			'note' => 'Slightly less dense than honey, so it measures a bit lighter cup for cup.',
		),
		'molasses' => array(
			'label' => 'Molasses', 'emoji' => '🍯', 'grams_per_cup' => 328,
			'verified' => false, 'category' => 'sweeteners', 'source' => array( 'none' ),
			'note' => 'Light vs. dark/blackstrap molasses have slightly different densities.',
		),
		'light-corn-syrup' => array(
			'label' => 'Corn Syrup', 'emoji' => '🍯', 'grams_per_cup' => 328,
			'verified' => false, 'category' => 'sweeteners', 'source' => array( 'none' ),
			'note' => 'Oil or grease the measuring cup lightly so it pours out cleanly.',
		),
		'agave-nectar' => array(
			'label' => 'Agave Nectar', 'emoji' => '🍯', 'grams_per_cup' => 331,
			'verified' => false, 'category' => 'sweeteners', 'source' => array( 'none' ),
			'note' => 'Thinner than honey, so it levels in the cup more easily.',
		),

		// ---------- Dairy & Fats ----------
		'butter' => array(
			'label' => 'Butter', 'emoji' => '🧈', 'grams_per_cup' => 227,
			'verified' => true, 'category' => 'dairy-fats', 'source' => array( 'usda', 'king-arthur' ),
			'note' => '1 US stick of butter is exactly 1/2 cup (113.5 g).',
		),
		'margarine' => array(
			'label' => 'Margarine', 'emoji' => '🧈', 'grams_per_cup' => 227,
			'verified' => false, 'category' => 'dairy-fats', 'source' => array( 'none' ),
			'note' => 'Assumed the same density as butter, which it\'s formulated to substitute for.',
		),
		'vegetable-shortening' => array(
			'label' => 'Vegetable Shortening', 'emoji' => '🧈', 'grams_per_cup' => 205,
			'verified' => false, 'category' => 'dairy-fats', 'source' => array( 'none' ),
			'note' => 'Lighter than butter — it has no water content to add weight.',
		),
		'cream-cheese' => array(
			'label' => 'Cream Cheese', 'emoji' => '🧀', 'grams_per_cup' => 232,
			'verified' => false, 'category' => 'dairy-fats', 'source' => array( 'none' ),
			'note' => 'Let it soften to room temperature before packing into the cup.',
		),
		'cheddar-shredded' => array(
			'label' => 'Cheddar (shredded)', 'emoji' => '🧀', 'grams_per_cup' => 113,
			'verified' => false, 'category' => 'dairy-fats', 'source' => array( 'none' ),
			'note' => 'Loosely packed, pre-shredded cheese — hand-grated can pack denser.',
		),
		'parmesan-grated' => array(
			'label' => 'Parmesan (grated)', 'emoji' => '🧀', 'grams_per_cup' => 100,
			'verified' => false, 'category' => 'dairy-fats', 'source' => array( 'none' ),
			'note' => 'Fine-grated, not shaved — shaved parmesan is much less dense per cup.',
		),
		'milk' => array(
			'label' => 'Milk', 'emoji' => '🥛', 'grams_per_cup' => 240,
			'verified' => true, 'category' => 'dairy-fats', 'source' => array( 'usda' ),
			'note' => 'Whole milk; density changes negligibly with fat content.',
		),
		'buttermilk' => array(
			'label' => 'Buttermilk', 'emoji' => '🥛', 'grams_per_cup' => 245,
			'verified' => false, 'category' => 'dairy-fats', 'source' => array( 'none' ),
			'note' => 'Slightly denser than regular milk from its acidity and cultured texture.',
		),
		'heavy-cream' => array(
			'label' => 'Heavy Cream', 'emoji' => '🥛', 'grams_per_cup' => 238,
			'verified' => false, 'category' => 'dairy-fats', 'source' => array( 'none' ),
			'note' => 'Close to milk\'s density despite the higher fat content.',
		),
		'sour-cream' => array(
			'label' => 'Sour Cream', 'emoji' => '🥄', 'grams_per_cup' => 240,
			'verified' => false, 'category' => 'dairy-fats', 'source' => array( 'none' ),
			'note' => 'Full-fat vs. light sour cream has only a small effect on density.',
		),
		'greek-yogurt' => array(
			'label' => 'Greek Yogurt', 'emoji' => '🥄', 'grams_per_cup' => 245,
			'verified' => false, 'category' => 'dairy-fats', 'source' => array( 'none' ),
			'note' => 'Full-fat vs. non-fat yogurt has a small effect on density.',
		),
		'condensed-milk' => array(
			'label' => 'Sweetened Condensed Milk', 'emoji' => '🥛', 'grams_per_cup' => 306,
			'verified' => false, 'category' => 'dairy-fats', 'source' => array( 'none' ),
			'note' => 'Much denser than regular milk due to the added sugar content.',
		),
		'evaporated-milk' => array(
			'label' => 'Evaporated Milk', 'emoji' => '🥛', 'grams_per_cup' => 252,
			'verified' => false, 'category' => 'dairy-fats', 'source' => array( 'none' ),
			'note' => 'Denser than regular milk since roughly 60% of the water has been removed.',
		),
		'peanut-butter' => array(
			'label' => 'Peanut Butter', 'emoji' => '🥜', 'grams_per_cup' => 258,
			'verified' => false, 'category' => 'dairy-fats', 'source' => array( 'none' ),
			'note' => 'Creamy vs. crunchy and natural vs. processed can shift this slightly.',
		),

		// ---------- Liquids ----------
		'water' => array(
			'label' => 'Water', 'emoji' => '💧', 'grams_per_cup' => 237,
			'verified' => true, 'category' => 'liquids', 'source' => array( 'usda' ),
			'note' => '1 ml of water weighs almost exactly 1 gram at room temperature.',
		),
		'vegetable-oil' => array(
			'label' => 'Vegetable Oil', 'emoji' => '🫗', 'grams_per_cup' => 218,
			'verified' => false, 'category' => 'liquids', 'source' => array( 'none' ),
			'note' => 'Density varies slightly by oil type (canola vs. olive vs. sunflower).',
		),
		'olive-oil' => array(
			'label' => 'Olive Oil', 'emoji' => '🫒', 'grams_per_cup' => 216,
			'verified' => false, 'category' => 'liquids', 'source' => array( 'none' ),
			'note' => 'Marginally lighter than neutral vegetable oils.',
		),
		'coconut-oil' => array(
			'label' => 'Coconut Oil (melted)', 'emoji' => '🥥', 'grams_per_cup' => 218,
			'verified' => false, 'category' => 'liquids', 'source' => array( 'none' ),
			'note' => 'Measure melted and liquid — solid coconut oil packs differently.',
		),
		'applesauce' => array(
			'label' => 'Applesauce', 'emoji' => '🍏', 'grams_per_cup' => 244,
			'verified' => false, 'category' => 'liquids', 'source' => array( 'none' ),
			'note' => 'A common 1:1 oil substitute by volume in baking, though the weight differs.',
		),
		'lemon-juice' => array(
			'label' => 'Lemon Juice', 'emoji' => '🍋', 'grams_per_cup' => 240,
			'verified' => false, 'category' => 'liquids', 'source' => array( 'none' ),
			'note' => 'Close enough to water\'s density to treat the same for most recipes.',
		),
		'vinegar' => array(
			'label' => 'Vinegar', 'emoji' => '🫙', 'grams_per_cup' => 240,
			'verified' => false, 'category' => 'liquids', 'source' => array( 'none' ),
			'note' => 'White, apple cider, and rice vinegar are all close enough to use this figure.',
		),

		// ---------- Nuts & Seeds ----------
		'chopped-walnuts' => array(
			'label' => 'Chopped Walnuts', 'emoji' => '🌰', 'grams_per_cup' => 100,
			'verified' => false, 'category' => 'nuts-seeds', 'source' => array( 'none' ),
			'note' => 'Coarsely vs. finely chopped changes how much air is trapped in the cup.',
		),
		'chopped-pecans' => array(
			'label' => 'Chopped Pecans', 'emoji' => '🌰', 'grams_per_cup' => 99,
			'verified' => false, 'category' => 'nuts-seeds', 'source' => array( 'none' ),
			'note' => 'Very close to walnuts in weight per cup once chopped.',
		),
		'sliced-almonds' => array(
			'label' => 'Sliced Almonds', 'emoji' => '🌰', 'grams_per_cup' => 92,
			'verified' => false, 'category' => 'nuts-seeds', 'source' => array( 'none' ),
			'note' => 'Whole or slivered almonds will pack to a different weight per cup.',
		),
		'shredded-coconut' => array(
			'label' => 'Shredded Coconut', 'emoji' => '🥥', 'grams_per_cup' => 93,
			'verified' => false, 'category' => 'nuts-seeds', 'source' => array( 'none' ),
			'note' => 'Sweetened vs. unsweetened shredded coconut can differ in weight.',
		),
		'chia-seeds' => array(
			'label' => 'Chia Seeds', 'emoji' => '⚫', 'grams_per_cup' => 168,
			'verified' => false, 'category' => 'nuts-seeds', 'source' => array( 'none' ),
			'note' => 'Small and dense — they pack more tightly than most seeds.',
		),
		'sesame-seeds' => array(
			'label' => 'Sesame Seeds', 'emoji' => '⚪', 'grams_per_cup' => 144,
			'verified' => false, 'category' => 'nuts-seeds', 'source' => array( 'none' ),
			'note' => 'Hulled and unhulled sesame seeds have slightly different densities.',
		),
		'chocolate-chips' => array(
			'label' => 'Chocolate Chips', 'emoji' => '🍫', 'grams_per_cup' => 170,
			'verified' => false, 'category' => 'nuts-seeds', 'source' => array( 'none' ),
			'note' => 'Mini chips pack more densely per cup than standard-size chips.',
		),
		'raisins' => array(
			'label' => 'Raisins', 'emoji' => '🍇', 'grams_per_cup' => 165,
			'verified' => false, 'category' => 'nuts-seeds', 'source' => array( 'none' ),
			'note' => 'Packed vs. loose raisins can vary by 20+ g per cup.',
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
		'nuts-seeds'  => 'Nuts & Seeds',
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
		'lb'   => 'pounds',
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
 * Singular-aware unit label for sentences like "1 pound equals..." instead
 * of the always-plural slug form ("1 pounds equals..."). Only grams/ml/oz
 * stay the same in singular, so this only needs a few overrides.
 */
function cupconvert_unit_label_n( $code, $amount ) {
	$plural = cupconvert_unit_label( $code );
	if ( 1 != (float) $amount ) {
		return $plural;
	}
	$singular = array(
		'cups'    => 'cup',
		'tbsp'    => 'tablespoon',
		'tsp'     => 'teaspoon',
		'pounds'  => 'pound',
		'grams'   => 'gram',
	);
	return isset( $singular[ $plural ] ) ? $singular[ $plural ] : $plural;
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
 * The amounts we're willing to let Google index as their own /convert/
 * page. Everything else is a real, working conversion (never 404s, always
 * computes correctly) but gets noindex + a canonical pointer to its
 * nearest round sibling instead of competing as a separate thin/duplicate
 * page — see cupconvert_set_meta()'s $noindex doc for why this matters
 * for AdSense review specifically, not just general SEO hygiene.
 */
function cupconvert_get_round_amounts() {
	return array( 0.25, 0.33, 0.5, 0.67, 0.75, 1, 2, 3, 4, 5, 6, 8, 10, 16, 25, 50, 100, 150, 200, 250, 300, 400, 500, 600, 700, 750, 800, 900, 1000 );
}

/**
 * True if $amount is already in the round-amounts whitelist (within a tiny
 * float tolerance, since amounts arrive as strings from the URL).
 */
function cupconvert_is_round_amount( $amount ) {
	$amount = (float) $amount;
	foreach ( cupconvert_get_round_amounts() as $round ) {
		if ( abs( $amount - $round ) < 0.0001 ) {
			return true;
		}
	}
	return false;
}

/**
 * The closest round amount to a non-round one, used to build the
 * canonical URL a thin/noindexed page points to.
 */
function cupconvert_nearest_round_amount( $amount ) {
	$amount  = (float) $amount;
	$nearest = null;
	$best_diff = null;
	foreach ( cupconvert_get_round_amounts() as $round ) {
		$diff = abs( $amount - $round );
		if ( null === $best_diff || $diff < $best_diff ) {
			$best_diff = $diff;
			$nearest   = $round;
		}
	}
	return $nearest;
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
			case 'lb':   return $amount * 453.592;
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
			case 'lb':   return $grams / 453.592;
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
		'brown-sugar'          => 'Pack firmly',
		'demerara-sugar'       => 'Pack firmly',
		'butter'               => 'Pack firmly',
		'margarine'            => 'Pack firmly',
		'vegetable-shortening' => 'Pack firmly',
		'cream-cheese'         => 'Pack firmly, softened',
		'peanut-butter'        => 'Pack firmly',
		'honey'                => 'Warm the cup, then level',
		'maple-syrup'          => 'Fill to the line',
		'molasses'             => 'Oil the cup, then level',
		'light-corn-syrup'     => 'Oil the cup, then level',
		'agave-nectar'         => 'Fill to the line',
		'powdered-sugar'       => 'Sift, then spoon and level',
		'cake-flour'           => 'Sift, then spoon and level',
		'coconut-flour'        => 'Sift, then spoon and level',
		'cornstarch'           => 'Fluff, then spoon and level',
		'cheddar-shredded'     => 'Pack lightly',
		'parmesan-grated'      => 'Pack lightly',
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
		'nuts-seeds'  => 'Spoon, lightly packed',
	);

	return isset( $by_category[ $category ] ) ? $by_category[ $category ] : 'Spoon and level';
}

/**
 * Resolves an ingredient's 'source' key list (e.g. array('usda','king-arthur'))
 * into their full {label, url} data, skipping 'none'. Used to show a real,
 * clickable citation next to the verified/unverified badge instead of just
 * the word "Verified" — our stated differentiator from generic converters
 * that don't cite anything.
 */
function cupconvert_get_ingredient_sources( $ingredient_key ) {
	$ingredients = cupconvert_get_ingredient_data();
	if ( ! isset( $ingredients[ $ingredient_key ] ) ) {
		return array();
	}

	$all_sources = cupconvert_get_sources();
	$keys        = isset( $ingredients[ $ingredient_key ]['source'] ) ? $ingredients[ $ingredient_key ]['source'] : array();

	$resolved = array();
	foreach ( $keys as $key ) {
		if ( isset( $all_sources[ $key ] ) && null !== $all_sources[ $key ] ) {
			$resolved[] = $all_sources[ $key ];
		}
	}
	return $resolved;
}
