<?php
/**
 * Seeds standalone, hand-written SEO landing pages that target a specific
 * high-volume keyword directly (as opposed to the programmatic
 * /convert/{amount}-{unit}-{ingredient}-to-{unit}/ pages in
 * inc/conversion-routes.php, which cover the long tail). Each entry here
 * is a real WordPress Page assigned a dedicated page-*.php template whose
 * content is written in the template file itself, not post_content —
 * unlike inc/legal-pages.php, these are seeded PUBLISHED, not draft,
 * since the content is complete and ready to go live as-is.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function cupconvert_get_evergreen_pages() {
	return array(
		'how-many-grams-in-a-tablespoon' => array(
			'title'    => 'How Many Grams Are in a Tablespoon?',
			'template' => 'page-tablespoon-grams.php',
		),
	);
}

/**
 * Create any evergreen page above that doesn't already exist (matched by
 * slug). Idempotent — never touches a page that's already there, whether
 * this function created it earlier or the site owner wrote their own.
 */
function cupconvert_seed_evergreen_pages() {
	foreach ( cupconvert_get_evergreen_pages() as $slug => $data ) {
		$existing = get_page_by_path( $slug );
		if ( $existing instanceof WP_Post ) {
			continue;
		}

		$page_id = wp_insert_post( array(
			'post_title'   => $data['title'],
			'post_name'    => $slug,
			'post_content' => '', // Real content lives in the page template itself.
			'post_status'  => 'publish',
			'post_type'    => 'page',
		) );

		if ( $page_id && ! is_wp_error( $page_id ) ) {
			update_post_meta( $page_id, '_wp_page_template', $data['template'] );
		}
	}
}
add_action( 'after_switch_theme', 'cupconvert_seed_evergreen_pages' );

/**
 * Seeds one real WP Page per entry in cupconvert_get_unit_pairs(), all
 * sharing page-unit-pair.php — the pair itself is read at render time from
 * '_cupconvert_pair_key' postmeta, not from a separate template per pair.
 * Idempotent, same pattern as cupconvert_seed_evergreen_pages() above.
 */
function cupconvert_seed_unit_pairs() {
	foreach ( cupconvert_get_unit_pairs() as $slug => $pair ) {
		$existing = get_page_by_path( $slug );
		if ( $existing instanceof WP_Post ) {
			continue;
		}

		$page_id = wp_insert_post( array(
			'post_title'   => $pair['title'],
			'post_name'    => $slug,
			'post_content' => '',
			'post_status'  => 'publish',
			'post_type'    => 'page',
		) );

		if ( $page_id && ! is_wp_error( $page_id ) ) {
			update_post_meta( $page_id, '_wp_page_template', 'page-unit-pair.php' );
			update_post_meta( $page_id, '_cupconvert_pair_key', $slug );
		}
	}
}
add_action( 'after_switch_theme', 'cupconvert_seed_unit_pairs' );
