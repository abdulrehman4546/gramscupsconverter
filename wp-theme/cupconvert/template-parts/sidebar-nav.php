<?php
/**
 * App-like left sidebar: brand, quick search, and a categorized tool
 * switcher. Always visible on desktop (CSS); a slide-in drawer on mobile,
 * toggled by assets/js/sidebar.js via #cc-sidebar-open / #cc-sidebar-close.
 *
 * Culinary scope only: every link/preset here is a cooking/baking
 * measurement tool. No finance, currency, loan, or crypto content.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<aside id="cc-sidebar" class="app-sidebar">

	<div class="sidebar-header">
		<a class="site-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">Cup<span>Convert</span></a>
		<button type="button" id="cc-sidebar-close" class="sidebar-close-btn" aria-label="<?php esc_attr_e( 'Close menu', 'cupconvert' ); ?>">&times;</button>
	</div>

	<div class="sidebar-search">
		<label class="visually-hidden" for="cc-sidebar-search"><?php esc_html_e( 'Search ingredients or tools', 'cupconvert' ); ?></label>
		<input type="search" id="cc-sidebar-search" placeholder="<?php esc_attr_e( 'Search ingredients or tools…', 'cupconvert' ); ?>">
	</div>

	<nav class="sidebar-nav" aria-label="<?php esc_attr_e( 'Tool navigation', 'cupconvert' ); ?>">

		<div class="sidebar-group">
			<h3><?php esc_html_e( 'Popular Converters', 'cupconvert' ); ?></h3>
			<ul>
				<li><button type="button" class="sidebar-link" data-preset-from="g" data-preset-to="cup"><?php esc_html_e( 'Grams to Cups', 'cupconvert' ); ?></button></li>
				<li><button type="button" class="sidebar-link" data-preset-from="cup" data-preset-to="g"><?php esc_html_e( 'Cups to Grams', 'cupconvert' ); ?></button></li>
				<li><button type="button" class="sidebar-link" data-preset-from="ml" data-preset-to="cup"><?php esc_html_e( 'ml to Cups', 'cupconvert' ); ?></button></li>
				<li><button type="button" class="sidebar-link" data-preset-from="oz" data-preset-to="g"><?php esc_html_e( 'oz to Grams', 'cupconvert' ); ?></button></li>
				<li><a class="sidebar-link" href="#oven-temp"><?php esc_html_e( 'Oven Temp °C/°F', 'cupconvert' ); ?></a></li>
			</ul>
		</div>

		<div class="sidebar-group">
			<h3><?php esc_html_e( 'Recipe Tools', 'cupconvert' ); ?></h3>
			<ul>
				<li><a class="sidebar-link" href="#recipe-scaler"><?php esc_html_e( 'Recipe Scaler', 'cupconvert' ); ?></a></li>
				<li><a class="sidebar-link" href="#density-compare"><?php esc_html_e( 'Weight vs. Volume Compare', 'cupconvert' ); ?></a></li>
			</ul>
		</div>

		<div class="sidebar-group">
			<h3><?php esc_html_e( 'Reference', 'cupconvert' ); ?></h3>
			<ul>
				<li><a class="sidebar-link" href="#reference"><?php esc_html_e( 'Baking Reference Charts', 'cupconvert' ); ?></a></li>
				<li><a class="sidebar-link" href="#popular"><?php esc_html_e( 'All Ingredient Conversions', 'cupconvert' ); ?></a></li>
				<li><a class="sidebar-link" href="#guide"><?php esc_html_e( 'How to Measure Accurately', 'cupconvert' ); ?></a></li>
			</ul>
		</div>

	</nav>

	<div class="sidebar-footer">
		<button type="button" id="theme-toggle" class="theme-toggle" aria-label="<?php esc_attr_e( 'Toggle dark mode', 'cupconvert' ); ?>">🌙</button>
	</div>

</aside>
