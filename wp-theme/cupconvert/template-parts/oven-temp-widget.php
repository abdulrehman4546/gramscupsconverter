<?php
/**
 * Small, self-contained °C/°F oven temperature converter. Not part of the
 * ingredient-density system — a plain linear formula (°F = °C × 9/5 + 32),
 * handled by its own small block in assets/js/converter.js.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="section container" id="oven-temp">
	<div class="oven-temp-widget">
		<h2><?php esc_html_e( 'Oven Temperature Converter', 'cupconvert' ); ?></h2>
		<p style="color:var(--color-text-muted);margin-top:-8px">
			<?php esc_html_e( 'Quick °C ↔ °F conversion for oven temperatures and recipe instructions.', 'cupconvert' ); ?>
		</p>
		<div class="oven-temp-grid">
			<div class="field">
				<label for="cc-oven-c"><?php esc_html_e( 'Celsius (°C)', 'cupconvert' ); ?></label>
				<input type="number" id="cc-oven-c" inputmode="decimal" value="180" step="any">
			</div>
			<button type="button" class="swap-btn" id="cc-oven-swap" aria-label="<?php esc_attr_e( 'Swap temperature direction', 'cupconvert' ); ?>">⇄</button>
			<div class="field">
				<label for="cc-oven-f"><?php esc_html_e( 'Fahrenheit (°F)', 'cupconvert' ); ?></label>
				<input type="number" id="cc-oven-f" inputmode="decimal" value="356" step="any">
			</div>
		</div>
	</div>
</section>
