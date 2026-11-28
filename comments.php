<?php
/**
 * ==========================================================
 * EXHIBITIO — COMMENTS TEMPLATE
 * ==========================================================
 *
 * @package Exhibitio
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}


/* ==========================================================
   COMMENTS VISIBILITY
========================================================== */

// Do not display comments on password-protected content.

if ( post_password_required() ) {
    return;
}

// Hide the entire comments area when comments are disabled
// and no existing comments are available.

if ( ! comments_open() && ! get_comments_number() ) {
    return;
}

?>

<div id="comments" class="comments-area container">

    <!-- ==================================================
         EXISTING COMMENTS
    ================================================== -->

    <?php if ( have_comments() ) : ?>

        <h3 class="comments-title">

            <?php
            $comments_number = (int) get_comments_number();

            if ( $comments_number === 1 ) {

                esc_html_e( 'One Comment', 'exhibitio' );

            } else {

                printf(
                    esc_html(
                        _n(
                            '%s Comment',
                            '%s Comments',
                            $comments_number,
                            'exhibitio'
                        )
                    ),
                    esc_html(
                        number_format_i18n( $comments_number )
                    )
                );

            }
            ?>

        </h3>


        <!-- ==============================================
             COMMENT LIST
        =============================================== -->

        <ul class="comment-list">

            <?php
            wp_list_comments( [

                'style'       => 'ul',
                'avatar_size' => 70,
                'short_ping'  => true,

                'callback' => function ( $comment, $args, $depth ) {

                    ?>

                    <li <?php comment_class( 'stacked-comment' ); ?>
                        id="comment-<?php comment_ID(); ?>">

                        <article
                            id="div-comment-<?php comment_ID(); ?>"
                            class="comment-body d-flex align-items-start gap-3">

                            <!-- Comment Avatar -->

                            <div class="comment-avatar">

                                <?php echo get_avatar( $comment, 70 ); ?>

                            </div>


                            <!-- Comment Content -->

                            <div class="comment-main flex-fill">

                                <div class="comment-meta-stacked">

                                    <div class="comment-date">

                                        <?php echo esc_html(
                                            get_comment_date()
                                        ); ?>

                                    </div>

                                    <div class="comment-author">

                                        <?php comment_author(); ?>

                                    </div>

                                </div>


                                <!-- Comment Text -->

                                <div class="comment-text">

                                    <?php comment_text(); ?>

                                </div>


                                <!-- Moderation Notice -->

                                <?php if ( '0' === $comment->comment_approved ) : ?>

                                    <p class="comment-awaiting-moderation">

                                        <?php esc_html_e(
                                            'Your comment is awaiting moderation.',
                                            'exhibitio'
                                        ); ?>

                                    </p>

                                <?php endif; ?>


                                <!-- Reply Link -->

                                <?php if ( comments_open() ) : ?>

                                    <div class="reply">

                                        <?php
                                        comment_reply_link(
                                            array_merge(
                                                $args,
                                                [
                                                    'reply_text' => __(
                                                        'Reply',
                                                        'exhibitio'
                                                    ),
                                                    'depth' => $depth,
                                                    'max_depth' => $args['max_depth'],
                                                ]
                                            )
                                        );
                                        ?>

                                    </div>

                                <?php endif; ?>

                            </div><!-- .comment-main -->

                        </article><!-- .comment-body -->

                    <?php
                },

            ] );
            ?>

        </ul><!-- .comment-list -->


        <!-- ==============================================
             COMMENT PAGINATION
        =============================================== -->

        <?php
        the_comments_pagination( [

            'prev_text' => '&laquo; ' . __(
                'Previous',
                'exhibitio'
            ),

            'next_text' => __(
                'Next',
                'exhibitio'
            ) . ' &raquo;',

        ] );
        ?>

    <?php endif; ?>


    <!-- ==================================================
         COMMENTS CLOSED NOTICE
    ================================================== -->

    <?php if ( ! comments_open() && get_comments_number() ) : ?>

        <p class="no-comments">

            <?php esc_html_e(
                'Comments are closed.',
                'exhibitio'
            ); ?>

        </p>

    <?php endif; ?>


    <!-- ==================================================
         COMMENT FORM
         ONLY DISPLAY WHEN COMMENTS ARE ENABLED
    ================================================== -->

    <?php if ( comments_open() ) : ?>

        <div id="respond-wrapper">

            <?php
            comment_form( [

                'class_submit' => 'btn btn-primary mt-3',

                'label_submit' => __(
                    'Post Comment',
                    'exhibitio'
                ),

                'title_reply' => __(
                    'Leave a Comment',
                    'exhibitio'
                ),

                'comment_notes_before' => '',

                'comment_field' => '
                    <p class="comment-form-comment mb-3">

                        <label for="comment" class="form-label">'
                            . esc_html__(
                                'Comment',
                                'exhibitio'
                            ) .
                        '</label>

                        <textarea
                            id="comment"
                            name="comment"
                            cols="45"
                            rows="6"
                            class="form-control"
                            required
                        ></textarea>

                    </p>',

            ] );
            ?>

        </div><!-- #respond-wrapper -->

    <?php endif; ?>

</div><!-- #comments -->