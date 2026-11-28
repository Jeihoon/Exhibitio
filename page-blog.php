<?php
/**
 * Template Name: Blog Page
 * Description: Displays a list of blog posts with pagination.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

get_header(); ?>

<main id="primary" class="site-main blog-page with-sidebar">
  <div class="container">

    <header class="page-header text-center my-5">
      <h1 class="page-title"><?php the_title(); ?></h1>
    </header>

    <div class="row">
      <!-- Main Content -->
      <div class="col-lg-8 col-md-12">
        <div class="blog-posts-grid">
          <?php
          // Custom query for posts
          $paged = ( get_query_var('paged') ) ? get_query_var('paged') : 1;
          $args  = array(
            'post_type'      => 'post',
            'posts_per_page' => 6,
            'paged'          => $paged,
          );
          $blog_query = new WP_Query( $args );

          if ( $blog_query->have_posts() ) :
  while ( $blog_query->have_posts() ) :
    $blog_query->the_post();
    global $post;
    setup_postdata( $post ); // ensures get_the_excerpt() works
    get_template_part( 'template-parts/post/content', 'post' );
  endwhile;


            // Pagination
            echo '<div class="pagination">';
            echo paginate_links( array(
              'total'   => $blog_query->max_num_pages,
              'current' => $paged,
              'prev_text' => __('&laquo; Prev', 'exhibitio'),
              'next_text' => __('Next &raquo;', 'exhibitio'),
            ));
            echo '</div>';

          else :
            echo '<p>' . esc_html__( 'No posts found.', 'exhibitio' ) . '</p>';
          endif;

          // Reset post data after custom query
          wp_reset_postdata();
          ?>
        </div><!-- .blog-posts-grid -->
      </div><!-- .col-lg-8 -->

      <!-- Sidebar -->
      <div class="col-lg-4 col-md-12">
        <?php get_sidebar(); ?>
      </div><!-- .col-lg-4 -->
    </div><!-- .row -->

  </div><!-- .container -->
</main>

<?php get_footer(); ?>
