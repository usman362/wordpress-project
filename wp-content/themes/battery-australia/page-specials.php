<?php
/**
 * Template Name: Specials
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();

$paged    = max( 1, (int) get_query_var( 'paged', 1 ) );
$products = new WP_Query( [
	'post_type'      => 'product',
	'posts_per_page' => 12,
	'paged'          => $paged,
	'post_status'    => 'publish',
	'meta_query'     => [
		'relation' => 'OR',
		[ 'key' => '_sale_price', 'value' => 0, 'compare' => '>', 'type' => 'NUMERIC' ],
	],
] );
?>

<div class="container" style="padding:32px 0 60px;">

  <nav style="padding:0 0 14px;font-size:13px;color:var(--text-muted);">
    <a href="<?php echo esc_url( ba_url( 'home' ) ); ?>" style="color:var(--red);text-decoration:none;">Home</a>
    <span style="margin:0 6px;">›</span>
    <span>Specials</span>
  </nav>

  <div style="margin-bottom:28px;">
    <h1 style="font-family:var(--font-head);font-size:28px;font-weight:800;margin-bottom:6px;">
      <span style="color:var(--red);">⚡</span> On Sale Now
    </h1>
    <p style="color:var(--text-muted);font-size:15px;">Limited time deals on premium batteries. Grab them before they're gone!</p>
  </div>

  <?php if ( $products->have_posts() ) : ?>
    <div class="product-grid">
      <?php while ( $products->have_posts() ) : $products->the_post(); wc_get_template_part( 'content', 'product' ); endwhile; ?>
    </div>
    <div style="margin-top:32px;">
      <?php echo paginate_links( [
        'total'   => $products->max_num_pages,
        'current' => $paged,
      ] ); ?>
    </div>
  <?php else : ?>
    <div style="text-align:center;padding:60px 0;color:var(--text-muted);">
      <p style="font-size:18px;font-weight:600;">No specials right now</p>
      <p style="margin-top:8px;">Check back soon or <a href="<?php echo esc_url( ba_url( 'shop' ) ); ?>" style="color:var(--red);">browse all products</a>.</p>
    </div>
  <?php endif; wp_reset_postdata(); ?>

</div>

<?php get_footer(); ?>
