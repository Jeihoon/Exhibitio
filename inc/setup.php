
<?php
/**
 * ==========================================================
 * EXHIBITIO — THEME SETUP
 * ==========================================================
 *
 * File: inc/setup.php
 *
 * Responsibilities:
 * - Register theme features and navigation menus
 * - Load frontend CSS and JavaScript
 * - Load Hero Slider assets only on the homepage
 * - Register mega-menu and off-canvas walkers
 * - Enable mega-menu image selection
 * - Add sticky-header and top-bar body classes
 * - Configure post excerpts
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}


/* ==========================================================
   1. THEME SETUP
========================================================== */

add_action( 'after_setup_theme', function () {

    // Load translations.
    load_theme_textdomain(
        'exhibitio',
        get_template_directory() . '/languages'
    );

    // Core WordPress theme features.
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'responsive-embeds' );
    add_theme_support( 'editor-styles' );

    // HTML5 markup.
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ) );

    // Navigation menu locations.
    register_nav_menus( array(
        'header_left'  => __( 'Header Left Menu', 'exhibitio' ),
        'header_right' => __( 'Header Right Menu', 'exhibitio' ),
        'mobile'       => __( 'Mobile / Off Canvas Menu', 'exhibitio' ),
        'footer'       => __( 'Footer Menu', 'exhibitio' ),
    ) );

    // Custom thumbnail size.
    add_image_size( 'exhibit-card', 800, 600, true );

} );


/* ==========================================================
   2. ENQUEUE FRONTEND ASSETS
========================================================== */

add_action( 'wp_enqueue_scripts', function () {

    $theme_uri = get_template_directory_uri();
    $theme_dir = get_template_directory();

    $version = defined( 'EXHIBITIO_VERSION' )
        ? EXHIBITIO_VERSION
        : wp_get_theme()->get( 'Version' );


    /* ======================================================
       2.1 BOOTSTRAP CSS
       ======================================================
       Provides the responsive grid used by:
       - Blog layout
       - Sidebars
       - Theme containers
    ====================================================== */

    wp_enqueue_style(
        'bootstrap-css',
        $theme_uri . '/assets/css/bootstrap.min.css',
        array(),
        '5.3.0'
    );


    /* ======================================================
       2.2 GOOGLE FONTS
       ======================================================
       Jost: Main theme typography
       Roboto: Buttons and selected interface elements
    ====================================================== */

    wp_enqueue_style(
        'exhibitio-font-jost',
        'https://fonts.googleapis.com/css2?family=Jost:ital,wght@0,100..900;1,100..900&display=swap',
        array(),
        null
    );

    wp_enqueue_style(
        'exhibitio-font-roboto',
        'https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap',
        array(),
        null
    );


    /* ======================================================
       2.3 GLOBAL THEME STYLES
       ======================================================
       Load after Bootstrap so Exhibitio's styles can
       override Bootstrap defaults.
    ====================================================== */

    wp_enqueue_style(
        'exhibitio-assets',
        $theme_uri . '/assets/css/style.css',
        array(
            'bootstrap-css',
            'exhibitio-font-jost',
            'exhibitio-font-roboto',
        ),
        $version
    );

    // Root WordPress theme stylesheet.
    wp_enqueue_style(
        'exhibitio-root',
        get_stylesheet_uri(),
        array( 'exhibitio-assets' ),
        $version
    );


    /* ======================================================
       2.4 FONT AWESOME
       ======================================================
       Used by social widgets and theme icons.
    ====================================================== */

    wp_enqueue_style(
        'fontawesome',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css',
        array(),
        '6.4.0'
    );


    /* ======================================================
       2.5 BOOTSTRAP JAVASCRIPT
       ======================================================
       Load only if the local Bootstrap bundle exists.

       This avoids creating a broken dependency when the
       bundle is missing from assets/js/.
    ====================================================== */

    $custom_dependencies = array( 'jquery' );

    if (
        file_exists(
            $theme_dir . '/assets/js/bootstrap.bundle.min.js'
        )
    ) {

        wp_enqueue_script(
            'bootstrap-js',
            $theme_uri . '/assets/js/bootstrap.bundle.min.js',
            array(),
            '5.3.0',
            true
        );

        $custom_dependencies[] = 'bootstrap-js';
    }


    /* ======================================================
       2.6 GLOBAL THEME JAVASCRIPT
       ======================================================
       Handles global theme interactions.

       This file loads on every frontend page.
    ====================================================== */

    wp_enqueue_script(
        'exhibitio-custom',
        $theme_uri . '/assets/js/custom-scripts.js',
        $custom_dependencies,
        $version,
        true
    );


    /* ======================================================
       2.7 OFF-CANVAS MENU
       ======================================================
       Separate styles and JavaScript for the mobile menu.
    ====================================================== */

    wp_enqueue_style(
        'exhibitio-offcanvas',
        $theme_uri . '/assets/css/offcanvas.css',
        array( 'exhibitio-assets' ),
        $version
    );

    wp_enqueue_script(
        'exhibitio-offcanvas',
        $theme_uri . '/assets/js/offcanvas.js',
        array(),
        $version,
        true
    );


    /* ======================================================
       2.8 HOMEPAGE HERO SLIDER
       ======================================================
       IMPORTANT:

       The slider assets are loaded ONLY when WordPress
       identifies the current page as the front page.

       The actual slider HTML is rendered separately by:

       front-page.php
           -> inc/blocks/hero-slider/render.php

       Do not insert the slider through the_content().
    ====================================================== */

    if ( is_front_page() ) {

        /* ----------------------------------------------
           Swiper CSS
        ---------------------------------------------- */

        wp_enqueue_style(
            'exhibitio-swiper',
            'https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css',
            array(),
            '10.3.1'
        );


        /* ----------------------------------------------
           Exhibitio Hero Slider CSS
           Loaded after Swiper CSS.
        ---------------------------------------------- */

        wp_enqueue_style(
            'exhibitio-hero-slider-style',
            $theme_uri . '/inc/blocks/hero-slider/style.css',
            array(
                'exhibitio-swiper',
                'exhibitio-root',
            ),
            $version
        );


        /* ----------------------------------------------
           Swiper JavaScript
        ---------------------------------------------- */

        wp_enqueue_script(
            'exhibitio-swiper',
            'https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js',
            array(),
            '10.3.1',
            true
        );


        /* ----------------------------------------------
           Hero Slider Initialization
           Runs after Swiper JavaScript.
        ---------------------------------------------- */

        wp_enqueue_script(
            'exhibitio-slider-init',
            $theme_uri . '/assets/js/hero-slider-init.js',
            array( 'exhibitio-swiper' ),
            $version,
            true
        );

    }

}, 20 );


