<?php
/**
 * Template Name: Legal / Static Page
 *
 * Shared template for Privacy Policy, Disclaimer, Terms of Service,
 * About Us and Contact Us — plain content pages, no calculator, no ads
 * placed near any interactive element (there isn't one here).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$crumbs = array(
	array( 'name' => get_bloginfo( 'name' ), 'url' => home_url( '/' ) ),
	array( 'name' => get_the_title(), 'url' => null ),
);
cupconvert_print_schema( cupconvert_schema_breadcrumb( $crumbs ) );
?>

<main id="main" class="container">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article class="legal-content">
			<h1><?php the_title(); ?></h1>
			<?php the_content(); ?>
		</article>
		<?php
	endwhile;
	?>
</main>

<?php get_footer(); ?>
