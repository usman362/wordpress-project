<?php
/**
 * Primary navigation — WP Nav Menu integration.
 *
 * Manages: BA_Nav_Walker (renders the Battery Australia markup —
 * `has-dropdown` parents, `dropdown` sub-menus, caret, `active`, `specials-link`)
 * + an auto-seed routine that creates a default menu on first theme activation,
 * with all the original items pre-populated, and assigns it to the `primary` location.
 *
 * After auto-seeding, the menu is a normal WP nav menu — admin manages it from
 * Appearance → Menus.
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

// ────────────────────────────────────────────────────────────────────────────
// Custom walker
// ────────────────────────────────────────────────────────────────────────────
class BA_Nav_Walker extends Walker_Nav_Menu {

	/** Sub-menu opening — replaces WP's `sub-menu` class with our `dropdown`. */
	public function start_lvl( &$output, $depth = 0, $args = null ) {
		$output .= '<ul class="dropdown">';
	}

	/** Render each <li>…<a>…</a>. Adds `has-dropdown` + caret to parents, `active` to current. */
	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		$wp_classes = empty( $item->classes ) ? [] : (array) $item->classes;

		$out_classes = [];
		if ( in_array( 'menu-item-has-children', $wp_classes, true ) ) {
			$out_classes[] = 'has-dropdown';
		}
		if (
			in_array( 'current-menu-item', $wp_classes, true ) ||
			in_array( 'current-menu-parent', $wp_classes, true ) ||
			in_array( 'current-menu-ancestor', $wp_classes, true )
		) {
			$out_classes[] = 'active';
		}
		// Honour any custom CSS class admins set in the menu UI (Screen Options → CSS classes).
		foreach ( $wp_classes as $c ) {
			if ( $c === 'specials-link' ) {
				$out_classes[] = 'specials-link';
			}
		}
		$out_classes = array_unique( $out_classes );
		$class_attr  = $out_classes ? ' class="' . esc_attr( implode( ' ', $out_classes ) ) . '"' : '';

		$caret = in_array( 'menu-item-has-children', $wp_classes, true ) ? ' <span class="caret">▾</span>' : '';
		$href  = ! empty( $item->url ) ? $item->url : '#';

		$output .= sprintf(
			'<li%s><a href="%s">%s%s</a>',
			$class_attr,
			esc_url( $href ),
			esc_html( $item->title ),
			$caret
		);
	}
}

// ────────────────────────────────────────────────────────────────────────────
// Default menu structure (used by both auto-seed AND fallback render)
// ────────────────────────────────────────────────────────────────────────────

