<?php
/**
 * Programmatic conversion page. Loaded by inc/conversion-routes.php for
 * /convert/{amount}-{unit}-{ingredient}-to-{unit}/ once the slug has
 * already been validated — if we're here, cupconvert_resolve_conversion_state()
 * is guaranteed to return real data.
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

$from_label = cupconvert_unit_label( $from_unit );
$to_label   = cupconvert_unit_label( $to_unit );

$page_title = sprintf(
	/* translators: 1: amount, 2: from unit, 3: ingredient, 4: to unit */
	__( '%1$s %2$s of %3$s to %4$s', 'cupconvert' ),
	$amount, $from_label, $ingredient['label'], $to_label
);

add_filter( 'pre_get_document_title', function () use ( $page_title ) {
	return $page_title . ' — ' . get_bloginfo( 'name' );
} );
add_filter( 'wpseo_metadesc', function () use ( $amount, $from_label, $ingredient, $to_label, $content ) {
	return sprintf(
		'%s %s of %s equals %s %s. Exact, ingredient-specific conversion with a full baking equivalents chart.',
		$amount, $from_label, $ingredient['label'], $content['result'], $to_label
	);
}, 10, 1 );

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
				esc_html__( '%1$s %2$s of %3$s is %4$s %5$s.', 'cupconvert' ),
				esc_html( $amount ), esc_html( $from_label ), esc_html( $ingredient['label'] ),
				esc_html( $content['result'] ), esc_html( $to_label )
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
		<h2><?php esc_html_e( 'The Formula', 'cupconvert' ); ?></h2>
		<p style="color:var(--color-text-muted)"><?php echo esc_html( $content['formula_text'] ); ?></p>
		<?php if ( ! $ingredient['verified'] ) : ?>
			<p style="border-left:2px solid var(--color-border);padding-left:14px;font-size:.9rem;font-style:italic;color:var(--color-text-muted)">
				<?php esc_html_e( 'This density is a community-sourced estimate, not yet cross-checked against USDA/King Arthur data — treat it as approximate.', 'cupconvert' ); ?>
			</p>
		<?php endif; ?>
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

	<section class="section container">
		<h2><?php esc_html_e( 'Kitchen Tip', 'cupconvert' ); ?></h2>
		<p><?php echo esc_html( $ingredient['note'] ); ?></p>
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
