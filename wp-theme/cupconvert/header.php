<?php
/**
 * Theme header.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="preconnect" href="https://fonts.googleapis.com">

	<script>
	/* Inline, blocking, runs before first paint — sets data-theme from
	   localStorage so there is no light-flash before dark mode applies.
	   assets/js/theme-toggle.js only wires the click handler after this. */
	(function(){
		try {
			var t = localStorage.getItem('cc-theme');
			if ( t === 'dark' ) {
				document.documentElement.setAttribute('data-theme', 'dark');
			}
		} catch (e) {}
	})();
	</script>

	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">
	<div class="container site-header__inner">
		<a class="site-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			Cup<span>Convert</span>
		</a>

		<form class="site-search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<label class="visually-hidden" for="cc-search"><?php esc_html_e( 'Search conversions', 'cupconvert' ); ?></label>
			<input id="cc-search" type="search" name="s" placeholder="<?php esc_attr_e( 'e.g. 250 grams flour to cups', 'cupconvert' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>">
		</form>

		<nav class="quick-nav" aria-label="<?php esc_attr_e( 'Quick conversions', 'cupconvert' ); ?>">
			<?php
			if ( has_nav_menu( 'quick' ) ) {
				wp_nav_menu( array( 'theme_location' => 'quick', 'container' => false, 'depth' => 1 ) );
			} else {
				?>
				<a href="#converter">Grams ↔ Cups</a>
				<a href="#reference">Reference Chart</a>
				<a href="#faq">FAQ</a>
				<?php
			}
			?>
		</nav>

		<button type="button" id="theme-toggle" class="theme-toggle" aria-label="<?php esc_attr_e( 'Toggle dark mode', 'cupconvert' ); ?>">🌙</button>
	</div>
</header>

<?php cupconvert_print_schema( cupconvert_schema_website() ); ?>
