<?php
/**
 * Single product content — full port of resources/views/pages/product.blade.php.
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

global $product;
if ( empty( $product ) ) { return; }

$pid              = $product->get_id();
$brand_terms      = get_the_terms( $pid, 'product_brand' );
$brand_name       = ( $brand_terms && ! is_wp_error( $brand_terms ) ) ? $brand_terms[0]->name : '';
$on_sale          = $product->is_on_sale();
$reg_price        = (float) $product->get_regular_price();
$cur_price        = (float) $product->get_price();
$avg_rating       = (float) $product->get_average_rating();
$review_count     = (int)   $product->get_review_count();
$short_desc       = $product->get_short_description();
$description      = $product->get_description();
$sku              = $product->get_sku();
$voltage          = $product->get_meta( '_ba_voltage' );
$cca              = $product->get_meta( '_ba_cca' );
$ah               = $product->get_meta( '_ba_ah' );
$rc               = $product->get_meta( '_ba_rc' );
$weight           = $product->get_weight();
$dimensions       = wc_format_dimensions( $product->get_dimensions( false ) );
$warranty         = $product->get_meta( '_ba_warranty' );
$chemistry        = $product->get_meta( '_ba_chemistry' );
$terminal_type    = $product->get_meta( '_ba_terminal_type' );
$maintenance_free = (bool) $product->get_meta( '_ba_maintenance_free' );
$made_in_aus      = (bool) $product->get_meta( '_ba_made_in_australia' );
$discount_pct     = ( $on_sale && $reg_price > 0 ) ? (int) round( ( ( $reg_price - $cur_price ) / $reg_price ) * 100 ) : 0;
$afterpay_split   = $cur_price > 0 ? '$' . number_format( $cur_price / 4, 2 ) : '';
$zip_split        = $cur_price > 0 ? '$' . number_format( $cur_price / 10, 2 ) : '';
$image_url        = ba_product_image_url( $product, 'large' );
$gallery_ids      = $product->get_gallery_image_ids();
$related_ids      = wc_get_related_products( $pid, 4 );
?>

<style>
.product-page{padding:32px 0 80px}
.product-layout{display:grid;grid-template-columns:1fr 1fr;gap:48px;align-items:start}
.gallery-main{border:1px solid var(--border);border-radius:var(--radius-lg);overflow:hidden;background:#f8f8f8;position:relative}
.gallery-main img{width:100%;aspect-ratio:1;object-fit:contain;padding:24px}
.gallery-thumbs{display:flex;gap:8px;margin-top:10px;flex-wrap:wrap}
.g-thumb{width:70px;height:70px;border:2px solid var(--border);border-radius:var(--radius);overflow:hidden;cursor:pointer;background:#f8f8f8;padding:4px;transition:border-color .2s}
.g-thumb.active,.g-thumb:hover{border-color:var(--red)}
.g-thumb img{width:100%;height:100%;object-fit:contain}
.product-info{position:sticky;top:80px}
.brand-badge{display:inline-flex;align-items:center;background:var(--blue-light);color:var(--blue);font-family:var(--font-head);font-size:12px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;padding:4px 12px;border-radius:99px;margin-bottom:10px}
.product-title{font-family:var(--font-head);font-size:clamp(20px,2.5vw,30px);font-weight:900;line-height:1.1;margin-bottom:12px;text-transform:uppercase}
.rating-row{display:flex;align-items:center;gap:10px;margin-bottom:14px;font-size:13px}
.stars-yellow{color:#f59e0b;letter-spacing:2px}
.price-block{background:var(--bg-light);border-radius:var(--radius-lg);padding:18px;margin-bottom:18px}
.price-now{font-family:var(--font-head);font-size:38px;font-weight:900;color:var(--red);line-height:1}
.price-was{font-size:15px;color:var(--text-muted);text-decoration:line-through;margin-left:8px}
.bnpl-row{margin-top:8px;font-size:12px;color:var(--text-muted);display:flex;gap:16px}
.fitment-box{background:var(--blue-light);border:2px solid var(--blue);border-radius:var(--radius-lg);padding:14px;margin-bottom:16px}
.fit-title{font-family:var(--font-head);font-size:13px;font-weight:700;text-transform:uppercase;color:var(--blue);margin-bottom:10px}
.fit-row{display:grid;grid-template-columns:1fr 1fr 1fr auto;gap:8px}
.fit-row select{padding:9px 10px;border:1px solid var(--blue);border-radius:var(--radius);font-size:13px;background:#fff}
.fit-btn{background:var(--blue);color:#fff;font-family:var(--font-head);font-size:12px;font-weight:700;text-transform:uppercase;padding:9px 14px;border:none;border-radius:var(--radius);cursor:pointer}
.store-box{border:1px solid var(--border);border-radius:var(--radius-lg);padding:14px;margin-bottom:14px}
.store-header{display:flex;justify-content:space-between;align-items:center;padding-bottom:10px;border-bottom:2px solid var(--red);margin-bottom:12px}
.store-title{font-family:var(--font-head);font-size:15px;font-weight:800;text-transform:uppercase}
.opt-row{display:flex;align-items:center;gap:10px;padding:9px 0;border-bottom:1px solid var(--border);cursor:pointer}
.opt-row:last-of-type{border-bottom:none}
.opt-row input{width:15px;height:15px;accent-color:var(--red);flex-shrink:0}
.opt-label{flex:1;font-size:14px;font-weight:500}
.opt-price{font-family:var(--font-head);font-size:16px;font-weight:800;color:var(--red)}
.stock-row{display:flex;align-items:center;gap:6px;font-size:13px;font-weight:600;margin:5px 0}
.sdot{width:8px;height:8px;border-radius:50%;background:var(--green);flex-shrink:0}
.sdot.out{background:var(--red)}
.ctabs{display:flex;border-bottom:2px solid var(--border);margin-bottom:12px}
.ctab{padding:9px 14px;font-family:var(--font-head);font-size:12px;font-weight:700;text-transform:uppercase;cursor:pointer;border-bottom:2px solid transparent;margin-bottom:-2px;color:var(--text-muted);background:none;border-top:none;border-left:none;border-right:none;transition:color .2s}
.ctab.active{color:var(--red);border-bottom-color:var(--red)}
.cpanel{display:none}
.cpanel.active{display:block}
.qty-row{display:flex;gap:10px;margin-bottom:14px;align-items:center}
.qty-wrap{display:flex;align-items:center;border:2px solid var(--border);border-radius:var(--radius);overflow:hidden}
.qty-wrap button{width:38px;height:48px;font-size:20px;font-weight:700;color:var(--text-muted);background:var(--bg-light);border:none;cursor:pointer}
.qty-wrap input{width:54px;height:48px;text-align:center;border:none;font-size:16px;font-weight:700;outline:none;font-family:var(--font-body)}
.btn-atc-main{flex:1;background:var(--red);color:#fff;font-family:var(--font-head);font-size:17px;font-weight:800;text-transform:uppercase;letter-spacing:.06em;height:52px;border:none;border-radius:var(--radius);cursor:pointer;transition:background .2s,transform .15s}
.btn-atc-main:hover{background:var(--red-dark);transform:translateY(-1px)}
.chips{display:flex;flex-wrap:wrap;gap:6px;margin-bottom:16px}
.chip{display:flex;align-items:center;gap:4px;font-size:11px;font-weight:600;padding:4px 9px;border-radius:99px}
.chip-g{background:var(--green-light);color:var(--green)}
.chip-b{background:var(--blue-light);color:var(--blue)}
.chip-r{background:var(--red-light);color:var(--red)}
.tab-nav{display:flex;border-bottom:2px solid var(--border);margin-bottom:28px;gap:0;overflow-x:auto}
.tab-btn{padding:12px 22px;font-family:var(--font-head);font-size:14px;font-weight:700;text-transform:uppercase;cursor:pointer;color:var(--text-muted);border-bottom:3px solid transparent;margin-bottom:-2px;background:none;border-top:none;border-left:none;border-right:none;white-space:nowrap;transition:color .2s}
.tab-btn.active{color:var(--red);border-bottom-color:var(--red)}
.tab-content{display:none}
.tab-content.active{display:block}
.spec-table{width:100%;border-collapse:collapse}
.spec-table th{background:var(--red);color:#fff;padding:11px 14px;text-align:left;font-family:var(--font-head);font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.06em}
.spec-table tr:nth-child(even) td{background:var(--bg-light)}
.spec-table td{padding:11px 14px;font-size:14px;border-bottom:1px solid var(--border)}
.spec-table td:first-child{font-weight:600;color:var(--text-muted);width:45%}
.sticky-atc{position:fixed;bottom:0;left:0;right:0;background:#fff;border-top:2px solid var(--red);padding:10px 24px;display:none;align-items:center;gap:14px;z-index:500;box-shadow:0 -4px 20px rgba(0,0,0,.12)}
.sticky-atc-name{font-family:var(--font-head);font-size:15px;font-weight:700;text-transform:uppercase}
.sticky-atc-price{font-family:var(--font-head);font-size:19px;font-weight:900;color:var(--red)}
.wty-box{background:var(--blue-light);border:1px solid var(--blue);border-radius:var(--radius-lg);padding:18px;margin-top:18px}
.wty-box h4{font-family:var(--font-head);font-size:15px;font-weight:800;text-transform:uppercase;color:var(--blue);margin-bottom:8px}
.wty-box p{font-size:13px;color:var(--text-muted);line-height:1.6}
@media(max-width:768px){.product-layout{grid-template-columns:1fr;gap:20px}.product-info{position:static}.fit-row{grid-template-columns:1fr 1fr}.fit-row>*:last-child{grid-column:1/-1}}
</style>

<div class="product-page">
<div class="container">

<?php /* Breadcrumbs — WC default */ ?>
<nav class="breadcrumb"><?php woocommerce_breadcrumb(); ?></nav>

