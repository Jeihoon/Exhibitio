<?php
/**
 * ==========================================================
 * EXHIBITIO — BOOK CONTENT TEMPLATE
 * ==========================================================
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}


/* ==========================================================
   BOOK ATTRIBUTES
========================================================== */

$id        = get_the_ID();
$type      = get_post_meta( $id, '_book_type', true );
$status    = get_post_meta( $id, '_book_status', true );
$subtitle  = get_post_meta( $id, '_book_subtitle', true );
$publisher = get_post_meta( $id, '_book_publisher', true );
$release   = get_post_meta( $id, '_book_release', true );

?>

<article
    <?php post_class( 'exhibitio-book-card' ); ?>
    id="post-<?php the_ID(); ?>">


    <!-- ==================================================
         BOOK COVER
    ================================================== -->

    <?php if ( has_post_thumbnail() ) : ?>

        <div class="book-cover">

            <?php if ( ! is_singular( 'book' ) ) : ?>

                <a href="<?php the_permalink(); ?>">

            <?php endif; ?>

            <?php the_post_thumbnail( 'large' ); ?>

            <?php if ( ! is_singular( 'book' ) ) : ?>

                </a>

            <?php endif; ?>

        </div>

    <?php endif; ?>


    <div class="book-info">


        <!-- ==============================================
             PUBLICATION TYPE AND STATUS
        =============================================== -->

        <?php if ( $type || $status ) : ?>

            <div class="book-kicker">

                <?php
                echo esc_html(
                    implode(
                        ' · ',
                        array_filter( [ $type, $status ] )
                    )
                );
                ?>

            </div>

        <?php endif; ?>


        <!-- ==============================================
             BOOK TITLE
        =============================================== -->

        <?php if ( is_singular( 'book' ) ) : ?>

            <h1>
                <?php the_title(); ?>
            </h1>

        <?php else : ?>

            <h2>
                <a href="<?php the_permalink(); ?>">
                    <?php the_title(); ?>
                </a>
            </h2>

        <?php endif; ?>


        <!-- ==============================================
             BOOK SUBTITLE
        =============================================== -->

        <?php if ( $subtitle ) : ?>

            <p class="book-subtitle">

                <?php echo esc_html( $subtitle ); ?>

            </p>

        <?php endif; ?>


        <!-- ==============================================
             BOOK DESCRIPTION
        =============================================== -->

        <div class="book-description">

            <?php

            if ( is_singular( 'book' ) ) {

                the_content();

                wp_link_pages();

            } elseif ( has_excerpt() ) {

                the_excerpt();

            } else {

                echo wp_kses_post(
                    wpautop(
                        wp_strip_all_tags(
                            strip_shortcodes(
                                get_the_content()
                            )
                        )
                    )
                );

            }

            ?>

        </div>


        <!-- ==============================================
             PUBLISHER AND RELEASE DATE
        =============================================== -->

        <?php if ( $publisher || $release ) : ?>

            <div class="book-meta">


                <!-- Publisher -->

                <?php if ( $publisher ) : ?>

                    <p>

                        <strong>
                            <?php esc_html_e(
                                'Publisher:',
                                'exhibitio'
                            ); ?>
                        </strong>

                        <?php echo esc_html( $publisher ); ?>

                    </p>

                <?php endif; ?>


                <!-- Release Date -->

                <?php if ( $release ) : ?>

                    <?php
                    $timestamp = strtotime(
                        $release . ' 12:00:00 UTC'
                    );
                    ?>

                    <?php if ( false !== $timestamp ) : ?>

                        <p>

                            <strong>
                                <?php esc_html_e(
                                    'Release Date:',
                                    'exhibitio'
                                ); ?>
                            </strong>

                            <?php
                            echo esc_html(
                                wp_date(
                                    get_option( 'date_format' ),
                                    $timestamp,
                                    new DateTimeZone( 'UTC' )
                                )
                            );
                            ?>

                        </p>

                    <?php endif; ?>

                <?php endif; ?>

            </div>

        <?php endif; ?>


        <!-- ==============================================
             PURCHASE AND READING LINKS
        =============================================== -->

        <?php
        get_template_part(
            'template-parts/book/purchase-links'
        );
        ?>

    </div><!-- .book-info -->

</article>