/* ==========================================================
   3. LOAD CUSTOM MENU WALKERS
   ==========================================================
   Desktop mega-menu walker
   Mobile off-canvas walker
   Menu metadata interface
========================================================== */

require_once get_template_directory()
    . '/inc/class-exhibitio-mega-walker.php';

require_once get_template_directory()
    . '/inc/class-exhibitio-offcanvas-walker.php';

require_once get_template_directory()
    . '/inc/menu-meta.php';


/* ==========================================================
   4. MEGA-MENU IMAGE UPLOADER
   ==========================================================
   Enables the WordPress Media Library button for selecting
   mega-menu images in Appearance > Menus.
========================================================== */

add_action( 'admin_enqueue_scripts', function ( $hook ) {

    if ( 'nav-menus.php' !== $hook ) {
        return;
    }

    wp_enqueue_media();

    wp_enqueue_script( 'jquery' );

    $script = <<<'JS'
jQuery(function ($) {

    $(document).on('click', '.upload-mega-img', function (e) {

        e.preventDefault();

        var target = $(this).data('target');

        if (!target) {
            return;
        }

        var input = $(target);

        if (!input.length) {
            return;
        }

        var frame = wp.media({
            title: 'Select Image',
            button: {
                text: 'Use this image'
            },
            multiple: false,
            library: {
                type: 'image'
            }
        });

        frame.on('select', function () {

            var attachment = frame
                .state()
                .get('selection')
                .first()
                .toJSON();

            input.val(attachment.url).trigger('change');

        });

        frame.open();

    });

});
JS;

    wp_add_inline_script(
        'jquery',
        $script,
        'after'
    );

} );


/* ==========================================================
   5. SVG UPLOAD SUPPORT
   ==========================================================
   Security note:

   SVG files can contain executable or unsafe content.
   A regular expression is not a complete SVG sanitizer.

   This section does not enable unsafe SVG uploads.

   For SVG support, use a dedicated SVG sanitization plugin
   that validates and sanitizes uploaded files.
========================================================== */


/* ==========================================================
   5.1 SVG MEDIA LIBRARY PREVIEW
   ==========================================================
   Improves SVG thumbnail display when SVG uploads are
   supported by a dedicated sanitization plugin.
========================================================== */

add_action( 'admin_head', function () {

    if ( ! current_user_can( 'upload_files' ) ) {
        return;
    }

    ?>
    <style>
        .attachment .thumbnail img[src$=".svg"],
        .media-modal img[src$=".svg"],
        .columns-2 .media-frame-content img[src$=".svg"] {
            width: 100% !important;
            height: auto !important;
        }
    </style>
    <?php

} );


/* ==========================================================
   6. BODY CLASSES
   ==========================================================
   Adds classes used by Exhibitio CSS for:
   - Sticky header
   - Top bar visibility
========================================================== */

add_filter( 'body_class', function ( $classes ) {

    /* ----------------------------------------------
       Sticky Header
    ---------------------------------------------- */

    if ( get_theme_mod( 'exhibitio_sticky_header', false ) ) {
        $classes[] = 'has-sticky-header-enabled';
    }


    /* ----------------------------------------------
       Top Bar Visibility
    ---------------------------------------------- */

    $visibility = get_theme_mod(
        'exhibitio_topbar_visibility',
        'both'
    );

    $allowed_visibility = array(
        'none',
        'desktop',
        'mobile',
        'both',
    );

    if ( ! in_array( $visibility, $allowed_visibility, true ) ) {
        $visibility = 'both';
    }

    $classes[] = 'topbar-' . $visibility;

    return $classes;

} );


/* ==========================================================
   7. AUTOMATIC POST EXCERPTS
   ==========================================================
   Creates an excerpt when a post has no manual excerpt.

   Removes shortcodes and HTML before trimming.
========================================================== */

add_filter(
    'get_the_excerpt',
    function ( $excerpt, $post = null ) {

        if ( ! empty( $excerpt ) ) {
            return $excerpt;
        }

        $post = get_post( $post );

        if (
            ! $post ||
            empty( $post->post_content )
        ) {
            return $excerpt;
        }

        $text = strip_shortcodes(
            $post->post_content
        );

        $text = wp_strip_all_tags( $text );

        return wp_trim_words(
            $text,
            25,
            '...'
        );

    },
    10,
    2
);


/* ==========================================================
   8. EXCERPT LENGTH
   ==========================================================
   Default excerpt length: 25 words.
========================================================== */

add_filter( 'excerpt_length', function () {
    return 25;
}, 999 );


/* ==========================================================
   9. EXCERPT ENDING
   ==========================================================
   Replace WordPress's default [...] with ...
========================================================== */

add_filter( 'excerpt_more', function () {
    return '...';
} );
