<?php
/**
 * CupConvert theme bootstrap: setup, asset enqueue, includes only.
 * Data lives in inc/ingredients-data.php, schema in inc/seo-schema.php,
 * ad markup in inc/ad-slots.php — this file wires them together.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CUPCONVERT_VERSION', '1.0.0' );
define( 'CUPCONVERT_DIR', get_template_directory() );
define( 'CUPCONVERT_URI', get_template_directory_uri() );

require_once CUPCONVERT_DIR . '/inc/ingredients-data.php';
require_once CUPCONVERT_DIR . '/inc/ingredient-cpt.php';
require_once CUPCONVERT_DIR . '/inc/seo-schema.php';
require_once CUPCONVERT_DIR . '/inc/meta-tags.php';
require_once CUPCONVERT_DIR . '/inc/ad-slots.php';
require_once CUPCONVERT_DIR . '/inc/density-chart.php';
require_once CUPCONVERT_DIR . '/inc/conversion-routes.php';
require_once CUPCONVERT_DIR . '/inc/legal-pages.php';
require_once CUPCONVERT_DIR . '/inc/unit-pairs-data.php';
require_once CUPCONVERT_DIR . '/inc/evergreen-pages.php';

/**
 * The /convert/... rewrite rule only takes effect after a rewrite flush.
 * Doing it once on theme activation means no one has to remember to visit
 * Settings > Permalinks and click Save by hand after deploying this theme.
 */
function cupconvert_flush_rewrites_on_activation() {
	cupconvert_register_routes();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'cupconvert_flush_rewrites_on_activation' );

/**
 * Theme setup: menus, title-tag support, etc.
 */
function cupconvert_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption' ) );

	register_nav_menus(
		array(
			'quick'  => __( 'Quick Conversion Links', 'cupconvert' ),
			'footer' => __( 'Footer Menu', 'cupconvert' ),
		)
	);
}
add_action( 'after_setup_theme', 'cupconvert_setup' );

/**
 * Enqueue styles (tokens first, then layout) and the two JS modules.
 * theme-toggle.js is also inlined early in header.php to set the color
 * mode before first paint — the enqueued copy only wires the click handler.
 */
function cupconvert_assets() {
	$tokens_path  = CUPCONVERT_DIR . '/assets/css/tokens.css';
	$main_path    = CUPCONVERT_DIR . '/assets/css/main.css';
	$toggle_path  = CUPCONVERT_DIR . '/assets/js/theme-toggle.js';
	$conv_path    = CUPCONVERT_DIR . '/assets/js/converter.js';
	$sidebar_path = CUPCONVERT_DIR . '/assets/js/sidebar.js';

	// filemtime() cache-busting: version string changes the instant a file is
	// edited, so browsers/CDNs never serve a stale asset after deploy.
	// Inter: a crisper, more "designed" UI face than the system-font stack —
	// the single biggest lever for a premium feel without touching layout
	// or color. font-display:swap avoids a render-blocking wait.
	wp_enqueue_style( 'cupconvert-font-inter', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap', array(), null );
	wp_enqueue_style( 'cupconvert-tokens', CUPCONVERT_URI . '/assets/css/tokens.css', array( 'cupconvert-font-inter' ), file_exists( $tokens_path ) ? filemtime( $tokens_path ) : CUPCONVERT_VERSION );
	wp_enqueue_style( 'cupconvert-main', CUPCONVERT_URI . '/assets/css/main.css', array( 'cupconvert-tokens' ), file_exists( $main_path ) ? filemtime( $main_path ) : CUPCONVERT_VERSION );

	wp_enqueue_script( 'cupconvert-theme-toggle', CUPCONVERT_URI . '/assets/js/theme-toggle.js', array(), file_exists( $toggle_path ) ? filemtime( $toggle_path ) : CUPCONVERT_VERSION, false );
	wp_enqueue_script( 'cupconvert-sidebar', CUPCONVERT_URI . '/assets/js/sidebar.js', array(), file_exists( $sidebar_path ) ? filemtime( $sidebar_path ) : CUPCONVERT_VERSION, false );

	wp_enqueue_script( 'cupconvert-converter', CUPCONVERT_URI . '/assets/js/converter.js', array(), file_exists( $conv_path ) ? filemtime( $conv_path ) : CUPCONVERT_VERSION, true );
	$methods = array();
	$sources = array();
	foreach ( array_keys( cupconvert_get_ingredient_data() ) as $ingredient_key ) {
		$methods[ $ingredient_key ] = cupconvert_get_measuring_method( $ingredient_key );
		$sources[ $ingredient_key ] = cupconvert_get_ingredient_sources( $ingredient_key );
	}

	wp_localize_script( 'cupconvert-converter', 'cupconvertData', array(
		'ingredients'  => cupconvert_get_ingredient_data(),
		'units'        => cupconvert_get_unit_data(),
		'cupStandards' => cupconvert_get_cup_standards(),
		'methods'      => $methods,
		'sources'      => $sources,
		'convertBase'  => home_url( '/convert/' ),
	) );
}
add_action( 'wp_enqueue_scripts', 'cupconvert_assets' );

/**
 * style.css still has to exist with the theme header WordPress reads from
 * Appearance > Themes, but its own CSS rules are empty — real styles are
 * the two enqueued files above, loaded in parallel instead of via @import.
 */
