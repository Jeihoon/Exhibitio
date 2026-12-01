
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

$exhibitio_hero_markup   = null;
$exhibitio_hero_rendered = false;
$exhibitio_header_args   = array();

if ( is_front_page() && 'page' === get_option( 'show_on_front' ) &&
	wp_validate_boolean( get_theme_mod( 'exhibitio_transparent_header', false ) )
) {
	ob_start();
	try {
		get_template_part(
			'inc/blocks/hero-slider/render',
			null,
			array(
				'exhibitio_on_hero_rendered' => static function () use ( &$exhibitio_hero_rendered ) {
					$exhibitio_hero_rendered = true;
				},
			)
		);
	} finally {
		$exhibitio_hero_markup = ob_get_clean();
	}
	$exhibitio_header_args['exhibitio_transparent_hero'] = $exhibitio_hero_rendered;
}

get_header( null, $exhibitio_header_args );
?>

<main id="primary" class="site-main front-page-content">

    <?php
    /**
     * ======================================================
     * FULL-WIDTH HERO SLIDER
     * ======================================================
     */
	if ( null !== $exhibitio_hero_markup ) {
		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- The hero template escapes its markup at render time.
		echo $exhibitio_hero_markup;
    } elseif ( is_front_page() ) {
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

			if ( is_home() ) :
				the_posts_pagination(
					array(
						'prev_text'          => __( '« Previous', 'exhibitio' ),
						'next_text'          => __( 'Next »', 'exhibitio' ),
						'screen_reader_text' => __( 'Posts pagination', 'exhibitio' ),
						'aria_label'         => __( 'Posts pagination', 'exhibitio' ),
					)
				);
			endif;

		elseif ( is_home() ) :
			?>
			<p><?php esc_html_e( 'No posts found.', 'exhibitio' ); ?></p>
			<?php
        endif;
        ?>

    </div><!-- .container -->

</main><!-- #primary -->

<?php get_footer(); ?>
