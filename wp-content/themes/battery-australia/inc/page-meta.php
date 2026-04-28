<?php
/**
 * Per-page custom meta boxes — for pages whose content is too structured
 * for the WP block editor (e.g. lists of suburbs).
 *
 * Each meta box only registers itself for the page slug it targets,
 * so the WP "Edit Page" screen stays uncluttered.
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

// ────────────────────────────────────────────────────────────────────────────
// Service Area — Brisbane & Gold Coast suburb lists
// ────────────────────────────────────────────────────────────────────────────

const BA_DEFAULT_BRISBANE_SUBURBS = [ 'Acacia Ridge','Albion','Annerley','Aspley','Balmoral','Bowen Hills','Brisbane CBD','Carindale','Chermside','Clayfield','Coorparoo','East Brisbane','Fortitude Valley','Geebung','Hamilton','Holland Park','Indooroopilly','Kangaroo Point','Kenmore','Milton','Mount Gravatt','New Farm','Newmarket','Nundah','Paddington','Rocklea','Sandgate','Seventeen Mile Rocks','South Brisbane','Spring Hill','St Lucia','Stafford','Sunnybank','Toowong','West End','Windsor','Woolloongabba' ];

const BA_DEFAULT_GOLD_COAST_SUBURBS = [ 'Broadbeach','Burleigh Heads','Coolangatta','Gold Coast CBD','Hope Island','Labrador','Miami','Mudgeeraba','Nerang','Robina','Southport','Surfers Paradise','Varsity Lakes','Palm Beach','Helensvale','Coomera' ];

/** Read suburbs for a given region. Falls back to defaults if no admin override exists. */
function ba_service_area_suburbs( string $region ): array {
	$page = get_page_by_path( 'service-area' );
	if ( ! $page ) {
		return $region === 'gold_coast' ? BA_DEFAULT_GOLD_COAST_SUBURBS : BA_DEFAULT_BRISBANE_SUBURBS;
	}
	$key = '_ba_' . $region . '_suburbs';
	$raw = (string) get_post_meta( $page->ID, $key, true );
	if ( $raw === '' ) {
		return $region === 'gold_coast' ? BA_DEFAULT_GOLD_COAST_SUBURBS : BA_DEFAULT_BRISBANE_SUBURBS;
	}
	$lines = array_map( 'trim', preg_split( "/\r?\n/", $raw ) ?: [] );
	return array_values( array_filter( $lines ) );
}

add_action( 'add_meta_boxes_page', function ( $post ) {
	if ( get_post_field( 'post_name', $post ) !== 'service-area' ) { return; }
	add_meta_box(
		'ba_service_area_suburbs',
		'Service Area — Suburb Lists',
		'ba_render_service_area_meta_box',
		'page',
		'normal',
		'high'
	);
} );

function ba_render_service_area_meta_box( WP_Post $post ): void {
	wp_nonce_field( 'ba_service_area_save_' . $post->ID, 'ba_service_area_nonce' );

	$brisbane_meta   = (string) get_post_meta( $post->ID, '_ba_brisbane_suburbs',   true );
	$gold_coast_meta = (string) get_post_meta( $post->ID, '_ba_gold_coast_suburbs', true );

	$brisbane_value   = $brisbane_meta   !== '' ? $brisbane_meta   : implode( "\n", BA_DEFAULT_BRISBANE_SUBURBS );
	$gold_coast_value = $gold_coast_meta !== '' ? $gold_coast_meta : implode( "\n", BA_DEFAULT_GOLD_COAST_SUBURBS );
	?>
	<style>
	.ba-suburb-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; }
	.ba-suburb-grid label { display:block; font-weight: 700; margin-bottom: 6px; font-size: 13px; }
	.ba-suburb-grid textarea { width: 100%; min-height: 320px; padding: 10px 12px; border: 1px solid #ccd0d4; border-radius: 4px; font-family: monospace; font-size: 13px; line-height: 1.5; }
	.ba-suburb-grid .description { font-size: 12px; color: #666; margin-top: 5px; }
	@media (max-width:782px) { .ba-suburb-grid { grid-template-columns: 1fr; } }
	</style>
	<p style="margin-top:0;color:#555">Enter one suburb per line. These render as the two columns on the Service Area page.</p>
	<div class="ba-suburb-grid">
		<div>
			<label for="ba_brisbane_suburbs">Brisbane Suburbs</label>
			<textarea name="ba_brisbane_suburbs" id="ba_brisbane_suburbs"><?php echo esc_textarea( $brisbane_value ); ?></textarea>
			<p class="description"><?php echo (int) count( BA_DEFAULT_BRISBANE_SUBURBS ); ?> default suburbs.</p>
		</div>
		<div>
			<label for="ba_gold_coast_suburbs">Gold Coast Suburbs</label>
			<textarea name="ba_gold_coast_suburbs" id="ba_gold_coast_suburbs"><?php echo esc_textarea( $gold_coast_value ); ?></textarea>
			<p class="description"><?php echo (int) count( BA_DEFAULT_GOLD_COAST_SUBURBS ); ?> default suburbs.</p>
		</div>
	</div>
	<?php
}

add_action( 'save_post_page', function ( $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) { return; }
	if ( ! isset( $_POST['ba_service_area_nonce'] ) ) { return; }
	if ( ! wp_verify_nonce( $_POST['ba_service_area_nonce'], 'ba_service_area_save_' . $post_id ) ) { return; }
	if ( ! current_user_can( 'edit_post', $post_id ) ) { return; }

	if ( isset( $_POST['ba_brisbane_suburbs'] ) ) {
		update_post_meta( $post_id, '_ba_brisbane_suburbs', sanitize_textarea_field( wp_unslash( $_POST['ba_brisbane_suburbs'] ) ) );
	}
	if ( isset( $_POST['ba_gold_coast_suburbs'] ) ) {
		update_post_meta( $post_id, '_ba_gold_coast_suburbs', sanitize_textarea_field( wp_unslash( $_POST['ba_gold_coast_suburbs'] ) ) );
	}
} );

