<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Exhibitio_Recent_Posts_Widget extends WP_Widget {

    public function __construct() {

        parent::__construct(
            'exhibitio_recent_posts',
            __( 'Exhibitio Recent Posts', 'exhibitio' ),
            [
                'description' => __(
                    'Displays recent posts with customizable card colors, thumbnails and dates.',
                    'exhibitio'
                ),
            ]
        );
    }

    /* ======================================================
       DEFAULT SETTINGS
    ====================================================== */

    private function defaults() {

        return [
            'title'             => 'Recent Posts',
            'number'            => 5,
            'show_thumbnail'    => 1,
            'show_date'         => 1,
            'transparent'       => 0,
            'card_bg'           => '#ffffff',
            'card_bg_opacity' => 100,
            'card_hover_bg'     => '#f5f5f5',
            'card_hover_bg_opacity' => 100,
            'card_border'       => '#eeeeee',
            'card_border_opacity' => 100,
            'title_color'       => '#373e43',
            'title_color_opacity' => 100,
            'title_hover_color' => '#503AA8',
            'title_hover_color_opacity' => 100,
            'date_color'        => '#7b7e86',
            'date_color_opacity' => 100,
            'card_radius'       => 0,
            'card_padding'      => 12,
            'card_gap'          => 10,
            'thumbnail_size'    => 65,
        ];
    }

    /* ======================================================
       FRONTEND OUTPUT
    ====================================================== */

    private function color_opacity( $value ) {
        return is_numeric( $value ) ? max( 0, min( 100, (int) $value ) ) : 100;
    }

    private function rgba_color( $instance, $key ) {
        $hex = sanitize_hex_color( $instance[ $key ] ) ?: $this->defaults()[ $key ];
        $hex = ltrim( $hex, '#' );
        if ( strlen( $hex ) === 3 ) {
            $hex = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2];
        }
        return sprintf( 'rgba(%d,%d,%d,%.2F)',
            hexdec( substr( $hex, 0, 2 ) ),
            hexdec( substr( $hex, 2, 2 ) ),
            hexdec( substr( $hex, 4, 2 ) ),
            $this->color_opacity( $instance[ $key . '_opacity' ] ) / 100
        );
    }

    public function widget( $args, $instance ) {

        $instance = wp_parse_args(
            $instance,
            $this->defaults()
        );

        $title = apply_filters(
            'widget_title',
            $instance['title'],
            $instance,
            $this->id_base
        );

        $query = new WP_Query( [
            'post_type'           => 'post',
            'post_status'         => 'publish',
            'posts_per_page'      => max(
                1,
                min( 20, absint( $instance['number'] ) )
            ),
            'ignore_sticky_posts' => true,
            'no_found_rows'       => true,
        ] );

        if ( ! $query->have_posts() ) {
            return;
        }

        $card_bg = ! empty( $instance['transparent'] )
            ? 'transparent'
            : $this->rgba_color( $instance, 'card_bg' );

        $styles = [
            '--erp-card-bg' =>
                $card_bg ?: '#ffffff',

            '--erp-card-hover-bg' =>
                $this->rgba_color( $instance, 'card_hover_bg' ),

            '--erp-card-border' =>
                $this->rgba_color( $instance, 'card_border' ),

            '--erp-title-color' =>
                $this->rgba_color( $instance, 'title_color' ),

            '--erp-title-hover-color' =>
                $this->rgba_color( $instance, 'title_hover_color' ),

            '--erp-date-color' =>
                $this->rgba_color( $instance, 'date_color' ),

            '--erp-card-radius' =>
                absint( $instance['card_radius'] ) . 'px',

            '--erp-card-padding' =>
                absint( $instance['card_padding'] ) . 'px',

            '--erp-card-gap' =>
                absint( $instance['card_gap'] ) . 'px',

            '--erp-thumbnail-size' =>
                absint( $instance['thumbnail_size'] ) . 'px',
        ];

        $inline_style = '';

        foreach ( $styles as $property => $value ) {
            $inline_style .= $property . ':' . $value . ';';
        }

        echo $args['before_widget'];

        if ( ! empty( $title ) ) {

            echo $args['before_title'];
            echo esc_html( $title );
            echo $args['after_title'];
        }

        ?>

        <ul class="exhibitio-recent-posts"
            style="<?php echo esc_attr( $inline_style ); ?>">

            <?php while ( $query->have_posts() ) : ?>

                <?php $query->the_post(); ?>

                <li class="erp-card">

                    <?php if ( ! empty( $instance['show_thumbnail'] ) ) : ?>

                        <a class="erp-thumbnail"
                           href="<?php the_permalink(); ?>"
                           aria-label="<?php echo esc_attr( get_the_title() ); ?>">

                            <?php if ( has_post_thumbnail() ) : ?>

                                <?php the_post_thumbnail( 'thumbnail', [
                                    'loading' => 'lazy',
                                    'alt'     => '',
                                ] ); ?>

                            <?php else : ?>

                                <img
                                    src="<?php echo esc_url(
                                        get_template_directory_uri()
                                        . '/assets/images/placeholder.jpg'
                                    ); ?>"
                                    alt=""
                                    loading="lazy"
                                >

                            <?php endif; ?>

                        </a>

                    <?php endif; ?>

                    <div class="erp-content">

                        <a class="erp-title"
                           href="<?php the_permalink(); ?>">

                            <?php echo esc_html(
                                get_the_title()
                            ); ?>

                        </a>

                        <?php if ( ! empty( $instance['show_date'] ) ) : ?>

                            <time
                                class="erp-date"
                                datetime="<?php echo esc_attr(
                                    get_the_date( 'c' )
                                ); ?>">

                                <?php echo esc_html(
                                    get_the_date()
                                ); ?>

                            </time>

                        <?php endif; ?>

                    </div>

                </li>

            <?php endwhile; ?>

        </ul>

        <?php

        wp_reset_postdata();

        echo $args['after_widget'];
    }

    /* ======================================================
       WIDGET ADMIN FORM
    ====================================================== */

    public function form( $instance ) {

        $instance = wp_parse_args(
            $instance,
            $this->defaults()
        );

        ?>

        <!-- Widget title -->

        <p>
            <label for="<?php echo esc_attr(
                $this->get_field_id( 'title' )
            ); ?>">
                <?php esc_html_e( 'Title:', 'exhibitio' ); ?>
            </label>

            <input
                class="widefat"
                type="text"
                id="<?php echo esc_attr(
                    $this->get_field_id( 'title' )
                ); ?>"
                name="<?php echo esc_attr(
                    $this->get_field_name( 'title' )
                ); ?>"
                value="<?php echo esc_attr(
                    $instance['title']
                ); ?>"
            >
        </p>

        <!-- Number of posts -->

        <p>
            <label for="<?php echo esc_attr(
                $this->get_field_id( 'number' )
            ); ?>">
                <?php esc_html_e(
                    'Number of posts:',
                    'exhibitio'
                ); ?>
            </label>

            <input
                class="widefat"
                type="number"
                min="1"
                max="20"
                id="<?php echo esc_attr(
                    $this->get_field_id( 'number' )
                ); ?>"
                name="<?php echo esc_attr(
                    $this->get_field_name( 'number' )
                ); ?>"
                value="<?php echo absint(
                    $instance['number']
                ); ?>"
            >
        </p>

        <!-- Display options -->

        <?php

        $checkboxes = [
            'show_thumbnail' => 'Display featured image',
            'show_date'      => 'Display post date',
            'transparent'    => 'Transparent card background',
        ];

        foreach ( $checkboxes as $key => $label ) :

        ?>

            <p>
                <label>
                    <input
                        type="checkbox"
                        name="<?php echo esc_attr(
                            $this->get_field_name( $key )
                        ); ?>"
                        value="1"
                        <?php checked(
                            $instance[ $key ],
                            1
                        ); ?>
                    >

                    <?php echo esc_html__(
                        $label,
                        'exhibitio'
                    ); ?>
                </label>
            </p>

        <?php endforeach; ?>

        <hr>

        <h4>
            <?php esc_html_e(
                'Card Colors',
                'exhibitio'
            ); ?>
        </h4>

        <?php

        $colors = [
            'card_bg'           => 'Card Background Color',
            'card_hover_bg'     => 'Card Hover Background Color',
            'card_border'       => 'Card Border Color',
            'title_color'       => 'Post Title Color',
            'title_hover_color' => 'Post Title Hover Color',
            'date_color'        => 'Post Date Color',
        ];

        foreach ( $colors as $key => $label ) :

            $color = sanitize_hex_color(
                $instance[ $key ]
            ) ?: $this->defaults()[ $key ];

        ?>

            <p>
                <label for="<?php echo esc_attr(
                    $this->get_field_id( $key )
                ); ?>">

                    <?php echo esc_html__(
                        $label,
                        'exhibitio'
                    ); ?>

                </label>

                <br>

                <input
                    type="text"
                    class="exhibitio-recent-posts-color"
                    data-default-color="<?php echo esc_attr( $this->defaults()[ $key ] ); ?>"
                    id="<?php echo esc_attr(
                        $this->get_field_id( $key )
                    ); ?>"
                    name="<?php echo esc_attr(
                        $this->get_field_name( $key )
                    ); ?>"
                    value="<?php echo esc_attr( $color ); ?>"
                >
            </p>
            <p>
                <label for="<?php echo esc_attr( $this->get_field_id( $key . '_opacity' ) ); ?>">
                    <?php esc_html_e( 'Opacity (0% = transparent, 100% = opaque)', 'exhibitio' ); ?>
                </label>
                <br>
                <input type="range" min="0" max="100" step="1"
                    class="exhibitio-recent-posts-opacity"
                    id="<?php echo esc_attr( $this->get_field_id( $key . '_opacity' ) ); ?>"
                    name="<?php echo esc_attr( $this->get_field_name( $key . '_opacity' ) ); ?>"
                    value="<?php echo esc_attr( $this->color_opacity( $instance[ $key . '_opacity' ] ) ); ?>"
                    style="width:75%;vertical-align:middle;">
                <output class="exhibitio-opacity-value" for="<?php echo esc_attr( $this->get_field_id( $key . '_opacity' ) ); ?>"><?php echo esc_html( $this->color_opacity( $instance[ $key . '_opacity' ] ) ); ?>%</output>
            </p>

        <?php endforeach; ?>

        <hr>

        <h4>
            <?php esc_html_e(
                'Card Appearance',
                'exhibitio'
            ); ?>
        </h4>

        <?php

        $numbers = [
            'card_radius' => [
                'label' => 'Border Radius (px)',
                'min'   => 0,
                'max'   => 50,
            ],
            'card_padding' => [
                'label' => 'Card Padding (px)',
                'min'   => 0,
                'max'   => 50,
            ],
            'card_gap' => [
                'label' => 'Space Between Cards (px)',
                'min'   => 0,
                'max'   => 50,
            ],
            'thumbnail_size' => [
                'label' => 'Thumbnail Size (px)',
                'min'   => 30,
                'max'   => 150,
            ],
        ];

        foreach ( $numbers as $key => $config ) :

        ?>

            <p>
                <label for="<?php echo esc_attr(
                    $this->get_field_id( $key )
                ); ?>">

                    <?php echo esc_html__(
                        $config['label'],
                        'exhibitio'
                    ); ?>

                </label>

                <input
                    class="widefat"
                    type="number"
                    min="<?php echo absint(
                        $config['min']
                    ); ?>"
                    max="<?php echo absint(
                        $config['max']
                    ); ?>"
                    id="<?php echo esc_attr(
                        $this->get_field_id( $key )
                    ); ?>"
                    name="<?php echo esc_attr(
                        $this->get_field_name( $key )
                    ); ?>"
                    value="<?php echo absint(
                        $instance[ $key ]
                    ); ?>"
                >
            </p>

        <?php endforeach;
    }

    /* ======================================================
       SAVE WIDGET SETTINGS
    ====================================================== */

    public function update( $new_instance, $old_instance ) {

        $defaults = $this->defaults();

        $instance = [];

        $instance['title'] = sanitize_text_field(
            $new_instance['title'] ?? ''
        );

        $instance['number'] = max(
            1,
            min(
                20,
                absint( $new_instance['number'] ?? 5 )
            )
        );

        foreach ( [
            'show_thumbnail',
            'show_date',
            'transparent',
        ] as $key ) {

            $instance[ $key ] =
                ! empty( $new_instance[ $key ] ) ? 1 : 0;
        }

        foreach ( [
            'card_bg',
            'card_hover_bg',
            'card_border',
            'title_color',
            'title_hover_color',
            'date_color',
        ] as $key ) {

            $instance[ $key ] = sanitize_hex_color(
                $new_instance[ $key ] ?? ''
            ) ?: $defaults[ $key ];
            $instance[ $key . '_opacity' ] = $this->color_opacity(
                $new_instance[ $key . '_opacity' ] ?? $old_instance[ $key . '_opacity' ] ?? 100
            );
        }

        foreach ( [
            'card_radius',
            'card_padding',
            'card_gap',
        ] as $key ) {

            $instance[ $key ] = min(
                50,
                absint(
                    $new_instance[ $key ]
                    ?? $defaults[ $key ]
                )
            );
        }

        $instance['thumbnail_size'] = max(
            30,
            min(
                150,
                absint(
                    $new_instance['thumbnail_size'] ?? 65
                )
            )
        );

        return $instance;
    }
}

