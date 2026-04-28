<?php
/**
 * Template Name: Warranty Claims (uses page content)
 *
 * Renders WP page title + content + a fixed button row (phone/email from settings)
 * pinned to the bottom so contact CTAs stay consistent even if admin edits the body.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
?>

<div style="padding:60px 0;min-height:60vh">
  <div class="container" style="max-width:800px">
    <?php while ( have_posts() ) : the_post(); ?>
      <h1 style="font-family:var(--font-head);font-size:36px;font-weight:900;text-transform:uppercase;margin-bottom:24px"><?php the_title(); ?></h1>
      <div class="ba-text-page" style="line-height:1.8;color:var(--text-muted)">
        <?php the_content(); ?>
        <div style="margin-top:20px;display:flex;gap:12px;flex-wrap:wrap">
          <a href="tel:<?php echo esc_attr( ba_setting( 'phone_intl' ) ); ?>" class="btn btn-primary">📞 <?php echo esc_html( ba_setting( 'phone' ) ); ?></a>
          <a href="mailto:<?php echo esc_attr( ba_setting( 'email' ) ); ?>" class="btn btn-blue">✉️ Email Us</a>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
</div>

<?php get_footer(); ?>
