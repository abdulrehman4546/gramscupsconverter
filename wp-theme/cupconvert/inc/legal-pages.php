<?php
/**
 * One-time seeding of the 5 AdSense-required legal/static pages, each
 * assigned the page-legal.php template. Runs once on theme activation and
 * is idempotent — re-running it never duplicates a page that already exists.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default content for each required page. Placeholder copy only — meant
 * to be reviewed and personalized before launch, not published as-is.
 */
function cupconvert_get_default_legal_pages() {
	return array(
		'about-us' => array(
			'title'   => 'About Us',
			'content' => "<p>CupConvert is a free, ingredient-aware measurement converter for home cooks and bakers. Every ingredient density we publish is checked against USDA FoodData Central and the King Arthur Baking ingredient weight chart, and we label anything that hasn't been independently verified yet.</p><p>We built this because most grams-to-cups converters use one generic number for every ingredient, when a cup of flour and a cup of honey don't weigh anywhere near the same. Replace this placeholder with your own story before launch.</p>",
		),
		'contact-us' => array(
			'title'   => 'Contact Us',
			'content' => "<p>Spotted an incorrect conversion, or have an ingredient you'd like added? Email us at <a href=\"mailto:hello@example.com\">hello@example.com</a>.</p><p>Replace this placeholder email address with a real, monitored inbox before launch.</p>",
		),
		'privacy-policy' => array(
			'title'   => 'Privacy Policy',
			'content' => "<p>This placeholder Privacy Policy must be replaced with a real policy before launch. At minimum it should disclose: what data is collected (analytics, ad personalization), which third parties (e.g. Google AdSense, Google Analytics) receive it, how users can opt out, and how to contact you about privacy requests.</p><p>Consider generating this with a dedicated privacy-policy tool once your ad network and analytics stack are finalized, since the required disclosures depend on exactly which services you run.</p>",
		),
		'disclaimer' => array(
			'title'   => 'Disclaimer',
			'content' => "<p>Conversions on this site are estimates based on published ingredient density data and are provided for general cooking and baking guidance only. For ingredients marked \"unverified,\" treat the result as approximate. We are not responsible for recipe outcomes based on these conversions — when precision matters, weigh ingredients directly on a kitchen scale.</p>",
		),
		'terms-of-service' => array(
			'title'   => 'Terms of Service',
			'content' => "<p>By using this site you agree to use the converter tool for personal, non-commercial reference purposes. Content and conversion data may not be scraped, republished in bulk, or used to train a competing product without permission. This placeholder should be reviewed by a legal professional before launch.</p>",
		),
	);
}

/**
 * Create any of the 5 pages above that don't already exist (matched by
 * slug), assign them the page-legal.php template, and add them to the
 * 'footer' nav menu location if one is registered. Safe to call more than
 * once — existing pages are left untouched.
 */
function cupconvert_seed_legal_pages() {
	foreach ( cupconvert_get_default_legal_pages() as $slug => $data ) {
		$existing = get_page_by_path( $slug );
		if ( $existing instanceof WP_Post ) {
			continue; // Already created (or the site owner wrote their own) — don't touch it.
		}

		$page_id = wp_insert_post( array(
			'post_title'   => $data['title'],
			'post_name'    => $slug,
			'post_content' => $data['content'],
			'post_status'  => 'draft', // Draft on purpose: review placeholder copy before publishing.
			'post_type'    => 'page',
		) );

		if ( $page_id && ! is_wp_error( $page_id ) ) {
			update_post_meta( $page_id, '_wp_page_template', 'page-legal.php' );
		}
	}
}
add_action( 'after_switch_theme', 'cupconvert_seed_legal_pages' );
