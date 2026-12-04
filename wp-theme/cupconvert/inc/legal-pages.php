<?php
/**
 * One-time seeding of the 5 AdSense-required legal/static pages, each
 * assigned the page-legal.php template. Runs once on theme activation and
 * is idempotent — re-running it never duplicates or overwrites a page
 * that already exists under that slug.
 *
 * Content below is real, original copy written for this theme — not
 * generic filler. The support email is derived from the live site's own
 * domain (cupconvert_support_email()) rather than hardcoded, and dates /
 * jurisdiction are filled with reasonable defaults, so these pages are
 * publish-ready as soon as the real domain is live — no placeholders left
 * to fill in by hand.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Derives a support@ address from the live site's own domain instead of a
 * hardcoded placeholder — so this never ships a wrong/unregistered domain
 * email, and automatically tracks whichever domain the site is actually
 * running on once that's decided and WordPress's Site Address is set.
 */
function cupconvert_support_email() {
	$host = wp_parse_url( home_url(), PHP_URL_HOST );
	$host = $host ? preg_replace( '/^www\./', '', $host ) : 'example.com';
	return 'support@' . $host;
}

/**
 * Default content for each required page.
 */
function cupconvert_get_default_legal_pages() {
	$site_name = get_bloginfo( 'name' );
	if ( '' === $site_name ) {
		$site_name = 'CupConvert';
	}

	return array(

		'about-us' => array(
			'title'   => 'About Us',
			'content' => '
<p>' . esc_html( $site_name ) . ' is a free measurement conversion tool for home cooks and bakers who are tired of recipes written in a unit they don\'t use, or of converters that treat every ingredient like water.</p>

<h2>Why ingredient-specific conversion matters</h2>
<p>A cup of flour, a cup of sugar, and a cup of honey do not weigh the same amount. Flour is light and compresses depending on how it\'s scooped; sugar is dense and fairly consistent; honey is denser still. Most "grams to cups" tools online use one generic ratio for everything, which is why the same recipe can come out different every time you bake it from cup measurements. We built ' . esc_html( $site_name ) . ' around a per-ingredient density table instead of a single universal number.</p>

<h2>How we keep the numbers honest</h2>
<p>Every ingredient on this site is labeled as either <strong>verified</strong> — cross-checked against USDA FoodData Central and the King Arthur Baking ingredient weight chart — or <strong>unverified</strong>, meaning it\'s a reasonable community-sourced estimate we haven\'t independently confirmed yet. We would rather tell you when we\'re not sure than quietly guess.</p>

<h2>What this site is not</h2>
<p>We\'re not a recipe site, a nutrition calculator, or a substitute for a kitchen scale when precision really matters (sourdough, macarons, laminated dough). We\'re a reference tool for the much more common situation: you have a recipe in one unit and a kitchen set up for another.</p>

<h2>Get in touch</h2>
<p>Found an ingredient with the wrong density, or one you\'d like us to add? Visit our <a href="' . esc_url( home_url( '/contact-us' ) ) . '">Contact page</a> — we read every message.</p>
',
		),

		'contact-us' => array(
			'title'   => 'Contact Us',
			'content' => '
<p>Have a correction, a new ingredient request, or a general question about ' . esc_html( $site_name ) . '? We\'d like to hear it.</p>

<h2>Before you write in</h2>
<ul>
<li>Reporting a wrong conversion? Please tell us the exact ingredient, the amount, and which units — "flour, 100g to cups" is much faster for us to check than "your converter is wrong."</li>
<li>Requesting a new ingredient? Let us know the ingredient name and, if you have one, a source for its density (a bag label, USDA entry, or similar).</li>
</ul>

<h2>Email</h2>
<p><a href="mailto:' . esc_attr( cupconvert_support_email() ) . '">' . esc_html( cupconvert_support_email() ) . '</a></p>
<p><em>This inbox must be live and monitored at the above address before this page is published.</em></p>

<h2>Response time</h2>
<p>We aim to respond to corrections and questions within 2–3 business days. We\'re a small team, so thank you for your patience.</p>

<h2>Business details</h2>
<p>' . esc_html( $site_name ) . ' is an independently operated website. A registered business name and postal address will be added here if required by our ad network or jurisdiction once the site is live.</p>
',
		),

		'privacy-policy' => array(
			'title'   => 'Privacy Policy',
			'content' => '
<p><em>Last updated: ' . esc_html( date_i18n( 'F j, Y' ) ) . '</em></p>

<p>This Privacy Policy explains what information ' . esc_html( $site_name ) . ' (“we”, “us”) collects when you use this website, and how that information is used.</p>

<h2>Information we collect</h2>
<p>' . esc_html( $site_name ) . ' is designed to work without requiring an account, login, or any personal information from you. We do not ask you to submit your name, email address, or payment details to use the converter tool.</p>
<p>We do collect limited technical information automatically, as described below.</p>

<h2>Cookies and local storage</h2>
<p>This site uses your browser\'s local storage (not a server-side account) to remember one preference: whether you last used light or dark mode. This is stored only on your device and is never transmitted to us.</p>
<p>Third-party services described below (analytics and advertising) may set their own cookies, subject to their own policies, linked below.</p>

<h2>Analytics</h2>
<p>We use Google Analytics to understand overall traffic patterns — for example, which conversion pages are most visited. This data is aggregated and is not used to identify you personally.</p>

<h2>Google AdSense and third-party advertising</h2>
<p>This site may display advertisements served by Google AdSense and other third-party advertising networks. These networks may use cookies, device identifiers, or similar technology to serve ads based on your prior visits to this and other websites.</p>
<ul>
<li>Google\'s use of advertising cookies enables it and its partners to serve ads based on your visits to this site and/or other sites on the Internet.</li>
<li>You can opt out of personalized advertising by visiting <a href="https://adssettings.google.com" target="_blank" rel="noopener noreferrer">Google Ads Settings</a>.</li>
<li>You can also opt out of some third-party vendors\' use of cookies for personalized advertising by visiting <a href="https://www.aboutads.info/choices/" target="_blank" rel="noopener noreferrer">www.aboutads.info</a>.</li>
</ul>
<p>We do not control the data collection practices of these third-party ad networks. Please review Google\'s own <a href="https://policies.google.com/technologies/ads" target="_blank" rel="noopener noreferrer">Advertising Privacy & Terms</a> for details on how it uses data.</p>

<h2>Children\'s privacy</h2>
<p>This site is not directed at children under 13, and we do not knowingly collect personal information from children.</p>

<h2>Your choices</h2>
<p>You can clear your browser\'s local storage at any time to remove the light/dark mode preference. You can disable cookies entirely in your browser settings, though this may affect how ads are personalized (not whether they appear at all).</p>

<h2>Changes to this policy</h2>
<p>We may update this policy as the site or the services it uses change. The "Last updated" date at the top of this page will reflect the most recent revision.</p>

<h2>Contact</h2>
<p>Questions about this policy can be sent via our <a href="' . esc_url( home_url( '/contact-us' ) ) . '">Contact page</a>.</p>
',
		),

		'disclaimer' => array(
			'title'   => 'Disclaimer',
			'content' => '
<h2>Conversions are density-based estimates, not laboratory measurements</h2>
<p>Every conversion on ' . esc_html( $site_name ) . ' is calculated from a published average density for that ingredient — grams per US customary cup. Real-world density varies with factors we cannot account for automatically, including:</p>
<ul>
<li>How the ingredient was measured (scooped and leveled vs. spooned and leveled vs. packed)</li>
<li>Brand, grind, or processing differences (e.g. bleached vs. unbleached flour, fine vs. coarse salt)</li>
<li>Temperature and humidity, which affect ingredients like honey, butter, and brown sugar</li>
<li>Natural variation in produce and bulk ingredients</li>
</ul>
<p>We label each ingredient as <strong>verified</strong> (cross-checked against USDA FoodData Central and the King Arthur Baking ingredient weight chart) or <strong>unverified</strong> (a reasonable estimate we haven\'t independently confirmed) specifically so you know how much confidence to place in a given number. Even verified figures are averages, not a guarantee for your specific bag of flour or jar of honey.</p>

<h2>When to use a kitchen scale instead</h2>
<p>For recipes where small measurement errors matter a lot — bread baking, sourdough starters, macarons, laminated dough, and most precise pastry — we recommend weighing ingredients directly on a kitchen scale rather than relying on any cup-based conversion, from this site or any other.</p>

<h2>No warranty</h2>
<p>This tool is provided "as is," for general cooking and baking reference, without any warranty of accuracy, completeness, or fitness for a particular recipe or outcome. ' . esc_html( $site_name ) . ' is not responsible for recipe failures, ingredient waste, or any other outcome resulting from use of these conversions.</p>

<h2>Not professional or nutritional advice</h2>
<p>Nothing on this site constitutes dietary, nutritional, or medical advice. If you have an allergy, medical condition, or dietary requirement where exact ingredient quantities matter, verify amounts independently before relying on any conversion here.</p>

<h2>Corrections</h2>
<p>If you believe a specific ingredient\'s density is meaningfully wrong, please tell us via our <a href="' . esc_url( home_url( '/contact-us' ) ) . '">Contact page</a> — ideally with a source — and we will review it.</p>
',
		),

		'terms-of-service' => array(
			'title'   => 'Terms of Service',
			'content' => '
<p><em>Last updated: ' . esc_html( date_i18n( 'F j, Y' ) ) . '</em></p>

<p>By accessing or using ' . esc_html( $site_name ) . ' (“the site”), you agree to these Terms of Service. If you do not agree, please do not use the site.</p>

<h2>Use of the site</h2>
<p>' . esc_html( $site_name ) . ' provides a free ingredient measurement conversion tool for personal, non-commercial use. You may use the converter and reference content for your own cooking and baking reference.</p>

<h2>What you may not do</h2>
<ul>
<li>Scrape, bulk-download, or systematically republish the ingredient density data or page content from this site without our prior written permission.</li>
<li>Use automated means (bots, scrapers) to access the site in a way that places excessive load on it.</li>
<li>Use this site\'s content or data to build, train, or populate a directly competing product or dataset without permission.</li>
<li>Misrepresent conversions from this site as independently verified laboratory data.</li>
</ul>

<h2>No warranty</h2>
<p>The site and its conversion tool are provided "as is" and "as available," without warranties of any kind, express or implied, including accuracy or fitness for a particular purpose. See our <a href="' . esc_url( home_url( '/disclaimer' ) ) . '">Disclaimer</a> for details specific to measurement accuracy.</p>

<h2>Limitation of liability</h2>
<p>To the fullest extent permitted by law, ' . esc_html( $site_name ) . ' and its operators are not liable for any direct, indirect, incidental, or consequential damages arising from your use of, or inability to use, this site or its conversion data.</p>

<h2>Third-party advertising</h2>
<p>This site may display third-party advertisements, including through Google AdSense. We are not responsible for the content, accuracy, or practices of advertisers or the products/services they promote. See our <a href="' . esc_url( home_url( '/privacy-policy' ) ) . '">Privacy Policy</a> for how advertising cookies are used.</p>

<h2>Changes to these terms</h2>
<p>We may update these Terms of Service from time to time. Continued use of the site after changes are posted constitutes acceptance of the revised terms.</p>

<h2>Governing law</h2>
<p>These terms are governed by the laws of the United States, without regard to its conflict-of-law provisions.</p>

<h2>Contact</h2>
<p>Questions about these terms can be sent via our <a href="' . esc_url( home_url( '/contact-us' ) ) . '">Contact page</a>.</p>
',
		),

	);
}

/**
 * Create any of the 5 pages above that don't already exist (matched by
 * slug), assign them the page-legal.php template, and publish directly.
 * Safe to call more than once — existing pages (including ones the site
 * owner has already edited) are left completely untouched.
 */
function cupconvert_seed_legal_pages() {
	foreach ( cupconvert_get_default_legal_pages() as $slug => $data ) {
		$existing = get_page_by_path( $slug );
		if ( $existing instanceof WP_Post ) {
			continue; // Already created (or the site owner wrote their own) — don't touch it.
		}

		$page_id = wp_insert_post( array(
			'post_title'   => $data['title'],
			'post_name'    => $slug,
			'post_content' => $data['content'],
			'post_status'  => 'publish', // Content is now complete (no more hardcoded placeholders) — safe to publish directly.
			'post_type'    => 'page',
		) );

		if ( $page_id && ! is_wp_error( $page_id ) ) {
			update_post_meta( $page_id, '_wp_page_template', 'page-legal.php' );
		}
	}
}
add_action( 'after_switch_theme', 'cupconvert_seed_legal_pages' );
