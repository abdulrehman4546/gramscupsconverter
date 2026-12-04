<?php
/**
 * Template Name: Tablespoon to Grams Guide
 *
 * Dedicated evergreen page targeting "how many grams in a tablespoon"
 * (34,380/mo search volume per our keyword research; gramstocups.io
 * ranks ~position 2.6 for it with a generic, ingredient-agnostic
 * answer). This page out-does that by answering ingredient-by-ingredient
 * instead of giving one number, which is the actual reason answers
 * disagree across the web.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$ingredients = cupconvert_get_ingredient_data();
$table_keys  = array( 'water', 'milk', 'granulated-sugar', 'brown-sugar', 'powdered-sugar', 'honey', 'maple-syrup', 'butter', 'all-purpose-flour', 'peanut-butter', 'vegetable-oil', 'cocoa-powder' );

$tbsp_grams = array();
foreach ( $table_keys as $key ) {
	if ( isset( $ingredients[ $key ] ) ) {
		$tbsp_grams[ $key ] = round( $ingredients[ $key ]['grams_per_cup'] / 16, 1 );
	}
}

$water_g  = isset( $tbsp_grams['water'] ) ? $tbsp_grams['water'] : 14.8;
$sugar_g  = isset( $tbsp_grams['granulated-sugar'] ) ? $tbsp_grams['granulated-sugar'] : 12.5;
$butter_g = isset( $tbsp_grams['butter'] ) ? $tbsp_grams['butter'] : 14.2;
$honey_g  = isset( $tbsp_grams['honey'] ) ? $tbsp_grams['honey'] : 21.3;
$flour_g  = isset( $tbsp_grams['all-purpose-flour'] ) ? $tbsp_grams['all-purpose-flour'] : 7.8;

$focus_keyword = 'how many grams in a tablespoon';
$page_title    = __( 'How Many Grams Are in a Tablespoon?', 'cupconvert' );

// IMPORTANT: this add_filter() call — and cupconvert_set_meta() below — MUST
// run before get_header(), because get_header() includes header.php, which
// fires wp_head(). WordPress's title-tag feature prints <title> as part of
// wp_head() at priority 1, so a filter registered after get_header() has
// already run is too late to change it. An earlier version of this file
// called get_header() first and registered this filter afterward — it
// silently never took effect; the page just happened to show its own
// post_title by coincidence. Fixed by doing all setup before get_header().
add_filter( 'pre_get_document_title', function () use ( $page_title ) {
	return $page_title . ' (By Ingredient) — ' . get_bloginfo( 'name' );
} );

cupconvert_set_meta( array(
	'description'   => sprintf(
		'A tablespoon of water weighs about %s g, sugar %s g, butter %s g, and honey %s g. No single number is correct for every ingredient — see the full by-ingredient table and why that is.',
		$water_g, $sugar_g, $butter_g, $honey_g
	),
	'focus_keyword' => $focus_keyword,
) );

$faqs = array(
	array(
		'q' => 'How many grams are in a tablespoon?',
		'a' => sprintf(
			'It depends what you\'re measuring: a tablespoon of water weighs about %s g, granulated sugar about %s g, and butter about %s g. There is no single correct answer because a tablespoon is a unit of volume and different ingredients pack into that volume at different densities.',
			$water_g, $sugar_g, $butter_g
		),
	),
	array(
		'q' => 'Why do different websites give different answers for grams per tablespoon?',
		'a' => 'Most sites quote one number (often ~15 g, the weight of a tablespoon of water) and apply it to every ingredient, which is only accurate for liquids close to water\'s density. Flour, sugar, butter, and honey all weigh noticeably different amounts per tablespoon.',
	),
	array(
		'q' => 'Is a tablespoon always 15 ml?',
		'a' => 'In the US, a tablespoon is 14.79 ml (1/16 of a US customary cup). Australia uses a larger 20 ml tablespoon. This page assumes the US tablespoon unless you select a different cup standard in the converter above.',
	),
	array(
		'q' => 'How many tablespoons are in a cup?',
		'a' => 'There are always 16 US tablespoons in 1 US cup, regardless of the ingredient — this is a fixed volume ratio. What changes by ingredient is the weight, not the tablespoon count.',
	),
);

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
		<p class="subtitle">
			<?php
			printf(
				/* translators: 1: water grams, 2: sugar grams, 3: butter grams */
				esc_html__( 'A tablespoon of water weighs about %1$s g, sugar about %2$s g, and butter about %3$s g — the answer depends entirely on what you\'re measuring. Pick an ingredient below for an exact figure.', 'cupconvert' ),
				esc_html( $water_g ), esc_html( $sugar_g ), esc_html( $butter_g )
			);
			?>
		</p>

		<?php
		get_template_part( 'template-parts/converter-box', null, array(
			'ingredients'        => $ingredients,
			'initial_ingredient' => 'granulated-sugar',
			'initial_amount'     => 1,
			'initial_from'       => 'tbsp',
			'initial_to'         => 'g',
		) );
		?>

		<div class="ad-safe-spacer"></div>
		<?php cupconvert_ad_slot( 'incontent' ); ?>
	</section>

	<section class="section container">
		<h2><?php esc_html_e( 'Grams per Tablespoon, by Ingredient', 'cupconvert' ); ?></h2>
		<p style="color:var(--color-text-muted);margin-top:-8px">
			<?php esc_html_e( 'One US tablespoon (14.79 ml) of each ingredient below, by weight.', 'cupconvert' ); ?>
		</p>
		<div class="table-scroll">
			<table class="ref-table">
				<thead>
					<tr><th><?php esc_html_e( 'Ingredient', 'cupconvert' ); ?></th><th><?php esc_html_e( 'Grams per tablespoon', 'cupconvert' ); ?></th><th></th></tr>
				</thead>
				<tbody>
					<?php foreach ( $table_keys as $key ) : ?>
						<?php if ( ! isset( $ingredients[ $key ] ) ) continue; ?>
						<?php $convert_url = home_url( '/convert/' . cupconvert_build_conversion_slug( 1, 'tbsp', $key, 'g' ) . '/' ); ?>
						<tr>
							<td><?php echo esc_html( $ingredients[ $key ]['emoji'] . ' ' . $ingredients[ $key ]['label'] ); ?></td>
							<td><?php echo esc_html( $tbsp_grams[ $key ] ); ?> g</td>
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
			<?php printf( esc_html__( 'The chart below shows 100 grams — not a tablespoon — of flour, sugar, and butter side by side in cups, so you can see why the same weight behaves so differently by volume. (Scroll back up to the converter for the exact tablespoon figures.)', 'cupconvert' ) ); ?>
		</p>
		<div style="max-width:440px;margin-top:12px">
			<?php echo cupconvert_render_density_chart( 'all-purpose-flour', $ingredients, 100, array( 'granulated-sugar', 'butter', 'honey' ) ); ?>
		</div>
	</section>

	<section class="section container">
		<h2><?php esc_html_e( 'Why There\'s No Single Answer', 'cupconvert' ); ?></h2>
		<div style="max-width:720px">
			<p><?php esc_html_e( 'A tablespoon measures volume, not weight. The actual weight depends on how densely an ingredient packs into that volume — honey is thick and dense (about 21 g per tablespoon), while flour is light and airy (about 8 g per tablespoon). Water sits in the middle at roughly 14.8 g, which is why many generic converters quote "15 grams" as if it applied to everything.', 'cupconvert' ); ?></p>
			<p><?php esc_html_e( 'For baking, this difference matters: substituting a tablespoon-for-tablespoon measurement between two ingredients of different density will throw off your recipe\'s actual weight ratios even though the volume looks the same.', 'cupconvert' ); ?></p>
			<h3><?php esc_html_e( 'A quick sanity check', 'cupconvert' ); ?></h3>
			<p>
				<?php
				printf(
					/* translators: 1: flour grams, 2: honey grams */
					esc_html__( 'One tablespoon of all-purpose flour (%1$s g) weighs less than a third of one tablespoon of honey (%2$s g) — same volume, nearly 3x the weight. If a recipe says "1 tbsp" and you weigh it on a scale expecting flour-like numbers, a dense liquid ingredient will look wrong even though you measured correctly.', 'cupconvert' ),
					esc_html( $flour_g ), esc_html( $honey_g )
				);
				?>
			</p>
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

</main>

<?php
$crumbs = array(
	array( 'name' => get_bloginfo( 'name' ), 'url' => home_url( '/' ) ),
	array( 'name' => $page_title, 'url' => null ),
);
cupconvert_print_schema( cupconvert_schema_breadcrumb( $crumbs ) );
cupconvert_print_schema( cupconvert_schema_faq( $faqs ) );

get_footer();
