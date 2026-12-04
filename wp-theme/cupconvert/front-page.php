<?php
/**
 * Home page layout orchestrator — composes template-parts, keeps no markup
 * of its own beyond the hero heading and section ordering.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$ingredients = cupconvert_get_ingredient_data();

// Must run before get_header() — see the docblock note in
// page-tablespoon-grams.php for why (wp_head() prints <title> at
// priority 1, before any filter registered after get_header() can apply).
cupconvert_set_meta( array(
	'description'   => sprintf(
		'Free grams-to-cups converter for %d+ ingredients, each with its own measured density — not one generic ratio. Includes a recipe scaler, oven temperature converter, and verified source citations.',
		count( $ingredients )
	),
	'focus_keyword' => 'grams to cups converter',
) );

get_header();
?>

<main id="main">

	<section class="hero container">
		<h1><?php esc_html_e( 'Grams to Cups Converter', 'cupconvert' ); ?></h1>
		<p class="subtitle"><?php esc_html_e( 'Instant, ingredient-specific conversions for grams, cups, ml, oz, tbsp and tsp — verified against USDA and King Arthur Baking data.', 'cupconvert' ); ?></p>

		<?php get_template_part( 'template-parts/converter-box', null, array( 'ingredients' => $ingredients ) ); ?>

		<div class="ad-safe-spacer"></div>
		<?php cupconvert_ad_slot( 'incontent' ); ?>
	</section>

	<?php get_template_part( 'template-parts/density-compare' ); ?>
	<?php get_template_part( 'template-parts/recipe-scaler' ); ?>
	<?php get_template_part( 'template-parts/oven-temp-widget' ); ?>
	<?php get_template_part( 'template-parts/ingredient-grid', null, array( 'ingredients' => $ingredients ) ); ?>
	<?php get_template_part( 'template-parts/reference-table', null, array( 'ingredients' => $ingredients ) ); ?>
	<?php get_template_part( 'template-parts/faq-section' ); ?>

</main>

<?php cupconvert_print_schema( cupconvert_schema_conversion_tool() ); ?>

<?php get_footer(); ?>
