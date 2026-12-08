<?php
if ( ! defined( 'ABSPATH' ) ) exit;

define( 'EXHIBITIO_VERSION', '1.1.0' );
define( 'EXHIBITIO_DIR', get_template_directory() );
define( 'EXHIBITIO_URI', get_template_directory_uri() );

// ✅ Enable Color Picker for widget admin and customizer
add_action( 'admin_enqueue_scripts', function( $hook ) {
	if ( in_array( $hook, [ 'widgets.php', 'customize.php' ], true ) ) {
		wp_enqueue_style( 'wp-color-picker' );
		wp_enqueue_script(
			'exhibitio-color-picker-init',
			EXHIBITIO_URI . '/assets/js/color-picker-init.js',
			[ 'wp-color-picker' ],
			EXHIBITIO_VERSION,
			true
		);
	}
});



// 1) Core setup + assets
require_once EXHIBITIO_DIR . '/inc/setup.php';

// 2) Customizer
require_once EXHIBITIO_DIR . '/inc/customizer/customizer.php';

// 3) Post Types
require_once EXHIBITIO_DIR . '/inc/post-types/books.php';
require_once EXHIBITIO_DIR . '/inc/post-types/exhibitions.php';
require_once EXHIBITIO_DIR . '/inc/post-types/events.php';

// Dynamic museum components and optional page-builder mapping.
require_once EXHIBITIO_DIR . '/inc/blocks/museum-components.php';
require_once EXHIBITIO_DIR . '/inc/integrations/museum-wpbakery.php';

// 4) Admin Meta Box
require_once EXHIBITIO_DIR . '/inc/admin/hero-slider-box.php';

// 5) Load custom widget class
require_once EXHIBITIO_DIR . '/inc/widgets/class-widget-social-icons.php';

// 6) Register sidebars + register the widget class
require_once EXHIBITIO_DIR . '/inc/widgets/register-sidebars.php';

/**
 * Custom Recent Posts Widget with Thumbnails
 */
add_filter( 'widget_posts_args', function( $args ) {
    $args['numberposts'] = 5; // adjust as needed
    $args['post_status'] = 'publish';
    return $args;
});

add_filter( 'widget_display_callback', function( $instance, $widget, $args ) {
    if ( 'WP_Widget_Recent_Posts' === get_class( $widget ) ) {
        ob_start();

        $recent_posts = wp_get_recent_posts( [
            'numberposts' => 5,
            'post_status' => 'publish',
        ] );

        if ( ! empty( $recent_posts ) ) {
            echo '<div class="widget_recent_posts_custom">';
            echo '<h2 class="widget-title">' . esc_html__( 'Latest Things / Events', 'exhibitio' ) . '</h2>';
            echo '<ul>';

            foreach ( $recent_posts as $post ) {
                $thumb = get_the_post_thumbnail( $post['ID'], 'thumbnail', [ 'class' => 'rp-thumb' ] );
                $title = esc_html( get_the_title( $post['ID'] ) );
                $link  = esc_url( get_permalink( $post['ID'] ) );
                $date  = get_the_date( '', $post['ID'] );

                echo '<li class="rp-item">';
                echo '<a href="' . $link . '" class="rp-thumb-wrap">' . ( $thumb ?: '<div class="rp-thumb-placeholder"></div>' ) . '</a>';
                echo '<div class="rp-info">';
                echo '<span class="rp-date">' . esc_html( $date ) . '</span>';
                echo '<a class="rp-title" href="' . $link . '">' . $title . '</a>';
                echo '</div>';
                echo '</li>';
            }

            echo '</ul>';
            echo '</div>';
        }

        $output = ob_get_clean();
        echo $output;

        // Prevent default widget output
        return false;
    }
    return $instance;
}, 10, 3 );

/**
 * ==========================================================
 * EXHIBITIO — RESTORE THEME PAGE TEMPLATES
 * ==========================================================
 *
 * Prevent WPBakery's blank page layout from replacing
 * Exhibitio's PHP templates.
 *
 * WPBakery can still render its shortcodes inside the_content().
 *
 * Priority 9999 ensures this runs after most template filters.
 */

add_filter( 'template_include', 'exhibitio_restore_theme_templates', 9999 );

function exhibitio_restore_theme_templates( $template ) {

    // Do not interfere with the WordPress admin.
    if ( is_admin() ) {
        return $template;
    }

    // Do not interfere with non-page requests.
    if ( ! is_page() && ! is_front_page() ) {
        return $template;
    }

    // Only intervene when WPBakery selects its blank layout.
    $normalized_template = wp_normalize_path( $template );

    if (
        strpos(
            $normalized_template,
            '/js_composer/include/templates/pages/layouts/blank.php'
        ) === false
    ) {
        return $template;
    }

    // The homepage always uses front-page.php when available.
    if ( is_front_page() ) {

        $front_page_template = get_theme_file_path( 'front-page.php' );

        if ( file_exists( $front_page_template ) ) {
            return $front_page_template;
        }
    }

    // Respect explicitly selected Exhibitio page templates.
    $page_template = get_page_template_slug( get_queried_object_id() );

    if ( ! empty( $page_template ) && 'default' !== $page_template ) {

        $selected_template = get_theme_file_path( $page_template );

        if ( file_exists( $selected_template ) ) {
            return $selected_template;
        }
    }

    // Fall back to the standard WordPress page template hierarchy.
    $page_template = get_page_template();

    if ( ! empty( $page_template ) && file_exists( $page_template ) ) {
        return $page_template;
    }

    // Final fallback to the theme's index.php.
    return get_theme_file_path( 'index.php' );
}

