<?php
/**
 * Categorized "Popular Conversions" directory: ingredients grouped under
 * their culinary category heading, each card both (a) selectable inline
 * in the converter above and (b) linking directly to its own
 * /convert/100-grams-{ingredient}-to-cups/ programmatic page via the
 * small corner link icon. Instant search + category filter sit above
 * the grid so the full list stays usable without cluttering the
 * thumb-zone converter. Filtering is pure CSS class toggling in
 * assets/js/converter.js — no network round-trip.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// get_template_part()'s $args is NOT auto-extracted into named variables
// by WordPress core — it arrives as the array $args itself. See the
// docblock in template-parts/converter-box.php for the full explanation.
$args        = isset( $args ) && is_array( $args ) ? $args : array();
$ingredients = isset( $args['ingredients'] ) ? $args['ingredients'] : cupconvert_get_ingredient_data();
$categories  = cupconvert_get_categories();

// Group ingredients by category once, preserving ingredients-data.php's
// own ordering within each group.
$grouped = array();
foreach ( $ingredients as $key => $data ) {
	$grouped[ $data['category'] ][ $key ] = $data;
}
?>
<section class="section container" id="popular">
	<h2><?php esc_html_e( 'Popular Ingredient Conversions', 'cupconvert' ); ?></h2>

	<div class="ingredient-filter-bar">
		<label class="visually-hidden" for="cc-ingredient-search"><?php esc_html_e( 'Search ingredients', 'cupconvert' ); ?></label>
		<input
			type="search"
			id="cc-ingredient-search"
			class="ingredient-search"
			placeholder="<?php esc_attr_e( 'Search ingredients…', 'cupconvert' ); ?>"
			aria-controls="cc-ingredient-cards"
		>
		<div class="category-chips" role="group" aria-label="<?php esc_attr_e( 'Filter by category', 'cupconvert' ); ?>">
			<?php foreach ( $categories as $cat_key => $cat_label ) : ?>
				<button
					type="button"
					class="chip category-chip<?php echo ( 'all' === $cat_key ) ? ' is-active' : ''; ?>"
					data-category="<?php echo esc_attr( $cat_key ); ?>"
				><?php echo esc_html( $cat_label ); ?></button>
			<?php endforeach; ?>
		</div>
	</div>

	<div id="cc-ingredient-cards">
		<?php foreach ( $categories as $cat_key => $cat_label ) : ?>
			<?php if ( 'all' === $cat_key || empty( $grouped[ $cat_key ] ) ) continue; ?>
			<div class="directory-category" data-category-section="<?php echo esc_attr( $cat_key ); ?>">
				<h3><?php echo esc_html( $cat_label ); ?></h3>
				<div class="ingredient-cards">
					<?php foreach ( $grouped[ $cat_key ] as $key => $data ) : ?>
						<?php $convert_url = home_url( '/convert/' . cupconvert_build_conversion_slug( 100, 'g', $key, 'cup' ) . '/' ); ?>
						<div
							class="ingredient-card"
							data-ingredient="<?php echo esc_attr( $key ); ?>"
							data-category="<?php echo esc_attr( $data['category'] ); ?>"
							data-search="<?php echo esc_attr( strtolower( $data['label'] ) ); ?>"
							role="button"
							tabindex="0"
						>
							<span class="emoji"><?php echo esc_html( $data['emoji'] ); ?></span>
							<span class="name"><?php echo esc_html( $data['label'] ); ?></span>
							<a class="ingredient-card-link" href="<?php echo esc_url( $convert_url ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Open the full %s conversion page', 'cupconvert' ), $data['label'] ) ); ?>">↗</a>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endforeach; ?>
		<p class="ingredient-empty" id="cc-ingredient-empty" hidden><?php esc_html_e( 'No ingredients match your search.', 'cupconvert' ); ?></p>
	</div>
</section>
