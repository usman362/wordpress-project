<?php if ( ! defined( 'ABSPATH' ) ) { exit; } get_header(); ?>

<?php /* ── HERO ───────────────────────────────────────────── */ ?>
<section class="hero">
  <div class="container">
    <div class="hero-content">
      <div class="avail-badge">
        <span class="avail-dot"></span> Technician Available Now &mdash; Brisbane &amp; Gold Coast
      </div>
      <div style="margin-bottom:12px"></div>
      <h1>Car Battery and Truck Battery<br><span>Delivered &amp; Fitted</span></h1>
      <p class="hero-sub">
        Stuck or stranded in Brisbane? Our mobile battery service comes directly to you &mdash;
        <strong style="color:#fff">no towing, no workshop wait.</strong>
        Most jobs done in under 60 minutes.
      </p>
      <div class="hero-actions">
        <a href="tel:<?php echo esc_attr( ba_setting( 'phone_intl' ) ); ?>" class="btn btn-primary btn-lg">📞 <?php echo esc_html( ba_setting( 'phone_intl' ) ); ?></a>
        <a href="<?php echo esc_url( ba_url( 'contact' ) ); ?>" class="btn btn-outline-white btn-lg">Get a Quote Online</a>
      </div>
      <p style="color:rgba(255,255,255,.6);font-size:13px">✓ 24/7 Roadside Assistance &nbsp;|&nbsp; ✓ No Call-Out Fees &nbsp;|&nbsp; ✓ 3-Year Warranty</p>
    </div>
  </div>
</section>

<?php /* ── BATTERY FINDER ──────────────────────────────────── */ ?>
<section class="finder-section" id="battery-finder">
  <div class="finder-inner">
    <h2 class="finder-title">Find Your <span>Battery</span></h2>
    <form class="finder-form" action="<?php echo esc_url( ba_url( 'search' ) ); ?>" method="GET" id="finder-form">
      <input type="hidden" name="post_type" value="product">
      <div class="finder-field">
        <label for="vehicle-make">Make</label>
        <select id="vehicle-make" name="make" required>
          <option value="">Select Make</option>
          <?php foreach ( [ 'Audi','BMW','Ford','Holden','Honda','Hyundai','Isuzu','Jeep','Kia','Land Rover','Lexus','Mazda','Mercedes','Mitsubishi','Nissan','Porsche','Renault','Subaru','Toyota','Volkswagen','Alfa Romeo','Fiat','Suzuki','Volvo','Ferrari' ] as $make ) : ?>
          <option value="<?php echo esc_attr( $make ); ?>"><?php echo esc_html( $make ); ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="finder-field">
        <label for="vehicle-model">Model</label>
        <select id="vehicle-model" name="model">
          <option value="">Select Model</option>
        </select>
      </div>
      <div class="finder-field">
        <label for="vehicle-year">Year</label>
        <select id="vehicle-year" name="year">
          <option value="">Select Year</option>
          <?php for ( $y = (int) date( 'Y' ); $y >= 1990; $y-- ) : ?>
          <option value="<?php echo esc_attr( $y ); ?>"><?php echo esc_html( $y ); ?></option>
          <?php endfor; ?>
        </select>
      </div>
      <button type="submit" class="finder-btn">Find Battery →</button>
    </form>
  </div>
</section>

<?php /* ── TRUST STRIP ────────────────────────────────────── */ ?>
<div class="trust-strip">
  <div class="trust-strip-inner">
    <?php foreach ( [
      [ '🚐', 'Fully Equipped Van' ],
      [ '📅', '365 Day Service' ],
      [ '⚡', '60 Min Or Less' ],
      [ '💰', 'No Call Out Fees' ],
      [ '🏠', 'Local Family Business' ],
      [ '🏆', 'Best Prices' ],
      [ '🛡️', '3-Year Warranty' ],
      [ '✅', 'No Memberships' ],
    ] as $t ) : ?>
    <div class="trust-item">
      <span><?php echo esc_html( $t[0] ); ?></span>
      <span><?php echo esc_html( $t[1] ); ?></span>
    </div>
    <?php endforeach; ?>
  </div>
</div>

