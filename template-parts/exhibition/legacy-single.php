<?php get_header(); ?>
<main id="primary" class="site-main container">
  <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
    <article <?php post_class('exhibit'); ?>>
      <header><h1><?php the_title(); ?></h1></header>
      <?php if ( has_post_thumbnail() ) the_post_thumbnail( 'large' ); ?>
      <div class="entry-content"><?php the_content(); ?></div>
    </article>
    <?php comments_template(); ?>
  <?php endwhile; endif; ?>
</main>
<?php get_footer(); ?>
