<?php get_header(); ?>
<main id="primary" class="site-main container">
  <header class="search-header">
    <h1><?php printf( esc_html__( 'Search results for: %s', 'exhibitio' ), get_search_query() ); ?></h1>
  </header>
  <?php if ( have_posts() ) : ?>
    <div class="cards">
      <?php while ( have_posts() ) : the_post();
        get_template_part( 'template-parts/post/content', 'post' );
      endwhile; ?>
    </div>
    <nav class="pagination"><?php the_posts_pagination(); ?></nav>
  <?php else : ?>
    <p><?php esc_html_e( 'No results found.', 'exhibitio' ); ?></p>
  <?php endif; ?>
</main>
<?php get_footer(); ?>
