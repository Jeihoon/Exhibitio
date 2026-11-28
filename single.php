<?php
/**
 * The template for displaying single blog posts
 */
if ( ! defined( 'ABSPATH' ) ) exit;

get_header(); ?>

<main id="primary" class="site-main single-post-page with-sidebar">
  <div class="container">
    <div class="row">
      
      <!-- Main content -->
      <div class="col-lg-8 col-md-12 order-lg-1 order-1">
        <?php
        if ( have_posts() ) :
          while ( have_posts() ) : the_post();
            get_template_part( 'template-parts/post/content', 'single' );

          endwhile;
        endif;
        ?>
      </div><!-- /.col-lg-8 -->

      <!-- Sidebar -->
      <div class="col-lg-4 col-md-12 order-lg-2 order-2">
        <?php get_sidebar(); ?>
      </div><!-- /.col-lg-4 -->

    </div><!-- /.row -->
  </div><!-- /.container -->
</main>

<?php get_footer(); ?>
