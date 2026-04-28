<?php
/**
 * Template Name: About
 *
 * Hero H1     = WP page title  (admin: Pages → About → Title)
 * Hero sub    = WP page excerpt (admin: Pages → About → Excerpt panel)
 * Story body  = WP page content (block editor) — left column of the grid
 * Story image = WP featured image (admin: Pages → About → Featured image),
 *               with a sensible fallback so nothing breaks if unset.
 * Stats       = stay in template (3 fixed: 60 min / $0 fee / 3yr warranty)
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();

while ( have_posts() ) : the_post();

	$ba_excerpt = trim( wp_strip_all_tags( get_the_excerpt() ) );
	$ba_image_id = get_post_thumbnail_id();
	$ba_image_url = $ba_image_id
		? wp_get_attachment_image_url( $ba_image_id, 'large' )
		: 'https://batteryaustralia.com.au/wp-content/uploads/2025/06/Battery-Photo.png';
?>

<div style="background:var(--blue);padding:48px 0;text-align:center">
  <div class="container">
    <h1 style="font-family:var(--font-head);font-size:clamp(32px,5vw,56px);font-weight:900;text-transform:uppercase;color:var(--white)"><?php the_title(); ?></h1>
    <?php if ( $ba_excerpt ) : ?>
      <p style="color:rgba(255,255,255,.8);font-size:16px;margin-top:8px"><?php echo esc_html( $ba_excerpt ); ?></p>
    <?php endif; ?>
  </div>
</div>

<section style="padding:80px 0">
  <div class="container">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:64px;align-items:center">
      <div class="ba-about-content">
        <?php the_content(); ?>
      </div>
      <div>
        <img src="<?php echo esc_url( $ba_image_url ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" loading="lazy" style="width:100%;border-radius:var(--radius-lg);box-shadow:var(--shadow-lg)">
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

<?php endwhile; get_footer(); ?>
