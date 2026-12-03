<?php
/**
 * Accordion FAQ + "how to measure" SEO content block, with FAQPage JSON-LD
 * generated from the exact same $faqs array that is rendered on screen.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$faqs = array(
	array(
		'q' => 'How many grams are in a cup?',
		'a' => 'It depends on the ingredient. One US cup of all-purpose flour is about 125 grams, but one cup of granulated sugar is about 200 grams and one cup of butter is about 227 grams, because each ingredient has a different density. Always convert by ingredient, not a single universal number.',
	),
	array(
		'q' => 'Why do grams-to-cups converters give different answers?',
		'a' => 'Most of the disagreement comes from how flour is measured (scooped vs. spooned-and-leveled) and which cup standard is used (US customary is 236.6 ml, metric is 250 ml). We default to US customary and the spoon-and-level method, and show the source for each ingredient density.',
	),
	array(
		'q' => 'Is a US cup the same as a metric cup?',
		'a' => 'No. A US customary cup is 236.588 ml. A metric cup (used in Australia, New Zealand and parts of Europe) is 250 ml, about 6% larger. For most home baking this difference is small, but it matters in precise or scaled-up recipes.',
	),
	array(
		'q' => 'How accurate is this converter?',
		'a' => 'Ingredient densities marked “verified” on this site have been checked against USDA FoodData Central and the King Arthur Baking ingredient weight chart. Unverified ingredients use a single community-sourced estimate and are labeled accordingly so you know how much to trust the number.',
	),
);
?>
<section class="section container" id="guide">
	<h2><?php esc_html_e( 'How to Measure Ingredients Accurately', 'cupconvert' ); ?></h2>
	<div style="max-width:720px;color:var(--color-text)">
		<p><?php esc_html_e( 'Weight (grams) is always more accurate than volume (cups) for baking, because how an ingredient is scooped changes its weight by up to 20%. If a recipe only gives cups, use these steps to measure as consistently as possible:', 'cupconvert' ); ?></p>
		<ol>
			<li><?php esc_html_e( 'Fluff the ingredient (especially flour) before scooping — compacted flour weighs more per cup.', 'cupconvert' ); ?></li>
			<li><?php esc_html_e( 'Spoon the ingredient into the measuring cup rather than scooping directly from the bag.', 'cupconvert' ); ?></li>
			<li><?php esc_html_e( 'Level off the top with the flat edge of a knife — don’t shake or tap the cup.', 'cupconvert' ); ?></li>
			<li><?php esc_html_e( 'For sticky ingredients like honey or peanut butter, lightly grease the cup first so it releases cleanly.', 'cupconvert' ); ?></li>
			<li><?php esc_html_e( 'When precision matters (sourdough, macarons, bread), weigh on a kitchen scale instead of using cups at all.', 'cupconvert' ); ?></li>
		</ol>
	</div>
</section>

<section class="section container" id="faq">
	<h2><?php esc_html_e( 'Frequently Asked Questions', 'cupconvert' ); ?></h2>
	<?php foreach ( $faqs as $faq ) : ?>
		<details class="faq-item">
			<summary><?php echo esc_html( $faq['q'] ); ?></summary>
			<p><?php echo esc_html( $faq['a'] ); ?></p>
		</details>
	<?php endforeach; ?>
</section>

<?php cupconvert_print_schema( cupconvert_schema_faq( $faqs ) ); ?>