<div class="product-layout">

  <?php /* GALLERY */ ?>
  <div>
    <div class="gallery-main">
      <?php if ( $on_sale && $discount_pct > 0 ) : ?>
        <span class="badge-sale" style="position:absolute;top:12px;left:12px;z-index:2">SALE -<?php echo esc_html( $discount_pct ); ?>%</span>
      <?php endif; ?>
      <img id="main-img" src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $product->get_name() ); ?>" width="500" height="500">
    </div>
    <div class="gallery-thumbs">
      <div class="g-thumb active" onclick="swImg('<?php echo esc_js( $image_url ); ?>',this)">
        <img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $product->get_name() ); ?>">
      </div>
      <?php foreach ( $gallery_ids as $gid ) :
        $g_url = wp_get_attachment_image_url( $gid, 'large' );
        if ( ! $g_url ) { continue; } ?>
      <div class="g-thumb" onclick="swImg('<?php echo esc_js( $g_url ); ?>',this)">
        <img src="<?php echo esc_url( $g_url ); ?>" alt="">
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <?php /* PRODUCT INFO */ ?>
  <div class="product-info">
    <?php if ( $brand_name ) : ?>
      <div class="brand-badge"><?php echo esc_html( $brand_name ); ?></div>
    <?php endif; ?>
    <h1 class="product-title"><?php echo esc_html( $product->get_name() ); ?></h1>

    <?php if ( $review_count > 0 ) : ?>
    <div class="rating-row">
      <span class="stars-yellow"><?php echo str_repeat( '★', (int) round( $avg_rating ) ) . str_repeat( '☆', 5 - (int) round( $avg_rating ) ); ?></span>
      <span style="font-weight:700"><?php echo esc_html( number_format( $avg_rating, 1 ) ); ?></span>
      <span style="color:var(--text-muted)">(<?php echo (int) $review_count; ?> Reviews)</span>
      <a href="#tab-reviews" onclick="activateTab('reviews');return false" style="color:var(--blue);font-size:13px;text-decoration:underline">Write a Review</a>
    </div>
    <?php endif; ?>

    <div style="font-size:12px;color:var(--text-muted);margin-bottom:14px">
      Pay in 4 interest-free with
      <img src="https://batteryaustralia.com.au/wp-content/uploads/2025/06/after.png" alt="AfterPay" style="height:16px;display:inline-block;vertical-align:middle;margin:0 3px">
      or <img src="https://batteryaustralia.com.au/wp-content/uploads/2025/06/zip.png" alt="Zip" style="height:16px;display:inline-block;vertical-align:middle;margin:0 3px">
    </div>

    <div class="price-block">
      <div>
        <span class="price-now" id="ba-price-now"><?php echo wp_kses_post( wc_price( $cur_price ) ); ?></span>
        <?php if ( $on_sale && $cur_price < $reg_price ) : ?>
          <span class="price-was"><?php echo wp_kses_post( wc_price( $reg_price ) ); ?></span>
        <?php endif; ?>
      </div>
      <div class="bnpl-row">
        <span>or 4 × <strong class="ba-bnpl-afterpay"><?php echo esc_html( $afterpay_split ); ?></strong> with AfterPay</span>
        <span>or <strong class="ba-bnpl-zip"><?php echo esc_html( $zip_split ); ?></strong>/wk with Zip</span>
      </div>
      <div id="ba-line-subtotal" style="display:none;font-size:13px;color:var(--text-muted);margin-top:6px">
        Subtotal: <strong style="color:var(--text)" id="ba-line-subtotal-value">$0.00</strong> <span id="ba-line-subtotal-qty"></span>
      </div>
    </div>

    <?php /* Fitment checker — frontend-only (visual fit, no DB lookup) */ ?>
    <div class="fitment-box">
      <div class="fit-title">🔍 This product is vehicle specific &mdash; Check fitment</div>
      <div class="fit-row">
        <select id="fit-make" onchange="updFitModels()">
          <option value="">Make</option>
          <?php foreach ( [ 'Toyota','Ford','Holden','Hyundai','Honda','Mazda','Nissan','Subaru','Mitsubishi','Kia','Volkswagen','BMW','Mercedes','Audi','Isuzu','Jeep','Land Rover','Renault','Lexus' ] as $m ) : ?>
            <option><?php echo esc_html( $m ); ?></option>
          <?php endforeach; ?>
        </select>
        <select id="fit-model"><option value="">Model</option></select>
        <select id="fit-year">
          <option value="">Year</option>
          <?php for ( $y = (int) date( 'Y' ); $y >= 1995; $y-- ) : ?>
            <option><?php echo esc_html( $y ); ?></option>
          <?php endfor; ?>
        </select>
        <button class="fit-btn" onclick="chkFit()">CHECK</button>
      </div>
      <div class="fit-result" id="fit-result" style="font-size:13px;font-weight:600;margin-top:8px;display:none"></div>
    </div>

    <?php /* WC add-to-cart form — wraps the qty + ATC + (visual) Battery+Fitting selector */ ?>
    <form class="cart" method="post" enctype="multipart/form-data" action="<?php echo esc_url( apply_filters( 'woocommerce_add_to_cart_form_action', $product->get_permalink() ) ); ?>">

      <?php if ( $product->is_in_stock() ) : ?>
      <div class="store-box">
        <div class="store-header">
          <span class="store-title">In Store / Online</span>
        </div>
        <?php $ba_fit_fee = (float) ba_setting( 'fitting_fee', '20' ); ?>
        <label class="opt-row"><input type="radio" name="ba_fitting_option" value="battery_only" data-unit-price="<?php echo esc_attr( $cur_price ); ?>" checked><span class="opt-label">Battery Only</span><span class="opt-price"><?php echo wp_kses_post( wc_price( $cur_price ) ); ?></span></label>
        <label class="opt-row"><input type="radio" name="ba_fitting_option" value="battery_fitted" data-unit-price="<?php echo esc_attr( $cur_price + $ba_fit_fee ); ?>"><span class="opt-label">Battery + Fitting Service</span><span class="opt-price"><?php echo wp_kses_post( wc_price( $cur_price + $ba_fit_fee ) ); ?></span></label>
        <div style="margin-top:12px">
          <?php if ( ba_setting( 'store1_short' ) ) : ?>
          <div class="stock-row"><span class="sdot"></span><span>In Stock &mdash; <?php echo esc_html( ba_setting( 'store1_short' ) ); ?></span></div>
          <?php endif; ?>
          <?php if ( ba_setting( 'store2_short' ) ) : ?>
          <div class="stock-row"><span class="sdot"></span><span>In Stock &mdash; <?php echo esc_html( ba_setting( 'store2_short' ) ); ?></span></div>
          <?php endif; ?>
        </div>
      </div>
      <?php else : ?>
      <div class="store-box">
        <div class="stock-row"><span class="sdot out"></span><span>Out of Stock</span></div>
      </div>
      <?php endif; ?>

      <div class="store-box">
        <div class="ctabs">
          <button type="button" class="ctab active" onclick="swCollect('col',this)">🏪 Free Click &amp; Collect</button>
          <button type="button" class="ctab" onclick="swCollect('del',this)">🚚 Delivery</button>
        </div>
        <div class="cpanel active" id="cpanel-col">
          <p style="font-size:13px;color:var(--green);font-weight:600;margin-bottom:6px">✓ Ready in 2 hours &mdash; FREE</p>
          <?php if ( ba_setting( 'store1_short' ) ) : ?>
          <p style="font-size:13px;color:var(--text-muted);margin-bottom:4px">📍 <?php echo esc_html( ba_setting( 'store1_short' ) ); ?></p>
          <?php endif; ?>
          <?php if ( ba_setting( 'store2_short' ) ) : ?>
          <p style="font-size:13px;color:var(--text-muted)">📍 <?php echo esc_html( ba_setting( 'store2_short' ) ); ?></p>
          <?php endif; ?>
        </div>
        <div class="cpanel" id="cpanel-del">
          <div style="display:flex;gap:8px;margin-bottom:10px">
            <input type="text" id="pc-input" placeholder="Enter postcode" style="flex:1;padding:8px 12px;border:1px solid var(--border);border-radius:var(--radius);font-size:13px">
            <button type="button" onclick="calcShip()" style="background:var(--blue);color:#fff;font-family:var(--font-head);font-size:12px;font-weight:700;text-transform:uppercase;padding:8px 14px;border:none;border-radius:var(--radius);cursor:pointer">Calc</button>
          </div>
          <div id="ship-opts" style="font-size:13px;color:var(--text-muted)">
            <div>📦 Standard &mdash; $15.00 (3&ndash;5 days)</div>
            <div>⚡ Express &mdash; $25.00 (1&ndash;2 days)</div>
            <div style="color:var(--green);font-weight:600">🎉 Free shipping on orders over $150</div>
          </div>
        </div>
      </div>

      <?php if ( $product->is_in_stock() && $product->is_purchasable() ) : ?>
      <div class="qty-row">
        <div class="qty-wrap">
          <button type="button" onclick="chQty(-1)">−</button>
          <input type="number" id="p-qty" name="quantity" value="1" min="1" max="99" step="1" inputmode="numeric">
          <button type="button" onclick="chQty(1)">+</button>
        </div>
        <button type="submit" name="add-to-cart" value="<?php echo esc_attr( $pid ); ?>" class="btn-atc-main main-add-to-cart">ADD TO CART</button>
      </div>
      <?php endif; ?>
    </form>

    <div class="chips">
      <span class="chip chip-g">✓ Secure Checkout</span>
      <span class="chip chip-b">🛡️ <?php echo esc_html( $warranty ?: '3-Year' ); ?> Warranty</span>
      <span class="chip chip-g">↩️ Easy Returns</span>
      <span class="chip chip-b">🚚 Fast Shipping</span>
      <?php if ( $made_in_aus ) : ?><span class="chip chip-r">🇦🇺 Made in Australia</span><?php endif; ?>
    </div>

    <?php if ( $short_desc ) : ?>
      <div style="font-size:14px;color:var(--text-muted);line-height:1.7;border-top:1px solid var(--border);padding-top:14px"><?php echo wp_kses_post( $short_desc ); ?></div>
    <?php endif; ?>
  </div>
