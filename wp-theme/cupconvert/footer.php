<?php
/**
 * Theme footer. Carries the page links AdSense policy requires:
 * Privacy Policy, Disclaimer, Terms of Service, About Us, Contact Us.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
	<footer class="site-footer">
		<div class="trust-strip">
			<div class="container trust-strip__inner">
				<span class="trust-strip__badge">✓</span>
				<p>
					<?php esc_html_e( 'Ingredient densities are cross-checked against USDA FoodData Central and the King Arthur Baking ingredient weight chart. Ingredients not yet independently verified are clearly labeled on their conversion page.', 'cupconvert' ); ?>
				</p>
			</div>
		</div>
		<div class="container">
			<div class="footer-grid">
				<div class="footer-col">
					<h3><?php bloginfo( 'name' ); ?></h3>
					<p style="color:var(--color-text-muted);font-size:.9rem">
						<?php esc_html_e( 'Free, verified cooking measurement conversions for home cooks and bakers.', 'cupconvert' ); ?>
					</p>
				</div>
				<div class="footer-col">
					<h3><?php esc_html_e( 'Converters', 'cupconvert' ); ?></h3>
					<ul>
						<li><a href="#converter"><?php esc_html_e( 'Grams to Cups', 'cupconvert' ); ?></a></li>
						<li><a href="#converter"><?php esc_html_e( 'ML to OZ', 'cupconvert' ); ?></a></li>
						<li><a href="#converter"><?php esc_html_e( 'Tbsp to Tsp', 'cupconvert' ); ?></a></li>
						<li><a href="#reference"><?php esc_html_e( 'Reference Chart', 'cupconvert' ); ?></a></li>
					</ul>
				</div>
				<div class="footer-col">
					<h3><?php esc_html_e( 'Company', 'cupconvert' ); ?></h3>
					<ul>
						<li><a href="<?php echo esc_url( home_url( '/about-us' ) ); ?>"><?php esc_html_e( 'About Us', 'cupconvert' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/contact-us' ) ); ?>"><?php esc_html_e( 'Contact Us', 'cupconvert' ); ?></a></li>
						<li><a href="#faq"><?php esc_html_e( 'FAQ', 'cupconvert' ); ?></a></li>
					</ul>
				</div>
				<div class="footer-col">
					<h3><?php esc_html_e( 'Legal', 'cupconvert' ); ?></h3>
					<ul>
						<li><a href="<?php echo esc_url( home_url( '/privacy-policy' ) ); ?>"><?php esc_html_e( 'Privacy Policy', 'cupconvert' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/disclaimer' ) ); ?>"><?php esc_html_e( 'Disclaimer', 'cupconvert' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/terms-of-service' ) ); ?>"><?php esc_html_e( 'Terms of Service', 'cupconvert' ); ?></a></li>
					</ul>
				</div>
			</div>
			<div class="footer-bottom">
				&copy; <?php echo esc_html( date_i18n( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All conversions verified against USDA FoodData Central and King Arthur Baking.', 'cupconvert' ); ?>
			</div>
		</div>
	</footer>

	</div><!-- /.app-content -->
</div><!-- /.app-shell -->

<?php wp_footer(); ?>
</body>
</html>