<?php /* ── INTRO SECTION ───────────────────────────────────── */ ?>
<section style="padding:72px 0;background:var(--white)">
  <div class="container">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:64px;align-items:center">
      <div>
        <span class="eyebrow">Car Battery Replacement Brisbane</span>
        <p style="font-family:var(--font-head);font-size:22px;font-weight:700;color:var(--blue);margin-bottom:10px">24/7 Experienced Technicians available</p>
        <h2 class="section-title" style="color:var(--red);margin-bottom:20px">AFFORDABLE BATTERY REPLACEMENT IN BRISBANE WITH PREMIUM QUALITY BATTERIES</h2>
        <p style="font-size:15px;color:var(--text-muted);line-height:1.8;margin-bottom:16px">Stuck or stranded in Brisbane? Battery Australia is here to help when you need it most. Our mobile battery service comes directly to you, saving you the hassle of towing or waiting at a workshop.</p>
        <p style="font-size:15px;color:var(--text-muted);line-height:1.8;margin-bottom:16px">Our fully equipped vans and skilled technicians are positioned across Brisbane and the Gold Coast, ready to provide quick and dependable assistance. Whether you're at home, at work, or stranded roadside, we'll be there when you need us.</p>
        <p style="font-size:15px;color:var(--text-muted);line-height:1.8;margin-bottom:28px">From quick jump starts to complete battery replacements, we aim to get you back on the road within 60 minutes &mdash; most of the time even sooner.</p>
        <div style="display:flex;gap:12px;flex-wrap:wrap">
          <a href="tel:<?php echo esc_attr( ba_setting( 'phone_intl' ) ); ?>" class="btn btn-primary">📞 Call Now &mdash; Free</a>
          <a href="<?php echo esc_url( ba_url( 'shop' ) ); ?>" class="btn btn-blue">Browse Batteries</a>
        </div>
      </div>
      <div>
        <img src="https://batteryaustralia.com.au/wp-content/uploads/2025/06/Battery-Photo.png" alt="Premium car batteries from Battery Australia — Century, Yuasa, Bosch, Varta, Deltec" style="width:100%;border-radius:var(--radius-lg);box-shadow:var(--shadow-lg)" loading="lazy">
      </div>
    </div>
  </div>
</section>

<?php /* ── EXPERT SUPPORT BANNER ───────────────────────────── */ ?>
<section style="position:relative;padding:72px 0;background:var(--bg-dark)">
  <div style="position:absolute;inset:0;background:rgba(0,0,0,.6)"></div>
  <div class="container" style="position:relative;z-index:1;text-align:center">
    <h2 style="font-family:var(--font-head);font-size:clamp(24px,4vw,40px);font-weight:900;text-transform:uppercase;color:var(--white);margin-bottom:10px">
      Brisbane Battery Experts <span style="color:var(--red)">Support You on the Road</span>
    </h2>
    <p style="color:rgba(255,255,255,.7);font-size:16px;margin-bottom:40px;max-width:560px;margin-left:auto;margin-right:auto">No matter what vehicle you drive, we have the perfect battery to match.</p>
    <div style="display:flex;justify-content:center;gap:24px;flex-wrap:wrap">
      <?php foreach ( [
        [ '📡', 'NBN Batteries',       ba_url( 'service.nbn' ) ],
        [ '🏍️', 'Motorcycle',          ba_url( 'service.motorcycle' ) ],
        [ '⛵', 'Marine Batteries',     ba_url( 'service.marine' ) ],
        [ '🚐', 'Truck Batteries',      ba_url( 'service.truck' ) ],
        [ '⛳', 'Golf Cart Batteries',  ba_url( 'service.golf' ) ],
        [ '🚗', 'Car Batteries',        ba_url( 'service.car' ) ],
      ] as $s ) : ?>
      <a href="<?php echo esc_url( $s[2] ); ?>" style="background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.15);border-radius:var(--radius-lg);padding:20px 24px;text-align:center;color:var(--white);min-width:140px;transition:background .2s,border-color .2s;text-decoration:none" onmouseover="this.style.background='rgba(171,0,0,.3)';this.style.borderColor='var(--red)'" onmouseout="this.style.background='rgba(255,255,255,.08)';this.style.borderColor='rgba(255,255,255,.15)'">
        <div style="font-size:32px;margin-bottom:8px"><?php echo esc_html( $s[0] ); ?></div>
        <div style="font-family:var(--font-head);font-size:13px;font-weight:700;text-transform:uppercase;letter-spacing:.06em"><?php echo esc_html( $s[1] ); ?></div>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php /* ── PAYMENT STRIP ───────────────────────────────────── */ ?>
