<?php get_header(); ?>
<main id="primary" class="site-main container">
  <header class="archive-header">
    <h1><?php post_type_archive_title(); ?></h1>
  </header>
  <?php if ( have_posts() ) : ?>
    <div class="cards">
      <?php while ( have_posts() ) : the_post(); ?>
        <article <?php post_class('card'); ?>>
          <a class="thumb" href="<?php the_permalink(); ?>">
            <?php if ( has_post_thumbnail() ) the_post_thumbnail('exhibit-card'); ?>
          </a>
          <div class="inner">
            <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
            <?php the_excerpt(); ?>
          </div>
        </article>
      <?php endwhile; ?>
    </div>
    <nav class="pagination"><?php the_posts_pagination(); ?></nav>
  <?php else : ?>
    <p><?php esc_html_e( 'No exhibits yet.', 'exhibitio' ); ?></p>
  <?php endif; ?>
</main>
<?php get_footer(); ?>