/* ==========================================================
   RECENT POSTS — WORDPRESS HEX COLOR PICKER
========================================================== */
function exhibitio_recent_posts_color_picker_assets() {
    wp_enqueue_style( 'wp-color-picker' );
    wp_enqueue_script( 'wp-color-picker' );

    $script = <<<'JS'
jQuery(function ($) {
    function initializeColors() {
        $('.exhibitio-recent-posts-color').each(function () {
            var $input = $(this);
            if ($input.data('wpWpColorPicker') || $input.closest('.wp-picker-container').length) {
                return;
            }
            $input.wpColorPicker({
                change: function () {
                    window.setTimeout(function () {
                        $input.trigger('change');
                    }, 0);
                },
                clear: function () {
                    window.setTimeout(function () {
                        $input.trigger('change');
                    }, 0);
                }
            });
        });
    }

    $(document).on('input change', '.exhibitio-recent-posts-opacity', function () {
        $(this).siblings('.exhibitio-opacity-value').text(this.value + '%');
    });

    initializeColors();
    $(document).on('widget-added widget-updated', initializeColors);

    // Support dynamically inserted legacy widget forms in the block editor.
    if (window.MutationObserver && document.body) {
        var pending = false;
        new MutationObserver(function (records) {
            var found = records.some(function (record) {
                return Array.prototype.some.call(record.addedNodes, function (node) {
                    return node.nodeType === 1 && (
                        node.matches('.exhibitio-recent-posts-color') ||
                        node.querySelector('.exhibitio-recent-posts-color')
                    );
                });
            });
            if (found && !pending) {
                pending = true;
                window.requestAnimationFrame(function () {
                    pending = false;
                    initializeColors();
                });
            }
        }).observe(document.body, { childList: true, subtree: true });
    }
});
JS;

    wp_add_inline_script( 'wp-color-picker', $script, 'after' );
}

add_action( 'admin_enqueue_scripts', function ( $hook ) {
    if ( 'widgets.php' === $hook ) {
        exhibitio_recent_posts_color_picker_assets();
    }
} );

add_action( 'customize_controls_enqueue_scripts', 'exhibitio_recent_posts_color_picker_assets' );
