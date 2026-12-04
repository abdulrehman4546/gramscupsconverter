<?php
/**
 * Fallback template, required for WordPress to treat this as a valid
 * theme and as the last-resort template for any URL none of the more
 * specific templates (front-page.php, single-conversion.php,
 * page-*.php, 404.php) claim — e.g. a default WP Page with no assigned
 * template, like the auto-created "Sample Page" every fresh install
 * ships with. Before this file existed, any such URL rendered as a
 * blank 200-byte-zero response: a real published page serving no
 * content, which is both a bad user experience and a textbook
 * thin/empty-content signal to flag for AdSense and search engines.
 *
 * This site has only two real content shapes (conversion tools and
 * plain informational pages), so this template renders the post's own
 * title and content rather than trying to mimic either of those.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="main">
	<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
		<section class="hero container">
			<h1><?php the_title(); ?></h1>
		</section>
		<section class="section container">
			<div style="max-width:720px">
				<?php the_content(); ?>
			</div>
		</section>
	<?php endwhile; else : ?>
		<section class="hero container" style="text-align:center">
			<h1><?php esc_html_e( 'Nothing Found', 'cupconvert' ); ?></h1>
			<p class="subtitle">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( '← Back to the Grams to Cups Converter', 'cupconvert' ); ?></a>
			</p>
		</section>
	<?php endif; ?>
</main>

<?php get_footer(); ?>
