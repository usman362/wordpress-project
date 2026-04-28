<?php
/**
 * Checkout form — Battery Australia layout wrapping WooCommerce's native checkout actions.
 * The actual fields, validation, and gateway integration are still WC's standard flow.
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

if ( ! is_ajax() ) {
	do_action( 'woocommerce_before_checkout_form', $checkout );
}

if ( ! $checkout->is_registration_enabled() && $checkout->is_registration_required() && ! is_user_logged_in() ) {
	echo esc_html( apply_filters( 'woocommerce_checkout_must_be_logged_in_message', __( 'You must be logged in to checkout.', 'woocommerce' ) ) );
	return;
}
?>

<div style="background:var(--bg-light);padding:32px 0 80px;min-height:70vh">
  <div class="container">

    <?php /* Progress bar */ ?>
    <div class="progress-bar" style="margin-bottom:32px">
      <div class="progress-step done"><span class="progress-num">✓</span><span>Cart</span></div>
      <div class="progress-divider"></div>
      <div class="progress-step active"><span class="progress-num">2</span><span>Details</span></div>
      <div class="progress-divider"></div>
      <div class="progress-step"><span class="progress-num">3</span><span>Payment</span></div>
      <div class="progress-divider"></div>
      <div class="progress-step"><span class="progress-num">4</span><span>Confirmation</span></div>
    </div>

    <form name="checkout" method="post" class="checkout woocommerce-checkout" action="<?php echo esc_url( wc_get_checkout_url() ); ?>" enctype="multipart/form-data" aria-label="<?php esc_attr_e( 'Checkout', 'woocommerce' ); ?>">

      <div class="checkout-layout">

        <?php /* ── LEFT: Customer details + payment ────────── */ ?>
        <div>

          <?php if ( $checkout->get_checkout_fields() ) : ?>

            <?php do_action( 'woocommerce_checkout_before_customer_details' ); ?>

            <div class="checkout-form-section">
              <div class="checkout-section-title">📋 Contact &amp; Billing Details</div>
              <?php do_action( 'woocommerce_checkout_billing' ); ?>
            </div>

            <?php if ( true === WC()->cart->needs_shipping_address() ) : ?>
            <div class="checkout-form-section">
              <div class="checkout-section-title">📍 Shipping Address</div>
              <?php do_action( 'woocommerce_checkout_shipping' ); ?>
            </div>
            <?php endif; ?>

            <?php do_action( 'woocommerce_checkout_after_customer_details' ); ?>

          <?php endif; ?>

          <?php /* Payment is rendered inside the order_review block on the right side. */ ?>

        </div>

        <?php /* ── RIGHT: Order review (line items + payment + place order) ─ */ ?>
        <div>
          <div class="order-summary" style="position:sticky;top:80px">
            <div class="summary-title">Your Order</div>

            <h3 id="order_review_heading" class="screen-reader-text"><?php esc_html_e( 'Your order', 'woocommerce' ); ?></h3>

            <?php do_action( 'woocommerce_checkout_before_order_review_heading' ); ?>
            <?php do_action( 'woocommerce_checkout_before_order_review' ); ?>

            <div id="order_review" class="woocommerce-checkout-review-order">
              <?php do_action( 'woocommerce_checkout_order_review' ); ?>
            </div>

            <?php do_action( 'woocommerce_checkout_after_order_review' ); ?>

            <?php /* Trust strip */ ?>
            <div style="margin-top:16px;display:flex;flex-direction:column;gap:8px">
              <div style="display:flex;align-items:center;gap:8px;font-size:13px;color:var(--green)">✅ <span>3-Year Manufacturer Warranty</span></div>
              <div style="display:flex;align-items:center;gap:8px;font-size:13px;color:var(--green)">🔒 <span>SSL Secure Checkout</span></div>
              <div style="display:flex;align-items:center;gap:8px;font-size:13px;color:var(--green)">↩️ <span>Easy Returns Policy</span></div>
              <div style="display:flex;align-items:center;gap:8px;font-size:13px;color:var(--green)">📞 <span>24/7 Customer Support</span></div>
            </div>
          </div>
        </div>

      </div>

    </form>

  </div>
</div>

<?php do_action( 'woocommerce_after_checkout_form', $checkout ); ?>
