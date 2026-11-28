<?php
/**
 * ==========================================================
 * EXHIBITIO — FOOTER TEMPLATE
 * ==========================================================
 *
 * File: template-parts/footer/footer.php
 *
 * Features:
 * - Dynamic footer widget columns (1–4)
 * - Automatic equal-width columns
 * - Excludes empty footer widget areas
 * - Customizer-controlled copyright text
 * - Automatic current year
 * - Automatic website name
 * - Existing footer CSS compatibility
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}


/* ==========================================================
   FOOTER COPYRIGHT SETTINGS
========================================================== */

$copyright = get_theme_mod(
    'exhibitio_footer_copyright',
    '© {year} {site_name}. All Rights Reserved.'
);


/* ==========================================================
   REPLACE DYNAMIC PLACEHOLDERS
========================================================== */

$copyright = str_replace(
    array(
        '{year}',
        '{site_name}',
    ),
    array(
        wp_date( 'Y' ),
        get_bloginfo( 'name' ),
    ),
    $copyright
);


/* ==========================================================
   DETECT ACTIVE FOOTER COLUMNS
========================================================== */

$active_footer_columns = array();

for ( $i = 1; $i <= 4; $i++ ) {

    $sidebar_id = 'footer-' . $i;

    if ( is_active_sidebar( $sidebar_id ) ) {

        $active_footer_columns[] = $sidebar_id;

    }
}

$footer_column_count = count( $active_footer_columns );

?>

<footer class="site-footer">

    <!-- ==================================================
         FOOTER WIDGETS
    ================================================== -->

    <?php if ( $footer_column_count > 0 ) : ?>

        <div class="footer-widgets">

            <div class="footer-grid footer-columns-<?php
                echo absint( $footer_column_count );
            ?>">

                <?php foreach (
                    $active_footer_columns as $sidebar_id
                ) : ?>

                    <div class="footer-col">

                        <?php dynamic_sidebar( $sidebar_id ); ?>

                    </div>

                <?php endforeach; ?>

            </div><!-- .footer-grid -->

        </div><!-- .footer-widgets -->

    <?php endif; ?>


    <!-- ==================================================
         FOOTER COPYRIGHT
    ================================================== -->

    <?php if ( ! empty( trim( $copyright ) ) ) : ?>

        <p class="footer-copy">

            <?php echo esc_html( $copyright ); ?>

        </p>

    <?php endif; ?>

</footer><!-- .site-footer -->