<?php
/**
 * Product archive — Shop, category, brand, search, tag pages.
 * Hero + sort bar + grid (sidebar filters added in Phase 3B once data + attributes exist).
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

get_header( 'shop' );

$is_shop      = is_shop();
$is_cat       = is_product_category();
$is_brand     = is_product_taxonomy() && get_queried_object() && get_queried_object()->taxonomy === 'product_brand';
$is_search    = is_search();
$queried      = get_queried_object();
$total_count  = (int) wc_get_loop_prop( 'total' );

/* ── HERO ───────────────────────────────────────────── */
if ( $is_shop ) : ?>
<div style="background:var(--blue);padding:40px 0;text-align:center">
  <div class="container">
    <span class="eyebrow" style="color:rgba(255,255,255,.6)">Online Store</span>
    <h1 style="font-family:var(--font-head);font-size:clamp(32px,5vw,56px);font-weight:900;text-transform:uppercase;color:var(--white);margin-bottom:8px">Shop All Batteries</h1>
    <p style="color:rgba(255,255,255,.75);font-size:16px">Premium batteries &mdash; delivered Australia-wide or fitted in Brisbane</p>
  </div>
</div>
<?php elseif ( $is_brand ) : ?>
<div style="background:var(--bg-dark);padding:40px 0;text-align:center;color:#fff">
  <div class="container">
    <h1 style="font-family:var(--font-head);font-size:32px;font-weight:800;margin-bottom:8px"><?php echo esc_html( $queried->name ); ?></h1>
    <?php if ( ! empty( $queried->description ) ) : ?>
      <p style="color:rgba(255,255,255,.7);font-size:15px"><?php echo esc_html( $queried->description ); ?></p>
    <?php endif; ?>
  </div>
</div>
<?php elseif ( $is_cat ) : ?>
<div style="background:var(--red);padding:36px 0">
  <div class="container">
    <nav class="breadcrumb" style="margin-bottom:8px">
      <a href="<?php echo esc_url( ba_url( 'home' ) ); ?>" style="color:rgba(255,255,255,.7)">Home</a>
      <span style="color:rgba(255,255,255,.4);margin:0 6px">›</span>
      <a href="<?php echo esc_url( ba_url( 'shop' ) ); ?>" style="color:rgba(255,255,255,.7)">Shop</a>
      <span style="color:rgba(255,255,255,.4);margin:0 6px">›</span>
      <span style="color:var(--white)"><?php echo esc_html( $queried->name ); ?></span>
    </nav>
    <h1 style="font-family:var(--font-head);font-size:clamp(28px,4vw,48px);font-weight:900;text-transform:uppercase;color:var(--white)"><?php echo esc_html( $queried->name ); ?></h1>
    <?php if ( ! empty( $queried->description ) ) : ?>
      <p style="color:rgba(255,255,255,.8);font-size:15px;margin-top:8px;max-width:600px"><?php echo esc_html( $queried->description ); ?></p>
    <?php endif; ?>
  </div>
</div>
<?php elseif ( $is_search ) : ?>
<div style="background:var(--blue);padding:32px 0;text-align:center">
  <div class="container">
    <h1 style="font-family:var(--font-head);font-size:28px;font-weight:800;color:var(--white)">
      Search results for &ldquo;<?php echo esc_html( get_search_query() ); ?>&rdquo;
    </h1>
  </div>
</div>
<?php endif; ?>

<div class="container" style="padding:32px 0 60px">

  <?php $show_filters = ba_filters_active(); ?>

  <div class="<?php echo $show_filters ? 'cat-layout' : ''; ?>">

    <?php if ( $show_filters ) { ba_render_filter_sidebar(); } ?>

    <main>

      <?php /* Sort bar — count + WC catalog ordering */ ?>
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;flex-wrap:wrap;gap:12px">
        <div style="font-size:14px;color:var(--text-muted)">
          <?php woocommerce_result_count(); ?>
        </div>
        <?php woocommerce_catalog_ordering(); ?>
      </div>

      <?php if ( woocommerce_product_loop() ) : ?>

        <?php woocommerce_product_loop_start(); ?>
          <?php while ( have_posts() ) : the_post(); wc_get_template_part( 'content', 'product' ); endwhile; ?>
        <?php woocommerce_product_loop_end(); ?>

        <div style="margin-top:32px"><?php woocommerce_pagination(); ?></div>

      <?php else : ?>
        <div style="text-align:center;padding:80px 20px">
          <div style="font-size:48px;margin-bottom:16px">🔋</div>
          <h3 style="font-family:var(--font-head);font-size:22px;font-weight:700;margin-bottom:8px">No products found</h3>
          <p style="color:var(--text-muted);margin-bottom:20px"><?php echo $is_search ? 'Try a different search term.' : 'Try removing filters or browse all products.'; ?></p>
          <a href="<?php echo esc_url( ba_url( 'shop' ) ); ?>" class="btn btn-primary">Browse All Batteries</a>
        </div>
      <?php endif; ?>

    </main>

  </div>

</div>

<?php get_footer( 'shop' ); ?>
