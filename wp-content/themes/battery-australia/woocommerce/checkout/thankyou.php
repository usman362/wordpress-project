<?php
/**
 * Order received / Thank You page — Battery Australia design.
 *
 * @var WC_Order|false $order
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }
?>

<div style="padding:80px 0;background:var(--bg-light);min-height:60vh">
  <div class="container" style="max-width:640px;text-align:center">

  <?php if ( $order ) : ?>

    <?php if ( $order->has_status( 'failed' ) ) : ?>

      <div style="width:80px;height:80px;background:var(--red-light);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 24px;font-size:36px">⚠️</div>
      <h1 style="font-family:var(--font-head);font-size:clamp(28px,5vw,48px);font-weight:900;text-transform:uppercase;color:var(--red);margin-bottom:10px">Payment Failed</h1>
      <p style="font-size:16px;color:var(--text-muted);margin-bottom:24px"><?php esc_html_e( 'Unfortunately your order cannot be processed as the originating bank/merchant has declined your transaction. Please attempt your purchase again.', 'woocommerce' ); ?></p>
      <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap">
        <a href="<?php echo esc_url( $order->get_checkout_payment_url() ); ?>" class="btn btn-primary"><?php esc_html_e( 'Pay', 'woocommerce' ); ?></a>
        <?php if ( is_user_logged_in() ) : ?>
          <a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>" class="btn btn-outline"><?php esc_html_e( 'My account', 'woocommerce' ); ?></a>
        <?php endif; ?>
      </div>

    <?php else : ?>

      <div style="width:80px;height:80px;background:var(--green-light);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 24px;font-size:36px">✅</div>
      <h1 style="font-family:var(--font-head);font-size:clamp(28px,5vw,48px);font-weight:900;text-transform:uppercase;color:var(--green);margin-bottom:10px">Order Confirmed!</h1>
      <p style="font-size:17px;color:var(--text-muted);margin-bottom:6px">
        Thank you<?php $first = $order->get_billing_first_name(); echo $first ? ', <strong>' . esc_html( $first ) . '</strong>' : ''; ?>!
      </p>
      <p style="font-size:15px;color:var(--text-muted);margin-bottom:32px">
        Order <strong>#<?php echo esc_html( $order->get_order_number() ); ?></strong> has been placed successfully.
        <?php if ( $order->get_billing_email() ) : ?>
          A confirmation email has been sent to <strong><?php echo esc_html( $order->get_billing_email() ); ?></strong>.
        <?php endif; ?>
      </p>

      <div style="background:var(--white);border:1px solid var(--border);border-radius:var(--radius-lg);padding:24px;margin-bottom:28px;text-align:left">
        <h3 style="font-family:var(--font-head);font-size:16px;font-weight:800;text-transform:uppercase;margin-bottom:16px;color:var(--red)">Order Details</h3>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;font-size:14px">
          <div>
            <span style="color:var(--text-muted)">Order Number:</span><br>
            <strong>#<?php echo esc_html( $order->get_order_number() ); ?></strong>
          </div>
          <div>
            <span style="color:var(--text-muted)">Total:</span><br>
            <strong style="color:var(--red);font-family:var(--font-head);font-size:20px"><?php echo wp_kses_post( $order->get_formatted_order_total() ); ?></strong>
          </div>
          <div>
            <span style="color:var(--text-muted)">Date:</span><br>
            <strong><?php echo esc_html( wc_format_datetime( $order->get_date_created() ) ); ?></strong>
          </div>
          <div>
            <span style="color:var(--text-muted)">Payment:</span><br>
            <strong><?php echo esc_html( $order->get_payment_method_title() ); ?></strong>
          </div>
        </div>
      </div>

      <?php /* Standard WC details (line items, totals, addresses) */ ?>
      <div style="text-align:left;margin-bottom:28px">
        <?php do_action( 'woocommerce_order_details_after_order_table', $order ); ?>
      </div>

      <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap">
        <a href="<?php echo esc_url( ba_url( 'shop' ) ); ?>" class="btn btn-primary">Continue Shopping</a>
        <a href="<?php echo esc_url( ba_url( 'home' ) ); ?>" class="btn btn-outline">Back to Home</a>
      </div>

      <div style="margin-top:28px;padding:16px;background:var(--blue-light);border-radius:var(--radius-lg);font-size:13px;color:var(--blue)">
        <strong>Leave us a Google review!</strong><br>
        Your experience helps other Brisbane drivers.
        <a href="<?php echo esc_url( ba_setting( 'google_review_url' ) ); ?>" target="_blank" rel="noopener" style="color:var(--blue);font-weight:700">Write a review →</a>
      </div>

    <?php endif; ?>

  <?php else : ?>

    <h1 style="font-family:var(--font-head);font-size:32px;font-weight:900;text-transform:uppercase;margin-bottom:14px">Thank you</h1>
    <p style="font-size:16px;color:var(--text-muted)"><?php esc_html_e( 'Your order has been received.', 'woocommerce' ); ?></p>
    <a href="<?php echo esc_url( ba_url( 'shop' ) ); ?>" class="btn btn-primary" style="margin-top:24px">Continue Shopping</a>

  <?php endif; ?>

  </div>
</div>
