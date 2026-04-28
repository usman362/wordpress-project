<?php
/**
 * Template Name: Service Replacement Page
 *
 * Renders any of the 6 battery-replacement landing pages. Reads per-slug
 * configuration from inc/service-config.php to drive content variations.
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

$cfg = ba_current_service_config();

if ( ! $cfg ) {
	get_header();
	echo '<div class="container" style="padding:60px 20px;text-align:center;">';
	echo '<h1>Service page not configured</h1><p>Page slug must match an entry in <code>ba_service_config()</code>.</p>';
	echo '</div>';
	get_footer();
	return;
}

// Pull featured products for this service's WC category.
$service_products = new WP_Query( [
	'post_type'      => 'product',
	'posts_per_page' => 4,
	'post_status'    => 'publish',
	'tax_query'      => [
		[
			'taxonomy' => 'product_cat',
			'field'    => 'slug',
			'terms'    => $cfg['wc_category'],
		],
	],
] );

get_header();

while ( have_posts() ) : the_post();
	// Editable values: page title (= H1), page excerpt (= subtitle/meta desc), featured image (= hero image),
	// vehicle makes meta (= booking-form dropdown for car-batteries). All fall back to inc/service-config.php defaults.
	$ba_h1            = get_the_title() ?: $cfg['h1'];
	$ba_meta_desc     = trim( wp_strip_all_tags( get_the_excerpt() ) ) ?: $cfg['meta_desc'];
	$ba_image_url     = has_post_thumbnail() ? get_the_post_thumbnail_url( null, 'large' ) : $cfg['image'];
	$ba_vehicle_makes = ba_service_vehicle_makes( get_the_ID(), $cfg['vehicle_makes'] );
?>

<?php /* Schema */ ?>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Service",
  "name": <?php echo wp_json_encode( $ba_h1 ); ?>,
  "provider": {"@type":"LocalBusiness","name":<?php echo wp_json_encode( get_bloginfo( 'name' ) ); ?>,"telephone":<?php echo wp_json_encode( ba_setting( 'phone_intl' ) ); ?>},
  "areaServed": {"@type":"City","name":"Brisbane"},
  "description": <?php echo wp_json_encode( $ba_meta_desc ); ?>
}
</script>

<?php /* ── HERO ─────────────────────────────────────────── */ ?>
<section style="background:var(--red);padding:56px 0">
  <div class="container">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:48px;align-items:center">
      <div>
        <div style="display:inline-flex;align-items:center;gap:8px;font-size:13px;color:rgba(255,255,255,.7);font-weight:600;margin-bottom:12px">
          <span style="width:8px;height:8px;background:#4ade80;border-radius:50%;animation:pulse 2s infinite"></span>
          Technician Available Now
        </div>
        <h1 style="font-family:var(--font-head);font-size:clamp(28px,4vw,52px);font-weight:900;text-transform:uppercase;color:var(--white);line-height:.95;margin-bottom:16px"><?php echo esc_html( $ba_h1 ); ?></h1>
        <p style="color:rgba(255,255,255,.85);font-size:16px;line-height:1.75;margin-bottom:28px"><?php echo esc_html( $ba_meta_desc ); ?></p>
        <div style="display:flex;gap:12px;flex-wrap:wrap">
          <a href="tel:<?php echo esc_attr( ba_setting( 'phone_intl' ) ); ?>" class="btn btn-outline-white btn-lg">📞 <?php echo esc_html( ba_setting( 'phone' ) ); ?></a>
          <a href="<?php echo esc_url( ba_url( 'contact' ) ); ?>" class="btn btn-lg" style="background:var(--white);color:var(--red)">Get a Quote</a>
        </div>
      </div>
      <div style="background:rgba(255,255,255,.1);border-radius:var(--radius-lg);padding:24px">
        <h3 style="font-family:var(--font-head);font-size:20px;font-weight:800;text-transform:uppercase;color:var(--white);margin-bottom:16px">Book a Technician</h3>
        <form id="service-booking-form" method="POST" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
          <input type="hidden" name="action" value="ba_booking_submit">
          <?php wp_nonce_field( 'ba_booking', 'ba_booking_nonce' ); ?>
          <input type="hidden" name="service_type" value="<?php echo esc_attr( $cfg['service_type'] ); ?>">
          <div style="display:flex;flex-direction:column;gap:10px">
            <input type="text"  name="customer_name"    class="form-input" placeholder="Your Name *"               required style="background:rgba(255,255,255,.9)">
            <input type="tel"   name="customer_phone"   class="form-input" placeholder="Phone Number *"            required style="background:rgba(255,255,255,.9)">
            <?php if ( $cfg['is_detailed'] ) : ?>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px">
              <select name="vehicle_make" class="form-input" style="background:rgba(255,255,255,.9)">
                <option value="">Vehicle Make</option>
                <?php foreach ( $ba_vehicle_makes as $make ) : ?>
                <option><?php echo esc_html( $make ); ?></option>
                <?php endforeach; ?>
              </select>
              <input type="text" name="vehicle_year" class="form-input" placeholder="Year (e.g. 2020)" style="background:rgba(255,255,255,.9)">
            </div>
            <?php endif; ?>
            <input type="text"     name="location_address" class="form-input" placeholder="Your Location / Address *" required style="background:rgba(255,255,255,.9)">
            <input type="email"    name="customer_email"   class="form-input" placeholder="Email (optional, for confirmation)" style="background:rgba(255,255,255,.9)">
            <textarea              name="customer_notes"   class="form-input" placeholder="Notes — anything else we should know? (optional)" rows="2" style="background:rgba(255,255,255,.9);resize:vertical"></textarea>
            <button type="submit" class="btn btn-lg" style="background:var(--white);color:var(--red);font-size:16px;width:100%">🚗 Book Now &mdash; Free Call-Out</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</section>

