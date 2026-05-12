<?php
/**
 * ACF field group definitions (registered in code, not via the admin UI,
 * so they survive deployments and are version-controlled).
 *
 * Field groups appear on the Page edit screen for:
 *   - Home (front page)
 *   - The 6 Battery Replacement child pages
 *
 * Templates read these via get_field('name', $post_id) ?: 'fallback'.
 * Until the admin saves something, the fallback (original hardcoded copy) renders.
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'acf/init', 'ba_register_acf_field_groups' );

function ba_register_acf_field_groups(): void {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) { return; }

	// ─────────────────────────────────────────────────────────────────────
	// HOME — Hero
	// ─────────────────────────────────────────────────────────────────────
	acf_add_local_field_group( [
		'key'      => 'group_ba_home_hero',
		'title'    => 'Home — Hero',
		'menu_order' => 1,
		'location' => [ [ [ 'param' => 'page_type', 'operator' => '==', 'value' => 'front_page' ] ] ],
		'fields'   => [
			[ 'key' => 'field_hero_badge',    'label' => 'Availability badge',     'name' => 'hero_badge',    'type' => 'text',     'default_value' => 'Technician Available Now — Brisbane & Gold Coast' ],
			[ 'key' => 'field_hero_h1',       'label' => 'Title (line 1)',          'name' => 'hero_h1',       'type' => 'text',     'default_value' => 'Car Battery and Truck Battery' ],
			[ 'key' => 'field_hero_h1_red',   'label' => 'Title (line 2, in red)',  'name' => 'hero_h1_red',   'type' => 'text',     'default_value' => 'Delivered & Fitted' ],
			[ 'key' => 'field_hero_sub',      'label' => 'Subtitle paragraph',      'name' => 'hero_sub',      'type' => 'wysiwyg',  'toolbar' => 'basic', 'media_upload' => 0, 'default_value' => "Stuck or stranded in Brisbane? Our mobile battery service comes directly to you — <strong style=\"color:#fff\">no towing, no workshop wait.</strong> Most jobs done in under 60 minutes." ],
			[ 'key' => 'field_hero_cta_sec',  'label' => 'Secondary CTA label',     'name' => 'hero_cta_sec',  'type' => 'text',     'default_value' => 'Get a Quote Online' ],
			[ 'key' => 'field_hero_trust',    'label' => 'Trust line under CTAs',   'name' => 'hero_trust',    'type' => 'text',     'default_value' => '✓ 24/7 Roadside Assistance  |  ✓ No Call-Out Fees  |  ✓ 3-Year Warranty' ],
		],
	] );

	// ─────────────────────────────────────────────────────────────────────
	// HOME — Battery Finder Title
	// ─────────────────────────────────────────────────────────────────────
	acf_add_local_field_group( [
		'key'      => 'group_ba_home_finder',
		'title'    => 'Home — Battery Finder',
		'menu_order' => 2,
		'location' => [ [ [ 'param' => 'page_type', 'operator' => '==', 'value' => 'front_page' ] ] ],
		'fields'   => [
			[ 'key' => 'field_finder_title',     'label' => 'Heading (1st word)',        'name' => 'finder_title',     'type' => 'text', 'default_value' => 'Find Your' ],
			[ 'key' => 'field_finder_title_red', 'label' => 'Heading (2nd word, red)',   'name' => 'finder_title_red', 'type' => 'text', 'default_value' => 'Battery' ],
		],
	] );

	// ─────────────────────────────────────────────────────────────────────
	// HOME — Trust Strip (8 items, "icon|text" per line)
	// ─────────────────────────────────────────────────────────────────────
	acf_add_local_field_group( [
		'key'      => 'group_ba_home_trust',
		'title'    => 'Home — Trust Strip',
		'menu_order' => 3,
		'location' => [ [ [ 'param' => 'page_type', 'operator' => '==', 'value' => 'front_page' ] ] ],
		'fields'   => [
			[
				'key' => 'field_trust_items', 'label' => 'Trust strip items',
				'name' => 'trust_items', 'type' => 'textarea', 'rows' => 8,
				'instructions' => 'One per line, format: <code>icon|label</code> (e.g. <code>🚐|Fully Equipped Van</code>)',
				'default_value' => "🚐|Fully Equipped Van\n📅|365 Day Service\n⚡|60 Min Or Less\n💰|No Call Out Fees\n🏠|Local Family Business\n🏆|Best Prices\n🛡️|3-Year Warranty\n✅|No Memberships",
			],
		],
	] );

	// ─────────────────────────────────────────────────────────────────────
	// HOME — Intro Section
	// ─────────────────────────────────────────────────────────────────────
	acf_add_local_field_group( [
		'key'      => 'group_ba_home_intro',
		'title'    => 'Home — Intro Section',
		'menu_order' => 4,
		'location' => [ [ [ 'param' => 'page_type', 'operator' => '==', 'value' => 'front_page' ] ] ],
		'fields'   => [
			[ 'key' => 'field_intro_eyebrow',  'label' => 'Eyebrow',                 'name' => 'intro_eyebrow', 'type' => 'text', 'default_value' => 'Car Battery Replacement Brisbane' ],
			[ 'key' => 'field_intro_lead',     'label' => 'Lead line (blue)',        'name' => 'intro_lead',    'type' => 'text', 'default_value' => '24/7 Experienced Technicians available' ],
			[ 'key' => 'field_intro_title',    'label' => 'Section title (red)',     'name' => 'intro_title',   'type' => 'text', 'default_value' => 'AFFORDABLE BATTERY REPLACEMENT IN BRISBANE WITH PREMIUM QUALITY BATTERIES' ],
			[ 'key' => 'field_intro_body',     'label' => 'Body paragraphs',         'name' => 'intro_body',    'type' => 'wysiwyg', 'toolbar' => 'basic', 'media_upload' => 0,
				'default_value' => "<p>Stuck or stranded in Brisbane? Battery Australia is here to help when you need it most. Our mobile battery service comes directly to you, saving you the hassle of towing or waiting at a workshop.</p>\n<p>Our fully equipped vans and skilled technicians are positioned across Brisbane and the Gold Coast, ready to provide quick and dependable assistance. Whether you're at home, at work, or stranded roadside, we'll be there when you need us.</p>\n<p>From quick jump starts to complete battery replacements, we aim to get you back on the road within 60 minutes — most of the time even sooner.</p>",
			],
			[ 'key' => 'field_intro_image',    'label' => 'Right column image',      'name' => 'intro_image',   'type' => 'image', 'return_format' => 'url' ],
		],
	] );

	// ─────────────────────────────────────────────────────────────────────
	// HOME — Expert Support Banner
	// ─────────────────────────────────────────────────────────────────────
	acf_add_local_field_group( [
		'key'      => 'group_ba_home_expert',
		'title'    => 'Home — Expert Support Banner',
		'menu_order' => 5,
		'location' => [ [ [ 'param' => 'page_type', 'operator' => '==', 'value' => 'front_page' ] ] ],
		'fields'   => [
			[ 'key' => 'field_expert_title',     'label' => 'Title (left part)',          'name' => 'expert_title',     'type' => 'text', 'default_value' => 'Brisbane Battery Experts' ],
			[ 'key' => 'field_expert_title_red', 'label' => 'Title (right part, in red)', 'name' => 'expert_title_red', 'type' => 'text', 'default_value' => 'Support You on the Road' ],
			[ 'key' => 'field_expert_sub',       'label' => 'Subtitle',                   'name' => 'expert_sub',       'type' => 'textarea', 'rows' => 2, 'default_value' => 'No matter what vehicle you drive, we have the perfect battery to match.' ],
		],
	] );

	// ─────────────────────────────────────────────────────────────────────
	// HOME — Features Grid (4 fixed cards)
	// ─────────────────────────────────────────────────────────────────────
	$feature_defaults = [
		[ '365 DAY SERVICE',       '📅', 'https://batteryaustralia.com.au/wp-content/uploads/2025/06/Brisbane-CBD.png'  ],
		[ 'FAST SERVICE (60 MIN)', '⚡', 'https://batteryaustralia.com.au/wp-content/uploads/2025/06/Battery-Photo.png' ],
		[ 'NO CALL OUT FEES',      '💰', 'https://batteryaustralia.com.au/wp-content/uploads/2025/06/Brisbane-CBD.png'  ],
		[ 'LOCAL FAMILY BUSINESS', '🏠', 'https://batteryaustralia.com.au/wp-content/uploads/2025/06/Battery-Photo.png' ],
	];
	$feature_fields = [];
	for ( $i = 1; $i <= 4; $i++ ) {
		$d = $feature_defaults[ $i - 1 ];
		$feature_fields[] = [ 'key' => "field_feature_{$i}_title", 'label' => "Card {$i} — Title", 'name' => "feature_{$i}_title", 'type' => 'text',  'default_value' => $d[0] ];
		$feature_fields[] = [ 'key' => "field_feature_{$i}_icon",  'label' => "Card {$i} — Icon",  'name' => "feature_{$i}_icon",  'type' => 'text',  'default_value' => $d[1] ];
		$feature_fields[] = [ 'key' => "field_feature_{$i}_bg",    'label' => "Card {$i} — Background image", 'name' => "feature_{$i}_bg", 'type' => 'image', 'return_format' => 'url' ];
	}
	acf_add_local_field_group( [
		'key'      => 'group_ba_home_features',
		'title'    => 'Home — Features Grid (4 cards)',
		'menu_order' => 6,
		'location' => [ [ [ 'param' => 'page_type', 'operator' => '==', 'value' => 'front_page' ] ] ],
		'fields'   => $feature_fields,
	] );

	// ─────────────────────────────────────────────────────────────────────
	// HOME — Shop Categories Section heading
	// ─────────────────────────────────────────────────────────────────────
	acf_add_local_field_group( [
		'key'      => 'group_ba_home_cats',
		'title'    => 'Home — Shop Categories Section',
		'menu_order' => 7,
		'location' => [ [ [ 'param' => 'page_type', 'operator' => '==', 'value' => 'front_page' ] ] ],
		'fields'   => [
			[ 'key' => 'field_cats_eyebrow', 'label' => 'Eyebrow',    'name' => 'cats_eyebrow', 'type' => 'text', 'default_value' => 'Shop by Type' ],
			[ 'key' => 'field_cats_title',   'label' => 'Title',      'name' => 'cats_title',   'type' => 'text', 'default_value' => 'All Battery Types' ],
			[ 'key' => 'field_cats_sub',     'label' => 'Subtitle',   'name' => 'cats_sub',     'type' => 'text', 'default_value' => '460+ batteries in stock — shipped Australia-wide' ],
		],
	] );

	// ─────────────────────────────────────────────────────────────────────
	// HOME — Reviews Section heading
	// ─────────────────────────────────────────────────────────────────────
	acf_add_local_field_group( [
		'key'      => 'group_ba_home_reviews',
		'title'    => 'Home — Reviews Section',
		'menu_order' => 8,
		'location' => [ [ [ 'param' => 'page_type', 'operator' => '==', 'value' => 'front_page' ] ] ],
		'fields'   => [
			[ 'key' => 'field_reviews_eyebrow', 'label' => 'Eyebrow', 'name' => 'reviews_eyebrow', 'type' => 'text', 'default_value' => 'Google Reviews' ],
			[ 'key' => 'field_reviews_title',   'label' => 'Title',   'name' => 'reviews_title',   'type' => 'text', 'default_value' => "Here's What Our Customers Have to Say" ],
			[ 'key' => 'field_reviews_rating',  'label' => 'Aggregate rating (display)', 'name' => 'reviews_rating', 'type' => 'text', 'default_value' => '5.0' ],
		],
	] );

	// ─────────────────────────────────────────────────────────────────────
	// HOME — How It Works (4 fixed steps)
	// ─────────────────────────────────────────────────────────────────────
	$step_defaults = [
		[ 'Call or Book',     'Call %PHONE% or fill our quick form. Tell us your location and vehicle.' ],
		[ 'We Dispatch',      'Our nearest technician is dispatched immediately with a fully stocked van.' ],
		[ 'Fitted On Site',   'Battery tested, supplied and fitted at your location. Usually done in 30 minutes.' ],
		[ 'Back on the Road', 'We test the charging system before leaving. You drive away with a 3-year warranty.' ],
	];
	$step_fields = [
		[ 'key' => 'field_hiw_eyebrow', 'label' => 'Eyebrow', 'name' => 'hiw_eyebrow', 'type' => 'text', 'default_value' => 'The Process' ],
		[ 'key' => 'field_hiw_title',   'label' => 'Title',   'name' => 'hiw_title',   'type' => 'text', 'default_value' => 'How It Works' ],
		[ 'key' => 'field_hiw_sub',     'label' => 'Subtitle','name' => 'hiw_sub',     'type' => 'text', 'default_value' => '4 simple steps to getting back on the road' ],
	];
	for ( $i = 1; $i <= 4; $i++ ) {
		$d = $step_defaults[ $i - 1 ];
		$step_fields[] = [ 'key' => "field_hiw_{$i}_title", 'label' => "Step {$i} — Title",       'name' => "hiw_{$i}_title", 'type' => 'text',     'default_value' => $d[0] ];
		$step_fields[] = [ 'key' => "field_hiw_{$i}_desc",  'label' => "Step {$i} — Description", 'name' => "hiw_{$i}_desc",  'type' => 'textarea', 'rows' => 2, 'default_value' => $d[1] ];
	}
	acf_add_local_field_group( [
		'key'      => 'group_ba_home_hiw',
		'title'    => 'Home — How It Works (4 steps)',
		'menu_order' => 9,
		'location' => [ [ [ 'param' => 'page_type', 'operator' => '==', 'value' => 'front_page' ] ] ],
		'fields'   => $step_fields,
	] );

	// ─────────────────────────────────────────────────────────────────────
	// HOME — Emergency CTA strip
	// ─────────────────────────────────────────────────────────────────────
	acf_add_local_field_group( [
		'key'      => 'group_ba_home_cta',
		'title'    => 'Home — Emergency CTA',
		'menu_order' => 10,
		'location' => [ [ [ 'param' => 'page_type', 'operator' => '==', 'value' => 'front_page' ] ] ],
		'fields'   => [
			[ 'key' => 'field_cta_title',    'label' => 'Title',                   'name' => 'cta_title',    'type' => 'text',     'default_value' => 'Dead Battery Right Now?' ],
			[ 'key' => 'field_cta_sub',      'label' => 'Subtitle',                'name' => 'cta_sub',      'type' => 'textarea', 'rows' => 2, 'default_value' => "Don't fill out a form — call us now and we'll be there in under 60 minutes." ],
			[ 'key' => 'field_cta_fineprint','label' => 'Fine print (under phone)','name' => 'cta_fineprint','type' => 'text',     'default_value' => 'Available 24/7 — 365 days a year including public holidays' ],
		],
	] );

	// ─────────────────────────────────────────────────────────────────────
	// SERVICE PAGES — FAQ + Detail Content (only on detailed service pages)
	// ─────────────────────────────────────────────────────────────────────
	$faq_defaults = [
		[ 'How quickly can you replace my battery?', 'We aim to arrive within 60 minutes or less across Brisbane and the Gold Coast. Most jobs are completed in under 30 minutes on-site.' ],
		[ 'How much does a mobile battery replacement cost?', 'Prices vary by battery type and vehicle. We stock a wide range starting from around $140 for small vehicles. Call us for an instant quote — no hidden fees.' ],
		[ 'Do you charge a call-out fee?', 'Absolutely not. Battery Australia charges zero call-out fees for mobile battery replacement across Brisbane and the Gold Coast.' ],
		[ 'What battery brands do you stock?', 'We carry Century, Bosch, Varta, Yuasa, Deka, Amptron, Deltec, Remco, Optima, Trojan, Elivate Lithium, Katana and more. All premium quality batteries suitable for Australian conditions.' ],
		[ 'Do you replace batteries on weekends and public holidays?', 'Yes! We operate 24/7, 365 days a year — including all public holidays and late nights. No surcharges for after-hours service.' ],
		[ "What happens if you don't have my battery in stock?", "Our vans are stocked with the most common battery sizes. If we don't have your exact battery, we'll source it and get to you as quickly as possible. Call us first and we'll confirm availability." ],
		[ 'Do you offer a warranty?', "Yes. All batteries come with a minimum 3-year manufacturer's warranty. Buy and fit with us to get up to 6 months additional warranty." ],
		[ 'Can you replace batteries for all car makes and models?', 'Yes — we service all makes including Toyota, Ford, Holden, BMW, Mercedes, Audi, Hyundai, Kia, Nissan, Mazda, Subaru, Honda, Volkswagen and many more.' ],
	];
	$svc_fields = [
		[ 'key' => 'field_svc_intro_eyebrow', 'label' => 'Intro section — Eyebrow', 'name' => 'svc_intro_eyebrow', 'type' => 'text',    'default_value' => "Brisbane's #1 Mobile Battery Service" ],
		[ 'key' => 'field_svc_intro_h2',      'label' => 'Intro section — Heading', 'name' => 'svc_intro_h2',      'type' => 'text',    'default_value' => 'CAR BATTERY REPLACEMENT FOR ALL VEHICLES' ],
		[ 'key' => 'field_svc_intro_body',    'label' => 'Intro section — Body paragraphs', 'name' => 'svc_intro_body', 'type' => 'wysiwyg', 'toolbar' => 'basic', 'media_upload' => 0,
			'default_value' => "<p>Stuck or stranded in Brisbane? Battery Australia is here to help when you need it most. Our mobile battery service comes directly to you, saving you the hassle of towing or waiting at a workshop.</p>\n<p>Our fully equipped vans and skilled technicians are positioned across Brisbane and the Gold Coast, ready to provide quick and dependable assistance. Whether you're at home, at work, or stranded roadside, we'll be there when you need us.</p>\n<p>From quick jump starts to complete battery replacements, we aim to get you back on the road within 60 minutes — most of the time even sooner.</p>",
		],
	];
	for ( $i = 1; $i <= 8; $i++ ) {
		$d = $faq_defaults[ $i - 1 ];
		$svc_fields[] = [ 'key' => "field_svc_faq_{$i}_q", 'label' => "FAQ {$i} — Question", 'name' => "svc_faq_{$i}_q", 'type' => 'text',     'default_value' => $d[0] ];
		$svc_fields[] = [ 'key' => "field_svc_faq_{$i}_a", 'label' => "FAQ {$i} — Answer",   'name' => "svc_faq_{$i}_a", 'type' => 'textarea', 'rows' => 3, 'default_value' => $d[1] ];
	}
	acf_add_local_field_group( [
		'key'      => 'group_ba_service_detail',
		'title'    => 'Service Page — Detailed Content + FAQ',
		'menu_order' => 1,
		'location' => [ [
			[ 'param' => 'page_parent', 'operator' => '==', 'value' => 18 ], // 18 = battery-replacement parent page
		] ],
		'fields'   => $svc_fields,
	] );
}

/**
 * Convenience accessor that reads an ACF field with a fallback when the field
 * is unset or empty. Required so the front-end never breaks if a key is renamed
 * or ACF is deactivated.
 */
function ba_field( string $name, $post_id = null, $fallback = '' ) {
	if ( ! function_exists( 'get_field' ) ) { return $fallback; }
	$value = get_field( $name, $post_id );
	if ( $value !== null && $value !== false && $value !== '' ) {
		return $value;
	}
	// Fall back to the registered ACF default_value (read from local field definition,
	// works even before the post has been saved with this field).
	if ( function_exists( 'acf_get_local_field' ) ) {
		$field = acf_get_local_field( $name );
		if ( is_array( $field ) && isset( $field['default_value'] ) && $field['default_value'] !== '' ) {
			return $field['default_value'];
		}
	}
	if ( function_exists( 'acf_get_field' ) ) {
		$field = acf_get_field( $name );
		if ( is_array( $field ) && isset( $field['default_value'] ) && $field['default_value'] !== '' ) {
			return $field['default_value'];
		}
	}
	return $fallback;
}
