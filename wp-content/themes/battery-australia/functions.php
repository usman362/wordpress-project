<?php
/**
 * Battery Australia — theme bootstrap.
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'BA_THEME_VERSION', '1.0.0' );
define( 'BA_THEME_DIR', get_stylesheet_directory() );
define( 'BA_THEME_URI', get_stylesheet_directory_uri() );

require_once BA_THEME_DIR . '/inc/site-settings.php';
require_once BA_THEME_DIR . '/inc/page-meta.php';
require_once BA_THEME_DIR . '/inc/nav-menu.php';
require_once BA_THEME_DIR . '/inc/acf-fields.php';
require_once BA_THEME_DIR . '/inc/admin-ux.php';
require_once BA_THEME_DIR . '/inc/service-config.php';
require_once BA_THEME_DIR . '/inc/shop-filters.php';
require_once BA_THEME_DIR . '/inc/cart-drawer.php';
require_once BA_THEME_DIR . '/inc/product-options.php';

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', [ 'search-form', 'gallery', 'caption', 'style', 'script' ] );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );

	// WooCommerce
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	register_nav_menus( [
		'primary' => __( 'Primary Navigation', 'battery-australia' ),
		'footer'  => __( 'Footer Useful Links', 'battery-australia' ),
	] );
} );

add_action( 'wp_enqueue_scripts', function () {
	// Theme metadata stylesheet (required by WP, but empty of styles).
	wp_enqueue_style( 'ba-style', get_stylesheet_uri(), [], BA_THEME_VERSION );

	// Google Fonts.
	wp_enqueue_style(
		'ba-fonts',
		'https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@500;600;700;800;900&family=Barlow:wght@400;500;600;700&display=swap',
		[],
		null
	);

	// Main app styles ported from Laravel.
	wp_enqueue_style( 'ba-app', BA_THEME_URI . '/assets/css/app.css', [ 'ba-style' ], BA_THEME_VERSION );

	// Main app script ported from Laravel.
	wp_enqueue_script( 'ba-app', BA_THEME_URI . '/assets/js/app.js', [], BA_THEME_VERSION, true );

	// WooCommerce field/notice overrides — only on WC pages.
	if ( function_exists( 'is_woocommerce' ) && ( is_woocommerce() || is_cart() || is_checkout() || is_account_page() ) ) {
		wp_enqueue_style( 'ba-wc-overrides', BA_THEME_URI . '/assets/css/wc-overrides.css', [ 'ba-app' ], BA_THEME_VERSION );
	}
} );

/**
 * Resolve a URL the way the Laravel views did, so header/footer markup stays close to the original.
 * Falls back to home_url() with a slug when the WP page/term isn't available yet.
 */
function ba_url( string $key, string $arg = '' ): string {
	switch ( $key ) {
		case 'home':         return home_url( '/' );
		case 'about':        return home_url( '/about-us/' );
		case 'contact':      return home_url( '/contact-us/' );
		case 'privacy':      return home_url( '/privacy-policy/' );
		case 'returns':      return home_url( '/returns-policy/' );
		case 'warranty':     return home_url( '/warranty-claims/' );
		case 'specials':     return home_url( '/specials/' );
		case 'service-area': return home_url( '/service-area/' );

		case 'service.car':        return home_url( '/battery-replacement/car-batteries/' );
		case 'service.golf':       return home_url( '/battery-replacement/golf-cart-batteries/' );
		case 'service.marine':     return home_url( '/battery-replacement/marine-batteries/' );
		case 'service.motorcycle': return home_url( '/battery-replacement/motorcycle-batteries/' );
		case 'service.nbn':        return home_url( '/battery-replacement/nbn-batteries/' );
		case 'service.truck':      return home_url( '/battery-replacement/truck-batteries/' );

		case 'shop':
			return function_exists( 'wc_get_page_permalink' )
				? wc_get_page_permalink( 'shop' )
				: home_url( '/shop/' );

		case 'cart.index':
			return function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/cart/' );

		case 'checkout.index':
			return function_exists( 'wc_get_checkout_url' ) ? wc_get_checkout_url() : home_url( '/checkout/' );

		case 'search':
			return home_url( '/' );

		case 'category.show':
			$term = get_term_by( 'slug', $arg, 'product_cat' );
			return $term ? get_term_link( $term ) : home_url( "/product-category/{$arg}/" );

		case 'brand.show':
			$tax = taxonomy_exists( 'product_brand' ) ? 'product_brand' : null;
			if ( $tax ) {
				$term = get_term_by( 'slug', $arg, $tax );
				if ( $term ) { return get_term_link( $term ); }
			}
			return home_url( "/brand/{$arg}/" );
	}
	return home_url( '/' );
}

