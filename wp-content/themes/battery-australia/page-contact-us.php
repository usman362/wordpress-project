<?php
/**
 * Template Name: Contact
 *
 * Hero H1     = WP page title    (admin: Pages → Contact → Title)
 * Hero sub    = WP page excerpt  (admin: Pages → Contact → Excerpt panel)
 * Emergency banner + form + details column read from site settings (Settings → Battery Australia).
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();

while ( have_posts() ) : the_post();
	$ba_excerpt = trim( wp_strip_all_tags( get_the_excerpt() ) );
?>

<div style="background:var(--red);padding:40px 0;text-align:center">
  <div class="container">
    <h1 style="font-family:var(--font-head);font-size:clamp(32px,5vw,56px);font-weight:900;text-transform:uppercase;color:var(--white)"><?php the_title(); ?></h1>
    <?php if ( $ba_excerpt ) : ?>
      <p style="color:rgba(255,255,255,.8);font-size:16px;margin-top:8px"><?php echo esc_html( $ba_excerpt ); ?></p>
    <?php endif; ?>
  </div>
</div>

<div style="padding:64px 0">
  <div class="container">

    <div style="background:#fef2f2;border:2px solid var(--red);border-radius:var(--radius-lg);padding:24px;text-align:center;margin-bottom:48px">
      <div style="font-family:var(--font-head);font-size:20px;font-weight:800;text-transform:uppercase;color:var(--red);margin-bottom:8px">⚡ Battery Dead RIGHT NOW?</div>
      <p style="color:var(--text-muted);margin-bottom:16px">Don't fill out a form &mdash; call us directly and we'll be there in under 60 minutes.</p>
      <a href="tel:<?php echo esc_attr( ba_setting( 'phone_intl' ) ); ?>" style="font-family:var(--font-head);font-size:36px;font-weight:900;color:var(--red);text-decoration:none">📞 <?php echo esc_html( ba_setting( 'phone' ) ); ?></a>
      <p style="font-size:12px;color:var(--text-muted);margin-top:8px">24/7 including weekends &amp; public holidays &mdash; No call-out fee</p>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:48px">

      <div>
        <h2 style="font-family:var(--font-head);font-size:28px;font-weight:900;text-transform:uppercase;margin-bottom:24px">Send Us a Message</h2>
        <?php if ( isset( $_GET['ba_contact'] ) && $_GET['ba_contact'] === 'sent' ) : ?>
          <div style="background:#ecfdf5;border:1px solid #10b981;color:#065f46;padding:14px 18px;border-radius:8px;margin-bottom:18px">Thanks &mdash; we received your message and will be in touch shortly.</div>
        <?php endif; ?>
        <form method="POST" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display:flex;flex-direction:column;gap:14px">
          <input type="hidden" name="action" value="ba_contact_submit">
          <?php wp_nonce_field( 'ba_contact', 'ba_contact_nonce' ); ?>
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
            <div class="form-group">
              <label class="form-label" style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--text-muted);display:block;margin-bottom:5px">Full Name *</label>
              <input type="text" name="name" class="form-input" required placeholder="Your name">
            </div>
            <div class="form-group">
              <label class="form-label" style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--text-muted);display:block;margin-bottom:5px">Phone *</label>
              <input type="tel" name="phone" class="form-input" required placeholder="04XX XXX XXX">
            </div>
          </div>
          <div class="form-group">
            <label class="form-label" style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--text-muted);display:block;margin-bottom:5px">Email *</label>
            <input type="email" name="email" class="form-input" required placeholder="your@email.com">
          </div>
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
            <div class="form-group">
              <label class="form-label" style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--text-muted);display:block;margin-bottom:5px">Vehicle Make</label>
              <input type="text" name="vehicle_make" class="form-input" placeholder="e.g. Toyota Corolla">
            </div>
            <div class="form-group">
              <label class="form-label" style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--text-muted);display:block;margin-bottom:5px">Your Location</label>
              <input type="text" name="location" class="form-input" placeholder="Suburb or address">
            </div>
          </div>
          <div class="form-group">
            <label class="form-label" style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--text-muted);display:block;margin-bottom:5px">Message</label>
            <textarea name="message" class="form-input" rows="4" placeholder="How can we help you?"></textarea>
          </div>
          <button type="submit" class="btn btn-primary btn-lg">Send Message</button>
        </form>
      </div>

      <div>
        <h2 style="font-family:var(--font-head);font-size:28px;font-weight:900;text-transform:uppercase;margin-bottom:24px">Our Details</h2>
        <div style="display:flex;flex-direction:column;gap:20px">
          <?php
          $details = [
            [ 'icon' => '📞', 'label' => 'Phone',   'value' => ba_setting( 'phone' ),          'href' => 'tel:' . ba_setting( 'phone_intl' ) ],
            [ 'icon' => '✉️', 'label' => 'Email',   'value' => ba_setting( 'email' ),          'href' => 'mailto:' . ba_setting( 'email' ) ],
            [ 'icon' => '⏰', 'label' => 'Hours',   'value' => '24/7 — 365 Days a Year (including public holidays)', 'href' => null ],
            [ 'icon' => '📍', 'label' => 'Store 1', 'value' => ba_setting( 'store1_address' ), 'href' => ba_setting( 'store1_maps_url' ) ?: null ],
            [ 'icon' => '📍', 'label' => 'Store 2', 'value' => ba_setting( 'store2_address' ), 'href' => ba_setting( 'store2_maps_url' ) ?: null ],
          ];
          foreach ( $details as $info ) : ?>
          <div style="display:flex;gap:14px;align-items:flex-start">
            <span style="font-size:24px;flex-shrink:0;width:36px"><?php echo esc_html( $info['icon'] ); ?></span>
            <div>
              <div style="font-family:var(--font-head);font-size:13px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--text-muted);margin-bottom:3px"><?php echo esc_html( $info['label'] ); ?></div>
              <?php if ( $info['href'] ) : ?>
                <a href="<?php echo esc_url( $info['href'] ); ?>" style="font-size:15px;font-weight:600;color:var(--red)"><?php echo esc_html( $info['value'] ); ?></a>
              <?php else : ?>
                <div style="font-size:15px;font-weight:600"><?php echo esc_html( $info['value'] ); ?></div>
              <?php endif; ?>
            </div>
          </div>
          <?php endforeach; ?>
        </div>

        <div style="margin-top:32px">
          <h3 style="font-family:var(--font-head);font-size:18px;font-weight:800;text-transform:uppercase;margin-bottom:14px">Follow Us</h3>
          <div style="display:flex;gap:10px">
            <?php
            $socials = array_filter( [
              [ 'fb', 'Facebook',  ba_setting( 'facebook_url' ) ],
              [ 'ig', 'Instagram', ba_setting( 'instagram_url' ) ],
              [ 'li', 'LinkedIn',  ba_setting( 'linkedin_url' ) ],
            ], fn ( $s ) => ! empty( $s[2] ) );
            foreach ( $socials as $social ) : ?>
            <a href="<?php echo esc_url( $social[2] ); ?>" target="_blank" rel="noopener" style="display:flex;align-items:center;justify-content:center;width:44px;height:44px;background:var(--bg-light);border:1px solid var(--border);border-radius:8px;font-weight:800;font-size:13px;color:var(--text-muted);transition:all .2s" onmouseover="this.style.background='var(--red)';this.style.color='#fff';this.style.borderColor='var(--red)'" onmouseout="this.style.background='var(--bg-light)';this.style.color='var(--text-muted)';this.style.borderColor='var(--border)'"><?php echo esc_html( $social[0] ); ?></a>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php endwhile; get_footer(); ?>