</div>

<?php /* TABS */ ?>
<div style="margin-top:56px">
  <div class="tab-nav">
    <button class="tab-btn active" data-tab="info" onclick="activateTab('info')">Product Info</button>
    <button class="tab-btn" data-tab="specs" onclick="activateTab('specs')">Tech Spec</button>
    <button class="tab-btn" data-tab="reviews" onclick="activateTab('reviews')">Reviews <?php if ( $review_count > 0 ) : ?><span style="background:var(--red);color:#fff;border-radius:99px;font-size:11px;padding:1px 6px;margin-left:5px"><?php echo (int) $review_count; ?></span><?php endif; ?></button>
    <button class="tab-btn" data-tab="shipping" onclick="activateTab('shipping')">Shipping</button>
  </div>

  <div class="tab-content active" id="tab-info">
    <div style="max-width:720px">
      <?php if ( $description ) : ?>
        <?php echo wpautop( wp_kses_post( $description ) ); ?>
      <?php else : ?>
        <p style="font-size:15px;line-height:1.8;margin-bottom:14px"><?php echo esc_html( $product->get_name() ); ?> is a premium battery built for Australian conditions. Reliable starting power and long service life.</p>
      <?php endif; ?>
      <ul style="display:flex;flex-direction:column;gap:8px;font-size:14px;color:var(--text-muted)">
        <?php if ( $maintenance_free ) : ?><li>✓ Maintenance-free sealed design</li><?php endif; ?>
        <?php if ( $made_in_aus )      : ?><li>✓ Designed and built in Australia</li><?php endif; ?>
        <?php if ( $cca )              : ?><li>✓ <?php echo esc_html( $cca ); ?> cold cranking amps</li><?php endif; ?>
        <?php if ( $ah )               : ?><li>✓ <?php echo esc_html( $ah ); ?> capacity</li><?php endif; ?>
        <?php if ( $warranty )         : ?><li>✓ <?php echo esc_html( $warranty ); ?> manufacturer warranty</li><?php endif; ?>
        <li>✓ Superior vibration and corrosion resistance</li>
      </ul>
      <div class="wty-box" style="margin-top:20px">
        <h4>🛡️ Get More Warranty with Battery Australia</h4>
        <p>Purchase from Battery Australia and get up to <strong>6 months EXTRA warranty</strong> &mdash; 3 months for buying, plus 3 months for in-store fitting. *T&Cs apply.</p>
      </div>
    </div>
  </div>

  <div class="tab-content" id="tab-specs">
    <div style="max-width:600px">
      <table class="spec-table">
        <thead><tr><th colspan="2">Technical Specifications &mdash; <?php echo esc_html( $product->get_name() ); ?></th></tr></thead>
        <tbody>
          <?php
          $rows = [
            [ 'Voltage',            $voltage ],
            [ 'Cold Cranking Amps', $cca ],
            [ 'Capacity (Ah)',      $ah ],
            [ 'Reserve Capacity',   $rc ],
            [ 'Weight',             $weight ? $weight . ' ' . get_option( 'woocommerce_weight_unit' ) : '' ],
            [ 'Dimensions',         $dimensions ],
            [ 'Warranty',           $warranty ],
            [ 'Chemistry',          $chemistry ],
            [ 'Terminal Type',      $terminal_type ],
            [ 'Maintenance',        $maintenance_free ? 'Maintenance Free' : '' ],
            [ 'Made In Australia',  $made_in_aus ? '✓ Yes' : '' ],
            [ 'SKU',                $sku ],
          ];
          foreach ( $rows as $row ) :
            if ( ! $row[1] ) { continue; } ?>
            <tr><td><?php echo esc_html( $row[0] ); ?></td><td><?php echo esc_html( $row[1] ); ?></td></tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="tab-content" id="tab-reviews">
    <?php comments_template(); ?>
  </div>

  <div class="tab-content" id="tab-shipping">
    <div style="max-width:600px">
      <table class="spec-table">
        <thead><tr><th colspan="2">Delivery Options</th></tr></thead>
        <tbody>
          <tr><td>Standard Shipping</td><td>$15.00 &mdash; 3 to 5 business days</td></tr>
          <tr><td>Express Shipping</td><td>$25.00 &mdash; 1 to 2 business days</td></tr>
          <tr><td>Free Shipping</td><td>Orders over $150 &mdash; Standard free</td></tr>
          <?php if ( ba_setting( 'store1_short' ) ) : ?>
          <tr><td>Click &amp; Collect &mdash; <?php echo esc_html( ba_setting( 'store1_short' ) ); ?></td><td>FREE &mdash; Ready in 2 hours</td></tr>
          <?php endif; ?>
          <?php if ( ba_setting( 'store2_short' ) ) : ?>
          <tr><td>Click &amp; Collect &mdash; <?php echo esc_html( ba_setting( 'store2_short' ) ); ?></td><td>FREE &mdash; Ready in 2 hours</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
      <div style="margin-top:16px;padding:14px;background:var(--red-light);border-radius:var(--radius);font-size:13px;color:var(--red)">
        <strong>⚠️ Dangerous Goods:</strong> Lithium and lead acid batteries are classified as dangerous goods for shipping. Some remote areas may have restrictions.
      </div>
    </div>
  </div>
