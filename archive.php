<?php get_header(); ?>
<main id="primary" class="site-main container">
  <header class="archive-header">
    <h1 class="archive-title"><?php the_archive_title(); ?></h1>
    <?php the_archive_description('<div class="archive-description">','</div>'); ?>
  </header>
  <?php if ( have_posts() ) : ?>
    <div class="cards">
      <?php while ( have_posts() ) : the_post();
        get_template_part( 'template-parts/post/content', 'post' );
      endwhile; ?>
    </div>
    <nav class="pagination"><?php the_posts_pagination(); ?></nav>
  <?php else : ?>
    <p><?php esc_html_e( 'No posts found.', 'exhibitio' ); ?></p>
  <?php endif; ?>
</main>
<?php get_footer(); ?>
