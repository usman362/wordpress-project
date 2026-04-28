<?php
/**
 * Template Name: Service Area
 *
 * Hero H1     = WP page title    (admin: Pages → Service Area → Title)
 * Hero sub    = WP page excerpt  (admin: Pages → Service Area → Excerpt panel)
 * Suburb cols = WP page meta     (custom "Service Area — Suburb Lists" meta box on the edit screen)
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();

while ( have_posts() ) : the_post();
	$ba_excerpt         = trim( wp_strip_all_tags( get_the_excerpt() ) );
	$brisbane_suburbs   = ba_service_area_suburbs( 'brisbane' );
	$gold_coast_suburbs = ba_service_area_suburbs( 'gold_coast' );
?>

<div style="background:var(--blue);padding:48px 0;text-align:center">
  <div class="container">
    <h1 style="font-family:var(--font-head);font-size:clamp(32px,5vw,56px);font-weight:900;text-transform:uppercase;color:var(--white)"><?php the_title(); ?></h1>
    <?php if ( $ba_excerpt ) : ?>
      <p style="color:rgba(255,255,255,.8);font-size:16px;margin-top:8px"><?php echo esc_html( $ba_excerpt ); ?></p>
    <?php endif; ?>
  </div>
</div>

<section style="padding:72px 0">
  <div class="container">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:48px">
      <div>
        <h2 class="section-title" style="margin-bottom:24px">Brisbane Suburbs</h2>
        <div style="columns:2;gap:16px;font-size:13px;line-height:2">
          <?php foreach ( $brisbane_suburbs as $suburb ) : ?>
          <div style="display:flex;align-items:center;gap:6px"><span style="color:var(--green);font-weight:700">✓</span> <?php echo esc_html( $suburb ); ?></div>
          <?php endforeach; ?>
        </div>
      </div>
      <div>
        <h2 class="section-title" style="margin-bottom:24px">Gold Coast Suburbs</h2>
        <div style="columns:2;gap:16px;font-size:13px;line-height:2">
          <?php foreach ( $gold_coast_suburbs as $suburb ) : ?>
          <div style="display:flex;align-items:center;gap:6px"><span style="color:var(--green);font-weight:700">✓</span> <?php echo esc_html( $suburb ); ?></div>
          <?php endforeach; ?>
        </div>
        <div style="margin-top:28px;background:var(--red-light);border:1px solid var(--red);border-radius:var(--radius-lg);padding:20px">
          <div style="font-family:var(--font-head);font-size:16px;font-weight:800;text-transform:uppercase;color:var(--red);margin-bottom:8px">Not sure if we cover you?</div>
          <a href="tel:<?php echo esc_attr( ba_setting( 'phone_intl' ) ); ?>" class="btn btn-primary">📞 <?php echo esc_html( ba_setting( 'phone' ) ); ?></a>
        </div>
      </div>
    </div>
  </div>
</section>

<?php endwhile; get_footer(); ?>
