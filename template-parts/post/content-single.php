<?php
/**
 * ==========================================================
 * EXHIBITIO — SINGLE POST CONTENT
 * ==========================================================
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>

<article id="post-<?php the_ID(); ?>"
    <?php post_class( 'single-blog-article blog-card' ); ?>>


    <!-- ==================================================
         FEATURED IMAGE
    ================================================== -->

    <?php if ( has_post_thumbnail() ) : ?>

        <div class="blog-thumb">

            <?php the_post_thumbnail( 'large', [
                'class' => 'img-fluid',
            ] ); ?>

        </div>

    <?php endif; ?>


    <div class="blog-content">

        <!-- ==============================================
             POST META INFORMATION
        =============================================== -->

        <div class="blog-meta inline-meta">

            <!-- Publication Date -->

            <span class="meta-item date">

                <i class="fa-regular fa-calendar"></i>

                <?php echo esc_html( get_the_date() ); ?>

            </span>


            <!-- Post Author -->

            <span class="meta-item author">

                <i class="fa-regular fa-user"></i>

                <?php the_author(); ?>

            </span>


            <!-- Comments Metadata -->

            <?php if ( comments_open() || get_comments_number() ) : ?>

                <span class="meta-item comments">

                    <i class="fa-regular fa-comments"></i>

                    <?php
                    $comments_number = (int) get_comments_number();

                    if ( $comments_number === 0 ) {

                        esc_html_e(
                            'No Comments',
                            'exhibitio'
                        );

                    } elseif ( $comments_number === 1 ) {

                        esc_html_e(
                            '1 Comment',
                            'exhibitio'
                        );

                    } else {

                        printf(
                            esc_html__(
                                '%s Comments',
                                'exhibitio'
                            ),
                            esc_html(
                                number_format_i18n(
                                    $comments_number
                                )
                            )
                        );

                    }
                    ?>

                </span>

            <?php endif; ?>

        </div><!-- .blog-meta -->


        <!-- ==============================================
             POST TITLE
        =============================================== -->

        <h1 class="blog-title">

            <?php the_title(); ?>

        </h1>


        <!-- ==============================================
             POST CONTENT
        =============================================== -->

        <div class="entry-content">

            <?php
            the_content();

            wp_link_pages( [
                'before' => '<div class="page-links">'
                    . __( 'Pages:', 'exhibitio' ),
                'after'  => '</div>',
            ] );
            ?>

        </div><!-- .entry-content -->


        <!-- ==============================================
             POST TAGS
        =============================================== -->

        <footer class="entry-footer">

            <?php the_tags(
                '<div class="post-tags">',
                ' ',
                '</div>'
            ); ?>

        </footer>

    </div><!-- .blog-content -->


    <!-- ==================================================
         POST NAVIGATION — PREVIOUS / NEXT
    ================================================== -->

    <?php
    $previous_link = get_previous_post_link(
        '<span class="nav-label">&laquo; '
        . __( 'Previous', 'exhibitio' )
        . '</span><h3 class="nav-title">%link</h3>'
    );

    $next_link = get_next_post_link(
        '<span class="nav-label">'
        . __( 'Next', 'exhibitio' )
        . ' &raquo;</span><h3 class="nav-title">%link</h3>'
    );
    ?>

    <?php if ( $previous_link || $next_link ) : ?>
        <nav class="post-navigation container" aria-label="<?php esc_attr_e( 'Post navigation', 'exhibitio' ); ?>">
            <div class="nav-links">
                <?php if ( $previous_link ) : ?>
                    <div class="nav-previous">
                        <?php echo wp_kses_post( $previous_link ); ?>
                    </div>
                <?php endif; ?>

                <?php if ( $next_link ) : ?>
                    <div class="nav-next">
                        <?php echo wp_kses_post( $next_link ); ?>
                    </div>
                <?php endif; ?>
            </div>
        </nav><!-- .post-navigation -->
    <?php endif; ?>


    <!-- ==================================================
         RELATED POSTS
    ================================================== -->

    <?php

    $related_args = [
        'post_type'           => 'post',
        'post_status'         => 'publish',
        'posts_per_page'      => 3,
        'post__not_in'        => [ get_the_ID() ],
        'orderby'             => 'rand',
        'category__in'        => wp_get_post_categories(
            get_the_ID()
        ),
        'ignore_sticky_posts' => true,
        'no_found_rows'       => true,
    ];

    $related_query = new WP_Query( $related_args );

    if ( $related_query->have_posts() ) :

    ?>

        <section class="related-posts container">

            <h2 class="related-title">

                <?php esc_html_e(
                    'Related Posts',
                    'exhibitio'
                ); ?>

            </h2>

            <div class="related-grid">

                <?php while ( $related_query->have_posts() ) : ?>

                    <?php $related_query->the_post(); ?>

                    <div class="related-card blog-card">

                        <!-- Related Post Image -->

                        <a href="<?php the_permalink(); ?>"
                           class="blog-thumb">

                            <?php if ( has_post_thumbnail() ) : ?>

                                <?php the_post_thumbnail(
                                    'medium_large'
                                ); ?>

                            <?php else : ?>

                                <img
                                    src="<?php echo esc_url(
                                        get_template_directory_uri()
                                        . '/assets/images/placeholder.jpg'
                                    ); ?>"
                                    alt="<?php the_title_attribute(); ?>"
                                    loading="lazy"
                                >

                            <?php endif; ?>

                        </a>


                        <!-- Related Post Content -->

                        <div class="blog-content">

                            <div class="blog-meta">

                                <span class="date">

                                    <?php echo esc_html(
                                        get_the_date()
                                    ); ?>

                                </span>

                            </div>


                            <!-- Related Post Title -->

                            <h3 class="blog-title">

                                <a href="<?php the_permalink(); ?>">

                                    <?php the_title(); ?>

                                </a>

                            </h3>


                            <!-- Read More -->

                            <a href="<?php the_permalink(); ?>"
                               class="read-more">

                                <?php esc_html_e(
                                    'Read More',
                                    'exhibitio'
                                ); ?>

                            </a>

                        </div><!-- .blog-content -->

                    </div><!-- .related-card -->

                <?php endwhile; ?>

            </div><!-- .related-grid -->

        </section><!-- .related-posts -->

    <?php endif; ?>

    <?php wp_reset_postdata(); ?>


    <!-- ==================================================
         COMMENTS SECTION
         ONLY LOAD WHEN ENABLED OR COMMENTS EXIST
    ================================================== -->

    <?php
    if (
        ! post_password_required()
        && ( comments_open() || get_comments_number() )
    ) {

        comments_template();

    }
    ?>

</article>