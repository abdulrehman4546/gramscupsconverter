<?php
/**
 * Theme header: bootstraps the app-shell (sidebar + main content column).
 * The shell's opening markup lives here; footer.php closes it. Every
 * template (front-page.php, single-conversion.php, page-legal.php) keeps
 * its own <main id="main">...</main> exactly as before — only the wrapper
 * divs around that <main> changed, not the templates themselves.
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
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,600;1,9..144,500&display=swap" rel="stylesheet">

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

<div class="app-shell">

	<div class="app-sidebar-overlay" id="cc-sidebar-overlay" hidden></div>

	<?php get_template_part( 'template-parts/sidebar-nav' ); ?>

	<div class="app-content">

		<div class="app-topbar">
			<button type="button" id="cc-sidebar-open" class="sidebar-open-btn" aria-label="<?php esc_attr_e( 'Open menu', 'cupconvert' ); ?>" aria-expanded="false" aria-controls="cc-sidebar">
				<span></span><span></span><span></span>
			</button>
			<a class="site-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">Cup<span>Convert</span></a>
		</div>

		<?php cupconvert_print_schema( cupconvert_schema_website() ); ?>
