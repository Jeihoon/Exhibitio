<?php
/**
 * ==========================================================
 * EXHIBITIO — HOMEPAGE HERO SLIDER ADMIN
 * ==========================================================
 *
 * File: inc/admin/hero-slider-box.php
 *
 * - Homepage-only metabox
 * - WordPress Media Library image selection
 * - Slide title, subtitle, excerpt
 * - Button text and link
 * - Overlay color and opacity
 * - Add, delete, and reorder slides
 * - Secure saving of slide metadata
 *
 * Stored metadata: _hero_slides
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}


/* ==========================================================
   1. IDENTIFY THE STATIC HOMEPAGE
========================================================== */

function exhibitio_hero_homepage_id() {

    if ( 'page' !== get_option( 'show_on_front' ) ) {
        return 0;
    }

    return (int) get_option( 'page_on_front' );
}


/* ==========================================================
   2. REGISTER HOMEPAGE-ONLY METABOX
========================================================== */

add_action(
    'add_meta_boxes_page',
    'exhibitio_register_homepage_hero_metabox'
);

function exhibitio_register_homepage_hero_metabox( $post ) {

    $homepage_id = exhibitio_hero_homepage_id();

    if (
        ! $homepage_id ||
        ! $post instanceof WP_Post ||
        (int) $post->ID !== $homepage_id
    ) {
        return;
    }

    add_meta_box(
        'exhibitio_hero_slider',
        __( 'Hero Slider', 'exhibitio' ),
        'render_hero_slider_box',
        'page',
        'normal',
        'high'
    );
}


/* ==========================================================
   3. LOAD ADMIN ASSETS ONLY ON HOMEPAGE EDITOR
========================================================== */

add_action( 'admin_enqueue_scripts', function ( $hook ) {

    if ( 'post.php' !== $hook ) {
        return;
    }

    $screen = get_current_screen();

    if ( ! $screen || 'page' !== $screen->post_type ) {
        return;
    }

    $post_id = isset( $_GET['post'] )
        ? absint( $_GET['post'] )
        : 0;

    if (
        ! $post_id ||
        $post_id !== exhibitio_hero_homepage_id()
    ) {
        return;
    }

    wp_enqueue_media();

    wp_enqueue_style( 'wp-color-picker' );
    wp_enqueue_script( 'wp-color-picker' );

    wp_enqueue_script( 'jquery-ui-sortable' );

} );


/* ==========================================================
   4. RENDER AN INDIVIDUAL SLIDE
========================================================== */

