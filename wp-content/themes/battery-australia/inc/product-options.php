<?php
/**
 * Single-product "Battery Only / Battery + Fitting" option.
 * Captures the radio choice on add-to-cart, displays it in cart/checkout,
 * and adds a $20 fitting fee per fitted item via woocommerce_cart_calculate_fees.
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

/** Per-unit fitting fee, sourced from Settings → Battery Australia → Pricing. */
function ba_fitting_fee(): float {
	return (float) ba_setting( 'fitting_fee', '20' );
}

/** Capture the radio selection on add-to-cart and stash it on the cart item. */
add_filter( 'woocommerce_add_cart_item_data', function ( array $cart_item_data, int $product_id ) {
	if ( isset( $_POST['ba_fitting_option'] ) && $_POST['ba_fitting_option'] === 'battery_fitted' ) {
		$cart_item_data['ba_fitting'] = 'battery_fitted';
		// Make this cart line UNIQUE so it doesn't merge with a "battery_only" line of the same product.
		$cart_item_data['unique_key'] = md5( microtime() . wp_rand() );
	}
	return $cart_item_data;
}, 10, 2 );

/** Show the "Battery + Fitting Service" tag in the cart line item display. */
add_filter( 'woocommerce_get_item_data', function ( array $item_data, array $cart_item ) {
	if ( ! empty( $cart_item['ba_fitting'] ) && $cart_item['ba_fitting'] === 'battery_fitted' ) {
		$item_data[] = [
			'name'    => 'Service',
			'value'   => 'Battery + Fitting (+' . wp_strip_all_tags( wc_price( ba_fitting_fee() ) ) . ' / unit)',
			'display' => '',
		];
	}
	return $item_data;
}, 10, 2 );

/** Add a $20-per-unit fitting fee for every cart line flagged as fitted. */
add_action( 'woocommerce_cart_calculate_fees', function ( WC_Cart $cart ) {
	if ( is_admin() && ! defined( 'DOING_AJAX' ) ) { return; }

	$fitted_units = 0;
	foreach ( $cart->get_cart() as $cart_item ) {
		if ( ! empty( $cart_item['ba_fitting'] ) && $cart_item['ba_fitting'] === 'battery_fitted' ) {
			$fitted_units += (int) $cart_item['quantity'];
		}
	}
	if ( $fitted_units > 0 ) {
		$cart->add_fee( 'Battery Fitting Service', ba_fitting_fee() * $fitted_units, true /* taxable */ );
	}
} );

/** Persist the fitting flag onto the order line item meta so it shows on order pages + emails. */
add_action( 'woocommerce_checkout_create_order_line_item', function ( $line_item, $cart_item_key, $values ) {
	if ( ! empty( $values['ba_fitting'] ) && $values['ba_fitting'] === 'battery_fitted' ) {
		$line_item->add_meta_data( 'Service', 'Battery + Fitting' );
	}
}, 10, 3 );
