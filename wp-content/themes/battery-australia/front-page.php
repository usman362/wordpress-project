<?php
/**
 * Home page template.
 *
 * All copy is editable from Pages → Home (assigned as the static front page).
 * Field groups are registered in inc/acf-fields.php.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();

$home_id = (int) get_option( 'page_on_front' );

/** Parse "icon|text" lines from a textarea field. Returns [['icon'=>..,'text'=>..], ...] */
$parse_trust = static function ( string $raw ): array {
	$out = [];
	foreach ( preg_split( "/\r?\n/", $raw ) ?: [] as $line ) {
		$line = trim( $line );
		if ( $line === '' ) { continue; }
		$parts = array_map( 'trim', explode( '|', $line, 2 ) );
		$out[] = [ 'icon' => $parts[0] ?? '', 'text' => $parts[1] ?? '' ];
	}
	return $out;
};

$hero_sub_html   = (string) ba_field( 'hero_sub',     $home_id );
$intro_body_html = (string) ba_field( 'intro_body',   $home_id );
$intro_image_url = (string) ba_field( 'intro_image',  $home_id, 'https://batteryaustralia.com.au/wp-content/uploads/2025/06/Battery-Photo.png' );
$trust_items     = $parse_trust( (string) ba_field( 'trust_items', $home_id ) );
?>

<?php /* ── HERO ───────────────────────────────────────────── */ ?>
<section class="hero">
  <div class="container">
    <div class="hero-content">
      <div class="avail-badge">
        <span class="avail-dot"></span> <?php echo esc_html( ba_field( 'hero_badge', $home_id ) ); ?>
      </div>
      <div style="margin-bottom:12px"></div>
      <h1><?php echo esc_html( ba_field( 'hero_h1', $home_id ) ); ?><br><span><?php echo esc_html( ba_field( 'hero_h1_red', $home_id ) ); ?></span></h1>
      <div class="hero-sub"><?php echo wp_kses_post( $hero_sub_html ); ?></div>
      <div class="hero-actions">
        <a href="tel:<?php echo esc_attr( ba_setting( 'phone_intl' ) ); ?>" class="btn btn-primary btn-lg">📞 <?php echo esc_html( ba_setting( 'phone_intl' ) ); ?></a>
        <a href="<?php echo esc_url( ba_url( 'contact' ) ); ?>" class="btn btn-outline-white btn-lg"><?php echo esc_html( ba_field( 'hero_cta_sec', $home_id ) ); ?></a>
      </div>
      <p style="color:rgba(255,255,255,.6);font-size:13px"><?php echo esc_html( ba_field( 'hero_trust', $home_id ) ); ?></p>
    </div>
  </div>
</section>

<?php /* ── BATTERY FINDER ──────────────────────────────────── */ ?>
<section class="finder-section" id="battery-finder">
  <div class="finder-inner">
    <h2 class="finder-title"><?php echo esc_html( ba_field( 'finder_title', $home_id ) ); ?> <span><?php echo esc_html( ba_field( 'finder_title_red', $home_id ) ); ?></span></h2>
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
    <?php foreach ( $trust_items as $t ) : ?>
    <div class="trust-item">
      <span><?php echo esc_html( $t['icon'] ); ?></span>
      <span><?php echo esc_html( $t['text'] ); ?></span>
    </div>
    <?php endforeach; ?>
  </div>
</div>

<?php /* ── INTRO SECTION ───────────────────────────────────── */ ?>
<section style="padding:72px 0;background:var(--white)">
  <div class="container">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:64px;align-items:center">
      <div>
        <span class="eyebrow"><?php echo esc_html( ba_field( 'intro_eyebrow', $home_id ) ); ?></span>
        <p style="font-family:var(--font-head);font-size:22px;font-weight:700;color:var(--blue);margin-bottom:10px"><?php echo esc_html( ba_field( 'intro_lead', $home_id ) ); ?></p>
        <h2 class="section-title" style="color:var(--red);margin-bottom:20px"><?php echo esc_html( ba_field( 'intro_title', $home_id ) ); ?></h2>
        <div style="font-size:15px;color:var(--text-muted);line-height:1.8;margin-bottom:28px"><?php echo wp_kses_post( $intro_body_html ); ?></div>
        <div style="display:flex;gap:12px;flex-wrap:wrap">
          <a href="tel:<?php echo esc_attr( ba_setting( 'phone_intl' ) ); ?>" class="btn btn-primary">📞 Call Now &mdash; Free</a>
          <a href="<?php echo esc_url( ba_url( 'shop' ) ); ?>" class="btn btn-blue">Browse Batteries</a>
        </div>
      </div>
      <div>
        <img src="<?php echo esc_url( $intro_image_url ); ?>" alt="<?php echo esc_attr( ba_field( 'intro_title', $home_id ) ); ?>" style="width:100%;border-radius:var(--radius-lg);box-shadow:var(--shadow-lg)" loading="lazy">
      </div>
    </div>
  </div>
</section>

