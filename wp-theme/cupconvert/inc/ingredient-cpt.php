<?php
/**
 * Makes ingredient data (density, category, verified status, note, sources)
 * editable from wp-admin instead of hardcoded in a PHP file — the site
 * owner can correct a density or add a new ingredient without touching
 * code. The /convert/ and unit-pair pages stay fully dynamic/programmatic;
 * only the underlying DATA moves into the database, as a 'cc_ingredient'
 * custom post type. cupconvert_get_ingredient_data() (called throughout the
 * theme) keeps its exact original signature and return shape, so no other
 * file needs to change.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function cupconvert_register_ingredient_cpt() {
	register_post_type( 'cc_ingredient', array(
		'label'        => __( 'Ingredients', 'cupconvert' ),
		'labels'       => array(
			'name'          => __( 'Ingredients', 'cupconvert' ),
			'singular_name' => __( 'Ingredient', 'cupconvert' ),
			'add_new_item'  => __( 'Add New Ingredient', 'cupconvert' ),
			'edit_item'     => __( 'Edit Ingredient', 'cupconvert' ),
		),
		'public'       => false,
		'show_ui'      => true,
		'show_in_menu' => true,
		'menu_icon'    => 'dashicons-carrot',
		'supports'     => array( 'title' ),
		'capability_type' => 'post',
	) );
}
add_action( 'init', 'cupconvert_register_ingredient_cpt' );

/**
 * Meta box: all the editable fields for one ingredient. The post title is
 * the display label (e.g. "All-Purpose Flour"); the post slug (auto-derived
 * from the title) is the ingredient key used throughout the site and in
 * /convert/ URLs — changing a slug after publishing breaks any existing
 * links to that ingredient's conversion pages, so the slug field is shown
 * but flagged with a warning rather than hidden.
 */
function cupconvert_ingredient_meta_box() {
	add_meta_box(
		'cupconvert_ingredient_fields',
		__( 'Ingredient Details', 'cupconvert' ),
		'cupconvert_render_ingredient_meta_box',
		'cc_ingredient',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'cupconvert_ingredient_meta_box' );

function cupconvert_render_ingredient_meta_box( $post ) {
	wp_nonce_field( 'cupconvert_save_ingredient', 'cupconvert_ingredient_nonce' );

	$emoji         = get_post_meta( $post->ID, '_cc_emoji', true );
	$grams_per_cup = get_post_meta( $post->ID, '_cc_grams_per_cup', true );
	$verified      = get_post_meta( $post->ID, '_cc_verified', true );
	$category      = get_post_meta( $post->ID, '_cc_category', true );
	$note          = get_post_meta( $post->ID, '_cc_note', true );
	$sources       = get_post_meta( $post->ID, '_cc_sources', true );
	$sources       = is_array( $sources ) ? $sources : array();

	$categories     = cupconvert_get_categories();
	unset( $categories['all'] );
	$all_sources    = cupconvert_get_sources();
	?>
	<p>
		<strong><?php esc_html_e( 'URL slug:', 'cupconvert' ); ?></strong>
		<code><?php echo esc_html( $post->post_name ); ?></code>
		— <?php esc_html_e( 'auto-generated from the title above. Changing the title after publishing changes every /convert/ URL for this ingredient — avoid renaming a published ingredient unless you also plan to redirect its old links.', 'cupconvert' ); ?>
	</p>
	<table class="form-table">
		<tr>
			<th><label for="cc_emoji"><?php esc_html_e( 'Emoji', 'cupconvert' ); ?></label></th>
			<td><input type="text" id="cc_emoji" name="cc_emoji" value="<?php echo esc_attr( $emoji ); ?>" maxlength="4" style="width:60px;font-size:1.3em;"></td>
		</tr>
		<tr>
			<th><label for="cc_grams_per_cup"><?php esc_html_e( 'Grams per US cup', 'cupconvert' ); ?></label></th>
			<td><input type="number" step="0.1" id="cc_grams_per_cup" name="cc_grams_per_cup" value="<?php echo esc_attr( $grams_per_cup ); ?>" required></td>
		</tr>
		<tr>
			<th><label for="cc_category"><?php esc_html_e( 'Category', 'cupconvert' ); ?></label></th>
			<td>
				<select id="cc_category" name="cc_category">
					<?php foreach ( $categories as $key => $label ) : ?>
						<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $category, $key ); ?>><?php echo esc_html( $label ); ?></option>
					<?php endforeach; ?>
				</select>
			</td>
		</tr>
		<tr>
			<th><?php esc_html_e( 'Verified', 'cupconvert' ); ?></th>
			<td>
				<label><input type="checkbox" name="cc_verified" value="1" <?php checked( $verified, '1' ); ?>> <?php esc_html_e( 'Cross-checked against a real source (check the box(es) below)', 'cupconvert' ); ?></label>
			</td>
		</tr>
		<tr>
			<th><?php esc_html_e( 'Sources', 'cupconvert' ); ?></th>
			<td>
				<?php foreach ( $all_sources as $key => $src ) : ?>
					<?php if ( 'none' === $key ) continue; ?>
					<label style="display:block;margin-bottom:4px;">
						<input type="checkbox" name="cc_sources[]" value="<?php echo esc_attr( $key ); ?>" <?php checked( in_array( $key, $sources, true ) ); ?>>
						<?php echo esc_html( $src['label'] ); ?>
					</label>
				<?php endforeach; ?>
			</td>
		</tr>
		<tr>
			<th><label for="cc_note"><?php esc_html_e( 'Measuring note', 'cupconvert' ); ?></label></th>
			<td><textarea id="cc_note" name="cc_note" rows="2" style="width:100%;max-width:600px;"><?php echo esc_textarea( $note ); ?></textarea></td>
		</tr>
	</table>
	<?php
}

