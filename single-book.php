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
        $related = exhibitio_related_publications( get_the_ID() );
        if ( $related ) :
            ?>
            <section class="book-related" aria-labelledby="exhibitio-related-publications">
                <h2 id="exhibitio-related-publications"><?php esc_html_e( 'Related Publications', 'exhibitio' ); ?></h2>
                <ul>
                    <?php foreach ( $related as $publication ) : ?>
                        <li><a href="<?php echo esc_url( get_permalink( $publication ) ); ?>"><?php echo esc_html( get_the_title( $publication ) ); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </section>
            <?php
        endif;


    endwhile;
    ?>


    <!-- ==================================================
         BACK TO ALL BOOKS
    ================================================== -->

    <div class="book-back-navigation">

        <a href="<?php echo esc_url( get_post_type_archive_link( 'book' ) ); ?>"
           class="book-back-link">

            <?php esc_html_e( '← All Publications', 'exhibitio' ); ?>

        </a>

    </div>

</main>

<?php get_footer(); ?>