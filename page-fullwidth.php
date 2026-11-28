<?php
/**
 * Template Name: Full Width
 *
 * Exhibitio — Full Width Page Template
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>

<main id="primary"
      class="site-main container-full"
      style="margin-top: 30px;">

    <?php
    while ( have_posts() ) :
        the_post();

        get_template_part(
            'template-parts/page/content',
            'page'
        );

        // Load comments only when enabled
        // or when existing comments are available.
        if ( comments_open() || get_comments_number() ) {
            comments_template();
        }

    endwhile;
    ?>

</main><!-- .site-main -->

<?php get_footer(); ?>