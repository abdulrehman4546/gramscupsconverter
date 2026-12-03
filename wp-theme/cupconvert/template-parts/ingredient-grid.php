<?php
/**
 * Clickable preset ingredient cards — clicking one selects it in the
 * converter box above (handled by assets/js/converter.js via [data-ingredient]).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! isset( $ingredients ) ) {
	$ingredients = cupconvert_get_ingredient_data();
}
?>
<section class="section container" id="popular">
	<h2><?php esc_html_e( 'Popular Ingredient Conversions', 'cupconvert' ); ?></h2>
	<div class="ingredient-cards">
		<?php foreach ( $ingredients as $key => $data ) : ?>
			<button type="button" class="ingredient-card" data-ingredient="<?php echo esc_attr( $key ); ?>">
				<span class="emoji"><?php echo esc_html( $data['emoji'] ); ?></span>
				<span class="name"><?php echo esc_html( $data['label'] ); ?></span>
			</button>
		<?php endforeach; ?>
	</div>
</section>
