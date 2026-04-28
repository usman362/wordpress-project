<?php
/**
 * Template Name: Battery Replacement (Index)
 *
 * Parent page for the 6 service-replacement landing pages — shows a grid linking to each.
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

get_header();

$services = [
	[ 'icon' => '🚗', 'label' => 'Car Batteries',         'url' => ba_url( 'service.car' ) ],
	[ 'icon' => '🚐', 'label' => 'Truck Batteries',       'url' => ba_url( 'service.truck' ) ],
	[ 'icon' => '🏍️', 'label' => 'Motorcycle Batteries',  'url' => ba_url( 'service.motorcycle' ) ],
	[ 'icon' => '⛵', 'label' => 'Marine Batteries',      'url' => ba_url( 'service.marine' ) ],
	[ 'icon' => '⛳', 'label' => 'Golf Cart Batteries',   'url' => ba_url( 'service.golf' ) ],
	[ 'icon' => '📡', 'label' => 'NBN Batteries',         'url' => ba_url( 'service.nbn' ) ],
];
?>

<div style="background:var(--blue);padding:48px 0;text-align:center">
  <div class="container">
    <h1 style="font-family:var(--font-head);font-size:clamp(32px,5vw,56px);font-weight:900;text-transform:uppercase;color:var(--white)">Battery Replacement</h1>
    <p style="color:rgba(255,255,255,.8);font-size:16px;margin-top:8px">Mobile battery replacement across Brisbane &amp; Gold Coast — choose your vehicle type</p>
  </div>
</div>

<section style="padding:72px 0">
  <div class="container">
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:20px">
      <?php foreach ( $services as $svc ) : ?>
      <a href="<?php echo esc_url( $svc['url'] ); ?>" style="display:block;text-align:center;background:var(--bg-light);border:1px solid var(--border);border-radius:var(--radius-lg);padding:28px 20px;text-decoration:none;color:inherit;transition:transform .15s,box-shadow .15s" onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='var(--shadow-lg)'" onmouseout="this.style.transform='';this.style.boxShadow=''">
        <div style="font-size:42px;margin-bottom:12px"><?php echo esc_html( $svc['icon'] ); ?></div>
        <div style="font-family:var(--font-head);font-size:15px;font-weight:800;text-transform:uppercase;letter-spacing:.04em"><?php echo esc_html( $svc['label'] ); ?></div>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php get_footer(); ?>
