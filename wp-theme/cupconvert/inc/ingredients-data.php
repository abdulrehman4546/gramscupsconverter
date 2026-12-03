<?php
/**
 * Single source of truth: ingredient densities, unit ratios, culinary notes.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Ingredient densities, grams per US customary cup (236.588 ml).
 * 'verified' => true means cross-checked against USDA FoodData Central
 * and the King Arthur Baking ingredient weight chart.
 */
function cupconvert_get_ingredient_data() {
	return array(
		'all-purpose-flour' => array(
			'label' => 'All-Purpose Flour', 'emoji' => '🌾', 'grams_per_cup' => 125,
			'verified' => true, 'note' => 'Spoon into the cup and level — scooping from the bag can add up to 25%.',
		),
		'bread-flour' => array(
			'label' => 'Bread Flour', 'emoji' => '🍞', 'grams_per_cup' => 127,
			'verified' => true, 'note' => 'Slightly denser than all-purpose due to higher protein content.',
		),
		'granulated-sugar' => array(
			'label' => 'Granulated Sugar', 'emoji' => '🍬', 'grams_per_cup' => 200,
			'verified' => true, 'note' => 'Packs consistently, so cup measures are fairly reliable.',
		),
		'brown-sugar' => array(
			'label' => 'Brown Sugar (packed)', 'emoji' => '🟤', 'grams_per_cup' => 220,
			'verified' => true, 'note' => 'Always pack firmly into the cup — this density assumes packed, not loose.',
		),
		'powdered-sugar' => array(
			'label' => 'Powdered Sugar', 'emoji' => '❄️', 'grams_per_cup' => 120,
			'verified' => true, 'note' => 'Sift before measuring if it has clumped in storage.',
		),
		'butter' => array(
			'label' => 'Butter', 'emoji' => '🧈', 'grams_per_cup' => 227,
			'verified' => true, 'note' => '1 US stick of butter is exactly 1/2 cup (113.5 g).',
		),
		'milk' => array(
			'label' => 'Milk', 'emoji' => '🥛', 'grams_per_cup' => 240,
			'verified' => true, 'note' => 'Whole milk; density changes negligibly with fat content.',
		),
		'water' => array(
			'label' => 'Water', 'emoji' => '💧', 'grams_per_cup' => 237,
			'verified' => true, 'note' => '1 ml of water weighs almost exactly 1 gram at room temperature.',
		),
		'rice-uncooked' => array(
			'label' => 'Rice (uncooked)', 'emoji' => '🍚', 'grams_per_cup' => 185,
			'verified' => true, 'note' => 'Long-grain white rice; basmati and short-grain vary slightly.',
		),
		'oats' => array(
			'label' => 'Oats', 'emoji' => '🥣', 'grams_per_cup' => 90,
			'verified' => true, 'note' => 'Rolled oats; steel-cut oats are denser (about 170 g/cup).',
		),
		'honey' => array(
			'label' => 'Honey', 'emoji' => '🍯', 'grams_per_cup' => 340,
			'verified' => true, 'note' => 'Warm the cup slightly so honey releases cleanly when measuring.',
		),
		'cocoa-powder' => array(
			'label' => 'Cocoa Powder', 'emoji' => '🍫', 'grams_per_cup' => 100,
			'verified' => true, 'note' => 'Spoon and level; cocoa compacts easily and can skew a scooped measure.',
		),
		'vegetable-oil' => array(
			'label' => 'Vegetable Oil', 'emoji' => '🫗', 'grams_per_cup' => 218,
			'verified' => false, 'note' => 'Density varies slightly by oil type (canola vs. olive vs. sunflower).',
		),
		'peanut-butter' => array(
			'label' => 'Peanut Butter', 'emoji' => '🥜', 'grams_per_cup' => 258,
			'verified' => false, 'note' => 'Creamy vs. crunchy and natural vs. processed can shift this slightly.',
		),
		'greek-yogurt' => array(
			'label' => 'Greek Yogurt', 'emoji' => '🥄', 'grams_per_cup' => 245,
			'verified' => false, 'note' => 'Full-fat vs. non-fat yogurt has a small effect on density.',
		),
		'almond-flour' => array(
			'label' => 'Almond Flour', 'emoji' => '🌰', 'grams_per_cup' => 96,
			'verified' => false, 'note' => 'Blanched vs. unblanched almond flour can differ by several grams per cup.',
		),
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
