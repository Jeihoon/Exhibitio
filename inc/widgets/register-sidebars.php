<?php
if ( ! defined( 'ABSPATH' ) ) exit;


/* ==========================================================
   LOAD CUSTOM WIDGETS
========================================================== */

// Recent Posts Widget
require_once __DIR__ . '/class-widget-recent-posts.php';

// Categories Widget
require_once __DIR__ . '/class-widget-categories.php';


/* ==========================================================
   REGISTER SIDEBARS AND WIDGETS
========================================================== */

add_action( 'widgets_init', function () {

    /* ======================================================
       MAIN BLOG / PAGE SIDEBAR
    ====================================================== */

    register_sidebar( [
        'name'          => __( 'Main Sidebar', 'exhibitio' ),
        'id'            => 'sidebar-1',
        'description'   => __( 'Default sidebar', 'exhibitio' ),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ] );


    /* ======================================================
       TOP BAR
    ====================================================== */

    register_sidebar( [
        'name'          => __( 'Top Bar', 'exhibitio' ),
        'id'            => 'top-bar',
        'description'   => __(
            'Widgets in the top bar (e.g., hours, phone, notices).',
            'exhibitio'
        ),
        'before_widget' => '<div id="%1$s" class="topbar-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<span class="topbar-title">',
        'after_title'   => '</span>',
    ] );


    /* ======================================================
       FOOTER WIDGET COLUMNS
    ====================================================== */

    for ( $i = 1; $i <= 4; $i++ ) {

        register_sidebar( [
            'name'          => sprintf(
                __( 'Footer %d', 'exhibitio' ),
                $i
            ),
            'id'            => 'footer-' . $i,
            'description'   => __(
                'Footer widget column.',
                'exhibitio'
            ),
            'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h4 class="footer-title">',
            'after_title'   => '</h4>',
        ] );
    }


    /* ======================================================
       REGISTER SOCIAL ICONS WIDGET
    ====================================================== */

    if ( class_exists( 'Exhibitio_Social_Icons_Widget' ) ) {

        register_widget(
            'Exhibitio_Social_Icons_Widget'
        );
    }


    /* ======================================================
       REGISTER RECENT POSTS WIDGET
    ====================================================== */

    if ( class_exists( 'Exhibitio_Recent_Posts_Widget' ) ) {

        register_widget(
            'Exhibitio_Recent_Posts_Widget'
        );
    }


    /* ======================================================
       CATEGORIES WIDGET
    ====================================================== */

    // The Categories widget handles its own registration
    // inside class-widget-categories.php.
    // No additional register_widget() call is required.

} );