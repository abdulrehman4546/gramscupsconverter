<?php
/**
 * Inline SVG bar-chart helper: a real vector diagram built from this
 * site's own ingredient data, not a stock photo — used on every
 * single-conversion.php page and the tablespoon guide so each page gets
 * a genuinely unique chart instead of a shared static image.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Renders a horizontal bar chart comparing how many cups a fixed gram
 * amount takes up across a small set of ingredients, highlighting one.
 *
 * @param string $highlight_key  Ingredient key to visually emphasize.
 * @param array  $ingredients    Full ingredient data array.
 * @param int    $reference_grams Gram amount to compare across ingredients.
 * @param array  $extra_keys     Additional ingredient keys to compare against
 *                                (deduped with $highlight_key, capped at 4 total).
 */
function cupconvert_render_density_chart( $highlight_key, array $ingredients, $reference_grams = 100, array $extra_keys = array( 'all-purpose-flour', 'granulated-sugar', 'butter' ) ) {
	$keys = array_unique( array_merge( array( $highlight_key ), $extra_keys ) );
	$keys = array_slice( $keys, 0, 4 );

	$rows = array();
	$max_cups = 0.0001;
	foreach ( $keys as $key ) {
		if ( ! isset( $ingredients[ $key ] ) ) {
			continue;
		}
		$cups = round( $reference_grams / $ingredients[ $key ]['grams_per_cup'], 2 );
		$rows[] = array(
			'label'   => $ingredients[ $key ]['label'],
			'cups'    => $cups,
			'current' => ( $key === $highlight_key ),
		);
		$max_cups = max( $max_cups, $cups );
	}

	if ( empty( $rows ) ) {
		return '';
	}

	$bar_area_width = 280;
	$row_height     = 34;
	$chart_height   = count( $rows ) * $row_height + 10;

	ob_start();
	?>
	<svg viewBox="0 0 420 <?php echo esc_attr( $chart_height ); ?>" width="100%" height="<?php echo esc_attr( $chart_height ); ?>" role="img" aria-label="<?php echo esc_attr( sprintf( __( 'Bar chart comparing %d grams of different ingredients measured in cups', 'cupconvert' ), $reference_grams ) ); ?>" xmlns="http://www.w3.org/2000/svg">
		<?php foreach ( $rows as $i => $row ) :
			$y = $i * $row_height + 8;
			$bar_w = max( 4, ( $row['cups'] / $max_cups ) * $bar_area_width );
			$color = $row['current'] ? 'var(--color-primary)' : 'var(--color-border)';
			$text_color = $row['current'] ? 'var(--color-primary-dark)' : 'var(--color-text-muted)';
			?>
			<text x="0" y="<?php echo esc_attr( $y + 14 ); ?>" font-size="12" fill="<?php echo esc_attr( $text_color ); ?>" font-weight="<?php echo $row['current'] ? '700' : '400'; ?>"><?php echo esc_html( $row['label'] ); ?></text>
			<rect x="130" y="<?php echo esc_attr( $y + 4 ); ?>" width="<?php echo esc_attr( round( $bar_w, 1 ) ); ?>" height="16" rx="8" fill="<?php echo esc_attr( $color ); ?>"></rect>
			<text x="<?php echo esc_attr( 136 + $bar_w ); ?>" y="<?php echo esc_attr( $y + 15 ); ?>" font-size="11" fill="<?php echo esc_attr( $text_color ); ?>"><?php echo esc_html( $row['cups'] ); ?> c</text>
		<?php endforeach; ?>
	</svg>
	<?php
	return ob_get_clean();
}