function exhibitio_render_hero_slide_fields( $index, $slide = array() ) {

    $slide = is_array( $slide ) ? $slide : array();

    $image = isset( $slide['image'] )
        ? esc_url( $slide['image'] )
        : '';

    $title = isset( $slide['title'] )
        ? $slide['title']
        : '';

    $subtitle = isset( $slide['subtitle'] )
        ? $slide['subtitle']
        : '';

    $excerpt = isset( $slide['excerpt'] )
        ? $slide['excerpt']
        : '';

    $button = isset( $slide['button'] )
        ? $slide['button']
        : '';

    $link = isset( $slide['link'] )
        ? $slide['link']
        : '';

    $overlay = sanitize_hex_color(
        $slide['overlay'] ?? '#000000'
    );

    if ( ! $overlay ) {
        $overlay = '#000000';
    }

    $opacity = isset( $slide['opacity'] )
        ? (float) $slide['opacity']
        : 0.5;

    $opacity = max( 0, min( 1, $opacity ) );

    // New fields preserve compatibility with previously saved slides.
    $eyebrow = isset( $slide['eyebrow'] ) ? $slide['eyebrow'] : '';
    $author_name = isset( $slide['author_name'] ) ? $slide['author_name'] : '';
    $button_secondary = isset( $slide['button_secondary'] ) ? $slide['button_secondary'] : '';
    $link_secondary = isset( $slide['link_secondary'] ) ? $slide['link_secondary'] : '';
    $alignment = isset( $slide['alignment'] ) && in_array( $slide['alignment'], array( 'left', 'center', 'right' ), true ) ? $slide['alignment'] : 'center';
    $image_position = isset( $slide['image_position'] ) && in_array( $slide['image_position'], array( 'center', 'left', 'right', 'top', 'bottom' ), true ) ? $slide['image_position'] : 'center';
    $divider = isset( $slide['divider'] ) ? (bool) $slide['divider'] : true;

    $prefix = 'hero_slides[' . absint( $index ) . ']';

    ?>

    <div class="hero-slide">

        <div class="hero-slide-heading">
            <strong class="hero-slide-number">
                <?php esc_html_e( 'Slide', 'exhibitio' ); ?>
            </strong>

            <div class="hero-slide-actions">
                <span
                    class="hero-drag-handle"
                    title="<?php esc_attr_e( 'Drag to reorder', 'exhibitio' ); ?>"
                    aria-label="<?php esc_attr_e( 'Drag to reorder', 'exhibitio' ); ?>"
                >&#9776;</span>

                <button
                    type="button"
                    class="button-link-delete delete-slide"
                >
                    <?php esc_html_e( 'Delete', 'exhibitio' ); ?>
                </button>
            </div>
        </div>

        <!-- Slide image -->
        <div
            class="upload-preview"
            <?php if ( $image ) : ?>
                style="background-image:url('<?php echo esc_url( $image ); ?>');"
            <?php endif; ?>
        ></div>

        <input
            type="hidden"
            class="image-url"
            name="<?php echo esc_attr( $prefix . '[image]' ); ?>"
            value="<?php echo esc_attr( $image ); ?>"
        >

        <p>
            <button
                type="button"
                class="button select-image"
            >
                <?php esc_html_e( 'Select / Upload Image', 'exhibitio' ); ?>
            </button>

            <button
                type="button"
                class="button remove-image"
                <?php if ( ! $image ) : ?>
                    style="display:none;"
                <?php endif; ?>
            >
                <?php esc_html_e( 'Remove Image', 'exhibitio' ); ?>
            </button>
        </p>

        <!-- Optional introductory text and featured name. -->
        <p><label><strong><?php esc_html_e( 'Introductory Text / Eyebrow', 'exhibitio' ); ?></strong>
            <input type="text" class="widefat" name="<?php echo esc_attr( $prefix . '[eyebrow]' ); ?>" value="<?php echo esc_attr( $eyebrow ); ?>" placeholder="<?php esc_attr_e( 'Optional introductory text', 'exhibitio' ); ?>">
        </label></p>
        <p><label><strong><?php esc_html_e( 'Featured Name / Label', 'exhibitio' ); ?></strong>
            <input type="text" class="widefat" name="<?php echo esc_attr( $prefix . '[author_name]' ); ?>" value="<?php echo esc_attr( $author_name ); ?>" placeholder="<?php esc_attr_e( 'Optional featured name or label', 'exhibitio' ); ?>">
        </label></p>
        <p><label><input type="hidden" name="<?php echo esc_attr( $prefix . '[divider]' ); ?>" value="0">
            <input type="checkbox" name="<?php echo esc_attr( $prefix . '[divider]' ); ?>" value="1" <?php checked( $divider ); ?>>
            <?php esc_html_e( 'Show decorative star divider', 'exhibitio' ); ?>
        </label></p>

        <!-- Slide title -->
        <p>
            <label>
                <strong><?php esc_html_e( 'Main Headline / Title', 'exhibitio' ); ?></strong>
                <input
                    type="text"
                    name="<?php echo esc_attr( $prefix . '[title]' ); ?>"
                    value="<?php echo esc_attr( $title ); ?>"
                    class="widefat"
                >
            </label>
        </p>

        <!-- Slide subtitle -->
        <p>
            <label>
                <strong><?php esc_html_e( 'Optional Subtitle', 'exhibitio' ); ?></strong>
                <input
                    type="text"
                    name="<?php echo esc_attr( $prefix . '[subtitle]' ); ?>"
                    value="<?php echo esc_attr( $subtitle ); ?>"
                    class="widefat"
                >
            </label>
        </p>

        <!-- Slide description -->
        <p>
            <label>
                <strong><?php esc_html_e( 'Excerpt / Description', 'exhibitio' ); ?></strong>
                <textarea
                    name="<?php echo esc_attr( $prefix . '[excerpt]' ); ?>"
                    rows="5"
                    class="widefat"
                ><?php echo esc_textarea( $excerpt ); ?></textarea>
            </label>
        </p>

        <!-- Button text -->
        <p>
            <label>
                <strong><?php esc_html_e( 'Button Text', 'exhibitio' ); ?></strong>
                <input
                    type="text"
                    name="<?php echo esc_attr( $prefix . '[button]' ); ?>"
                    value="<?php echo esc_attr( $button ); ?>"
                    class="widefat"
                >
            </label>
        </p>

        <!-- Button URL -->
        <p>
            <label>
                <strong><?php esc_html_e( 'Button Link', 'exhibitio' ); ?></strong>
                <input
                    type="url"
                    name="<?php echo esc_attr( $prefix . '[link]' ); ?>"
                    value="<?php echo esc_attr( $link ); ?>"
                    class="widefat"
                    placeholder="https://example.com/"
                >
            </label>
        </p>

        <!-- Secondary call-to-action -->
        <p><label><strong><?php esc_html_e( 'Second Button Text', 'exhibitio' ); ?></strong>
            <input type="text" class="widefat" name="<?php echo esc_attr( $prefix . '[button_secondary]' ); ?>" value="<?php echo esc_attr( $button_secondary ); ?>" placeholder="<?php esc_attr_e( 'Learn more', 'exhibitio' ); ?>">
        </label></p>
        <p><label><strong><?php esc_html_e( 'Second Button Link', 'exhibitio' ); ?></strong>
            <input type="url" class="widefat" name="<?php echo esc_attr( $prefix . '[link_secondary]' ); ?>" value="<?php echo esc_attr( $link_secondary ); ?>" placeholder="https://example.com/about/">
        </label></p>
        <p><label><strong><?php esc_html_e( 'Content Alignment', 'exhibitio' ); ?></strong>
            <select class="widefat" name="<?php echo esc_attr( $prefix . '[alignment]' ); ?>">
                <?php foreach ( array( 'left' => 'Left', 'center' => 'Center', 'right' => 'Right' ) as $value => $label ) : ?>
                    <option value="<?php echo esc_attr( $value ); ?>" <?php selected( $alignment, $value ); ?>><?php echo esc_html( $label ); ?></option>
                <?php endforeach; ?>
            </select>
        </label></p>
        <p><label><strong><?php esc_html_e( 'Background Image Position', 'exhibitio' ); ?></strong>
            <select class="widefat" name="<?php echo esc_attr( $prefix . '[image_position]' ); ?>">
                <?php foreach ( array( 'center' => 'Center', 'left' => 'Left', 'right' => 'Right', 'top' => 'Top', 'bottom' => 'Bottom' ) as $value => $label ) : ?>
                    <option value="<?php echo esc_attr( $value ); ?>" <?php selected( $image_position, $value ); ?>><?php echo esc_html( $label ); ?></option>
                <?php endforeach; ?>
            </select>
        </label></p>

        <!-- Overlay color -->
        <p>
            <label>
                <strong><?php esc_html_e( 'Overlay Color', 'exhibitio' ); ?></strong>
                <input
                    type="text"
                    class="color-field"
                    name="<?php echo esc_attr( $prefix . '[overlay]' ); ?>"
                    value="<?php echo esc_attr( $overlay ); ?>"
                    data-default-color="#000000"
                >
            </label>
        </p>

        <!-- Overlay opacity -->
        <p>
            <label>
                <strong><?php esc_html_e( 'Overlay Opacity', 'exhibitio' ); ?></strong>
                <input
                    type="number"
                    name="<?php echo esc_attr( $prefix . '[opacity]' ); ?>"
                    value="<?php echo esc_attr( $opacity ); ?>"
                    min="0"
                    max="1"
                    step="0.1"
                >
            </label>
        </p>

    </div>

    <?php
}


