<?php if ( ! defined( 'ABSPATH' ) ) { exit; } get_header(); ?>

<section class="container" style="padding:40px 20px;">
	<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
		<article <?php post_class(); ?>>
			<h1><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h1>
			<div class="entry-content"><?php the_excerpt(); ?></div>
		</article>
	<?php endwhile; the_posts_pagination(); else : ?>
		<p>Nothing to display yet.</p>
	<?php endif; ?>
</section>

<?php get_footer(); ?>
