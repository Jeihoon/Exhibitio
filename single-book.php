<?php
/**
 * ==========================================================
 * EXHIBITIO — SINGLE BOOK TEMPLATE
 * ==========================================================
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>

<main id="primary" class="site-main container exhibitio-books">

    <?php
    while ( have_posts() ) :
        the_post();

        get_template_part( 'template-parts/book/content', 'book' );

    endwhile;
    ?>


    <!-- ==================================================
         BACK TO ALL BOOKS
    ================================================== -->

    <div class="book-back-navigation">

        <a href="<?php echo esc_url( get_post_type_archive_link( 'book' ) ); ?>"
           class="book-back-link">

            <?php esc_html_e( '← All Books', 'exhibitio' ); ?>

        </a>

    </div>

</main>

<?php get_footer(); ?>