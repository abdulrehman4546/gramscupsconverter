<?php
/**
 * Template Name: Unit Pair Converter
 *
 * Shared template for every generic unit-to-unit evergreen page defined in
 * inc/unit-pairs-data.php (cupconvert_get_unit_pairs()). Which pair this
 * particular Page renders is read from its own '_cupconvert_pair_key'
 * postmeta, set once at seed time in cupconvert_seed_unit_pairs() — so
 * adding a new pair to that data file and re-running the seeder is the
 * only step needed to add another page; nothing here changes.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$pair_key = get_post_meta( get_the_ID(), '_cupconvert_pair_key', true );
$pairs    = cupconvert_get_unit_pairs();

if ( '' === $pair_key || ! isset( $pairs[ $pair_key ] ) ) {
	status_header( 404 );
	get_header();
	echo '<main class="container" style="padding:40px 0"><p>' . esc_html__( 'Conversion not found.', 'cupconvert' ) . '</p></main>';
	get_footer();
	return;
}

$pair          = $pairs[ $pair_key ];
$from_unit     = $pair['from_unit'];
$to_unit       = $pair['to_unit'];
$from_label    = cupconvert_unit_label( $from_unit );
$to_label      = cupconvert_unit_label( $to_unit );
$from_label_1  = cupconvert_unit_label_n( $from_unit, 1 );
$page_title    = $pair['title'];
$focus_keyword = $pair['focus_keyword'];
$is_density    = ( 'density' === $pair['mode'] );

$ingredients = cupconvert_get_ingredient_data();

if ( $is_density ) {
	$default_key = $pair['default_ingredient'];
	$table_keys  = $pair['ingredients'];
	$sample      = isset( $ingredients[ $default_key ] ) ? $ingredients[ $default_key ] : reset( $ingredients );
	$sample_result = cupconvert_convert_amount( 1, $from_unit, $to_unit, $sample['grams_per_cup'] );
	$meta_description = sprintf(
		'%s converter with results for %d+ ingredients — a %s of sugar ≠ a %s of flour by weight. No single number is correct for every ingredient; see the full by-ingredient table below.',
		$page_title, count( $table_keys ), $from_label_1, $from_label_1
	);
	$lead_text = sprintf(
		'1 %s of most ingredients does not equal the same amount in %s — it depends entirely on density. 1 %s of %s is about %s %s. Pick your ingredient below for an exact figure.',
		$from_label_1, $to_label, $from_label_1, $sample['label'], $sample_result, $to_label
	);
} else {
	$fixed_result = cupconvert_convert_fixed_ratio( 1, $from_unit, $to_unit );
	$meta_description = sprintf(
		'1 %s equals %s %s — a fixed ratio that holds for every ingredient, with an instant converter for any amount.',
		$from_label_1, $fixed_result, $to_label
	);
	$lead_text = sprintf(
		'1 %s equals %s %s, no matter what you\'re measuring. %s',
		$from_label_1, $fixed_result, $to_label, $pair['fact']
	);
}

add_filter( 'pre_get_document_title', function () use ( $page_title ) {
	return $page_title . ' — ' . get_bloginfo( 'name' );
} );

cupconvert_set_meta( array(
	'description'   => $meta_description,
	'focus_keyword' => $focus_keyword,
) );

$faqs = array();
if ( $is_density ) {
	$faqs[] = array(
		'q' => sprintf( 'How many %s are in a %s?', $to_label, $from_label_1 ),
		'a' => sprintf(
			'It depends what you\'re measuring. 1 %s of %s is about %s %s, but every ingredient below has its own figure because %s is a volume unit and %s is a weight unit — the conversion between them depends on density.',
			$from_label_1, $sample['label'], $sample_result, $to_label, $from_label, $to_label
		),
	);
	$faqs[] = array(
		'q' => 'Why does the answer change depending on the ingredient?',
		'a' => sprintf( 'A %s measures volume (space), while %s measures weight. The same volume of a light, airy ingredient like flour weighs less than a dense, heavy ingredient like honey — that difference is exactly what the by-ingredient table below captures.', $from_label, $to_label ),
	);
	$faqs[] = array(
		'q' => sprintf( 'What\'s the most accurate way to measure %s for baking?', $from_label ),
		'a' => 'For baking precision, weigh ingredients on a kitchen scale in grams rather than measuring by volume — it removes density, packing, and scoop-vs-spoon variation entirely.',
	);
} else {
	$faqs[] = array(
		'q' => sprintf( 'How many %s are in 1 %s?', $to_label, $from_label_1 ),
		'a' => sprintf( '1 %s equals %s %s. %s', $from_label_1, $fixed_result, $to_label, $pair['fact'] ),
	);
	$faqs[] = array(
		'q' => 'Does this ratio change depending on the ingredient?',
		'a' => sprintf( 'No — %s and %s are the same type of unit (both %s), so the ratio between them is fixed and never depends on what you\'re measuring.', $from_label, $to_label, in_array( $from_unit, array( 'g', 'oz', 'lb' ), true ) ? 'weight' : 'volume' ),
	);
}

get_header();
?>

<main id="main">

	<nav class="container" aria-label="<?php esc_attr_e( 'Breadcrumb', 'cupconvert' ); ?>" style="padding-top:16px;font-size:.85rem;color:var(--color-text-muted)">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>
		<span aria-hidden="true"> / </span>
		<span><?php echo esc_html( $page_title ); ?></span>
	</nav>

	<section class="hero container">
		<h1><?php echo esc_html( $page_title ); ?></h1>
		<p class="subtitle"><?php echo esc_html( $lead_text ); ?></p>

		<?php
		get_template_part( 'template-parts/converter-box', null, array(
			'ingredients'        => $ingredients,
			'initial_ingredient' => $is_density ? $default_key : 'all-purpose-flour',
			'initial_amount'     => 1,
			'initial_from'       => $from_unit,
			'initial_to'         => $to_unit,
		) );
		?>

		<div class="ad-safe-spacer"></div>
		<?php cupconvert_ad_slot( 'incontent' ); ?>
	</section>

	<?php if ( $is_density ) : ?>
		<section class="section container">
			<h2><?php printf( esc_html__( '%s per %s, by Ingredient', 'cupconvert' ), esc_html( ucfirst( $to_label ) ), esc_html( $from_label ) ); ?></h2>
			<p style="color:var(--color-text-muted);margin-top:-8px">
				<?php printf( esc_html__( 'One %s of each ingredient below, by weight — this is exactly the nuance a one-size-fits-all converter misses.', 'cupconvert' ), esc_html( $from_label ) ); ?>
			</p>
			<div class="table-scroll">
				<table class="ref-table">
					<thead>
						<tr><th><?php esc_html_e( 'Ingredient', 'cupconvert' ); ?></th><th><?php printf( esc_html__( '%s per %s', 'cupconvert' ), esc_html( ucfirst( $to_label ) ), esc_html( $from_label ) ); ?></th><th></th></tr>
					</thead>
					<tbody>
						<?php foreach ( $table_keys as $key ) : ?>
							<?php if ( ! isset( $ingredients[ $key ] ) ) continue; ?>
							<?php
							$row_result = cupconvert_convert_amount( 1, $from_unit, $to_unit, $ingredients[ $key ]['grams_per_cup'] );
							$convert_url = home_url( '/convert/' . cupconvert_build_conversion_slug( 1, $from_unit, $key, $to_unit ) . '/' );
							?>
							<tr>
								<td><?php echo esc_html( $ingredients[ $key ]['emoji'] . ' ' . $ingredients[ $key ]['label'] ); ?></td>
								<td><?php echo esc_html( $row_result ); ?> <?php echo esc_html( $to_label ); ?></td>
								<td><a href="<?php echo esc_url( $convert_url ); ?>"><?php esc_html_e( 'Full conversion →', 'cupconvert' ); ?></a></td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		</section>

		<section class="section container">
			<h2><?php esc_html_e( 'Visualizing the Difference', 'cupconvert' ); ?></h2>
			<p style="color:var(--color-text-muted);margin-top:-8px;max-width:680px">
				<?php esc_html_e( 'The chart below shows 100 grams of flour, sugar, and butter side by side in cups, so you can see why the same weight behaves so differently by volume.', 'cupconvert' ); ?>
			</p>
			<div style="max-width:440px;margin-top:12px">
				<?php echo cupconvert_render_density_chart( $default_key, $ingredients, 100, array( 'all-purpose-flour', 'granulated-sugar', 'butter' ) ); ?>
			</div>
		</section>

		<section class="section container">
			<h2><?php esc_html_e( 'Why There\'s No Single Answer', 'cupconvert' ); ?></h2>
			<div style="max-width:720px">
				<p>
					<?php
					printf(
						esc_html__( 'A %1$s measures volume — how much space an ingredient takes up. %2$s measures weight. How much a given volume weighs depends entirely on how densely that ingredient packs: a thick, heavy ingredient like honey weighs far more per %1$s than a light, airy one like flour. That\'s why generic converters that apply one ratio to everything are wrong for most ingredients.', 'cupconvert' ),
						esc_html( $from_label ), esc_html( ucfirst( $to_label ) )
					);
					?>
				</p>
				<p><?php esc_html_e( 'For baking accuracy, weigh ingredients on a kitchen scale rather than relying on volume measures — it removes density and packing variation entirely.', 'cupconvert' ); ?></p>
			</div>
		</section>
	<?php else : ?>
		<section class="section container">
			<h2><?php esc_html_e( 'Why This Conversion Is Always the Same', 'cupconvert' ); ?></h2>
			<div style="max-width:720px">
				<p><?php echo esc_html( $pair['fact'] ); ?></p>
				<p>
					<?php
					printf(
						esc_html__( 'Unlike converting between a volume unit (cups, tablespoons, teaspoons) and a weight unit (grams, ounces), %1$s and %2$s are the same kind of unit, so there\'s no ingredient density to account for — the number is exactly %3$s every time.', 'cupconvert' ),
						esc_html( $from_label ), esc_html( $to_label ), esc_html( $fixed_result )
					);
					?>
				</p>
			</div>
		</section>

		<section class="section container">
			<h2><?php esc_html_e( 'Common Amounts', 'cupconvert' ); ?></h2>
			<div class="table-scroll">
				<table class="ref-table">
					<thead>
						<tr><th><?php echo esc_html( ucfirst( $from_label ) ); ?></th><th><?php echo esc_html( ucfirst( $to_label ) ); ?></th></tr>
					</thead>
					<tbody>
						<?php foreach ( array( 0.25, 0.5, 1, 2, 3, 4, 5, 10 ) as $n ) : ?>
							<tr><td><?php echo esc_html( $n ); ?> <?php echo esc_html( $from_label ); ?></td><td><?php echo esc_html( cupconvert_convert_fixed_ratio( $n, $from_unit, $to_unit ) ); ?> <?php echo esc_html( $to_label ); ?></td></tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		</section>
	<?php endif; ?>

	<section class="section container" id="faq">
		<h2><?php esc_html_e( 'Frequently Asked Questions', 'cupconvert' ); ?></h2>
		<?php foreach ( $faqs as $faq ) : ?>
			<details class="faq-item">
				<summary><?php echo esc_html( $faq['q'] ); ?></summary>
				<p><?php echo esc_html( $faq['a'] ); ?></p>
			</details>
		<?php endforeach; ?>
	</section>

</main>

<?php
$crumbs = array(
	array( 'name' => get_bloginfo( 'name' ), 'url' => home_url( '/' ) ),
	array( 'name' => $page_title, 'url' => null ),
);
cupconvert_print_schema( cupconvert_schema_breadcrumb( $crumbs ) );
cupconvert_print_schema( cupconvert_schema_faq( $faqs ) );

get_footer();