</div>

<?php /* Related products */ ?>
<?php if ( ! empty( $related_ids ) ) : ?>
<div style="margin-top:60px">
  <h2 style="font-family:var(--font-head);font-size:26px;font-weight:900;text-transform:uppercase;margin-bottom:28px">You May Also Like</h2>
  <div class="product-grid">
    <?php
    $related = new WP_Query( [
      'post_type'      => 'product',
      'post__in'       => $related_ids,
      'posts_per_page' => 4,
    ] );
    if ( $related->have_posts() ) :
      while ( $related->have_posts() ) : $related->the_post();
        wc_get_template_part( 'content', 'product' );
      endwhile;
      wp_reset_postdata();
    endif;
    ?>
  </div>
</div>
<?php endif; ?>

</div>
</div>

<?php /* Sticky ATC */ ?>
<div class="sticky-atc" id="sticky-atc">
  <img src="<?php echo esc_url( $image_url ); ?>" alt="" style="width:44px;height:44px;object-fit:contain;border-radius:4px;border:1px solid var(--border);background:#f8f8f8;padding:2px">
  <div style="flex:1">
    <div class="sticky-atc-name"><?php echo esc_html( wp_trim_words( $product->get_name(), 8 ) ); ?></div>
    <div class="sticky-atc-price"><?php echo wp_kses_post( wc_price( $cur_price ) ); ?></div>
  </div>
  <a class="btn btn-primary" href="<?php echo esc_url( $product->add_to_cart_url() ); ?>">ADD TO CART</a>