<?php /* ── TRUST STRIP ──────────────────────────────────── */ ?>
<div class="trust-strip">
  <div class="trust-strip-inner">
    <div class="trust-item"><span>⚡</span><span>60 Min Response</span></div>
    <div class="trust-item"><span>💰</span><span>No Call-Out Fee</span></div>
    <div class="trust-item"><span>📅</span><span>24/7 Service</span></div>
    <div class="trust-item"><span>🛡️</span><span>3-Year Warranty</span></div>
    <?php if ( $cfg['is_detailed'] ) : ?>
    <div class="trust-item"><span>🏠</span><span>Local Family Business</span></div>
    <?php endif; ?>
  </div>
</div>

<?php if ( $cfg['is_detailed'] ) : ?>
<?php /* ── DETAIL CONTENT (car-batteries only) ─────────── */ ?>
<section style="padding:72px 0">
  <div class="container">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:64px;align-items:start">
      <div>
        <span class="eyebrow">Brisbane's #1 Mobile Battery Service</span>
        <h2 class="section-title" style="margin-bottom:20px">CAR BATTERY REPLACEMENT FOR ALL VEHICLES</h2>
        <p style="color:var(--text-muted);line-height:1.8;margin-bottom:16px">Stuck or stranded in Brisbane? Battery Australia is here to help when you need it most. Our mobile battery service comes directly to you, saving you the hassle of towing or waiting at a workshop.</p>
        <p style="color:var(--text-muted);line-height:1.8;margin-bottom:16px">Our fully equipped vans and skilled technicians are positioned across Brisbane and the Gold Coast, ready to provide quick and dependable assistance. Whether you're at home, at work, or stranded roadside, we'll be there when you need us.</p>
        <p style="color:var(--text-muted);line-height:1.8;margin-bottom:28px">From quick jump starts to complete battery replacements, we aim to get you back on the road within 60 minutes &mdash; most of the time even sooner.</p>

        <h3 style="font-family:var(--font-head);font-size:20px;font-weight:800;text-transform:uppercase;margin-bottom:14px">Vehicle Makes We Service</h3>
        <div style="display:flex;flex-wrap:wrap;gap:8px">
          <?php foreach ( $ba_vehicle_makes as $make ) : ?>
          <span style="background:var(--bg-light);border:1px solid var(--border);border-radius:20px;padding:5px 14px;font-size:13px;font-weight:600"><?php echo esc_html( $make ); ?></span>
          <?php endforeach; ?>
          <span style="background:var(--red-light);border:1px solid var(--red);border-radius:20px;padding:5px 14px;font-size:13px;font-weight:600;color:var(--red)">+ Many More</span>
        </div>
      </div>
      <div>
        <?php if ( $ba_image_url ) : ?>
        <img src="<?php echo esc_url( $ba_image_url ); ?>" alt="<?php echo esc_attr( $ba_h1 ); ?>" style="width:100%;border-radius:var(--radius-lg);box-shadow:var(--shadow-lg)" loading="lazy">
        <?php endif; ?>
        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-top:20px">
          <?php foreach ( [ [ '60', 'Minutes or Less' ], [ '$0', 'Call-Out Fee' ], [ '3yr', 'Warranty' ] ] as $stat ) : ?>
          <div style="text-align:center;background:var(--bg-light);border-radius:var(--radius-lg);padding:16px">
            <div style="font-family:var(--font-head);font-size:32px;font-weight:900;color:var(--red)"><?php echo esc_html( $stat[0] ); ?></div>
            <div style="font-size:12px;color:var(--text-muted);text-transform:uppercase;letter-spacing:.06em;font-weight:600;margin-top:4px"><?php echo esc_html( $stat[1] ); ?></div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

