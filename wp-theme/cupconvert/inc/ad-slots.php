<?php
/**
 * CLS-safe AdSense containers: fixed min-height so ad fill never shifts layout,
 * and never rendered close enough to the calculator's inputs/buttons to risk
 * accidental clicks (see the .ad-safe-spacer rule paired with each call).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function cupconvert_ad_slot( $position ) {
	$sizes = array(
		'header'    => 'ad-slot--leaderboard',
		'incontent' => 'ad-slot--incontent',
		'sidebar'   => 'ad-slot--sidebar',
	);
	$class = isset( $sizes[ $position ] ) ? $sizes[ $position ] : 'ad-slot--incontent';

	echo '<div class="ad-slot ' . esc_attr( $class ) . '" aria-hidden="true" data-ad-position="' . esc_attr( $position ) . '">';
	// Real AdSense <script>/<ins> tags go here once a publisher ID is approved.
	// Left as a labeled placeholder so the reserved space is visible during QA.
	echo '<span>Advertisement</span>';
	echo '</div>';
}
