<?php
/**
 * "Battery Australia" admin settings page — site-wide editable values
 * (phone, email, addresses, social URLs, footer text, schema, fitting fee).
 *
 * Templates read these via the `ba_setting()` helper.
 * Defaults in ba_setting_defaults() match what was previously hardcoded
 * so the front-end stays identical until an admin edits a value.
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

const BA_SETTINGS_OPTION = 'ba_site_settings';
const BA_SETTINGS_PAGE   = 'ba-site-settings';

/** Default values — match the original hardcoded markup so untouched settings render the same site. */
function ba_setting_defaults(): array {
	return [
		// Contact
		'phone'           => '0492 979 067',
		'phone_intl'      => '+61492979067',
		'email'           => 'info@batteryaustralia.com.au',

		// Top bar
		'topbar_left'     => '✓ Brisbane and Gold Coast wide delivery',
		'topbar_center'   => 'BETTER BATTERIES',

		// Stores
		'store1_address'  => '1/17 Benronalds Street, Seventeen Mile Rocks QLD 4073',
		'store1_short'    => '1/17 Benronalds St, Seventeen Mile Rocks',
		'store1_maps_url' => 'https://maps.app.goo.gl/BZKv2BpnNbRgvTND7',
		'store2_address'  => '240 Robinson Rd East, Geebung QLD 4034',
		'store2_short'    => '240 Robinson Rd East, Geebung',
		'store2_maps_url' => '',

		// Branding
		'logo_url'        => 'https://batteryaustralia.com.au/wp-content/uploads/2025/06/logo1.png',

		// Social
		'facebook_url'    => 'https://www.facebook.com/batteryaustralia',
		'instagram_url'   => 'https://www.instagram.com/batteryaustralia',
		'linkedin_url'    => 'https://www.linkedin.com/company/batteryaustralia',
		'google_review_url' => 'https://g.page/r/batteryaustralia/review',

		// Schema
		'rating_value'    => '5.0',
		'rating_count'    => '9',

		// Pricing
		'fitting_fee'     => '20',

		// Footer
		'footer_about'    => 'Battery Australia Roadside Rescue – Emergency roadside Fuel Topup – Emergency roadside Battery replacement – Emergency Roadside Spare tyre installation – Emergency Roadside basic tyre puncture repair – Emergency Roadside jumpstart.',
		'footer_acknowledgement' => 'Battery Australia acknowledges the Traditional Custodians of the Land and pays respects to Elders past, present and future.',
		'footer_copyright' => '', // Leave empty → auto-generates "© YYYY Battery Australia. All Rights Reserved."
	];
}

/**
 * Read a setting. Returns the saved value if set, else the default, else $fallback.
 */
function ba_setting( string $key, string $fallback = '' ): string {
	static $cache = null;
	if ( $cache === null ) {
		$saved        = (array) get_option( BA_SETTINGS_OPTION, [] );
		$cache        = array_merge( ba_setting_defaults(), $saved );
	}
	$value = $cache[ $key ] ?? $fallback;
	return is_string( $value ) ? $value : (string) $value;
}

/** Convenience: returns the auto-formatted copyright line. */
function ba_setting_copyright(): string {
	$saved = ba_setting( 'footer_copyright' );
	if ( $saved !== '' ) { return $saved; }
	return sprintf( '© %s %s. All Rights Reserved.', date( 'Y' ), get_bloginfo( 'name' ) );
}

/**
 * [ba_setting key="phone"] — pull a site setting into page content.
 * Allows admins to write things like:
 *   "Call us on [ba_setting key="phone"] or email [ba_setting key="email"]"
 * inside the WP page editor and have it auto-update from the settings page.
 */
add_shortcode( 'ba_setting', function ( $atts ) {
	$atts = shortcode_atts( [ 'key' => '', 'fallback' => '' ], $atts, 'ba_setting' );
	if ( empty( $atts['key'] ) ) { return ''; }
	return esc_html( ba_setting( $atts['key'], (string) $atts['fallback'] ) );
} );

// ────────────────────────────────────────────────────────────────────────────
// Admin menu page
// ────────────────────────────────────────────────────────────────────────────
add_action( 'admin_menu', function () {
	add_options_page(
		'Battery Australia Settings',
		'Battery Australia',
		'manage_options',
		BA_SETTINGS_PAGE,
		'ba_settings_render_page'
	);
} );

