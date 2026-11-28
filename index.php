<?php
/**
 * Main Index Template
 */
get_header(); ?>

<main id="primary" class="site-main blog-index with-sidebar">
  <div class="container" >
    <div class="row">
      
      <!-- Main Content -->
      <div class="col-lg-8 col-md-12">
        <?php if ( have_posts() ) : ?>
          <?php while ( have_posts() ) : the_post(); ?>
            <?php get_template_part( 'template-parts/post/content', get_post_format() ?: 'post' ); ?>
          <?php endwhile; ?>

          <nav class="pagination">
            <?php the_posts_pagination([
              'prev_text' => __('&laquo; Prev', 'exhibitio'),
              'next_text' => __('Next &raquo;', 'exhibitio'),
            ]); ?>
          </nav>

        <?php else : ?>
          <p><?php esc_html_e( 'Nothing found.', 'exhibitio' ); ?></p>
        <?php endif; ?>
      </div><!-- .col-lg-8 -->

      <!-- Sidebar -->
      <div class="col-lg-4 col-md-12">
        <?php get_sidebar(); ?>
      </div><!-- .col-lg-4 -->

    </div><!-- .row -->
  </div><!-- .container -->
</main>

<?php get_footer(); ?>
