<?php
/**
 * Empty cart state.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
?>

<div style="background:var(--bg-light);padding:24px 0">
  <div class="container">
    <h1 style="font-family:var(--font-head);font-size:32px;font-weight:900;text-transform:uppercase">Shopping Cart</h1>
  </div>
</div>

<div style="text-align:center;padding:100px 20px">
  <div style="font-size:64px;margin-bottom:20px">🛒</div>
  <h2 style="font-family:var(--font-head);font-size:28px;font-weight:900;text-transform:uppercase;margin-bottom:10px">Your cart is empty</h2>
  <p style="color:var(--text-muted);font-size:16px;margin-bottom:28px">Looks like you haven't added anything yet.</p>
  <a href="<?php echo esc_url( ba_url( 'shop' ) ); ?>" class="btn btn-primary btn-lg">Browse Batteries</a>
</div>
