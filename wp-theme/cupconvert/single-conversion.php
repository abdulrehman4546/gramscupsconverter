<?php
/**
 * Programmatic conversion page. Loaded by inc/conversion-routes.php for
 * /convert/{amount}-{unit}-{ingredient}-to-{unit}/ once the slug has
 * already been validated — if we're here, cupconvert_resolve_conversion_state()
 * is guaranteed to return real data.
 *
 * Shared by every /convert/ URL, so improvements here apply site-wide:
 * meta description + Open Graph (inc/meta-tags.php), a focus-keyword-led
 * title and lead sentence, a real inline SVG density-comparison chart
 * (not a stock photo — an actual diagram built from this page's own
 * numbers), and expanded, ingredient-specific written content instead of
 * a templated one-paragraph answer.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$state = cupconvert_resolve_conversion_state();
if ( false === $state ) {
	// Belt-and-suspenders: the route filter already checked this, but a
	// template should never trust a global as its only source of truth.
	status_header( 404 );
	get_header();
	echo '<main class="container" style="padding:40px 0"><p>' . esc_html__( 'Conversion not found.', 'cupconvert' ) . '</p></main>';
	get_footer();
	return;
}

$amount         = $state['amount'];
$from_unit      = $state['from_unit'];
$to_unit        = $state['to_unit'];
$ingredient_key = $state['ingredient_key'];

$content    = cupconvert_get_conversion_content( $amount, $from_unit, $ingredient_key, $to_unit );
$ingredient = $content['ingredient'];
$sources    = cupconvert_get_ingredient_sources( $ingredient_key );
$method     = cupconvert_get_measuring_method( $ingredient_key );
$category_labels = cupconvert_get_categories();
$category_label  = isset( $category_labels[ $ingredient['category'] ] ) ? $category_labels[ $ingredient['category'] ] : $ingredient['category'];

$from_label = cupconvert_unit_label( $from_unit );
$to_label   = cupconvert_unit_label( $to_unit );

// The exact phrase we want this page to rank for — used as the H1, in the
// meta title/description, and worked naturally into the body copy below,
// rather than only appearing once at the top.
$focus_keyword = sprintf( '%s %s %s to %s', $amount, $from_label, $ingredient['label'], $to_label );

$page_title = sprintf(
	/* translators: 1: amount, 2: from unit, 3: ingredient, 4: to unit */
	__( '%1$s %2$s of %3$s to %4$s', 'cupconvert' ),
	$amount, $from_label, $ingredient['label'], $to_label
);

add_filter( 'pre_get_document_title', function () use ( $page_title ) {
	return $page_title . ' — ' . get_bloginfo( 'name' );
} );

$meta_description = sprintf(
	'%s %s of %s equals %s %s (%s per cup). %s ingredient density, measuring method, and a full equivalents chart — not a generic one-size-fits-all conversion.',
	$amount, $from_label, $ingredient['label'], $content['result'], $to_label, $ingredient['grams_per_cup'] . 'g',
	$ingredient['verified'] ? 'USDA-checked' : 'Estimated'
);

// Only a whitelisted set of "round" amounts (100g, 1 cup, 250g, etc.) is
// allowed to rank as its own page. Every other amount still computes a
// correct, working result (no 404, no degraded experience) but is
// noindexed with its canonical pointed at the nearest round sibling —
// otherwise every possible amount (100.5g, 137g, 3.7 cups, ...) would
// compete as a thin near-duplicate of the ingredient's real page, which is
// exactly the pattern that got financespots flagged in an AdSense
// low-value-content review. Built in from the start here, not patched in
// after an approval gets rejected.
$meta_args = array(
	'description'   => $meta_description,
	'focus_keyword' => $focus_keyword,
);
if ( ! cupconvert_is_round_amount( $amount ) ) {
	$canonical_slug         = cupconvert_build_conversion_slug( cupconvert_nearest_round_amount( $amount ), $from_unit, $ingredient_key, $to_unit );
	$meta_args['canonical'] = home_url( '/convert/' . $canonical_slug . '/' );
	$meta_args['noindex']   = true;
}
cupconvert_set_meta( $meta_args );

get_header();