<?php /* ── EXPERT SUPPORT BANNER ───────────────────────────── */ ?>
<section style="position:relative;padding:72px 0;background:var(--bg-dark)">
  <div style="position:absolute;inset:0;background:rgba(0,0,0,.6)"></div>
  <div class="container" style="position:relative;z-index:1;text-align:center">
    <h2 style="font-family:var(--font-head);font-size:clamp(24px,4vw,40px);font-weight:900;text-transform:uppercase;color:var(--white);margin-bottom:10px">
      <?php echo esc_html( ba_field( 'expert_title', $home_id ) ); ?> <span style="color:var(--red)"><?php echo esc_html( ba_field( 'expert_title_red', $home_id ) ); ?></span>
    </h2>
    <p style="color:rgba(255,255,255,.7);font-size:16px;margin-bottom:40px;max-width:560px;margin-left:auto;margin-right:auto"><?php echo esc_html( ba_field( 'expert_sub', $home_id ) ); ?></p>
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
  <?php for ( $i = 1; $i <= 4; $i++ ) :
    $title = ba_field( "feature_{$i}_title", $home_id );
    $icon  = ba_field( "feature_{$i}_icon",  $home_id );
    $bg    = ba_field( "feature_{$i}_bg",    $home_id, 'https://batteryaustralia.com.au/wp-content/uploads/2025/06/Battery-Photo.png' );
    if ( ! $title ) { continue; }
  ?>
  <div class="feature-card" style="background-image:url('<?php echo esc_url( $bg ); ?>');background-size:cover;background-position:center">
    <div class="feature-icon"><span style="font-size:24px"><?php echo esc_html( $icon ); ?></span></div>
    <div class="feature-title"><?php echo esc_html( $title ); ?></div>
  </div>
  <?php endfor; ?>
</div>

<?php /* ── SHOP CATEGORIES ─────────────────────────────────── */ ?>
<section style="padding:80px 0;background:var(--bg-light)">
  <div class="container">
    <div class="section-head text-center">
      <span class="eyebrow"><?php echo esc_html( ba_field( 'cats_eyebrow', $home_id ) ); ?></span>
      <h2 class="section-title"><?php echo esc_html( ba_field( 'cats_title', $home_id ) ); ?></h2>
      <p class="section-sub"><?php echo esc_html( ba_field( 'cats_sub', $home_id ) ); ?></p>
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

<?php /* ── REVIEWS ─────────────────────────────────────────── */ ?>
<section class="reviews-section">
  <div class="container">
    <div style="display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:16px;margin-bottom:0">
      <div>
        <span class="eyebrow" style="color:rgba(255,255,255,.5)"><?php echo esc_html( ba_field( 'reviews_eyebrow', $home_id ) ); ?></span>
        <h2 class="reviews-title"><?php echo esc_html( ba_field( 'reviews_title', $home_id ) ); ?></h2>
      </div>
      <div style="text-align:right">
        <div style="font-family:var(--font-head);font-size:48px;font-weight:900;color:#FFD700;line-height:1"><?php echo esc_html( ba_field( 'reviews_rating', $home_id ) ); ?></div>
        <div style="color:#FFD700;font-size:20px;letter-spacing:3px">★★★★★</div>
        <div style="font-size:12px;color:rgba(255,255,255,.4);text-transform:uppercase;letter-spacing:.08em"><?php echo esc_html( ba_field( 'reviews_eyebrow', $home_id ) ); ?></div>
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
      <span class="eyebrow"><?php echo esc_html( ba_field( 'hiw_eyebrow', $home_id ) ); ?></span>
      <h2 class="section-title"><?php echo esc_html( ba_field( 'hiw_title', $home_id ) ); ?></h2>
      <p class="section-sub"><?php echo esc_html( ba_field( 'hiw_sub', $home_id ) ); ?></p>
    </div>
    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:24px;position:relative">
      <?php for ( $i = 1; $i <= 4; $i++ ) :
        $title = ba_field( "hiw_{$i}_title", $home_id );
        $desc  = (string) ba_field( "hiw_{$i}_desc",  $home_id );
        // Allow %PHONE% token to expand to the current site setting.
        $desc  = str_replace( '%PHONE%', ba_setting( 'phone' ), $desc );
        if ( ! $title ) { continue; }
      ?>
      <div style="text-align:center;padding:0 12px">
        <div style="width:64px;height:64px;background:var(--red);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;box-shadow:0 0 0 8px #fff,0 0 0 9px var(--border)">
          <span style="font-family:var(--font-head);font-size:26px;font-weight:900;color:var(--white)"><?php echo esc_html( $i ); ?></span>
        </div>
        <h3 style="font-family:var(--font-head);font-size:20px;font-weight:800;text-transform:uppercase;margin-bottom:10px"><?php echo esc_html( $title ); ?></h3>
        <p style="font-size:14px;color:var(--text-muted);line-height:1.65"><?php echo esc_html( $desc ); ?></p>
      </div>
      <?php endfor; ?>
    </div>
  </div>
</section>

<?php /* ── EMERGENCY BOOKING STRIP ─────────────────────────── */ ?>
<section style="background:var(--red);padding:56px 0">
  <div class="container" style="text-align:center">
    <h2 style="font-family:var(--font-head);font-size:clamp(28px,4vw,48px);font-weight:900;text-transform:uppercase;color:var(--white);margin-bottom:12px"><?php echo esc_html( ba_field( 'cta_title', $home_id ) ); ?></h2>
    <p style="color:rgba(255,255,255,.85);font-size:17px;margin-bottom:28px"><?php echo esc_html( ba_field( 'cta_sub', $home_id ) ); ?></p>
    <a href="tel:<?php echo esc_attr( ba_setting( 'phone_intl' ) ); ?>" style="display:inline-flex;align-items:center;gap:12px;background:var(--white);color:var(--red);font-family:var(--font-head);font-size:clamp(24px,3vw,36px);font-weight:900;text-transform:uppercase;letter-spacing:.04em;padding:16px 40px;border-radius:var(--radius-lg);text-decoration:none;transition:transform .2s" onmouseover="this.style.transform='scale(1.03)'" onmouseout="this.style.transform='scale(1)'">📞 <?php echo esc_html( ba_setting( 'phone' ) ); ?></a>
    <p style="color:rgba(255,255,255,.6);font-size:13px;margin-top:16px"><?php echo esc_html( ba_field( 'cta_fineprint', $home_id ) ); ?></p>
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
