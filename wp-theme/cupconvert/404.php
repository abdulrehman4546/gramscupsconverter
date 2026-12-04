<?php
/**
 * Themed 404 page. Before this file existed, any URL that fell through to
 * WordPress's own 404 handling (no custom template matched) rendered a
 * blank 200-byte-zero page with no navigation — correct HTTP status, but
 * a dead end for both users and crawlers. This gives it real content and
 * a way back into the site instead.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter( 'pre_get_document_title', function () {
	return __( 'Page Not Found', 'cupconvert' ) . ' — ' . get_bloginfo( 'name' );
} );

get_header();
$ingredients = cupconvert_get_ingredient_data();
$popular     = array( 'all-purpose-flour', 'granulated-sugar', 'butter', 'brown-sugar', 'honey', 'milk' );
?>

<main id="main">
	<section class="hero container" style="text-align:center">
		<h1><?php esc_html_e( "Page Not Found", 'cupconvert' ); ?></h1>
		<p class="subtitle"><?php esc_html_e( "The conversion or page you're looking for doesn't exist — it may have moved, or the link had a typo. Try one of these instead:", 'cupconvert' ); ?></p>
	</section>

	<section class="section container">
		<h2><?php esc_html_e( 'Popular Conversions', 'cupconvert' ); ?></h2>
		<div class="table-scroll">
			<table class="ref-table">
				<thead>
					<tr><th><?php esc_html_e( 'Ingredient', 'cupconvert' ); ?></th><th></th></tr>
				</thead>
				<tbody>
					<?php foreach ( $popular as $key ) : ?>
						<?php if ( ! isset( $ingredients[ $key ] ) ) continue; ?>
						<?php $url = home_url( '/convert/' . cupconvert_build_conversion_slug( 100, 'g', $key, 'cup' ) . '/' ); ?>
						<tr>
							<td><?php echo esc_html( $ingredients[ $key ]['emoji'] . ' ' . $ingredients[ $key ]['label'] ); ?></td>
							<td><a href="<?php echo esc_url( $url ); ?>"><?php esc_html_e( 'Grams to cups →', 'cupconvert' ); ?></a></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
		<p style="margin-top:24px">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="cta-recipe"><?php esc_html_e( '← Back to the Grams to Cups Converter', 'cupconvert' ); ?></a>
		</p>
	</section>
</main>

<?php get_footer(); ?>