</div>

<script>
function swImg(src, t) {
  document.getElementById('main-img').src = src;
  document.querySelectorAll('.g-thumb').forEach(x => x.classList.remove('active'));
  t.classList.add('active');
}
function chQty(d) {
  const i = document.getElementById('p-qty');
  i.value = Math.max(1, Math.min(99, parseInt(i.value || 1) + d));
  baUpdatePrice();
}

(function () {
  // ── Live price update on radio change + qty change ──
  const currencySymbol = <?php echo wp_json_encode( html_entity_decode( get_woocommerce_currency_symbol(), ENT_QUOTES, 'UTF-8' ) ); ?>;
  const decimalSep     = <?php echo wp_json_encode( wc_get_price_decimal_separator() ); ?>;
  const thousandSep    = <?php echo wp_json_encode( wc_get_price_thousand_separator() ); ?>;
  const numDecimals    = <?php echo (int) wc_get_price_decimals(); ?>;

  function fmt(amount) {
    const fixed = (Math.round(amount * 100) / 100).toFixed(numDecimals);
    const parts = fixed.split('.');
    parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, thousandSep);
    return currencySymbol + parts.join(decimalSep);
  }

  window.baUpdatePrice = function () {
    const radio = document.querySelector('input[name="ba_fitting_option"]:checked');
    const unitPrice = radio ? parseFloat(radio.dataset.unitPrice) : <?php echo (float) $cur_price; ?>;
    const qty = Math.max(1, parseInt(document.getElementById('p-qty')?.value || 1));

    const priceNow = document.getElementById('ba-price-now');
    if (priceNow) {
      priceNow.innerHTML = '<span class="woocommerce-Price-amount amount">' + fmt(unitPrice) + '</span>';
    }

    const apEl = document.querySelector('.ba-bnpl-afterpay');
    const zipEl = document.querySelector('.ba-bnpl-zip');
    if (apEl)  { apEl.textContent  = fmt(unitPrice / 4); }
    if (zipEl) { zipEl.textContent = fmt(unitPrice / 10); }

    const subtotalBox = document.getElementById('ba-line-subtotal');
    const subtotalVal = document.getElementById('ba-line-subtotal-value');
    const subtotalQty = document.getElementById('ba-line-subtotal-qty');
    const lineTotal   = unitPrice * qty;
    if (subtotalBox && subtotalVal) {
      const showSubtotal = qty > 1 || (radio && radio.value === 'battery_fitted');
      subtotalBox.style.display = showSubtotal ? 'block' : 'none';
      subtotalVal.textContent = fmt(lineTotal);
      subtotalQty.textContent = qty > 1 ? '(' + qty + ' × ' + fmt(unitPrice) + ')' : '';
    }
  };

  document.querySelectorAll('input[name="ba_fitting_option"]').forEach(r => {
    r.addEventListener('change', baUpdatePrice);
  });
  const qtyInput = document.getElementById('p-qty');
  if (qtyInput) {
    qtyInput.addEventListener('input', baUpdatePrice);
    qtyInput.addEventListener('change', baUpdatePrice);
  }
  baUpdatePrice();
})();
function activateTab(n) {
  document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
  document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
  document.querySelector('[data-tab="' + n + '"]')?.classList.add('active');
  document.getElementById('tab-' + n)?.classList.add('active');
}
function swCollect(p, tab) {
  document.querySelectorAll('.ctab').forEach(t => t.classList.remove('active'));
  document.querySelectorAll('.cpanel').forEach(x => x.classList.remove('active'));
  tab.classList.add('active');
  document.getElementById('cpanel-' + p)?.classList.add('active');
}
const fmods = {
  Toyota: ['Corolla','Camry','Hilux','LandCruiser','RAV4','Kluger','Prado','Yaris'],
  Ford:   ['Ranger','Falcon','Focus','Escape','Everest','Territory'],
  Holden: ['Commodore','Colorado','Captiva','Barina','Cruze'],
  Hyundai:['i30','Tucson','Santa Fe','Elantra','Kona'],
  Mazda:  ['CX-5','Mazda3','Mazda6','CX-3','BT-50'],
  Nissan: ['X-Trail','Navara','Patrol','Qashqai'],
  Honda:  ['CR-V','Civic','Jazz','Accord','HR-V'],
  Kia:    ['Sportage','Cerato','Sorento','Carnival'],
};
function updFitModels() {
  const m = document.getElementById('fit-make').value;
  const s = document.getElementById('fit-model');
  s.innerHTML = '<option value="">Model</option>';
  (fmods[m] || []).forEach(x => {
    const o = document.createElement('option');
    o.value = x; o.textContent = x;
    s.appendChild(o);
  });
}
function chkFit() {
  const m  = document.getElementById('fit-make').value;
  const mo = document.getElementById('fit-model').value;
  const y  = document.getElementById('fit-year').value;
  const r  = document.getElementById('fit-result');
  if (!m || !mo || !y) {
    r.style.display = 'block';
    r.style.color = 'var(--red)';
    r.textContent = 'Please select Make, Model and Year.';
    return;
  }
  r.style.display = 'block';
  r.style.color = 'var(--green)';
  r.textContent = '✓ This battery fits the ' + y + ' ' + m + ' ' + mo;
}
function calcShip() {
  const pc = document.getElementById('pc-input').value;
  if (!pc) return;
  const total = <?php echo (float) $cur_price; ?>;
  document.getElementById('ship-opts').innerHTML = total >= 150
    ? '<div style="color:var(--green);font-weight:600">🎉 Free Standard Shipping to ' + pc + '!</div><div>⚡ Express — $25.00</div>'
    : '<div>📦 Standard to ' + pc + ' — $15.00 (3–5 days)</div><div>⚡ Express — $25.00 (1–2 days)</div><div style="color:var(--green);font-weight:600">Add $' + (150 - total).toFixed(2) + ' more for free shipping!</div>';
}
const _mb = document.querySelector('.main-add-to-cart');
const _sa = document.getElementById('sticky-atc');
if (_mb && _sa) {
  new IntersectionObserver(e => {
    _sa.style.display = e[0].isIntersecting ? 'none' : 'flex';
  }, { threshold: 0 }).observe(_mb);
}
</script>
