<?php
/**
 * JSON-LD schema builders: WebSite, FAQPage, BreadcrumbList, and a custom
 * "Conversion" HowTo-style block describing the on-page calculator.
 * Each function returns a PHP array; callers echo it via cupconvert_print_schema().
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Site-wide WebSite schema with a SearchAction, so Google can show a
 * sitelinks search box. Printed once, from header.php.
 */
function cupconvert_schema_website() {
	return array(
		'@context'        => 'https://schema.org',
		'@type'           => 'WebSite',
		'name'            => get_bloginfo( 'name' ),
		'url'             => home_url( '/' ),
		'potentialAction' => array(
			'@type'       => 'SearchAction',
			'target'      => array(
				'@type'       => 'EntryPoint',
				'urlTemplate' => home_url( '/?s={search_term_string}' ),
			),
			'query-input' => 'required name=search_term_string',
		),
	);
}

/**
 * FAQPage schema built from the same $faqs array rendered on screen by
 * template-parts/faq-section.php, so markup and visible text can't drift apart.
 *
 * @param array $faqs Each item: array( 'q' => string, 'a' => string ).
 */
function cupconvert_schema_faq( array $faqs ) {
	$schema = array(
		'@context'   => 'https://schema.org',
		'@type'      => 'FAQPage',
		'mainEntity' => array(),
	);

	foreach ( $faqs as $faq ) {
		$schema['mainEntity'][] = array(
			'@type'          => 'Question',
			'name'           => $faq['q'],
			'acceptedAnswer' => array(
				'@type' => 'Answer',
				'text'  => $faq['a'],
			),
		);
	}

	return $schema;
}

/**
 * Simple BreadcrumbList for non-front pages (legal pages, future ingredient pages).
 *
 * @param array $crumbs Ordered array of array( 'name' => string, 'url' => string|null ).
 *                       A null url marks the current (last) page.
 */
function cupconvert_schema_breadcrumb( array $crumbs ) {
	$schema = array(
		'@context'        => 'https://schema.org',
		'@type'           => 'BreadcrumbList',
		'itemListElement' => array(),
	);

	$position = 1;
	foreach ( $crumbs as $crumb ) {
		$item = array(
			'@type'    => 'ListItem',
			'position' => $position,
			'name'     => $crumb['name'],
		);
		if ( ! empty( $crumb['url'] ) ) {
			$item['item'] = $crumb['url'];
		}
		$schema['itemListElement'][] = $item;
		$position++;
	}

	return $schema;
}

/**
 * SoftwareApplication schema describing the converter tool itself, so AI
 * search / rich results can recognize it as a free utility, not an article.
 */
function cupconvert_schema_conversion_tool() {
	return array(
		'@context'      => 'https://schema.org',
		'@type'         => 'SoftwareApplication',
		'name'          => get_bloginfo( 'name' ) . ' Measurement Converter',
		'applicationCategory' => 'UtilitiesApplication',
		'operatingSystem'     => 'Any (web-based)',
		'offers'        => array(
			'@type'    => 'Offer',
			'price'    => '0',
			'priceCurrency' => 'USD',
		),
		'url'           => home_url( '/' ),
	);
}

/**
 * Echo one schema array as a <script type="application/ld+json"> block.
 */
function cupconvert_print_schema( array $schema ) {
	echo '<script type="application/ld+json">';
	echo wp_json_encode( $schema, JSON_UNESCAPED_SLASHES );
	echo '</script>';
}