<div class="payment-strip">
  <div class="payment-strip-inner">
    <img src="https://batteryaustralia.com.au/wp-content/uploads/2025/06/zip.png"    alt="Zip Pay" loading="lazy">
    <img src="https://batteryaustralia.com.au/wp-content/uploads/2025/06/visa.png"   alt="Visa" loading="lazy">
    <img src="https://batteryaustralia.com.au/wp-content/uploads/2025/06/paypal.png" alt="PayPal" loading="lazy">
    <img src="https://batteryaustralia.com.au/wp-content/uploads/2025/06/debit.png"  alt="Debit" loading="lazy">
    <img src="https://batteryaustralia.com.au/wp-content/uploads/2025/06/master.png" alt="Mastercard" loading="lazy">
    <img src="https://batteryaustralia.com.au/wp-content/uploads/2025/06/after.png"  alt="AfterPay" loading="lazy">
  </div>
  <p class="payment-text">Buy now, pay later with <strong>AfterPay</strong> or <strong>Zip</strong> &mdash; Pay in 4 interest-free instalments</p>
</div>

<?php /* ── FEATURES ────────────────────────────────────────── */ ?>
<div class="features-grid">
  <?php foreach ( [
    [ '365 DAY SERVICE',         '📅', 'https://batteryaustralia.com.au/wp-content/uploads/2025/06/Brisbane-CBD.png' ],
    [ 'FAST SERVICE (60 MIN)',   '⚡', 'https://batteryaustralia.com.au/wp-content/uploads/2025/06/Battery-Photo.png' ],
    [ 'NO CALL OUT FEES',        '💰', 'https://batteryaustralia.com.au/wp-content/uploads/2025/06/Brisbane-CBD.png' ],
    [ 'LOCAL FAMILY BUSINESS',   '🏠', 'https://batteryaustralia.com.au/wp-content/uploads/2025/06/Battery-Photo.png' ],
  ] as $f ) : ?>
  <div class="feature-card" style="background-image:url('<?php echo esc_url( $f[2] ); ?>');background-size:cover;background-position:center">
    <div class="feature-icon"><span style="font-size:24px"><?php echo esc_html( $f[1] ); ?></span></div>
    <div class="feature-title"><?php echo esc_html( $f[0] ); ?></div>
  </div>
  <?php endforeach; ?>
</div>

<?php /* ── SHOP CATEGORIES ─────────────────────────────────── */ ?>
<section style="padding:80px 0;background:var(--bg-light)">
  <div class="container">
    <div class="section-head text-center">
      <span class="eyebrow">Shop by Type</span>
      <h2 class="section-title">All Battery Types</h2>
      <p class="section-sub">460+ batteries in stock &mdash; shipped Australia-wide</p>
    </div>
    <?php
    $cat_icons = [
      'car-batteries' => '🚗', 'camping-caravan-motorhome' => '🏕️', 'deep-cycle-batteries' => '🔋',
      'lithium-batteries' => '⚡', 'solar-batteries' => '☀️', 'truck-batteries' => '🚐',
      'work-industrial-batteries' => '🏭', 'solar-kits-accessories' => '🔌', 'home-office-work' => '🖥️',
      'chargers-accessories' => '🔌', 'marine-batteries' => '⛵', 'mobility-scooter-batteries' => '♿',
      'motor-bike-batteries' => '🏍️', 'golf-cart-batteries' => '⛳', 'portable-power-packs' => '💼',
    ];
    $categories = get_terms( [ 'taxonomy' => 'product_cat', 'hide_empty' => false, 'number' => 15, 'parent' => 0 ] );
    if ( $categories && ! is_wp_error( $categories ) ) : ?>
    <div style="display:grid;grid-template-columns:repeat(5,1fr);gap:14px">
      <?php foreach ( $categories as $cat ) : ?>
      <a href="<?php echo esc_url( get_term_link( $cat ) ); ?>" class="category-card">
        <div style="font-size:36px"><?php echo esc_html( $cat_icons[ $cat->slug ] ?? '🔋' ); ?></div>
        <div class="category-card-name"><?php echo esc_html( $cat->name ); ?></div>
        <div class="category-card-count"><?php echo (int) $cat->count; ?> products</div>
      </a>
      <?php endforeach; ?>
    </div>
    <?php else : ?>
    <p style="text-align:center;color:var(--text-muted)"><em>Categories will appear here once products are imported (Phase 4).</em></p>
    <?php endif; ?>
  </div>
