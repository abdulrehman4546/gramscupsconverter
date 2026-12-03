<?php
/**
 * Quick conversion chart: 1 cup, 1/2, 1/3, 1/4 cup in grams, for the
 * 10 most-searched baking ingredients (order follows ingredients-data.php).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// get_template_part()'s $args is NOT auto-extracted into named variables
// by WordPress core — it arrives as the array $args itself. See the
// docblock in template-parts/converter-box.php for the full explanation.
$args        = isset( $args ) && is_array( $args ) ? $args : array();
$ingredients = isset( $args['ingredients'] ) ? $args['ingredients'] : cupconvert_get_ingredient_data();
$top_ten     = array_slice( $ingredients, 0, 10, true );
?>
<section class="section container" id="reference">
	<h2><?php esc_html_e( 'Quick Reference Chart', 'cupconvert' ); ?></h2>
	<p style="color:var(--color-text-muted);margin-top:-8px">
		<?php esc_html_e( 'Grams per cup fraction, for the 10 most-searched baking ingredients.', 'cupconvert' ); ?>
	</p>
	<div class="table-scroll">
		<table class="ref-table">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Ingredient', 'cupconvert' ); ?></th>
					<th>1 cup</th>
					<th>1/2 cup</th>
					<th>1/3 cup</th>
					<th>1/4 cup</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $top_ten as $data ) : $g = $data['grams_per_cup']; ?>
					<tr>
						<td><?php echo esc_html( $data['emoji'] . ' ' . $data['label'] ); ?></td>
						<td><?php echo esc_html( $g ); ?> g</td>
						<td><?php echo esc_html( round( $g / 2 ) ); ?> g</td>
						<td><?php echo esc_html( round( $g / 3 ) ); ?> g</td>
						<td><?php echo esc_html( round( $g / 4 ) ); ?> g</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>
</section>