function cupconvert_save_ingredient_meta( $post_id ) {
	if ( ! isset( $_POST['cupconvert_ingredient_nonce'] ) || ! wp_verify_nonce( $_POST['cupconvert_ingredient_nonce'], 'cupconvert_save_ingredient' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( 'cc_ingredient' !== get_post_type( $post_id ) ) {
		return;
	}

	update_post_meta( $post_id, '_cc_emoji', sanitize_text_field( wp_unslash( $_POST['cc_emoji'] ?? '' ) ) );
	update_post_meta( $post_id, '_cc_grams_per_cup', (float) ( $_POST['cc_grams_per_cup'] ?? 0 ) );
	update_post_meta( $post_id, '_cc_category', sanitize_key( $_POST['cc_category'] ?? '' ) );
	update_post_meta( $post_id, '_cc_verified', isset( $_POST['cc_verified'] ) ? '1' : '' );
	update_post_meta( $post_id, '_cc_note', sanitize_textarea_field( wp_unslash( $_POST['cc_note'] ?? '' ) ) );

	$sources = isset( $_POST['cc_sources'] ) && is_array( $_POST['cc_sources'] )
		? array_map( 'sanitize_key', wp_unslash( $_POST['cc_sources'] ) )
		: array();
	update_post_meta( $post_id, '_cc_sources', $sources );

	cupconvert_clear_ingredient_cache();
}
add_action( 'save_post', 'cupconvert_save_ingredient_meta' );

/**
 * Admin list columns so the site owner can scan densities/categories
 * without opening each ingredient.
 */
function cupconvert_ingredient_admin_columns( $columns ) {
	$columns['cc_category']      = __( 'Category', 'cupconvert' );
	$columns['cc_grams_per_cup'] = __( 'g / cup', 'cupconvert' );
	$columns['cc_verified']      = __( 'Verified', 'cupconvert' );
	return $columns;
}
add_filter( 'manage_cc_ingredient_posts_columns', 'cupconvert_ingredient_admin_columns' );

function cupconvert_ingredient_admin_column_content( $column, $post_id ) {
	switch ( $column ) {
		case 'cc_category':
			$categories = cupconvert_get_categories();
			$cat = get_post_meta( $post_id, '_cc_category', true );
			echo esc_html( isset( $categories[ $cat ] ) ? $categories[ $cat ] : $cat );
			break;
		case 'cc_grams_per_cup':
			echo esc_html( get_post_meta( $post_id, '_cc_grams_per_cup', true ) );
			break;
		case 'cc_verified':
			echo get_post_meta( $post_id, '_cc_verified', true ) ? '✅' : '—';
			break;
	}
}
add_action( 'manage_cc_ingredient_posts_custom_column', 'cupconvert_ingredient_admin_column_content', 10, 2 );

/**
 * The live, dynamic replacement for the old hardcoded array. Reads every
 * published 'cc_ingredient' post and reshapes it into the exact same
 * {key => {label, emoji, grams_per_cup, verified, category, source, note}}
 * structure cupconvert_get_default_ingredients() used to return directly —
 * every other file in the theme calls this function and needs no changes.
 * Cached for the request (and briefly via transient) since this runs on
 * nearly every page load.
 */
function cupconvert_get_ingredient_data() {
	static $cache = null;
	if ( null !== $cache ) {
		return $cache;
	}

	$transient_key = 'cupconvert_ingredients_v1';
	$cached = get_transient( $transient_key );
	if ( false !== $cached ) {
		$cache = $cached;
		return $cache;
	}

	$posts = get_posts( array(
		'post_type'      => 'cc_ingredient',
		'post_status'    => 'publish',
		'numberposts'    => -1,
		'orderby'        => 'title',
		'order'          => 'ASC',
	) );

	$data = array();
	foreach ( $posts as $post ) {
		$sources = get_post_meta( $post->ID, '_cc_sources', true );
		$data[ $post->post_name ] = array(
			'label'         => $post->post_title,
			'emoji'         => get_post_meta( $post->ID, '_cc_emoji', true ),
			'grams_per_cup' => (float) get_post_meta( $post->ID, '_cc_grams_per_cup', true ),
			'verified'      => (bool) get_post_meta( $post->ID, '_cc_verified', true ),
			'category'      => get_post_meta( $post->ID, '_cc_category', true ),
			'source'        => is_array( $sources ) && ! empty( $sources ) ? $sources : array( 'none' ),
			'note'          => get_post_meta( $post->ID, '_cc_note', true ),
		);
	}

	set_transient( $transient_key, $data, HOUR_IN_SECONDS );
	$cache = $data;
	return $cache;
}

function cupconvert_clear_ingredient_cache() {
	delete_transient( 'cupconvert_ingredients_v1' );
}
add_action( 'save_post_cc_ingredient', 'cupconvert_clear_ingredient_cache' );
add_action( 'deleted_post', 'cupconvert_clear_ingredient_cache' );

/**
 * One-time migration: if no cc_ingredient posts exist yet (fresh install),
 * seed all 58 from cupconvert_get_default_ingredients() so the site has
 * real content from day one. Never runs again once at least one exists —
 * safe to re-activate the theme without duplicating or resetting edits.
 */
function cupconvert_seed_ingredient_cpts() {
	$existing = get_posts( array( 'post_type' => 'cc_ingredient', 'numberposts' => 1, 'post_status' => 'any' ) );
	if ( ! empty( $existing ) ) {
		return;
	}

	foreach ( cupconvert_get_default_ingredients() as $key => $ingredient ) {
		$post_id = wp_insert_post( array(
			'post_type'   => 'cc_ingredient',
			'post_title'  => $ingredient['label'],
			'post_name'   => $key,
			'post_status' => 'publish',
		) );
		if ( ! $post_id || is_wp_error( $post_id ) ) {
			continue;
		}
		update_post_meta( $post_id, '_cc_emoji', $ingredient['emoji'] );
		update_post_meta( $post_id, '_cc_grams_per_cup', (float) $ingredient['grams_per_cup'] );
		update_post_meta( $post_id, '_cc_category', $ingredient['category'] );
		update_post_meta( $post_id, '_cc_verified', $ingredient['verified'] ? '1' : '' );
		update_post_meta( $post_id, '_cc_note', $ingredient['note'] );
		update_post_meta( $post_id, '_cc_sources', $ingredient['source'] );
	}

	cupconvert_clear_ingredient_cache();
}
add_action( 'after_switch_theme', 'cupconvert_seed_ingredient_cpts' );
