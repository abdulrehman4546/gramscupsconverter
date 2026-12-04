<?php
/**
 * Meta description, canonical URL, Open Graph, and Twitter Card tags.
 *
 * Works standalone (no SEO plugin required) but steps aside cleanly once
 * one is active: if RankMath or Yoast is detected, this file only sets the
 * document title fallback and leaves <meta name="description">/OG/Twitter
 * tags to the plugin, so nothing prints twice.
 *
 * Templates call cupconvert_set_meta() BEFORE get_header() — the same
 * pattern single-conversion.php already uses for its title filter, since
 * everything here has to be in place before wp_head() runs inside header.php.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * WordPress core's own canonical output (rel_canonical(), on wp_head) is
 * inconsistent across this theme's page types: it's a no-op on the default
 * "latest posts" front page, but DOES fire for real WP Pages (our legal
 * and evergreen pages) — printing a canonical there in addition to
 * cupconvert_print_meta_tags()'s own would duplicate the tag. Removing
 * core's version and always printing exactly one ourselves, everywhere,
 * is simpler than trying to special-case around its own special-casing.
 */
remove_action( 'wp_head', 'rel_canonical' );

/**
 * True if a dedicated SEO plugin is active that already handles meta
 * description / Open Graph / Twitter Card output on its own.
 */
function cupconvert_has_seo_plugin() {
	return defined( 'RANK_MATH_VERSION' ) || class_exists( 'WPSEO_Frontend' ) || defined( 'AIOSEO_VERSION' );
}

/**
 * Store this request's meta description, focus keyword, and image for
 * header.php to print. Call before get_header().
 *
 * @param array $args {
 *     @type string $description  Plain-text meta description. Should
 *                                 naturally include the page's focus
 *                                 keyword near the start.
 *     @type string $focus_keyword Primary keyword this page targets.
 *     @type string $image         Absolute URL to an OG/Twitter image.
 *     @type string $canonical     Absolute URL to use as the canonical
 *                                 instead of this request's own URL — used
 *                                 by single-conversion.php to point a
 *                                 non-"round" amount at its nearest round
 *                                 sibling, consolidating ranking signals
 *                                 instead of letting every possible amount
 *                                 compete as its own thin duplicate page.
 *     @type bool   $noindex      True to print a noindex,follow robots
 *                                 meta tag — used for the same non-round
 *                                 amounts, so they stay crawlable (follow)
 *                                 for internal link equity but never get
 *                                 indexed as a near-duplicate of the
 *                                 canonical page they point to. This is
 *                                 exactly the "duplicate-content cluster"
 *                                 pattern that got financespots flagged in
 *                                 an AdSense low-value-content review —
 *                                 built in here from the start instead of
 *                                 fixed after the fact.
 * }
 */
function cupconvert_set_meta( array $args ) {
	global $cupconvert_meta;
	$cupconvert_meta = wp_parse_args( $args, array(
		'description'   => '',
		'focus_keyword' => '',
		'image'         => '',
		'canonical'     => '',
		'noindex'       => false,
	) );

	// Also feed RankMath's and Yoast's own filters, so if either is active
	// later this same call site still controls the description shown —
	// no template needs to know which SEO plugin (if any) is running.
	add_filter( 'rank_math/frontend/description', function () use ( $args ) {
		return isset( $args['description'] ) ? $args['description'] : '';
	} );
	add_filter( 'wpseo_metadesc', function () use ( $args ) {
		return isset( $args['description'] ) ? $args['description'] : '';
	} );
}

function cupconvert_get_meta() {
	global $cupconvert_meta;
	return is_array( $cupconvert_meta ) ? $cupconvert_meta : array( 'description' => '', 'focus_keyword' => '', 'image' => '' );
}

/**
 * Print <meta name="description">, canonical link, keywords, and Open
 * Graph / Twitter Card tags. Called from header.php inside <head>, after
 * any template's cupconvert_set_meta() call has already run.
 */
function cupconvert_print_meta_tags() {
	$meta = cupconvert_get_meta();

	// Two different approaches were tried and failed here before this one —
	// worth keeping the history so neither gets re-introduced by accident:
	//
	// 1. home_url() + $_SERVER['REQUEST_URI'] directly: on a subdirectory
	//    install, REQUEST_URI already includes the subdirectory, so
	//    appending it to home_url() (which also includes it) doubled it
	//    (".../cupconvert-test/cupconvert-test/...").
	// 2. wp_get_canonical_url(): WP core's own builder, but unreliable for
	//    this theme's page types — on the default "latest posts" front
	//    page it returned the first post in the loop ("hello-world") as
	//    the canonical for the HOMEPAGE, and on our virtual /convert/
	//    pages (deliberately left as the default "is_home" query shape —
	//    see inc/conversion-routes.php — to dodge an unrelated
	//    WP::handle_404() bug) it returned the homepage's own URL as the
	//    canonical for every single conversion page, which would have
	//    told Google none of them are worth indexing separately.
	//
	// Reconstructing the current URL directly sidesteps both: the host
	// and scheme come from the trusted, admin-configured home_url() (never
	// from the request's Host header), and only the PATH comes from
	// $_SERVER['REQUEST_URI'] — which, used alone like this, needs no
	// subdirectory math and carries no query-type assumptions.
	$home_parts = wp_parse_url( home_url() );
	$scheme     = isset( $home_parts['scheme'] ) ? $home_parts['scheme'] : 'https';
	$host       = isset( $home_parts['host'] ) ? $home_parts['host'] : wp_parse_url( site_url(), PHP_URL_HOST );
	$path       = isset( $_SERVER['REQUEST_URI'] ) ? strtok( wp_unslash( $_SERVER['REQUEST_URI'] ), '?' ) : '/';
	$url        = $scheme . '://' . $host . $path;

	// A template can override which URL this page claims as canonical
	// (see cupconvert_set_meta()'s $canonical doc above) — otherwise it's
	// always this exact request's own URL, as before.
	$canonical_url = $meta['canonical'] ? $meta['canonical'] : $url;
	echo '<link rel="canonical" href="' . esc_url( $canonical_url ) . '">' . "\n";

	if ( ! empty( $meta['noindex'] ) ) {
		echo '<meta name="robots" content="noindex,follow">' . "\n";
	}

	if ( cupconvert_has_seo_plugin() ) {
		return; // Plugin owns description/OG/Twitter from here.
	}

	$description = $meta['description'];
	if ( '' === $description ) {
		$description = get_bloginfo( 'description' );
	}

	if ( $description ) {
		echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
	}
	if ( $meta['focus_keyword'] ) {
		echo '<meta name="keywords" content="' . esc_attr( $meta['focus_keyword'] ) . '">' . "\n";
	}

	$title = wp_get_document_title();
	echo '<meta property="og:type" content="website">' . "\n";
	echo '<meta property="og:site_name" content="' . esc_attr( get_bloginfo( 'name' ) ) . '">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
	echo '<meta property="og:url" content="' . esc_url( $url ) . '">' . "\n";
	if ( $description ) {
		echo '<meta property="og:description" content="' . esc_attr( $description ) . '">' . "\n";
	}
	if ( $meta['image'] ) {
		echo '<meta property="og:image" content="' . esc_url( $meta['image'] ) . '">' . "\n";
	}

	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	echo '<meta name="twitter:title" content="' . esc_attr( $title ) . '">' . "\n";
	if ( $description ) {
		echo '<meta name="twitter:description" content="' . esc_attr( $description ) . '">' . "\n";
	}
	if ( $meta['image'] ) {
		echo '<meta name="twitter:image" content="' . esc_url( $meta['image'] ) . '">' . "\n";
	}
}
