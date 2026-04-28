<?php
/**
 * Mini-cart drawer wiring — WooCommerce fragments + helper renderers.
 * The drawer markup itself lives in footer.php; this file keeps it in sync with the cart.
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

/**
 * Renders the contents of the drawer items list.
 */
function ba_render_drawer_items_html(): string {
	if ( ! function_exists( 'WC' ) || ! WC()->cart ) { return ''; }

	if ( WC()->cart->is_empty() ) {
		return '<div class="cart-drawer-items" id="drawer-items"><p class="cart-empty-msg">Your cart is empty.</p></div>';
	}

	ob_start();
	?>
	<div class="cart-drawer-items" id="drawer-items">
		<?php foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) :
			$_product = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
			if ( ! $_product || ! $_product->exists() || $cart_item['quantity'] <= 0 ) { continue; }
			$thumb = $_product->get_image( [ 56, 56 ] );
			$line  = WC()->cart->get_product_subtotal( $_product, $cart_item['quantity'] );
			$link  = $_product->is_visible() ? $_product->get_permalink( $cart_item ) : '';
			?>
			<div class="drawer-item" style="display:flex;gap:10px;padding:10px 0;border-bottom:1px solid var(--border)">
				<div style="flex-shrink:0">
					<?php if ( $link ) : ?>
						<a href="<?php echo esc_url( $link ); ?>"><?php echo $thumb; // phpcs:ignore ?></a>
					<?php else : ?>
						<?php echo $thumb; // phpcs:ignore ?>
					<?php endif; ?>
				</div>
				<div style="flex:1;min-width:0">
					<div style="font-size:13px;font-weight:600;line-height:1.3;margin-bottom:3px"><?php echo esc_html( $_product->get_name() ); ?></div>
					<div style="font-size:12px;color:var(--text-muted)">
						Qty: <?php echo (int) $cart_item['quantity']; ?>
					</div>
				</div>
				<div style="font-family:var(--font-head);font-size:14px;font-weight:900;color:var(--red);align-self:center;white-space:nowrap"><?php echo wp_kses_post( $line ); ?></div>
				<a href="<?php echo esc_url( wc_get_cart_remove_url( $cart_item_key ) ); ?>" style="color:var(--text-muted);align-self:flex-start;font-size:14px;text-decoration:none" aria-label="Remove">✕</a>
			</div>
		<?php endforeach; ?>
	</div>
	<?php
	return (string) ob_get_clean();
}

/**
 * WooCommerce cart fragments — keep header badge + drawer in sync after AJAX add-to-cart / remove.
 */
add_filter( 'woocommerce_add_to_cart_fragments', function ( $fragments ) {
	$count    = function_exists( 'WC' ) ? WC()->cart->get_cart_contents_count() : 0;
	$subtotal = function_exists( 'WC' ) ? wc_price( WC()->cart->get_subtotal() )  : wc_price( 0 );

	$fragments['span#cart-count']    = '<span class="cart-badge" id="cart-count">' . esc_html( $count ) . '</span>';
	$fragments['span#drawer-count']  = '<span id="drawer-count">' . esc_html( $count ) . '</span>';
	$fragments['div#drawer-items']   = ba_render_drawer_items_html();
	$fragments['strong#drawer-total']= '<strong id="drawer-total">' . wp_kses_post( $subtotal ) . '</strong>';
	return $fragments;
} );

/**
 * Pass cart-drawer URLs to JS.
 */
add_action( 'wp_enqueue_scripts', function () {
	wp_register_script( 'ba-cart-drawer', BA_THEME_URI . '/assets/js/cart-drawer.js', [ 'jquery', 'wc-add-to-cart' ], BA_THEME_VERSION, true );
	wp_localize_script( 'ba-cart-drawer', 'BA_CART', [
		'cart_url'     => wc_get_cart_url(),
		'checkout_url' => wc_get_checkout_url(),
	] );
	wp_enqueue_script( 'ba-cart-drawer' );
}, 20 );
