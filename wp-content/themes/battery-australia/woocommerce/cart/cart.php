<?php
/**
 * Cart page — ported from resources/views/pages/cart.blade.php.
 * Uses WooCommerce native cart actions (quantity update, remove, coupon, shipping calc)
 * but with the Battery Australia visual layout.
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

do_action( 'woocommerce_before_cart' );

$free_shipping_min = 150;
$cart_subtotal     = (float) WC()->cart->get_subtotal();
$free_remaining    = max( 0, $free_shipping_min - $cart_subtotal );
$progress_pct      = $free_shipping_min > 0 ? min( 100, ( ( $free_shipping_min - $free_remaining ) / $free_shipping_min ) * 100 ) : 100;
$applied_coupons   = WC()->cart->get_applied_coupons();
$cart_total_raw    = (float) WC()->cart->get_total( 'edit' );
$afterpay_split    = wc_price( $cart_total_raw / 4 );
?>

<div style="background:var(--bg-light);padding:24px 0">
  <div class="container">
    <h1 style="font-family:var(--font-head);font-size:32px;font-weight:900;text-transform:uppercase">Shopping Cart</h1>
  </div>
</div>

<div style="padding:32px 0 60px">
  <div class="container">

    <form class="woocommerce-cart-form" action="<?php echo esc_url( wc_get_cart_url() ); ?>" method="post">
      <?php do_action( 'woocommerce_before_cart_table' ); ?>

      <div class="cart-layout">

        <?php /* ── LEFT: Cart Items ─────────────────────────────── */ ?>
        <div>

          <?php if ( $free_remaining > 0 ) : ?>
          <div style="background:var(--blue-light);border:1px solid var(--blue);border-radius:var(--radius-lg);padding:14px 16px;margin-bottom:20px;font-size:14px">
            🚚 Spend <strong><?php echo wp_kses_post( wc_price( $free_remaining ) ); ?></strong> more to get <strong>FREE shipping!</strong>
            <div style="margin-top:8px;background:#c7d7f7;border-radius:4px;height:6px;overflow:hidden">
              <div style="width:<?php echo esc_attr( $progress_pct ); ?>%;height:100%;background:var(--blue);border-radius:4px;transition:width .4s"></div>
            </div>
          </div>
          <?php else : ?>
          <div style="background:var(--green-light);border:1px solid var(--green);border-radius:var(--radius-lg);padding:12px 16px;margin-bottom:20px;font-size:14px;color:var(--green);font-weight:600">
            🎉 You've qualified for FREE shipping!
          </div>
          <?php endif; ?>

          <table class="cart-table">
            <thead>
              <tr>
                <th colspan="2">Product</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Subtotal</th>
                <th></th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) :
                $_product   = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
                $product_id = apply_filters( 'woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key );
                if ( ! $_product || ! $_product->exists() || $cart_item['quantity'] <= 0 ) { continue; }
                $product_permalink = apply_filters( 'woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink( $cart_item ) : '', $cart_item, $cart_item_key );
                $thumb             = apply_filters( 'woocommerce_cart_item_thumbnail', $_product->get_image(), $cart_item, $cart_item_key );
                $name              = apply_filters( 'woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key );
                $unit              = apply_filters( 'woocommerce_cart_item_price', WC()->cart->get_product_price( $_product ), $cart_item, $cart_item_key );
                $line              = apply_filters( 'woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal( $_product, $cart_item['quantity'] ), $cart_item, $cart_item_key );
                $sku               = $_product->get_sku();
                ?>
                <tr id="cart-row-<?php echo esc_attr( $cart_item_key ); ?>" class="woocommerce-cart-form__cart-item <?php echo esc_attr( apply_filters( 'woocommerce_cart_item_class', 'cart_item', $cart_item, $cart_item_key ) ); ?>">
                  <td style="width:88px">
                    <?php if ( $product_permalink ) : ?>
                      <a href="<?php echo esc_url( $product_permalink ); ?>"><?php echo $_product->get_image( [ 72, 72 ], [ 'class' => 'cart-product-img' ] ); // phpcs:ignore ?></a>
                    <?php else : ?>
                      <?php echo $_product->get_image( [ 72, 72 ], [ 'class' => 'cart-product-img' ] ); // phpcs:ignore ?>
                    <?php endif; ?>
                  </td>
                  <td>
                    <?php if ( $product_permalink ) : ?>
                      <a href="<?php echo esc_url( $product_permalink ); ?>" style="font-weight:600;font-size:14px;color:var(--text)"><?php echo wp_kses_post( $name ); ?></a>
                    <?php else : ?>
                      <span style="font-weight:600;font-size:14px"><?php echo wp_kses_post( $name ); ?></span>
                    <?php endif; ?>
                    <?php if ( $sku ) : ?>
                      <div style="font-size:12px;color:var(--text-muted);margin-top:3px">SKU: <?php echo esc_html( $sku ); ?></div>
                    <?php endif; ?>
                    <?php echo wc_get_formatted_cart_item_data( $cart_item ); // phpcs:ignore ?>
                  </td>
                  <td style="font-weight:600"><?php echo wp_kses_post( $unit ); ?></td>
                  <td>
                    <?php
                    if ( $_product->is_sold_individually() ) {
                      $product_quantity = sprintf( '1 <input type="hidden" name="cart[%s][qty]" value="1" />', $cart_item_key );
                    } else {
                      $product_quantity = woocommerce_quantity_input(
                        [
                          'input_name'   => "cart[{$cart_item_key}][qty]",
                          'input_value'  => $cart_item['quantity'],
                          'max_value'    => $_product->get_max_purchase_quantity(),
                          'min_value'    => '0',
                          'product_name' => $_product->get_name(),
                          'classes'      => [ 'qty-input' ],
                        ],
                        $_product,
                        false
                      );
                    }
                    echo apply_filters( 'woocommerce_cart_item_quantity', $product_quantity, $cart_item_key, $cart_item ); // phpcs:ignore
                    ?>
                  </td>
                  <td style="font-family:var(--font-head);font-size:18px;font-weight:900;color:var(--red)"><?php echo wp_kses_post( $line ); ?></td>
                  <td>
                    <?php
                    echo apply_filters( // phpcs:ignore
                      'woocommerce_cart_item_remove_link',
                      sprintf(
                        '<a href="%s" class="btn-remove" aria-label="%s" data-product_id="%s" data-product_sku="%s">✕</a>',
                        esc_url( wc_get_cart_remove_url( $cart_item_key ) ),
                        esc_attr__( 'Remove this item', 'woocommerce' ),
                        esc_attr( $product_id ),
                        esc_attr( $_product->get_sku() )
                      ),
                      $cart_item_key
                    );
                    ?>
                  </td>
                </tr>
              <?php endforeach; ?>
              <?php do_action( 'woocommerce_cart_contents' ); ?>
            </tbody>
          </table>

          <div style="display:flex;justify-content:space-between;align-items:center;margin-top:16px;flex-wrap:wrap;gap:10px">
            <a href="<?php echo esc_url( ba_url( 'shop' ) ); ?>" style="font-size:14px;color:var(--blue);display:flex;align-items:center;gap:6px">
              ← Continue Shopping
            </a>
            <button type="submit" class="btn btn-outline btn-sm" name="update_cart" value="<?php esc_attr_e( 'Update cart', 'woocommerce' ); ?>"><?php esc_html_e( 'Update cart', 'woocommerce' ); ?></button>
            <?php wp_nonce_field( 'woocommerce-cart' ); ?>
          </div>

          <?php /* WC cross-sells */ ?>
          <div style="margin-top:40px"><?php woocommerce_cross_sell_display(); ?></div>
        </div>

        <?php /* ── RIGHT: Order Summary ─────────────────────────── */ ?>
        <div>
          <div class="order-summary">
            <div class="summary-title">Order Summary</div>

            <div class="summary-row">
              <span><?php esc_html_e( 'Subtotal', 'woocommerce' ); ?></span>
              <span><?php wc_cart_totals_subtotal_html(); ?></span>
            </div>

            <?php foreach ( WC()->cart->get_coupons() as $code => $coupon ) : ?>
              <div class="summary-row" style="color:var(--green)">
                <span><?php wc_cart_totals_coupon_label( $coupon ); ?></span>
                <span>−<?php wc_cart_totals_coupon_html( $coupon ); ?></span>
              </div>
            <?php endforeach; ?>

            <?php if ( WC()->cart->needs_shipping() && WC()->cart->show_shipping() ) : ?>
              <div class="summary-row">
                <span><?php esc_html_e( 'Shipping', 'woocommerce' ); ?></span>
                <span><?php wc_cart_totals_shipping_html(); ?></span>
              </div>
            <?php endif; ?>

            <?php /* Shipping calculator (WC native) */ ?>
            <?php if ( WC()->cart->needs_shipping() && WC()->cart->show_shipping() ) : ?>
              <div style="margin:12px 0">
                <?php woocommerce_shipping_calculator(); ?>
              </div>
            <?php endif; ?>

            <?php /* Coupon form / applied state */ ?>
            <?php if ( wc_coupons_enabled() ) : ?>
              <?php if ( empty( $applied_coupons ) ) : ?>
                <div class="coupon-form" style="margin:12px 0">
                  <input type="text" name="coupon_code" placeholder="<?php esc_attr_e( 'Coupon code', 'woocommerce' ); ?>" />
                  <button type="submit" class="btn btn-outline btn-sm" name="apply_coupon" value="<?php esc_attr_e( 'Apply coupon', 'woocommerce' ); ?>"><?php esc_html_e( 'Apply', 'woocommerce' ); ?></button>
                </div>
              <?php endif; ?>
            <?php endif; ?>

            <div class="summary-row total">
              <span><?php esc_html_e( 'Total', 'woocommerce' ); ?></span>
              <span><?php wc_cart_totals_order_total_html(); ?></span>
            </div>

            <?php /* AfterPay/Zip preview */ ?>
            <div style="background:var(--bg-light);border-radius:var(--radius);padding:10px 12px;margin:12px 0;font-size:13px;text-align:center;color:var(--text-muted)">
              or 4 × <strong style="color:var(--text)"><?php echo wp_kses_post( $afterpay_split ); ?></strong> with
              <img src="https://batteryaustralia.com.au/wp-content/uploads/2025/06/after.png" alt="AfterPay" style="height:16px;display:inline;vertical-align:middle;margin:0 4px">
              or
              <img src="https://batteryaustralia.com.au/wp-content/uploads/2025/06/zip.png" alt="Zip" style="height:14px;display:inline;vertical-align:middle;margin:0 4px">
            </div>

            <div class="trust-badges">
              <span class="trust-badge">🔒 Secure Checkout</span>
              <span class="trust-badge">🛡️ 3-Year Warranty</span>
              <span class="trust-badge">🚚 Free over $150</span>
              <span class="trust-badge">↩️ Easy Returns</span>
            </div>

            <a href="<?php echo esc_url( wc_get_checkout_url() ); ?>" class="btn btn-primary btn-block btn-lg" style="margin-top:8px">
              <?php esc_html_e( 'Proceed to Checkout', 'woocommerce' ); ?> →
            </a>

            <div style="display:flex;justify-content:center;gap:8px;flex-wrap:wrap;margin-top:14px">
              <img src="https://batteryaustralia.com.au/wp-content/uploads/2025/06/visa.png"   alt="Visa"       style="height:24px">
              <img src="https://batteryaustralia.com.au/wp-content/uploads/2025/06/master.png" alt="Mastercard" style="height:24px">
              <img src="https://batteryaustralia.com.au/wp-content/uploads/2025/06/paypal.png" alt="PayPal"     style="height:24px">
              <img src="https://batteryaustralia.com.au/wp-content/uploads/2025/06/after.png"  alt="AfterPay"   style="height:24px">
              <img src="https://batteryaustralia.com.au/wp-content/uploads/2025/06/zip.png"    alt="Zip"        style="height:24px">
            </div>
          </div>

          <div style="background:var(--bg-dark);border-radius:var(--radius-lg);padding:20px;margin-top:16px;text-align:center">
            <div style="font-size:13px;color:rgba(255,255,255,.6);margin-bottom:8px">Need it fitted today?</div>
            <a href="tel:<?php echo esc_attr( ba_setting( 'phone_intl' ) ); ?>" style="font-family:var(--font-head);font-size:20px;font-weight:900;color:#ffd700;text-decoration:none;display:block">📞 <?php echo esc_html( ba_setting( 'phone' ) ); ?></a>
            <div style="font-size:12px;color:rgba(255,255,255,.4);margin-top:4px">24/7 &mdash; No call-out fee</div>
          </div>
        </div>

      </div>

      <?php do_action( 'woocommerce_after_cart_table' ); ?>
    </form>

    <?php do_action( 'woocommerce_before_cart_collaterals' ); ?>

  </div>
</div>

<?php do_action( 'woocommerce_after_cart' ); ?>
