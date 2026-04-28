<?php
/**
 * Template Name: Plain Text Page (Privacy / Returns / Warranty)
 *
 * Renders the WP page title as the H1 and the WP page content inside the
 * Battery Australia text-page wrapper. All copy is editable from
 * Pages → (this page) → Block editor.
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
      </div>
    <?php endwhile; ?>
  </div>
</div>

<?php get_footer(); ?>