</section>

<?php /* ── FEATURED PRODUCTS ───────────────────────────────── */ ?>
<?php
$featured = new WP_Query( [
	'post_type'      => 'product',
	'posts_per_page' => 6,
	'post_status'    => 'publish',
	'tax_query'      => [
		[ 'taxonomy' => 'product_visibility', 'field' => 'name', 'terms' => 'featured' ],
	],
] );
if ( $featured->have_posts() ) : ?>
<section style="padding:80px 0;background:var(--white)">
  <div class="container">
    <div style="display:flex;justify-content:space-between;align-items:flex-end;margin-bottom:40px;flex-wrap:wrap;gap:12px">
      <div>
        <span class="eyebrow">Top Picks</span>
        <h2 class="section-title">Featured Batteries</h2>
      </div>
      <a href="<?php echo esc_url( ba_url( 'shop' ) ); ?>" class="btn btn-outline btn-sm">View All →</a>
    </div>
    <div class="product-grid">
      <?php while ( $featured->have_posts() ) : $featured->the_post(); wc_get_template_part( 'content', 'product' ); endwhile; ?>
    </div>
  </div>
</section>
<?php endif; wp_reset_postdata(); ?>

<?php /* ── REVIEWS — placeholder data until Phase 4 migration ── */ ?>
<section class="reviews-section">
  <div class="container">
    <div style="display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:16px;margin-bottom:0">
      <div>
        <span class="eyebrow" style="color:rgba(255,255,255,.5)">Google Reviews</span>
        <h2 class="reviews-title">Here's What Our <span>Customers</span> Have to Say</h2>
      </div>
      <div style="text-align:right">
        <div style="font-family:var(--font-head);font-size:48px;font-weight:900;color:#FFD700;line-height:1">5.0</div>
        <div style="color:#FFD700;font-size:20px;letter-spacing:3px">★★★★★</div>
        <div style="font-size:12px;color:rgba(255,255,255,.4);text-transform:uppercase;letter-spacing:.08em">Google Reviews</div>
      </div>
    </div>
    <div class="reviews-grid">
      <?php foreach ( [
        [ 5, 'Battery died on me at 11pm in Indooroopilly. Called Battery Australia and they were there in 40 minutes. Fitted, tested, and on my way. Couldn\'t recommend more.', 'James T.' ],
        [ 5, 'Brilliant service from start to finish. Affordable, on time, and the technician was lovely. Will use again 100%.', 'Sarah M.' ],
        [ 5, 'Came out to my work in the city to swap my battery during my lunch break. Saved me hours. Thanks team!', 'Daniel R.' ],
        [ 5, 'I called and they were at my driveway in under an hour. Same price as the cheapest online, with free fitting. 10/10.', 'Priya K.' ],
        [ 5, 'Best battery service in Brisbane hands down. Honest, fast, and a great price for a Century battery with full warranty.', 'Mark W.' ],
      ] as $review ) : ?>
      <div class="review-card">
        <div class="review-stars"><?php echo str_repeat( '★', (int) $review[0] ) . str_repeat( '☆', 5 - (int) $review[0] ); ?></div>
        <p class="review-text">"<?php echo esc_html( $review[1] ); ?>"</p>
        <div class="review-author"><?php echo esc_html( $review[2] ); ?></div>
        <div class="review-source">Google Review &mdash; verified</div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php /* ── HOW IT WORKS ────────────────────────────────────── */ ?>
<section style="padding:80px 0;background:var(--bg-light)">
  <div class="container">
    <div class="section-head text-center">
      <span class="eyebrow">The Process</span>
      <h2 class="section-title">How It Works</h2>
      <p class="section-sub">4 simple steps to getting back on the road</p>
    </div>
    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:24px;position:relative">
      <?php foreach ( [
        [ '1', 'Call or Book',     'Call ' . ba_setting( 'phone' ) . ' or fill our quick form. Tell us your location and vehicle.' ],
        [ '2', 'We Dispatch',      'Our nearest technician is dispatched immediately with a fully stocked van.' ],
        [ '3', 'Fitted On Site',   'Battery tested, supplied and fitted at your location. Usually done in 30 minutes.' ],
        [ '4', 'Back on the Road', 'We test the charging system before leaving. You drive away with a 3-year warranty.' ],
      ] as $step ) : ?>
      <div style="text-align:center;padding:0 12px">
        <div style="width:64px;height:64px;background:var(--red);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;box-shadow:0 0 0 8px #fff,0 0 0 9px var(--border)">
          <span style="font-family:var(--font-head);font-size:26px;font-weight:900;color:var(--white)"><?php echo esc_html( $step[0] ); ?></span>
        </div>
        <h3 style="font-family:var(--font-head);font-size:20px;font-weight:800;text-transform:uppercase;margin-bottom:10px"><?php echo esc_html( $step[1] ); ?></h3>
        <p style="font-size:14px;color:var(--text-muted);line-height:1.65"><?php echo esc_html( $step[2] ); ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php /* ── EMERGENCY BOOKING STRIP ─────────────────────────── */ ?>