<?php /* ── PRODUCTS ─────────────────────────────────────── */ ?>
<?php if ( $service_products->have_posts() ) : ?>
<section style="padding:60px 0;background:var(--bg-light)">
  <div class="container">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:28px;flex-wrap:wrap;gap:12px">
      <h2 class="section-title">Shop <?php echo esc_html( $cfg['h1'] ); ?></h2>
      <a href="<?php echo esc_url( ba_url( 'category.show', $cfg['wc_category'] ) ); ?>" class="btn btn-outline btn-sm">View All →</a>
    </div>
    <div class="product-grid">
      <?php while ( $service_products->have_posts() ) : $service_products->the_post(); wc_get_template_part( 'content', 'product' ); endwhile; ?>
    </div>
  </div>
</section>
<?php endif; wp_reset_postdata(); ?>

<?php if ( $cfg['is_detailed'] ) : ?>
<?php /* ── FAQ (detailed only) ──────────────────────────── */ ?>
<section style="padding:72px 0">
  <div class="container" style="max-width:800px">
    <div class="section-head text-center">
      <span class="eyebrow">Frequently Asked Questions</span>
      <h2 class="section-title">Common Questions</h2>
    </div>
    <div style="display:flex;flex-direction:column;gap:12px">
      <?php
      $faqs = [
        [ 'How quickly can you replace my battery?', 'We aim to arrive within 60 minutes or less across Brisbane and the Gold Coast. Most jobs are completed in under 30 minutes on-site.' ],
        [ 'How much does a mobile battery replacement cost?', 'Prices vary by battery type and vehicle. We stock a wide range starting from around $140 for small vehicles. Call us for an instant quote on ' . ba_setting( 'phone' ) . ' — no hidden fees.' ],
        [ 'Do you charge a call-out fee?', 'Absolutely not. Battery Australia charges zero call-out fees for mobile battery replacement across Brisbane and the Gold Coast.' ],
        [ 'What battery brands do you stock?', 'We carry Century, Bosch, Varta, Yuasa, Deka, Amptron, Deltec, Remco, Optima, Trojan, Elivate Lithium, Katana and more. All premium quality batteries suitable for Australian conditions.' ],
        [ 'Do you replace batteries on weekends and public holidays?', 'Yes! We operate 24/7, 365 days a year — including all public holidays and late nights. No surcharges for after-hours service.' ],
        [ 'What happens if you don\'t have my battery in stock?', 'Our vans are stocked with the most common battery sizes. If we don\'t have your exact battery, we\'ll source it and get to you as quickly as possible. Call us first and we\'ll confirm availability.' ],
        [ 'Do you offer a warranty?', 'Yes. All batteries come with a minimum 3-year manufacturer\'s warranty. Buy and fit with us to get up to 6 months additional warranty.' ],
        [ 'Can you replace batteries for all car makes and models?', 'Yes — we service all makes including Toyota, Ford, Holden, BMW, Mercedes, Audi, Hyundai, Kia, Nissan, Mazda, Subaru, Honda, Volkswagen and many more.' ],
      ];
      foreach ( $faqs as $faq ) : ?>
      <details style="background:var(--white);border:1px solid var(--border);border-radius:var(--radius-lg);overflow:hidden">
        <summary style="padding:16px 20px;font-family:var(--font-head);font-size:16px;font-weight:700;cursor:pointer;display:flex;justify-content:space-between;align-items:center;list-style:none">
          <?php echo esc_html( $faq[0] ); ?>
          <span style="color:var(--red);font-size:20px;flex-shrink:0;margin-left:12px">+</span>
        </summary>
        <div style="padding:0 20px 16px;font-size:14px;color:var(--text-muted);line-height:1.7;border-top:1px solid var(--border)">
          <?php echo esc_html( $faq[1] ); ?>
        </div>
      </details>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php /* ── CTA ──────────────────────────────────────────── */ ?>
<section style="background:var(--blue);padding:<?php echo $cfg['is_detailed'] ? '56' : '48'; ?>px 0;text-align:center">
  <div class="container">
    <h2 style="font-family:var(--font-head);font-size:clamp(<?php echo $cfg['is_detailed'] ? '24px,4vw,42' : '24px,4vw,40'; ?>px);font-weight:900;text-transform:uppercase;color:var(--white);margin-bottom:12px"><?php echo $cfg['is_detailed'] ? 'Ready to Get Started?' : 'Need Help Now?'; ?></h2>
    <p style="color:rgba(255,255,255,.8);<?php echo $cfg['is_detailed'] ? 'font-size:16px;' : ''; ?>margin-bottom:24px"><?php echo $cfg['is_detailed'] ? 'Call now or get an instant quote online.' : 'Call 24/7 — no call-out fee, no waiting.'; ?></p>
    <div style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap">
      <a href="tel:<?php echo esc_attr( ba_setting( 'phone_intl' ) ); ?>" class="btn btn-outline-white btn-lg">📞 Call <?php echo esc_html( ba_setting( 'phone' ) ); ?></a>
      <?php if ( $cfg['is_detailed'] ) : ?>
      <a href="<?php echo esc_url( ba_url( 'contact' ) ); ?>" class="btn btn-lg" style="background:var(--white);color:var(--blue);border-color:var(--white)">Get a Quote Online</a>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php endwhile; get_footer(); ?>