// ────────────────────────────────────────────────────────────────────────────
// Service-replacement pages — vehicle makes meta box (only on detailed pages)
// ────────────────────────────────────────────────────────────────────────────

/** Read vehicle makes for the booking form. Falls back to config defaults. */
function ba_service_vehicle_makes( int $post_id, array $defaults ): array {
	$raw = (string) get_post_meta( $post_id, '_ba_vehicle_makes', true );
	if ( $raw === '' ) { return $defaults; }
	$lines = array_map( 'trim', preg_split( "/\r?\n/", $raw ) ?: [] );
	return array_values( array_filter( $lines ) );
}

add_action( 'add_meta_boxes_page', function ( $post ) {
	$slug = get_post_field( 'post_name', $post );
	if ( ! function_exists( 'ba_service_config' ) ) { return; }
	$config = ba_service_config();
	if ( ! isset( $config[ $slug ] ) || empty( $config[ $slug ]['is_detailed'] ) ) { return; }
	add_meta_box(
		'ba_service_vehicle_makes',
		'Vehicle Makes (booking form dropdown)',
		'ba_render_vehicle_makes_meta_box',
		'page',
		'normal',
		'default'
	);
} );

function ba_render_vehicle_makes_meta_box( WP_Post $post ): void {
	wp_nonce_field( 'ba_vehicle_makes_save_' . $post->ID, 'ba_vehicle_makes_nonce' );
	$config   = ba_service_config();
	$slug     = $post->post_name;
	$default  = $config[ $slug ]['vehicle_makes'] ?? [];
	$saved    = (string) get_post_meta( $post->ID, '_ba_vehicle_makes', true );
	$value    = $saved !== '' ? $saved : implode( "\n", $default );
	?>
	<p style="margin-top:0;color:#555">One vehicle make per line — these populate the &ldquo;Vehicle Make&rdquo; dropdown in the booking form, and the &ldquo;Vehicle Makes We Service&rdquo; pill list further down the page.</p>
	<textarea name="ba_vehicle_makes" style="width:100%;min-height:220px;padding:10px 12px;border:1px solid #ccd0d4;border-radius:4px;font-family:monospace;font-size:13px;line-height:1.5"><?php echo esc_textarea( $value ); ?></textarea>
	<p class="description"><?php echo (int) count( $default ); ?> default makes — clear the field and save to restore defaults.</p>
	<?php
}

add_action( 'save_post_page', function ( $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) { return; }
	if ( ! isset( $_POST['ba_vehicle_makes_nonce'] ) ) { return; }
	if ( ! wp_verify_nonce( $_POST['ba_vehicle_makes_nonce'], 'ba_vehicle_makes_save_' . $post_id ) ) { return; }
	if ( ! current_user_can( 'edit_post', $post_id ) ) { return; }

	if ( isset( $_POST['ba_vehicle_makes'] ) ) {
		update_post_meta( $post_id, '_ba_vehicle_makes', sanitize_textarea_field( wp_unslash( $_POST['ba_vehicle_makes'] ) ) );
	}
} );
