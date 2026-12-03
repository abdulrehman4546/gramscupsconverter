<?php
/**
 * "One Weight, Many Volumes": a live horizontal-bar comparison showing how
 * far the SAME gram amount (synced from #cc-amount above) goes across a
 * fixed set of core ingredients. Bars are recalculated entirely client-side
 * in assets/js/converter.js — this template only renders the initial markup
 * and starting values so the section isn't empty before JS runs.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$all_ingredients = cupconvert_get_ingredient_data();
$compare_keys    = array( 'all-purpose-flour', 'granulated-sugar', 'brown-sugar', 'butter', 'honey', 'oats', 'milk' );
?>
<section class="section container" id="density-compare">
	<div class="density-compare">
		<h2><?php esc_html_e( 'One Weight, Many Volumes', 'cupconvert' ); ?></h2>
		<p style="color:var(--color-text-muted);margin-top:-8px">
			<?php esc_html_e( 'The same weight fills very different amounts of cup space depending on the ingredient. Change the amount above and watch these bars move.', 'cupconvert' ); ?>
		</p>
		<div class="density-compare-rows" id="cc-density-rows">
			<?php foreach ( $compare_keys as $key ) : ?>
				<?php if ( ! isset( $all_ingredients[ $key ] ) ) continue; ?>
				<div class="density-row" data-ingredient="<?php echo esc_attr( $key ); ?>" data-grams-per-cup="<?php echo esc_attr( $all_ingredients[ $key ]['grams_per_cup'] ); ?>">
					<span class="density-label"><?php echo esc_html( $all_ingredients[ $key ]['emoji'] . ' ' . $all_ingredients[ $key ]['label'] ); ?></span>
					<span class="density-track"><span class="density-fill" style="width:0%"></span></span>
					<span class="density-value">0.00 c</span>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
