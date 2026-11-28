
<?php
/**
 * ==========================================================
 * EXHIBITIO — FRONT PAGE TEMPLATE
 * ==========================================================
 *
 * File: front-page.php
 *
 * Layout:
 * - Header and Top Bar
 * - Full-width Hero Slider
 * - Standard Exhibitio Content Container
 * - Footer
 *
 * WPBakery controls individual row stretching.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>

<main id="primary" class="site-main front-page-content">

    <?php
    /**
     * ======================================================
     * FULL-WIDTH HERO SLIDER
     * ======================================================
     */
    if ( is_front_page() ) {
        get_template_part(
            'inc/blocks/hero-slider/render'
        );
    }
    ?>

    <?php
    /**
     * ======================================================
     * STANDARD EXHIBITIO CONTAINER
     * ======================================================
     *
     * Uses the same container class as other pages.
     */

    ?>

    <div class="container">

        <?php
        if ( have_posts() ) :

            while ( have_posts() ) :
                the_post();

                the_content();

            endwhile;

        endif;
        ?>

    </div><!-- .container -->

</main><!-- #primary -->

<?php get_footer(); ?>