add_action( 'admin_init', function () {
	register_setting( 'ba_settings_group', BA_SETTINGS_OPTION, [
		'sanitize_callback' => 'ba_settings_sanitize',
		'default'           => ba_setting_defaults(),
	] );

	$sections = [
		'contact' => [
			'title'  => 'Contact',
			'fields' => [
				'phone'      => [ 'label' => 'Phone (display)',           'help' => 'Shown across the site, e.g. 0492 979 067' ],
				'phone_intl' => [ 'label' => 'Phone (tel: link, intl)',   'help' => 'Used for click-to-call links, e.g. +61492979067' ],
				'email'      => [ 'label' => 'Email',                     'type' => 'email' ],
			],
		],
		'topbar' => [
			'title'  => 'Top Bar',
			'fields' => [
				'topbar_left'   => [ 'label' => 'Top bar — left text' ],
				'topbar_center' => [ 'label' => 'Top bar — center tagline' ],
			],
		],
		'stores' => [
			'title'  => 'Store Locations',
			'fields' => [
				'store1_address'  => [ 'label' => 'Store 1 — full address' ],
				'store1_short'    => [ 'label' => 'Store 1 — short label (footer)' ],
				'store1_maps_url' => [ 'label' => 'Store 1 — Google Maps URL', 'type' => 'url' ],
				'store2_address'  => [ 'label' => 'Store 2 — full address' ],
				'store2_short'    => [ 'label' => 'Store 2 — short label (footer)' ],
				'store2_maps_url' => [ 'label' => 'Store 2 — Google Maps URL', 'type' => 'url' ],
			],
		],
		'branding' => [
			'title'  => 'Branding',
			'fields' => [
				'logo_url' => [ 'label' => 'Logo URL', 'type' => 'url', 'help' => 'Absolute URL to the logo image' ],
			],
		],
		'social' => [
			'title'  => 'Social Media',
			'fields' => [
				'facebook_url'      => [ 'label' => 'Facebook URL',  'type' => 'url' ],
				'instagram_url'     => [ 'label' => 'Instagram URL', 'type' => 'url' ],
				'linkedin_url'      => [ 'label' => 'LinkedIn URL',  'type' => 'url' ],
				'google_review_url' => [ 'label' => 'Google Review URL', 'type' => 'url', 'help' => 'Where the order-confirmation page links for reviews' ],
			],
		],
		'schema' => [
			'title'  => 'SEO Schema',
			'fields' => [
				'rating_value' => [ 'label' => 'Aggregate rating value', 'help' => 'e.g. 5.0' ],
				'rating_count' => [ 'label' => 'Aggregate review count', 'help' => 'e.g. 9' ],
			],
		],
		'pricing' => [
			'title'  => 'Pricing',
			'fields' => [
				'fitting_fee' => [ 'label' => 'Battery fitting fee ($ per unit)', 'help' => 'Added to cart when customer selects "Battery + Fitting Service" on the product page.' ],
			],
		],
		'footer' => [
			'title'  => 'Footer',
			'fields' => [
				'footer_about'           => [ 'label' => 'Footer brand paragraph',     'type' => 'textarea' ],
				'footer_acknowledgement' => [ 'label' => 'Acknowledgement of Country', 'type' => 'textarea' ],
				'footer_copyright'       => [ 'label' => 'Copyright line (optional)',  'help' => 'Leave empty to auto-generate "© YYYY ' . esc_html( get_bloginfo( 'name' ) ) . '. All Rights Reserved."' ],
			],
		],
	];

	foreach ( $sections as $section_id => $section ) {
		add_settings_section( $section_id, $section['title'], '__return_null', BA_SETTINGS_PAGE );
		foreach ( $section['fields'] as $field_key => $field_cfg ) {
			add_settings_field(
				$field_key,
				$field_cfg['label'],
				'ba_settings_render_field',
				BA_SETTINGS_PAGE,
				$section_id,
				array_merge( [ 'key' => $field_key, 'type' => 'text' ], $field_cfg )
			);
		}
	}
} );

function ba_settings_sanitize( $input ): array {
	$out      = [];
	$defaults = ba_setting_defaults();
	foreach ( $defaults as $k => $default ) {
		if ( ! isset( $input[ $k ] ) ) {
			$out[ $k ] = $default;
			continue;
		}
		$val = (string) $input[ $k ];
		if ( str_ends_with( $k, '_url' ) || $k === 'logo_url' ) {
			$out[ $k ] = esc_url_raw( $val );
		} elseif ( str_starts_with( $k, 'footer_' ) ) {
			$out[ $k ] = wp_kses_post( $val );
		} else {
			$out[ $k ] = sanitize_text_field( $val );
		}
	}
	return $out;
}

function ba_settings_render_field( array $args ): void {
	$key   = $args['key'];
	$type  = $args['type'] ?? 'text';
	$value = ba_setting( $key );
	$name  = sprintf( '%s[%s]', BA_SETTINGS_OPTION, $key );
	$id    = 'ba_setting_' . $key;
	$help  = $args['help'] ?? '';

	if ( $type === 'textarea' ) {
		printf(
			'<textarea name="%s" id="%s" rows="3" class="large-text">%s</textarea>',
			esc_attr( $name ), esc_attr( $id ), esc_textarea( $value )
		);
	} else {
		printf(
			'<input type="%s" name="%s" id="%s" value="%s" class="regular-text" %s />',
			esc_attr( $type ), esc_attr( $name ), esc_attr( $id ),
			esc_attr( $value ),
			$type === 'url' ? 'style="width:480px"' : ''
		);
	}
	if ( $help ) {
		printf( '<p class="description">%s</p>', esc_html( $help ) );
	}
}

function ba_settings_render_page(): void {
	if ( ! current_user_can( 'manage_options' ) ) { return; }
	?>
	<div class="wrap">
		<h1>Battery Australia — Site Settings</h1>
		<p style="max-width:680px;color:#555">Edit the site-wide values shown across header, footer, contact, single product page and emails. These replace the values that were previously hardcoded into the theme.</p>
		<form action="options.php" method="post">
			<?php
			settings_fields( 'ba_settings_group' );
			do_settings_sections( BA_SETTINGS_PAGE );
			submit_button( 'Save Settings' );
			?>
		</form>
	</div>
	<?php
}