/* ==========================================================
   5. RENDER HOMEPAGE METABOX
========================================================== */

function render_hero_slider_box( $post ) {

    if (
        ! $post instanceof WP_Post ||
        (int) $post->ID !== exhibitio_hero_homepage_id()
    ) {
        return;
    }

    $slides = get_post_meta(
        $post->ID,
        '_hero_slides',
        true
    );

    if ( ! is_array( $slides ) ) {
        $slides = array();
    }

    wp_nonce_field(
        'save_hero_slider_box',
        'hero_slider_nonce'
    );

    ?>

    <style>
        #exhibitio_hero_slider .hero-slide {
            background: #fafafa;
            border: 1px solid #dcdcde;
            padding: 16px;
            margin-bottom: 16px;
        }

        #exhibitio_hero_slider .hero-slide-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #ddd;
        }

        #exhibitio_hero_slider .hero-slide-actions {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        #exhibitio_hero_slider .hero-drag-handle {
            font-size: 22px;
            cursor: move;
            color: #666;
            user-select: none;
        }

        #exhibitio_hero_slider .upload-preview {
            width: 100%;
            height: 250px;
            background-color: #eee;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            border: 1px solid #ddd;
            box-sizing: border-box;
        }

        #exhibitio_hero_slider .hero-slide label {
            display: block;
        }

        #exhibitio_hero_slider .hero-slide label strong {
            display: block;
            margin-bottom: 6px;
        }

        #exhibitio_hero_slider .hero-slide .widefat {
            width: 100%;
        }

        #exhibitio_hero_slider .hero-slide-placeholder {
            height: 100px;
            border: 2px dashed #2271b1;
            background: #f0f6fc;
            margin-bottom: 16px;
        }

        #exhibitio_hero_slider .hero-slide .wp-picker-container {
            margin-top: 5px;
        }

        #exhibitio_hero_slider .hero-slide .wp-picker-container label {
            display: inline;
        }

        #exhibitio_hero_slider #add-hero-slide {
            margin-top: 5px;
        }
    </style>

    <p>
        <?php esc_html_e(
            'Manage homepage slides. Drag the handle to change their order.',
            'exhibitio'
        ); ?>
    </p>

    <?php $rendered_slide_count = 0; ?>
    <div id="hero-slides-wrapper">

        <?php foreach ( $slides as $index => $slide ) : ?>

            <?php
            if ( ! is_array( $slide ) ) {
                continue;
            }

            ++$rendered_slide_count;
            exhibitio_render_hero_slide_fields(
                $index,
                $slide
            );
            ?>

        <?php endforeach; ?>

    </div>

    <input type="hidden" id="hero-slide-count" name="hero_slide_count" value="<?php echo esc_attr( $rendered_slide_count ); ?>">

    <button
        type="button"
        class="button button-primary"
        id="add-hero-slide"
    >
        <?php esc_html_e( 'Add Slide', 'exhibitio' ); ?>
    </button>

    <!-- Hidden template used when adding new slides -->
    <script type="text/html" id="exhibitio-hero-slide-template">
        <?php exhibitio_render_hero_slide_fields( 999999, array( 'divider' => 0 ) ); ?>
    </script>

    <script>
    jQuery(function ($) {

        'use strict';

        const $wrapper = $('#hero-slides-wrapper');
        const $addButton = $('#add-hero-slide');

        if (!$wrapper.length) {
            return;
        }

        /* ==============================================
           1. RENUMBER SLIDE INPUTS
        ============================================== */

        function renumberSlides() {

            const $slides = $wrapper.children('.hero-slide');
            $('#hero-slide-count').val($slides.length);

            $slides.each(function (index) {

                const $slide = $(this);

                $slide.find('[name]').each(function () {

                    const currentName = $(this).attr('name');

                    if (currentName) {
                        $(this).attr(
                            'name',
                            currentName.replace(
                                /hero_slides\[\d+\]/,
                                'hero_slides[' + index + ']'
                            )
                        );
                    }

                });

                $slide.find('.hero-slide-number').text(
                    'Slide ' + (index + 1)
                );

            });
        }


        /* ==============================================
           2. INITIALIZE COLOR PICKERS
        ============================================== */

        function initColorPickers($context) {

            if (typeof $.fn.wpColorPicker !== 'function') {
                return;
            }

            $context.find('.color-field').each(function () {

                const $field = $(this);

                if ($field.closest('.wp-picker-container').length) {
                    return;
                }

                $field.wpColorPicker();

            });
        }


        /* ==============================================
           3. MEDIA LIBRARY
        ============================================== */

        $wrapper.on('click', '.select-image', function (e) {

            e.preventDefault();

            if (typeof wp === 'undefined' || !wp.media) {
                return;
            }

            const $slide = $(this).closest('.hero-slide');

            const frame = wp.media({
                title: 'Select or Upload Image',
                button: {
                    text: 'Use this image'
                },
                library: {
                    type: 'image'
                },
                multiple: false
            });

            frame.on('select', function () {

                const selection = frame.state()
                    .get('selection')
                    .first();

                if (!selection) {
                    return;
                }

                const attachment = selection.toJSON();

                $slide.find('.image-url')
                    .val(attachment.url)
                    .trigger('change');

                $slide.find('.upload-preview').css(
                    'background-image',
                    'url("' + attachment.url.replace(/"/g, '\\"') + '")'
                );

                $slide.find('.remove-image').show();

            });

            frame.open();

        });


        /* ==============================================
           4. REMOVE IMAGE
        ============================================== */

        $wrapper.on('click', '.remove-image', function (e) {

            e.preventDefault();

            const $slide = $(this).closest('.hero-slide');

            $slide.find('.image-url').val('');

            $slide.find('.upload-preview').css(
                'background-image',
                'none'
            );

            $(this).hide();

        });


        /* ==============================================
           5. ADD NEW SLIDE
        ============================================== */

        $addButton.on('click', function (e) {

            e.preventDefault();

            const template = $(
                '#exhibitio-hero-slide-template'
            ).html();

            if (!template) {
                return;
            }

            const $newSlide = $(template);

            $wrapper.append($newSlide);

            initColorPickers($newSlide);

            renumberSlides();

        });


        /* ==============================================
           6. DELETE SLIDE
        ============================================== */

        $wrapper.on('click', '.delete-slide', function (e) {

            e.preventDefault();

            if (!window.confirm('Delete this slide?')) {
                return;
            }

            $(this).closest('.hero-slide').remove();

            renumberSlides();

        });


        /* ==============================================
           7. DRAG AND DROP SORTING
        ============================================== */

        if (typeof $.fn.sortable === 'function') {

            $wrapper.sortable({
                items: '> .hero-slide',
                handle: '.hero-drag-handle',
                placeholder: 'hero-slide-placeholder',
                tolerance: 'pointer',
                update: function () {
                    renumberSlides();
                }
            });

        }


        /* ==============================================
           8. INITIALIZE EXISTING SLIDES
        ============================================== */

        initColorPickers($wrapper);

        renumberSlides();

    });
    </script>

    <?php
}