<section style="background:var(--red);padding:56px 0">
  <div class="container" style="text-align:center">
    <h2 style="font-family:var(--font-head);font-size:clamp(28px,4vw,48px);font-weight:900;text-transform:uppercase;color:var(--white);margin-bottom:12px">Dead Battery Right Now?</h2>
    <p style="color:rgba(255,255,255,.85);font-size:17px;margin-bottom:28px">Don't fill out a form &mdash; call us now and we'll be there in under 60 minutes.</p>
    <a href="tel:<?php echo esc_attr( ba_setting( 'phone_intl' ) ); ?>" style="display:inline-flex;align-items:center;gap:12px;background:var(--white);color:var(--red);font-family:var(--font-head);font-size:clamp(24px,3vw,36px);font-weight:900;text-transform:uppercase;letter-spacing:.04em;padding:16px 40px;border-radius:var(--radius-lg);text-decoration:none;transition:transform .2s" onmouseover="this.style.transform='scale(1.03)'" onmouseout="this.style.transform='scale(1)'">📞 <?php echo esc_html( ba_setting( 'phone' ) ); ?></a>
    <p style="color:rgba(255,255,255,.6);font-size:13px;margin-top:16px">Available 24/7 &mdash; 365 days a year including public holidays</p>
  </div>
</section>

<?php /* ── BATTERY FINDER MAKE→MODEL JS ──────────────────── */ ?>
<script>
(function () {
  const models = {
    'Toyota':     ['Corolla','Camry','Hilux','LandCruiser','RAV4','Kluger','Prado','Yaris','C-HR','HiAce','Fortuner','Tarago'],
    'Ford':       ['Ranger','Falcon','Focus','Escape','Everest','Territory','Mustang','Transit','Fiesta'],
    'Holden':     ['Commodore','Colorado','Captiva','Barina','Cruze','Trax','Trailblazer','Astra'],
    'Hyundai':    ['i30','Tucson','Santa Fe','Elantra','Accent','Venue','Palisade','Kona'],
    'Mazda':      ['CX-5','Mazda3','Mazda6','CX-3','CX-9','BT-50','MX-5'],
    'Nissan':     ['X-Trail','Navara','Patrol','Pathfinder','Qashqai','Tiida','Micra'],
    'Honda':      ['CR-V','Civic','Jazz','Accord','HR-V','Odyssey'],
    'Kia':        ['Sportage','Cerato','Sorento','Stinger','Carnival','Picanto','Seltos'],
    'Subaru':     ['Forester','Outback','Liberty','WRX','XV','Impreza','BRZ'],
    'Mitsubishi': ['Triton','Outlander','ASX','Pajero','Eclipse Cross','Lancer'],
    'Volkswagen': ['Golf','Tiguan','Passat','Amarok','Polo','Touareg','Transporter'],
    'BMW':        ['3 Series','5 Series','X3','X5','1 Series','7 Series','X1'],
    'Mercedes':   ['C-Class','E-Class','A-Class','GLC','GLE','Sprinter'],
    'Audi':       ['A4','A3','Q5','A6','Q3','Q7','A1'],
  };
  const makeSel  = document.getElementById('vehicle-make');
  const modelSel = document.getElementById('vehicle-model');
  if (!makeSel || !modelSel) return;
  makeSel.addEventListener('change', function () {
    modelSel.innerHTML = '<option value="">Select Model</option>';
    (models[this.value] || []).forEach(m => {
      const o = document.createElement('option');
      o.value = m; o.textContent = m;
      modelSel.appendChild(o);
    });
  });
})();
</script>

<?php get_footer(); ?>
