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
 * false if this isn't a conversion request (lets callers bail out early).
 * Supports both the slug route and ?amount=&from=&to=&ingredient=.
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
		$slug = cupconvert_build_conversion_slug(
			sanitize_text_field( wp_unslash( $_GET['amount'] ) ),
			cupconvert_unit_slug_to_code( sanitize_text_field( wp_unslash( $_GET['from'] ) ) ) ?: sanitize_text_field( wp_unslash( $_GET['from'] ) ),
			sanitize_title( wp_unslash( $_GET['ingredient'] ) ),
			cupconvert_unit_slug_to_code( sanitize_text_field( wp_unslash( $_GET['to'] ) ) ) ?: sanitize_text_field( wp_unslash( $_GET['to'] ) )
		);
	} else {
		$slug = sanitize_title( $route );
	}

	return cupconvert_parse_conversion_slug( $slug );
}

/**
 * Load single-conversion.php for any request this route owns, and mark
 * the main query as a legitimate 200 (not a 404) once we know the slug
 * parses to a real, valid conversion.
 */
function cupconvert_template_include( $template ) {
	if ( '' === get_query_var( CUPCONVERT_ROUTE_VAR, '' ) ) {
		return $template;
	}

	$state = cupconvert_resolve_conversion_state();
	if ( false === $state ) {
		return $template; // Falls through to WordPress's normal 404 handling.
	}

	$found = locate_template( 'single-conversion.php' );
	return $found ? $found : $template;
}
add_filter( 'template_include', 'cupconvert_template_include' );

/**
 * Prevent WordPress from 404-ing a valid /convert/... request before our
 * template has a chance to run (it checks the main query's is_404()).
 */
function cupconvert_fix_main_query( $query ) {
	if ( ! $query->is_main_query() ) {
		return;
	}
	if ( '' === $query->get( CUPCONVERT_ROUTE_VAR, '' ) ) {
		return;
	}
	if ( false !== cupconvert_resolve_conversion_state() ) {
		$query->is_404 = false;
		$query->is_page = true;
	}
}
add_action( 'pre_get_posts', 'cupconvert_fix_main_query' );