// Pre-fill via the same URL-state vocabulary assets/js/converter.js already
// reads on load, so this page's converter box opens already showing this result.
$ingredients = cupconvert_get_ingredient_data();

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
				/* translators: 1: amount+from unit, 2: ingredient, 3: result+to unit */
				esc_html__( '%1$s %2$s of %3$s is %4$s %5$s — calculated from a density of %6$s grams per US cup, not a generic one-size-fits-all ratio.', 'cupconvert' ),
				esc_html( $amount ), esc_html( $from_label ), esc_html( $ingredient['label'] ),
				esc_html( $content['result'] ), esc_html( $to_label ), esc_html( $ingredient['grams_per_cup'] )
			);
			?>
		</p>

		<?php
		get_template_part( 'template-parts/converter-box', null, array(
			'ingredients'      => $ingredients,
			'initial_ingredient' => $ingredient_key,
			'initial_amount'     => $amount,
			'initial_from'       => $from_unit,
			'initial_to'         => $to_unit,
		) );
		?>

		<div class="ad-safe-spacer"></div>
		<?php cupconvert_ad_slot( 'incontent' ); ?>
	</section>

	<section class="section container">
		<h2><?php printf( esc_html__( 'About This %s Conversion', 'cupconvert' ), esc_html( $ingredient['label'] ) ); ?></h2>
		<div style="max-width:720px">
			<p>
				<?php
				printf(
					/* translators: 1: ingredient, 2: category, 3: density, 4: method */
					esc_html__( '%1$s is a %2$s ingredient with a measured density of %3$s grams per US customary cup (236.6 ml). That number is the entire reason a generic grams-to-cups converter gets this wrong: a converter built around water\'s density (about 237 g/cup) would be off by a meaningful margin for %1$s. The recommended way to measure it is to %4$s.', 'cupconvert' ),
					esc_html( $ingredient['label'] ), esc_html( strtolower( $category_label ) ), esc_html( $ingredient['grams_per_cup'] ), esc_html( lcfirst( $method ) )
				);
				?>
			</p>
			<p><?php echo esc_html( $ingredient['note'] ); ?></p>
			<?php if ( ! empty( $sources ) ) : ?>
				<p style="font-size:.9rem;color:var(--color-text-muted)">
					<?php esc_html_e( 'Density cross-checked against:', 'cupconvert' ); ?>
					<?php foreach ( $sources as $i => $src ) : ?>
						<?php if ( $i > 0 ) echo ', '; ?>
						<a href="<?php echo esc_url( $src['url'] ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $src['label'] ); ?></a>
					<?php endforeach; ?>.
				</p>
			<?php else : ?>
				<p style="font-size:.9rem;color:var(--color-text-muted);font-style:italic">
					<?php esc_html_e( 'This density is a commonly-cited estimate, not yet independently cross-checked against USDA or King Arthur Baking data — treat it as approximate for precise baking.', 'cupconvert' ); ?>
				</p>
			<?php endif; ?>
		</div>
	</section>

	<section class="section container">
		<h2><?php esc_html_e( 'The Formula', 'cupconvert' ); ?></h2>
		<p style="color:var(--color-text-muted)"><?php echo esc_html( $content['formula_text'] ); ?></p>
	</section>

	<section class="section container">
		<h2><?php esc_html_e( 'How 100g Compares Across Ingredients', 'cupconvert' ); ?></h2>
		<p style="color:var(--color-text-muted);margin-top:-8px;max-width:680px">
			<?php printf( esc_html__( 'The chart below shows how much cup space 100 grams of %s takes up next to flour, sugar, and butter — the three ingredients most recipes are built around.', 'cupconvert' ), esc_html( $ingredient['label'] ) ); ?>
		</p>
		<div style="max-width:440px;margin-top:12px">
			<?php echo cupconvert_render_density_chart( $ingredient_key, $ingredients ); ?>
		</div>
	</section>

	<section class="section container">
		<h2><?php printf( esc_html__( 'Common %s Equivalents', 'cupconvert' ), esc_html( $ingredient['label'] ) ); ?></h2>
		<div class="table-scroll">
			<table class="ref-table">
				<thead>
					<tr><th><?php esc_html_e( 'Cup amount', 'cupconvert' ); ?></th><th><?php esc_html_e( 'Grams', 'cupconvert' ); ?></th></tr>
				</thead>
				<tbody>
					<?php foreach ( $content['equivalents'] as $label => $grams ) : ?>
						<tr><td><?php echo esc_html( $label ); ?></td><td><?php echo esc_html( $grams ); ?> g</td></tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</section>

	<section class="section container" id="faq">
		<h2><?php esc_html_e( 'Frequently Asked Questions', 'cupconvert' ); ?></h2>
		<?php foreach ( $content['faqs'] as $faq ) : ?>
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
cupconvert_print_schema( cupconvert_schema_faq( $content['faqs'] ) );
cupconvert_print_schema( cupconvert_schema_howto( $amount, $from_unit, $ingredient, $to_unit, $content['result'] ) );

get_footer();
