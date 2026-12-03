<?php
/**
 * Clickable preset ingredient cards with an instant search box and
 * category filter, so the full ingredient list stays usable without
 * cluttering the thumb-zone converter above it. Filtering is pure CSS
 * class toggling in assets/js/converter.js — no network round-trip.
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

	<div class="ingredient-cards" id="cc-ingredient-cards">
		<?php foreach ( $ingredients as $key => $data ) : ?>
			<button
				type="button"
				class="ingredient-card"
				data-ingredient="<?php echo esc_attr( $key ); ?>"
				data-category="<?php echo esc_attr( $data['category'] ); ?>"
				data-search="<?php echo esc_attr( strtolower( $data['label'] ) ); ?>"
			>
				<span class="emoji"><?php echo esc_html( $data['emoji'] ); ?></span>
				<span class="name"><?php echo esc_html( $data['label'] ); ?></span>
			</button>
		<?php endforeach; ?>
		<p class="ingredient-empty" id="cc-ingredient-empty" hidden><?php esc_html_e( 'No ingredients match your search.', 'cupconvert' ); ?></p>
	</div>
</section>