/** The flat list of items the default menu should contain. Children = nested array. */
function ba_default_menu_items(): array {
	$shop_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );

	return [
		[ 'title' => 'Home',     'url' => home_url( '/' ) ],
		[ 'title' => 'About Us', 'url' => home_url( '/about-us/' ) ],
		[
			'title' => 'Battery Replacement',
			'url'   => '#',
			'children' => [
				[ 'title' => 'Car Batteries',        'url' => home_url( '/battery-replacement/car-batteries/' ) ],
				[ 'title' => 'Golf Cart Batteries',  'url' => home_url( '/battery-replacement/golf-cart-batteries/' ) ],
				[ 'title' => 'Marine Batteries',     'url' => home_url( '/battery-replacement/marine-batteries/' ) ],
				[ 'title' => 'Motorcycle Batteries', 'url' => home_url( '/battery-replacement/motorcycle-batteries/' ) ],
				[ 'title' => 'NBN Batteries',        'url' => home_url( '/battery-replacement/nbn-batteries/' ) ],
				[ 'title' => 'Truck Batteries',      'url' => home_url( '/battery-replacement/truck-batteries/' ) ],
			],
		],
		[ 'title' => 'Service Area', 'url' => home_url( '/service-area/' ) ],
		[
			'title' => 'Shop',
			'url'   => $shop_url,
			'children' => [
				[ 'title' => 'Car Batteries',                'url' => home_url( '/product-category/car-batteries/' ) ],
				[ 'title' => 'Camping, Caravan & Motorhome', 'url' => home_url( '/product-category/camping-caravan-motorhome/' ) ],
				[ 'title' => 'Chargers & Accessories',       'url' => home_url( '/product-category/chargers-accessories/' ) ],
				[ 'title' => 'Deep Cycle Batteries',         'url' => home_url( '/product-category/deep-cycle-batteries/' ) ],
				[ 'title' => 'Golf Cart Batteries',          'url' => home_url( '/product-category/golf-cart-batteries/' ) ],
				[ 'title' => 'Home Office & Work',           'url' => home_url( '/product-category/home-office-work/' ) ],
				[ 'title' => 'Heavy Duty Truck Batteries',   'url' => home_url( '/product-category/truck-batteries/' ) ],
				[ 'title' => 'Lithium Batteries',            'url' => home_url( '/product-category/lithium-batteries/' ) ],
				[ 'title' => 'Mobility Scooter Batteries',   'url' => home_url( '/product-category/mobility-scooter-batteries/' ) ],
				[ 'title' => 'Marine Batteries',             'url' => home_url( '/product-category/marine-batteries/' ) ],
				[ 'title' => 'Motor Bike Batteries',         'url' => home_url( '/product-category/motor-bike-batteries/' ) ],
				[ 'title' => 'Portable Power Packs',         'url' => home_url( '/product-category/portable-power-packs/' ) ],
				[ 'title' => 'Solar Batteries',              'url' => home_url( '/product-category/solar-batteries/' ) ],
				[ 'title' => 'Solar Kits & Accessories',     'url' => home_url( '/product-category/solar-kits-accessories/' ) ],
				[ 'title' => 'Work & Industrial Batteries',  'url' => home_url( '/product-category/work-industrial-batteries/' ) ],
			],
		],
		[
			'title' => 'Brands',
			'url'   => '#',
			'children' => [
				[ 'title' => 'Century',                  'url' => home_url( '/brand/century/' ) ],
				[ 'title' => 'Bosch',                    'url' => home_url( '/brand/bosch/' ) ],
				[ 'title' => 'Deka',                     'url' => home_url( '/brand/deka/' ) ],
				[ 'title' => 'Elito',                    'url' => home_url( '/brand/elito/' ) ],
				[ 'title' => 'Katana',                   'url' => home_url( '/brand/katana/' ) ],
				[ 'title' => 'Remco',                    'url' => home_url( '/brand/remco/' ) ],
				[ 'title' => 'Amptron',                  'url' => home_url( '/brand/amptron/' ) ],
				[ 'title' => 'Yuasa',                    'url' => home_url( '/brand/yuasa/' ) ],
				[ 'title' => 'Deltec',                   'url' => home_url( '/brand/deltec/' ) ],
				[ 'title' => 'Optima Batteries',         'url' => home_url( '/brand/optima/' ) ],
				[ 'title' => 'Trojan',                   'url' => home_url( '/brand/trojan/' ) ],
				[ 'title' => 'Varta',                    'url' => home_url( '/brand/varta/' ) ],
				[ 'title' => 'Elivate Lithium Battery',  'url' => home_url( '/brand/elivate-lithium/' ) ],
			],
		],
		[ 'title' => 'SPECIALS',  'url' => home_url( '/specials/' ),    'classes' => [ 'specials-link' ] ],
		[ 'title' => 'Contact Us','url' => home_url( '/contact-us/' ) ],
	];
}

// ────────────────────────────────────────────────────────────────────────────
// Auto-seed
// ────────────────────────────────────────────────────────────────────────────

/**
 * Idempotent: creates the "Primary Menu" with default items + assigns it to
 * the `primary` location, but only if no menu is currently assigned there.
 * Returns the menu term ID (existing or newly created).
 */