/* ==========================================================
   6. SAVE HOMEPAGE SLIDER DATA
========================================================== */

add_action(
    'save_post_page',
    'exhibitio_save_homepage_hero_slider'
);

function exhibitio_save_homepage_hero_slider( $post_id ) {

    // Save only on the configured homepage.
    if (
        (int) $post_id !== exhibitio_hero_homepage_id()
    ) {
        return;
    }

    // Ignore autosaves.
    if (
        defined( 'DOING_AUTOSAVE' ) &&
        DOING_AUTOSAVE
    ) {
        return;
    }

    // Ignore revisions.
    if ( wp_is_post_revision( $post_id ) ) {
        return;
    }

    // Check edit permission.
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    // Verify nonce.
    if (
        ! isset( $_POST['hero_slider_nonce'] ) ||
        ! is_string( $_POST['hero_slider_nonce'] ) ||
        ! wp_verify_nonce(
            sanitize_text_field(
                wp_unslash( $_POST['hero_slider_nonce'] )
            ),
            'save_hero_slider_box'
        )
    ) {
        return;
    }

    // The count follows the slide inputs so an incomplete submission cannot clear them.
    $expected_count = $_POST['hero_slide_count'] ?? null;
    $raw_slides     = array_key_exists( 'hero_slides', $_POST ) ? $_POST['hero_slides'] : array();

    if (
        ! is_string( $expected_count ) ||
        ! is_array( $raw_slides ) ||
        (string) count( $raw_slides ) !== $expected_count
    ) {
        return;
    }

    if ( array() === $raw_slides ) {
        delete_post_meta( $post_id, '_hero_slides' );
        return;
    }

    $submitted_slides = wp_unslash( $raw_slides );
    $clean_slides     = array();
    $text_fields      = array( 'eyebrow', 'author_name', 'title', 'subtitle', 'button', 'button_secondary' );
    $url_fields       = array( 'image', 'link', 'link_secondary' );
    $required_fields  = array_merge(
        $text_fields,
        $url_fields,
        array( 'excerpt', 'overlay', 'opacity', 'alignment', 'image_position', 'divider' )
    );

    foreach ( $submitted_slides as $index => $slide ) {
        if ( ! is_int( $index ) || $index < 0 || ! is_array( $slide ) ) {
            return;
        }

        foreach ( $required_fields as $field ) {
            if ( ! isset( $slide[ $field ] ) || ! is_string( $slide[ $field ] ) ) {
                return;
            }
        }

        if (
            ! in_array( $slide['alignment'], array( 'left', 'center', 'right' ), true ) ||
            ! in_array( $slide['image_position'], array( 'center', 'left', 'right', 'top', 'bottom' ), true ) ||
            ! in_array( $slide['divider'], array( '0', '1' ), true ) ||
            ( '' !== $slide['opacity'] && ! is_numeric( $slide['opacity'] ) )
        ) {
            return;
        }

        $clean = array();
        foreach ( $text_fields as $field ) {
            $clean[ $field ] = sanitize_text_field( $slide[ $field ] );
        }
        foreach ( $url_fields as $field ) {
            $url             = trim( $slide[ $field ] );
            $clean[ $field ] = esc_url_raw( $url );
            if ( '' !== $url && '' === $clean[ $field ] ) {
                return;
            }
        }

        $clean['excerpt'] = wp_kses_post( $slide['excerpt'] );
        $clean['overlay'] = sanitize_hex_color( $slide['overlay'] );
        if ( null === $clean['overlay'] ) {
            return;
        }
        $clean['overlay']        = $clean['overlay'] ?: '#000000';
        $clean['opacity']        = '' === $slide['opacity'] ? 0.5 : max( 0, min( 1, (float) $slide['opacity'] ) );
        $clean['alignment']      = $slide['alignment'];
        $clean['image_position'] = $slide['image_position'];
        $clean['divider']        = (int) $slide['divider'];

        // An unused row from Add Slide is allowed, but never clears existing slides.
        if (
            '' === $clean['image'] &&
            '' === $clean['title'] &&
            '' === $clean['subtitle'] &&
            '' === trim( $clean['excerpt'] ) &&
            '' === $clean['eyebrow'] &&
            '' === $clean['author_name']
        ) {
            if ( '' !== $clean['button'] || '' !== $clean['link'] ||
                '' !== $clean['button_secondary'] || '' !== $clean['link_secondary'] ) {
                return;
            }
            continue;
        }

        $clean_slides[] = $clean;
    }

    if ( array() !== $clean_slides ) {
        update_post_meta( $post_id, '_hero_slides', wp_slash( $clean_slides ) );
    }
}