/**
 * Returns an <img> tag for a product, falling back to the external image URL
 * stored in `_ba_image_url` meta when no WP attachment is attached.
 * (Migrated products from Laravel reference production image URLs directly.)
 */
function ba_product_image_html( WC_Product $product, string $size = 'woocommerce_thumbnail', array $attr = [] ): string {
	if ( $product->get_image_id() > 0 ) {
		return $product->get_image( $size, $attr );
	}
	$external = (string) $product->get_meta( '_ba_image_url' );
	if ( $external ) {
		$default_attr = [ 'loading' => 'lazy', 'decoding' => 'async', 'alt' => $product->get_name() ];
		$merged       = array_merge( $default_attr, $attr );
		$attr_str     = '';
		foreach ( $merged as $k => $v ) {
			$attr_str .= sprintf( ' %s="%s"', esc_attr( $k ), esc_attr( $v ) );
		}
		return sprintf( '<img src="%s"%s />', esc_url( $external ), $attr_str );
	}
	// Final fallback: WC placeholder.
	return $product->get_image( $size, $attr );
}

function ba_product_image_url( WC_Product $product, string $size = 'woocommerce_thumbnail' ): string {
	if ( $product->get_image_id() > 0 ) {
		$url = wp_get_attachment_image_url( $product->get_image_id(), $size );
		if ( $url ) { return $url; }
	}
	$external = (string) $product->get_meta( '_ba_image_url' );
	return $external ?: wc_placeholder_img_src( $size );
}

/** Active-class helper — true when current request matches the given key. */
function ba_is( string $key ): bool {
	if ( $key === 'home' ) { return is_front_page() || is_home(); }
	return false;
}

/**
 * Contact form handler — replaces the Laravel POST endpoint behind contact.blade.php.
 * Sends an email to the admin address and redirects back with a success flag.
 */
add_action( 'admin_post_nopriv_ba_contact_submit', 'ba_handle_contact_submit' );
add_action( 'admin_post_ba_contact_submit',        'ba_handle_contact_submit' );
function ba_handle_contact_submit(): void {
	check_admin_referer( 'ba_contact', 'ba_contact_nonce' );

	$name    = sanitize_text_field( $_POST['name']         ?? '' );
	$phone   = sanitize_text_field( $_POST['phone']        ?? '' );
	$email   = sanitize_email(      $_POST['email']        ?? '' );
	$vehicle = sanitize_text_field( $_POST['vehicle_make'] ?? '' );
	$loc     = sanitize_text_field( $_POST['location']     ?? '' );
	$msg     = sanitize_textarea_field( $_POST['message']  ?? '' );

	$body  = "Name: {$name}\nPhone: {$phone}\nEmail: {$email}\nVehicle: {$vehicle}\nLocation: {$loc}\n\nMessage:\n{$msg}";
	$to    = get_option( 'admin_email' );
	$subj  = sprintf( '[%s] New contact form submission', get_bloginfo( 'name' ) );
	$hdrs  = $email ? [ "Reply-To: {$name} <{$email}>" ] : [];

	wp_mail( $to, $subj, $body, $hdrs );

	wp_safe_redirect( add_query_arg( 'ba_contact', 'sent', ba_url( 'contact' ) ) );
	exit;
}

/* Service-booking form handler now lives in the battery-bookings plugin. */
