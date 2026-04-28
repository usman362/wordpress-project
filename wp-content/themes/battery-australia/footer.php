<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
</main>

<footer class="site-footer">
  <div class="footer-top">
    <div class="footer-grid">

      <div class="footer-col footer-brand">
        <a href="<?php echo esc_url( ba_url( 'home' ) ); ?>">
          <img src="<?php echo esc_url( ba_setting( 'logo_url' ) ); ?>"
               alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" width="140" height="60" loading="lazy">
        </a>
        <p><?php echo wp_kses_post( ba_setting( 'footer_about' ) ); ?></p>
        <div class="footer-social">
          <?php if ( ba_setting( 'facebook_url' ) ) : ?>
          <a href="<?php echo esc_url( ba_setting( 'facebook_url' ) ); ?>" target="_blank" rel="noopener" aria-label="Facebook">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
          </a>
          <?php endif; ?>
          <?php if ( ba_setting( 'linkedin_url' ) ) : ?>
          <a href="<?php echo esc_url( ba_setting( 'linkedin_url' ) ); ?>" target="_blank" rel="noopener" aria-label="LinkedIn">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/></svg>
          </a>
          <?php endif; ?>
          <?php if ( ba_setting( 'instagram_url' ) ) : ?>
          <a href="<?php echo esc_url( ba_setting( 'instagram_url' ) ); ?>" target="_blank" rel="noopener" aria-label="Instagram">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
          </a>
          <?php endif; ?>
        </div>
      </div>

      <div class="footer-col">
        <h4>Useful Links</h4>
        <ul>
          <li><a href="<?php echo esc_url( ba_url( 'about' ) ); ?>">About Us</a></li>
          <li><a href="<?php echo esc_url( ba_url( 'shop' ) ); ?>">Shop</a></li>
          <li><a href="<?php echo esc_url( ba_url( 'warranty' ) ); ?>">Warranty Information</a></li>
          <li><a href="<?php echo esc_url( ba_url( 'privacy' ) ); ?>">Privacy Policy</a></li>
          <li><a href="<?php echo esc_url( ba_url( 'returns' ) ); ?>">Refund and Returns Policy</a></li>
          <li><a href="<?php echo esc_url( ba_url( 'contact' ) ); ?>">Contact Us</a></li>
        </ul>
      </div>

      <div class="footer-col">
        <h4><?php echo esc_html( get_bloginfo( 'name' ) ); ?></h4>
        <ul class="footer-contact">
          <?php if ( ba_setting( 'store1_address' ) ) : ?>
          <li>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
            <a href="<?php echo esc_url( ba_setting( 'store1_maps_url', '#' ) ?: '#' ); ?>" target="_blank" rel="noopener">
              <?php echo esc_html( ba_setting( 'store1_address' ) ); ?>
            </a>
          </li>
          <?php endif; ?>
          <?php if ( ba_setting( 'store2_address' ) ) : ?>
          <li>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
            <a href="<?php echo esc_url( ba_setting( 'store2_maps_url', '#' ) ?: '#' ); ?>" target="_blank" rel="noopener"><?php echo esc_html( ba_setting( 'store2_address' ) ); ?></a>
          </li>
          <?php endif; ?>
          <li>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.54 3.38 2 2 0 0 1 3.52 1h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.5a16 16 0 0 0 6.29 6.29l.87-.87a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            <a href="tel:<?php echo esc_attr( ba_setting( 'phone_intl' ) ); ?>"><?php echo esc_html( ba_setting( 'phone_intl' ) ); ?></a>
          </li>
          <li>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
            <a href="mailto:<?php echo esc_attr( ba_setting( 'email' ) ); ?>"><?php echo esc_html( ba_setting( 'email' ) ); ?></a>
          </li>
        </ul>
      </div>

    </div>
  </div>

  <div class="footer-bottom">
    <p><?php echo wp_kses_post( ba_setting( 'footer_acknowledgement' ) ); ?></p>
    <p><?php echo wp_kses_post( ba_setting_copyright() ); ?></p>
  </div>
</footer>

<div class="sticky-mobile-cta" aria-label="Quick contact">
  <a href="tel:<?php echo esc_attr( ba_setting( 'phone_intl' ) ); ?>" class="sticky-btn sticky-call">📞 Call Now</a>
  <a href="#battery-finder"  class="sticky-btn sticky-find">🔍 Find My Battery</a>
</div>

<?php
$ba_drawer_count    = function_exists( 'WC' ) && WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
$ba_drawer_subtotal = function_exists( 'WC' ) && WC()->cart ? wc_price( WC()->cart->get_subtotal() ) : wc_price( 0 );
?>
<div class="cart-drawer" id="cart-drawer" aria-hidden="true">
  <div class="cart-drawer-header">
    <h3>Your Cart (<span id="drawer-count"><?php echo esc_html( $ba_drawer_count ); ?></span>)</h3>
    <button class="cart-drawer-close" id="cart-drawer-close" aria-label="Close cart">✕</button>
  </div>
  <?php echo function_exists( 'ba_render_drawer_items_html' ) ? ba_render_drawer_items_html() : '<div class="cart-drawer-items" id="drawer-items"><p class="cart-empty-msg">Your cart is empty.</p></div>'; // phpcs:ignore ?>
  <div class="cart-drawer-footer">
    <div class="cart-drawer-total">
      Total: <strong id="drawer-total"><?php echo wp_kses_post( $ba_drawer_subtotal ); ?></strong>
    </div>
    <a href="<?php echo esc_url( ba_url( 'cart.index' ) ); ?>" class="btn btn-outline btn-block">View Cart</a>
    <a href="<?php echo esc_url( ba_url( 'checkout.index' ) ); ?>" class="btn btn-primary btn-block">Checkout</a>
  </div>
</div>
<div class="cart-drawer-overlay" id="cart-drawer-overlay"></div>

<?php wp_footer(); ?>
</body>
</html>
