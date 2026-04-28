<?php if ( ! defined( 'ABSPATH' ) ) { exit; } get_header(); ?>

<div style="text-align:center;padding:120px 20px;min-height:60vh;display:flex;flex-direction:column;align-items:center;justify-content:center">
  <div style="font-size:80px;margin-bottom:16px">🔋</div>
  <h1 style="font-family:var(--font-head);font-size:clamp(36px,6vw,72px);font-weight:900;text-transform:uppercase;color:var(--red);line-height:1">404</h1>
  <p style="font-family:var(--font-head);font-size:22px;font-weight:700;text-transform:uppercase;margin-bottom:10px">Page Not Found</p>
  <p style="color:var(--text-muted);font-size:15px;margin-bottom:32px;max-width:400px">Looks like this page has gone flat &mdash; like a dead battery. Let's get you back on the road.</p>
  <div style="display:flex;gap:12px;flex-wrap:wrap;justify-content:center">
    <a href="<?php echo esc_url( ba_url( 'home' ) ); ?>" class="btn btn-primary btn-lg">Back to Home</a>
    <a href="<?php echo esc_url( ba_url( 'shop' ) ); ?>" class="btn btn-blue btn-lg">Browse Batteries</a>
    <a href="tel:<?php echo esc_attr( ba_setting( 'phone_intl' ) ); ?>" class="btn btn-outline btn-lg">📞 Call Us</a>
  </div>
</div>

<?php get_footer(); ?>
