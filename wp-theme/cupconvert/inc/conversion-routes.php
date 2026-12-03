<?php
/**
 * Programmatic conversion pages: /convert/100-grams-all-purpose-flour-to-cups/
 * and the equivalent query-string form /convert/?amount=100&from=grams&to=cups&ingredient=all-purpose-flour.
 * Both resolve through this one query var so single-conversion.php only
 * ever has to handle one normalized shape.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CUPCONVERT_ROUTE_VAR', 'cupconvert_route' );

/**
 * Register the query var and the rewrite rules for both URL shapes.
 * 'top' priority so WordPress checks this before its own default rules.
 */
function cupconvert_register_routes() {
	add_rewrite_rule( '^convert/([^/]+)/?$', 'index.php?' . CUPCONVERT_ROUTE_VAR . '=$matches[1]', 'top' );
	add_rewrite_rule( '^convert/?$', 'index.php?' . CUPCONVERT_ROUTE_VAR . '=__query__', 'top' );
}
add_action( 'init', 'cupconvert_register_routes' );

function cupconvert_register_query_vars( $vars ) {
	$vars[] = CUPCONVERT_ROUTE_VAR;
	return $vars;
}
add_filter( 'query_vars', 'cupconvert_register_query_vars' );

/**
 * Resolve the current request into a validated conversion-state array, or
 * false if this isn't a conversion request, or matched the route but is
 * invalid (caller is responsible for telling those two cases apart via
 * cupconvert_is_route_request() if it matters — see pre_get_posts below).
 *
 * Deliberately does NOT run the slug through sanitize_title(): that
 * function rewrites '.' to '-', which would corrupt decimal amounts like
 * "100.5" before they ever reach the regex. The regex in
 * cupconvert_parse_conversion_slug() is itself a strict whitelist
 * (digits, one optional '.', lowercase letters, hyphens, fully anchored),
 * so it is the sanitization step — nothing unsafe can pass it.
 */
function cupconvert_resolve_conversion_state() {
	$route = get_query_var( CUPCONVERT_ROUTE_VAR, '' );

	if ( '' === $route ) {
		return false;
	}

	if ( '__query__' === $route ) {
		if ( ! isset( $_GET['amount'], $_GET['from'], $_GET['to'], $_GET['ingredient'] ) ) {
			return false;
		}

		$amount_raw  = sanitize_text_field( wp_unslash( $_GET['amount'] ) );
		$from_slug   = sanitize_text_field( wp_unslash( $_GET['from'] ) );
		$to_slug     = sanitize_text_field( wp_unslash( $_GET['to'] ) );
		$ingredient  = sanitize_title( wp_unslash( $_GET['ingredient'] ) ); // ingredient keys never contain '.', safe to sanitize_title.

		$slug = sprintf( '%s-%s-%s-to-%s', $amount_raw, $from_slug, $ingredient, $to_slug );
	} else {
		// Comes straight from the rewrite match — not from $_GET, and
		// validated below by a fully-anchored regex. See docblock above
		// for why this is NOT passed through sanitize_title() first.
		$slug = $route;
	}

	return cupconvert_parse_conversion_slug( $slug );
}

/**
 * True if the current request matched our /convert/... rewrite rule at
 * all, regardless of whether the slug it carried turned out to be valid.
 * Lets pre_get_posts tell "not our route" apart from "our route, bad slug".
 */
function cupconvert_is_route_request() {
	return '' !== get_query_var( CUPCONVERT_ROUTE_VAR, '' );
}

/**
 * Load single-conversion.php for any request this route owns. Invalid
 * slugs are left alone here — pre_get_posts already forced a real 404
 * for those, so $template is WordPress's own 404 template by this point.
 */
function cupconvert_template_include( $template ) {
	if ( ! cupconvert_is_route_request() ) {
		return $template;
	}

	if ( false === cupconvert_resolve_conversion_state() ) {
		return $template;
	}

	$found = locate_template( 'single-conversion.php' );
	return $found ? $found : $template;
}
add_filter( 'template_include', 'cupconvert_template_include' );

/**
 * Make the main query match what the route actually is:
 *  - valid /convert/... request  -> treat as a real page, not a 404,
 *    and skip the wasted "latest posts" SQL query WP_Query would
 *    otherwise run for an unrecognized custom query var.
 *  - /convert/... with a slug that FAILS validation -> force a proper
 *    404 (WP_Query::set_404()) instead of silently falling through to
 *    the home/blog listing, which is what an unhandled custom query var
 *    resolves to by default and would otherwise serve a 200 for garbage input.
 *  - anything else (normal pages, archives, search, admin, REST, feeds)
 *    -> untouched, exits on the first line.
 */
function cupconvert_fix_main_query( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( ! cupconvert_is_route_request() ) {
		return;
	}

	if ( false === cupconvert_resolve_conversion_state() ) {
		// $query->set_404() only sets the WP_Query flag. WP::handle_404()
		// (wp-includes/class-wp.php) checks "if ( is_404() ) { return; }"
		// BEFORE it would otherwise call status_header(404) itself — it
		// assumes that whoever already flagged is_404 also already sent
		// the real HTTP status. Pre-setting the flag without sending the
		// header ourselves here means handle_404() sees "already handled"
		// and silently skips status_header(404) entirely, so the response
		// would ship as 200 with the body WordPress's 404 template cascade
		// happens to render. Calling it explicitly closes that gap.
		$query->set_404();
		status_header( 404 );
		nocache_headers();
		return;
	}

	// Deliberately NOT setting is_page/is_singular here: WordPress's own
	// WP::handle_404() forces a 404 for is_page()/is_single() queries that
	// end up with an empty $wp_query->post (which this one always will —
	// there's no real post behind a /convert/ URL), overriding is_404 we
	// set below no matter what. Leaving the query as the default "is_home"
	// shape sidesteps that check entirely; it doesn't require a post to
	// avoid a 404, and single-conversion.php never reads from the loop anyway.
	$query->is_404 = false;
}
add_action( 'pre_get_posts', 'cupconvert_fix_main_query' );

/**
 * Short-circuit the actual SQL for a valid /convert/... request — there is
 * no real WP_Post behind this URL, so there is nothing worth querying the
 * database for. single-conversion.php renders entirely from
 * cupconvert_resolve_conversion_state() + ingredients-data.php, never from
 * the post loop, so an empty result set here is correct, not a bug.
 */
function cupconvert_skip_query_for_route( $posts, $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return $posts;
	}
	if ( ! cupconvert_is_route_request() ) {
		return $posts;
	}
	if ( false === cupconvert_resolve_conversion_state() ) {
		return $posts; // Invalid slug: let the (now 404) query run normally so theme 404 handling behaves as expected.
	}
	return array(); // Valid conversion route: no posts needed, skip the DB round-trip.
}
add_filter( 'posts_pre_query', 'cupconvert_skip_query_for_route', 10, 2 );