function ba_seed_primary_menu( bool $force = false ): int {
	$locations = get_nav_menu_locations();
	if ( ! $force && ! empty( $locations['primary'] ) ) {
		return (int) $locations['primary']; // already assigned, nothing to do
	}

	$menu_name = 'Primary Menu';
	$menu      = wp_get_nav_menu_object( $menu_name );
	$menu_id   = $menu ? (int) $menu->term_id : (int) wp_create_nav_menu( $menu_name );

	if ( is_wp_error( $menu_id ) || ! $menu_id ) { return 0; }

	// If the menu already has items and we're not forcing, just assign the location.
	$existing = wp_get_nav_menu_items( $menu_id );
	if ( ! $force && ! empty( $existing ) ) {
		ba_assign_menu_to_primary( $menu_id );
		return $menu_id;
	}

	// Wipe existing items if force-seeding.
	if ( $force && ! empty( $existing ) ) {
		foreach ( $existing as $item ) {
			wp_delete_post( $item->ID, true );
		}
	}

	// Insert top-level items + their children.
	foreach ( ba_default_menu_items() as $item ) {
		$parent_id = ba_insert_nav_item( $menu_id, $item, 0 );
		if ( ! empty( $item['children'] ) && $parent_id ) {
			foreach ( $item['children'] as $child ) {
				ba_insert_nav_item( $menu_id, $child, $parent_id );
			}
		}
	}

	ba_assign_menu_to_primary( $menu_id );
	return $menu_id;
}

function ba_insert_nav_item( int $menu_id, array $item, int $parent_id ): int {
	$args = [
		'menu-item-title'     => $item['title'],
		'menu-item-url'       => $item['url'] ?? '#',
		'menu-item-type'      => 'custom',
		'menu-item-status'    => 'publish',
		'menu-item-parent-id' => $parent_id,
	];
	if ( ! empty( $item['classes'] ) ) {
		$args['menu-item-classes'] = is_array( $item['classes'] ) ? implode( ' ', $item['classes'] ) : (string) $item['classes'];
	}
	$id = wp_update_nav_menu_item( $menu_id, 0, $args );
	return is_wp_error( $id ) ? 0 : (int) $id;
}

function ba_assign_menu_to_primary( int $menu_id ): void {
	$locations            = get_theme_mod( 'nav_menu_locations', [] );
	$locations['primary'] = $menu_id;
	set_theme_mod( 'nav_menu_locations', $locations );
}

/** Auto-seed when the theme is switched to (one-time). */
add_action( 'after_switch_theme', function () {
	ba_seed_primary_menu( false );
} );

// ────────────────────────────────────────────────────────────────────────────
// Static fallback — used by header.php if no menu has been assigned yet
// (only happens on a brand-new install before after_switch_theme has run,
//  or if an admin un-assigns the location).
// ────────────────────────────────────────────────────────────────────────────

function ba_render_fallback_menu(): void {
	$walker_items = ba_default_menu_items();
	echo '<ul class="nav-menu" id="nav-menu">';
	foreach ( $walker_items as $item ) {
		$has_children = ! empty( $item['children'] );
		$classes      = [];
		if ( $has_children ) { $classes[] = 'has-dropdown'; }
		if ( ! empty( $item['classes'] ) ) {
			$classes = array_merge( $classes, (array) $item['classes'] );
		}
		$class_attr = $classes ? ' class="' . esc_attr( implode( ' ', $classes ) ) . '"' : '';
		$caret      = $has_children ? ' <span class="caret">▾</span>' : '';

		printf( '<li%s><a href="%s">%s%s</a>', $class_attr, esc_url( $item['url'] ), esc_html( $item['title'] ), $caret );

		if ( $has_children ) {
			echo '<ul class="dropdown">';
			foreach ( $item['children'] as $child ) {
				printf( '<li><a href="%s">%s</a></li>', esc_url( $child['url'] ), esc_html( $child['title'] ) );
			}
			echo '</ul>';
		}
		echo '</li>';
	}
	echo '</ul>';
}
