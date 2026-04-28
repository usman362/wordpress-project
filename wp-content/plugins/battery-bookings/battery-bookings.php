<?php
/**
 * Plugin Name:       Battery Australia — Service Bookings
 * Description:       Custom Post Type + admin UI + frontend form handler for the 24/7 mobile battery-replacement service booking system. Replaces the Laravel ServiceBooking model.
 * Version:           1.0.0
 * Requires at least: 6.0
 * Requires PHP:      8.1
 * Author:            Battery Australia
 * License:           GPL-2.0-or-later
 * Text Domain:       battery-bookings
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'BA_BOOKINGS_VERSION', '1.0.0' );
define( 'BA_BOOKINGS_FILE',    __FILE__ );
define( 'BA_BOOKINGS_DIR',     plugin_dir_path( __FILE__ ) );
define( 'BA_BOOKINGS_URL',     plugin_dir_url( __FILE__ ) );

// ────────────────────────────────────────────────────────────────────────────
// Constants — domain enums
// ────────────────────────────────────────────────────────────────────────────
function ba_bookings_service_types(): array {
	return [
		'car'        => 'Car Battery',
		'truck'      => 'Truck Battery',
		'motorcycle' => 'Motorcycle Battery',
		'marine'     => 'Marine Battery',
		'golf_cart'  => 'Golf Cart Battery',
		'nbn'        => 'NBN Backup Battery',
		'jumpstart'  => 'Jumpstart',
		'other'      => 'Other',
	];
}

function ba_bookings_statuses(): array {
	return [
		'new'         => [ 'label' => 'New',         'color' => '#0047d6' ],
		'confirmed'   => [ 'label' => 'Confirmed',   'color' => '#0aa66e' ],
		'dispatched'  => [ 'label' => 'Dispatched',  'color' => '#f59e0b' ],
		'in_progress' => [ 'label' => 'In Progress', 'color' => '#9333ea' ],
		'completed'   => [ 'label' => 'Completed',   'color' => '#10b981' ],
		'cancelled'   => [ 'label' => 'Cancelled',   'color' => '#dc2626' ],
	];
}

// ────────────────────────────────────────────────────────────────────────────
// 1. CPT registration
// ────────────────────────────────────────────────────────────────────────────
add_action( 'init', function () {
	register_post_type( 'ba_booking', [
		'labels' => [
			'name'               => 'Bookings',
			'singular_name'      => 'Booking',
			'menu_name'          => 'Bookings',
			'all_items'          => 'All Bookings',
			'view_item'          => 'View Booking',
			'edit_item'          => 'Edit Booking',
			'search_items'       => 'Search Bookings',
			'not_found'          => 'No bookings found.',
			'not_found_in_trash' => 'No bookings in trash.',
		],
		'public'              => false,
		'show_ui'             => true,
		'show_in_menu'        => true,
		'show_in_admin_bar'   => false,
		'menu_position'       => 26,
		'menu_icon'           => 'dashicons-calendar-alt',
		'capability_type'     => 'post',
		'map_meta_cap'        => true,
		'supports'            => [ 'title' ],
		'has_archive'         => false,
		'rewrite'             => false,
		'query_var'           => false,
		'show_in_rest'        => false,
	] );
} );

// ────────────────────────────────────────────────────────────────────────────
// 2. Booking number generator
// ────────────────────────────────────────────────────────────────────────────
function ba_bookings_generate_number(): string {
	// Format: BA-YYYYMMDD-XXXX (random 4-digit suffix). Retries on collision.
	for ( $i = 0; $i < 8; $i++ ) {
		$candidate = 'BA-' . wp_date( 'Ymd' ) . '-' . str_pad( (string) wp_rand( 0, 9999 ), 4, '0', STR_PAD_LEFT );
		$existing  = get_posts( [
			'post_type'   => 'ba_booking',
			'post_status' => 'any',
			'meta_key'    => '_ba_booking_number',
			'meta_value'  => $candidate,
			'fields'      => 'ids',
			'numberposts' => 1,
		] );
		if ( empty( $existing ) ) {
			return $candidate;
		}
	}
	// Fallback to timestamp if we collide 8 times in a row (effectively impossible).
	return 'BA-' . time();
}

// ────────────────────────────────────────────────────────────────────────────
// 3. Frontend form handler
// ────────────────────────────────────────────────────────────────────────────
add_action( 'admin_post_nopriv_ba_booking_submit', 'ba_bookings_handle_submit' );
add_action( 'admin_post_ba_booking_submit',        'ba_bookings_handle_submit' );

function ba_bookings_handle_submit(): void {
	check_admin_referer( 'ba_booking', 'ba_booking_nonce' );

	$service_types = ba_bookings_service_types();
	$service       = sanitize_key(             $_POST['service_type']     ?? '' );
	if ( ! isset( $service_types[ $service ] ) ) { $service = 'other'; }

	$name     = sanitize_text_field(     $_POST['customer_name']    ?? '' );
	$phone    = sanitize_text_field(     $_POST['customer_phone']   ?? '' );
	$email    = sanitize_email(          $_POST['customer_email']   ?? '' );
	$make     = sanitize_text_field(     $_POST['vehicle_make']     ?? '' );
	$model    = sanitize_text_field(     $_POST['vehicle_model']    ?? '' );
	$year     = sanitize_text_field(     $_POST['vehicle_year']     ?? '' );
	$location = sanitize_text_field(     $_POST['location_address'] ?? '' );
	$suburb   = sanitize_text_field(     $_POST['location_suburb']  ?? '' );
	$postcode = sanitize_text_field(     $_POST['location_postcode'] ?? '' );
	$notes    = sanitize_textarea_field( $_POST['customer_notes']   ?? '' );

	if ( empty( $name ) || empty( $phone ) || empty( $location ) ) {
		$referer = wp_get_referer() ?: home_url( '/' );
		wp_safe_redirect( add_query_arg( 'ba_booking', 'missing_required', $referer ) );
		exit;
	}

	$booking_number = ba_bookings_generate_number();

	$post_id = wp_insert_post( [
		'post_type'   => 'ba_booking',
		'post_status' => 'publish',
		'post_title'  => $booking_number,
	], true );

	if ( is_wp_error( $post_id ) ) {
		$referer = wp_get_referer() ?: home_url( '/' );
		wp_safe_redirect( add_query_arg( 'ba_booking', 'error', $referer ) );
		exit;
	}

	$meta = [
		'_ba_booking_number'    => $booking_number,
		'_ba_status'            => 'new',
		'_ba_customer_name'     => $name,
		'_ba_customer_phone'    => $phone,
		'_ba_customer_email'    => $email,
		'_ba_service_type'      => $service,
		'_ba_vehicle_make'      => $make,
		'_ba_vehicle_model'     => $model,
		'_ba_vehicle_year'      => $year,
		'_ba_location_address'  => $location,
		'_ba_location_suburb'   => $suburb,
		'_ba_location_postcode' => $postcode,
		'_ba_customer_notes'    => $notes,
		'_ba_requested_at'      => current_time( 'mysql' ),
		'_ba_source_url'        => esc_url_raw( wp_get_referer() ?: '' ),
	];
	foreach ( $meta as $k => $v ) {
		update_post_meta( $post_id, $k, $v );
	}

	do_action( 'ba_booking_created', $post_id, $meta );

	ba_bookings_send_admin_email( $post_id );
	if ( $email ) {
		ba_bookings_send_customer_email( $post_id );
	}

	$referer = wp_get_referer() ?: home_url( '/' );
	$redirect = add_query_arg( [
		'ba_booking' => 'sent',
		'ref'        => rawurlencode( $booking_number ),
	], $referer );
	wp_safe_redirect( $redirect );
	exit;
}

// ────────────────────────────────────────────────────────────────────────────
// 4. Email confirmations
// ────────────────────────────────────────────────────────────────────────────
function ba_bookings_send_admin_email( int $post_id ): void {
	$num     = get_post_meta( $post_id, '_ba_booking_number',   true );
	$name    = get_post_meta( $post_id, '_ba_customer_name',    true );
	$phone   = get_post_meta( $post_id, '_ba_customer_phone',   true );
	$email   = get_post_meta( $post_id, '_ba_customer_email',   true );
	$service = get_post_meta( $post_id, '_ba_service_type',     true );
	$make    = get_post_meta( $post_id, '_ba_vehicle_make',     true );
	$model   = get_post_meta( $post_id, '_ba_vehicle_model',    true );
	$year    = get_post_meta( $post_id, '_ba_vehicle_year',     true );
	$loc     = get_post_meta( $post_id, '_ba_location_address', true );
	$notes   = get_post_meta( $post_id, '_ba_customer_notes',   true );
	$types   = ba_bookings_service_types();

	$lines = [
		"NEW BOOKING — {$num}",
		'',
		"Service:     " . ( $types[ $service ] ?? $service ),
		"Customer:    {$name}",
		"Phone:       {$phone}",
		"Email:       " . ( $email ?: '(not provided)' ),
		"Vehicle:     " . trim( "{$make} {$model} {$year}" ),
		"Location:    {$loc}",
		'',
		"Notes:",
		( $notes ?: '(none)' ),
		'',
		'View in admin: ' . admin_url( 'post.php?post=' . $post_id . '&action=edit' ),
	];

	wp_mail(
		get_option( 'admin_email' ),
		sprintf( '[%s] New booking: %s', get_bloginfo( 'name' ), $num ),
		implode( "\n", $lines )
	);
}

function ba_bookings_send_customer_email( int $post_id ): void {
	$num     = get_post_meta( $post_id, '_ba_booking_number', true );
	$name    = get_post_meta( $post_id, '_ba_customer_name',  true );
	$email   = get_post_meta( $post_id, '_ba_customer_email', true );
	$service = get_post_meta( $post_id, '_ba_service_type',   true );
	$types   = ba_bookings_service_types();

	$site = get_bloginfo( 'name' );
	$lines = [
		"Hi {$name},",
		'',
		"Thanks for booking with {$site} — we've received your request and one of our technicians will be in touch shortly to confirm the time.",
		'',
		"Booking reference: {$num}",
		"Service:           " . ( $types[ $service ] ?? $service ),
		'',
		"If you need help right now, call us 24/7 on 0492 979 067.",
		'',
		"— The Battery Australia team",
	];

	wp_mail(
		$email,
		sprintf( '[%s] Booking confirmed: %s', $site, $num ),
		implode( "\n", $lines )
	);
}

// ────────────────────────────────────────────────────────────────────────────
// 5. Admin: list table — custom columns + filtering
// ────────────────────────────────────────────────────────────────────────────
add_filter( 'manage_ba_booking_posts_columns', function ( $cols ) {
	return [
		'cb'            => $cols['cb'] ?? '',
		'booking_number'=> 'Booking #',
		'customer'      => 'Customer',
		'service_type'  => 'Service',
		'vehicle'       => 'Vehicle',
		'location'      => 'Location',
		'status'        => 'Status',
		'requested'     => 'Requested',
	];
} );

add_action( 'manage_ba_booking_posts_custom_column', function ( $col, $post_id ) {
	switch ( $col ) {
		case 'booking_number':
			$num = get_post_meta( $post_id, '_ba_booking_number', true );
			printf( '<a href="%s"><strong>%s</strong></a>', esc_url( get_edit_post_link( $post_id ) ), esc_html( $num ) );
			break;

		case 'customer':
			$name  = get_post_meta( $post_id, '_ba_customer_name',  true );
			$phone = get_post_meta( $post_id, '_ba_customer_phone', true );
			echo esc_html( $name );
			if ( $phone ) {
				printf( '<br><small><a href="tel:%s">%s</a></small>', esc_attr( $phone ), esc_html( $phone ) );
			}
			break;

		case 'service_type':
			$svc   = get_post_meta( $post_id, '_ba_service_type', true );
			$types = ba_bookings_service_types();
			echo esc_html( $types[ $svc ] ?? $svc );
			break;

		case 'vehicle':
			$make  = get_post_meta( $post_id, '_ba_vehicle_make',  true );
			$model = get_post_meta( $post_id, '_ba_vehicle_model', true );
			$year  = get_post_meta( $post_id, '_ba_vehicle_year',  true );
			$out   = trim( "{$make} {$model} {$year}" );
			echo esc_html( $out ?: '—' );
			break;

		case 'location':
			$suburb = get_post_meta( $post_id, '_ba_location_suburb',  true );
			$pc     = get_post_meta( $post_id, '_ba_location_postcode', true );
			$addr   = get_post_meta( $post_id, '_ba_location_address',  true );
			$summary = trim( $suburb . ( $pc ? ' ' . $pc : '' ) );
			echo esc_html( $summary ?: wp_trim_words( $addr, 6 ) );
			break;

		case 'status':
			$status   = get_post_meta( $post_id, '_ba_status', true ) ?: 'new';
			$statuses = ba_bookings_statuses();
			$cfg      = $statuses[ $status ] ?? [ 'label' => $status, 'color' => '#666' ];
			printf(
				'<span style="display:inline-block;padding:3px 10px;border-radius:99px;background:%s;color:#fff;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.04em">%s</span>',
				esc_attr( $cfg['color'] ),
				esc_html( $cfg['label'] )
			);
			break;

		case 'requested':
			$ts = get_post_meta( $post_id, '_ba_requested_at', true );
			if ( $ts ) {
				echo esc_html( wp_date( 'd M Y · H:i', strtotime( $ts ) ) );
			}
			break;
	}
}, 10, 2 );

add_filter( 'manage_edit-ba_booking_sortable_columns', function ( $cols ) {
	$cols['booking_number'] = 'booking_number';
	$cols['requested']      = 'requested';
	$cols['status']         = 'status';
	return $cols;
} );

// Status filter dropdown above the list table.
add_action( 'restrict_manage_posts', function () {
	global $typenow;
	if ( $typenow !== 'ba_booking' ) { return; }
	$current = $_GET['ba_status_filter'] ?? '';
	echo '<select name="ba_status_filter">';
	echo '<option value="">All statuses</option>';
	foreach ( ba_bookings_statuses() as $key => $cfg ) {
		printf(
			'<option value="%s" %s>%s</option>',
			esc_attr( $key ),
			selected( $current, $key, false ),
			esc_html( $cfg['label'] )
		);
	}
	echo '</select>';
} );

add_filter( 'parse_query', function ( $query ) {
	global $pagenow, $typenow;
	if ( $pagenow !== 'edit.php' || $typenow !== 'ba_booking' || empty( $_GET['ba_status_filter'] ) ) {
		return;
	}
	$status_filter = sanitize_key( $_GET['ba_status_filter'] );
	$query->query_vars['meta_query'] = [
		[ 'key' => '_ba_status', 'value' => $status_filter ],
	];
} );

// ────────────────────────────────────────────────────────────────────────────
// 6. Admin: meta boxes
// ────────────────────────────────────────────────────────────────────────────
add_action( 'add_meta_boxes_ba_booking', function () {
	add_meta_box( 'ba_booking_details', 'Booking Details',  'ba_bookings_meta_box_details',  'ba_booking', 'normal', 'high' );
	add_meta_box( 'ba_booking_status',  'Status & Pricing', 'ba_bookings_meta_box_status',   'ba_booking', 'side',   'high' );
	add_meta_box( 'ba_booking_internal','Internal Notes',   'ba_bookings_meta_box_internal', 'ba_booking', 'normal', 'default' );
} );

function ba_bookings_meta_box_details( $post ) {
	wp_nonce_field( 'ba_booking_save_' . $post->ID, 'ba_booking_meta_nonce' );

	$g = static fn ( string $k ) => get_post_meta( $post->ID, $k, true );
	$types = ba_bookings_service_types();
	$source_url = $g( '_ba_source_url' );
	?>
	<style>
	.ba-grid { display: grid; grid-template-columns: 160px 1fr; gap: 10px 18px; align-items: center; padding: 4px 0; }
	.ba-grid label { font-weight: 700; color: #555; font-size: 13px; }
	.ba-grid input[type=text], .ba-grid input[type=email], .ba-grid input[type=tel], .ba-grid select, .ba-grid textarea {
		width: 100%; padding: 7px 10px; border: 1px solid #ccd0d4; border-radius: 4px; font-size: 14px;
	}
	.ba-grid textarea { min-height: 80px; }
	.ba-section { margin-top: 18px; padding-top: 14px; border-top: 1px solid #e5e5e5; }
	.ba-section:first-of-type { margin-top: 0; padding-top: 0; border-top: none; }
	.ba-section-title { font-size: 13px; font-weight: 800; text-transform: uppercase; color: #888; letter-spacing: .04em; margin-bottom: 10px; }
	</style>

	<div class="ba-section">
		<div class="ba-section-title">Customer</div>
		<div class="ba-grid">
			<label for="ba_customer_name">Name *</label>
			<input type="text"  name="ba_customer_name"  id="ba_customer_name"  value="<?php echo esc_attr( $g( '_ba_customer_name' ) ); ?>" required>
			<label for="ba_customer_phone">Phone *</label>
			<input type="tel"   name="ba_customer_phone" id="ba_customer_phone" value="<?php echo esc_attr( $g( '_ba_customer_phone' ) ); ?>" required>
			<label for="ba_customer_email">Email</label>
			<input type="email" name="ba_customer_email" id="ba_customer_email" value="<?php echo esc_attr( $g( '_ba_customer_email' ) ); ?>">
		</div>
	</div>

	<div class="ba-section">
		<div class="ba-section-title">Service</div>
		<div class="ba-grid">
			<label for="ba_service_type">Service Type</label>
			<select name="ba_service_type" id="ba_service_type">
				<?php foreach ( $types as $k => $label ) : ?>
					<option value="<?php echo esc_attr( $k ); ?>" <?php selected( $g( '_ba_service_type' ), $k ); ?>><?php echo esc_html( $label ); ?></option>
				<?php endforeach; ?>
			</select>
			<label for="ba_vehicle_make">Vehicle Make</label>
			<input type="text" name="ba_vehicle_make" id="ba_vehicle_make" value="<?php echo esc_attr( $g( '_ba_vehicle_make' ) ); ?>">
			<label for="ba_vehicle_model">Model</label>
			<input type="text" name="ba_vehicle_model" id="ba_vehicle_model" value="<?php echo esc_attr( $g( '_ba_vehicle_model' ) ); ?>">
			<label for="ba_vehicle_year">Year</label>
			<input type="text" name="ba_vehicle_year" id="ba_vehicle_year" value="<?php echo esc_attr( $g( '_ba_vehicle_year' ) ); ?>">
		</div>
	</div>

	<div class="ba-section">
		<div class="ba-section-title">Location</div>
		<div class="ba-grid">
			<label for="ba_location_address">Address *</label>
			<textarea name="ba_location_address" id="ba_location_address" required><?php echo esc_textarea( $g( '_ba_location_address' ) ); ?></textarea>
			<label for="ba_location_suburb">Suburb</label>
			<input type="text" name="ba_location_suburb"   id="ba_location_suburb"   value="<?php echo esc_attr( $g( '_ba_location_suburb' ) ); ?>">
			<label for="ba_location_postcode">Postcode</label>
			<input type="text" name="ba_location_postcode" id="ba_location_postcode" value="<?php echo esc_attr( $g( '_ba_location_postcode' ) ); ?>">
		</div>
	</div>

	<div class="ba-section">
		<div class="ba-section-title">Customer Notes</div>
		<textarea name="ba_customer_notes" style="width:100%;min-height:90px;padding:8px;border:1px solid #ccd0d4;border-radius:4px"><?php echo esc_textarea( $g( '_ba_customer_notes' ) ); ?></textarea>
	</div>

	<?php if ( $source_url ) : ?>
	<div class="ba-section">
		<div class="ba-section-title">Booking Source</div>
		<a href="<?php echo esc_url( $source_url ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $source_url ); ?></a>
	</div>
	<?php endif; ?>
	<?php
}

function ba_bookings_meta_box_status( $post ) {
	$status     = get_post_meta( $post->ID, '_ba_status', true ) ?: 'new';
	$statuses   = ba_bookings_statuses();
	$num        = get_post_meta( $post->ID, '_ba_booking_number', true );
	$quoted     = get_post_meta( $post->ID, '_ba_quoted_price', true );
	$final      = get_post_meta( $post->ID, '_ba_final_price',  true );
	$technician = get_post_meta( $post->ID, '_ba_technician_name', true );
	$ts_keys    = [ 'requested_at', 'confirmed_at', 'dispatched_at', 'completed_at' ];
	?>
	<p><strong>Booking Number:</strong><br><code style="font-size:13px"><?php echo esc_html( $num ?: '—' ); ?></code></p>

	<p>
		<label for="ba_status" style="font-weight:700;display:block;margin-bottom:5px">Status</label>
		<select name="ba_status" id="ba_status" style="width:100%">
			<?php foreach ( $statuses as $k => $cfg ) : ?>
				<option value="<?php echo esc_attr( $k ); ?>" <?php selected( $status, $k ); ?>><?php echo esc_html( $cfg['label'] ); ?></option>
			<?php endforeach; ?>
		</select>
	</p>

	<p>
		<label for="ba_technician_name" style="font-weight:700;display:block;margin-bottom:5px">Technician</label>
		<input type="text" name="ba_technician_name" id="ba_technician_name" value="<?php echo esc_attr( $technician ); ?>" style="width:100%">
	</p>

	<p>
		<label for="ba_quoted_price" style="font-weight:700;display:block;margin-bottom:5px">Quoted Price ($)</label>
		<input type="number" step="0.01" name="ba_quoted_price" id="ba_quoted_price" value="<?php echo esc_attr( $quoted ); ?>" style="width:100%">
	</p>

	<p>
		<label for="ba_final_price" style="font-weight:700;display:block;margin-bottom:5px">Final Price ($)</label>
		<input type="number" step="0.01" name="ba_final_price" id="ba_final_price" value="<?php echo esc_attr( $final ); ?>" style="width:100%">
	</p>

	<hr>
	<div style="font-size:12px;color:#666">
		<?php foreach ( $ts_keys as $key ) :
			$val = get_post_meta( $post->ID, '_ba_' . $key, true );
			if ( ! $val ) { continue; } ?>
			<div style="margin:3px 0"><strong><?php echo esc_html( ucwords( str_replace( '_', ' ', $key ) ) ); ?>:</strong> <?php echo esc_html( wp_date( 'd M Y · H:i', strtotime( $val ) ) ); ?></div>
		<?php endforeach; ?>
	</div>
	<?php
}

function ba_bookings_meta_box_internal( $post ) {
	$tn = get_post_meta( $post->ID, '_ba_technician_notes', true );
	?>
	<p style="font-size:12px;color:#888;margin:0 0 8px">Visible to staff only — not sent to the customer.</p>
	<textarea name="ba_technician_notes" style="width:100%;min-height:120px;padding:8px;border:1px solid #ccd0d4;border-radius:4px"><?php echo esc_textarea( $tn ); ?></textarea>
	<?php
}

// ────────────────────────────────────────────────────────────────────────────
// 7. Save meta box data
// ────────────────────────────────────────────────────────────────────────────
add_action( 'save_post_ba_booking', function ( $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) { return; }
	if ( ! isset( $_POST['ba_booking_meta_nonce'] ) ) { return; }
	if ( ! wp_verify_nonce( $_POST['ba_booking_meta_nonce'], 'ba_booking_save_' . $post_id ) ) { return; }
	if ( ! current_user_can( 'edit_post', $post_id ) ) { return; }

	$old_status = get_post_meta( $post_id, '_ba_status', true );

	$text_fields = [
		'ba_customer_name'     => '_ba_customer_name',
		'ba_customer_phone'    => '_ba_customer_phone',
		'ba_customer_email'    => '_ba_customer_email',
		'ba_service_type'      => '_ba_service_type',
		'ba_vehicle_make'      => '_ba_vehicle_make',
		'ba_vehicle_model'     => '_ba_vehicle_model',
		'ba_vehicle_year'      => '_ba_vehicle_year',
		'ba_location_suburb'   => '_ba_location_suburb',
		'ba_location_postcode' => '_ba_location_postcode',
		'ba_status'            => '_ba_status',
		'ba_technician_name'   => '_ba_technician_name',
	];
	foreach ( $text_fields as $post_key => $meta_key ) {
		if ( isset( $_POST[ $post_key ] ) ) {
			$sanitiser = $post_key === 'ba_customer_email' ? 'sanitize_email'
				: ( $post_key === 'ba_status' || $post_key === 'ba_service_type' ? 'sanitize_key' : 'sanitize_text_field' );
			update_post_meta( $post_id, $meta_key, call_user_func( $sanitiser, $_POST[ $post_key ] ) );
		}
	}

	if ( isset( $_POST['ba_location_address'] ) ) {
		update_post_meta( $post_id, '_ba_location_address', sanitize_textarea_field( $_POST['ba_location_address'] ) );
	}
	if ( isset( $_POST['ba_customer_notes'] ) ) {
		update_post_meta( $post_id, '_ba_customer_notes',   sanitize_textarea_field( $_POST['ba_customer_notes'] ) );
	}
	if ( isset( $_POST['ba_technician_notes'] ) ) {
		update_post_meta( $post_id, '_ba_technician_notes', sanitize_textarea_field( $_POST['ba_technician_notes'] ) );
	}

	foreach ( [ 'ba_quoted_price', 'ba_final_price' ] as $key ) {
		if ( isset( $_POST[ $key ] ) && $_POST[ $key ] !== '' ) {
			update_post_meta( $post_id, '_' . $key, (float) $_POST[ $key ] );
		} elseif ( isset( $_POST[ $key ] ) && $_POST[ $key ] === '' ) {
			delete_post_meta( $post_id, '_' . $key );
		}
	}

	// Status-transition timestamps.
	$new_status = $_POST['ba_status'] ?? $old_status;
	if ( $new_status !== $old_status ) {
		$ts_map = [
			'confirmed'   => '_ba_confirmed_at',
			'dispatched'  => '_ba_dispatched_at',
			'completed'   => '_ba_completed_at',
		];
		if ( isset( $ts_map[ $new_status ] ) && ! get_post_meta( $post_id, $ts_map[ $new_status ], true ) ) {
			update_post_meta( $post_id, $ts_map[ $new_status ], current_time( 'mysql' ) );
		}
		do_action( 'ba_booking_status_changed', $post_id, $old_status, $new_status );
	}
} );

// ────────────────────────────────────────────────────────────────────────────
// 8. Activation hook — flush rewrite rules
// ────────────────────────────────────────────────────────────────────────────
register_activation_hook( BA_BOOKINGS_FILE, function () {
	flush_rewrite_rules();
} );
register_deactivation_hook( BA_BOOKINGS_FILE, function () {
	flush_rewrite_rules();
} );
