<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
require_once __DIR__ . '/event-metadata.php';
require_once __DIR__ . '/event-queries.php';
require_once dirname( __DIR__ ) . '/admin/event-details.php';

function exhibitio_event_post_type( $register = false ) {
	static $registered;
	if ( $register && ! post_type_exists( 'event' ) && ! taxonomy_exists( 'event_category' ) ) {
		$registered = register_post_type( 'event', array(
			'labels' => array(
				'name'          => __( 'Events', 'exhibitio' ),
				'singular_name' => __( 'Event', 'exhibitio' ),
				'add_new_item'  => __( 'Add Event', 'exhibitio' ),
				'edit_item'     => __( 'Edit Event', 'exhibitio' ),
				'all_items'     => __( 'All Events', 'exhibitio' ),
				'search_items'  => __( 'Search Events', 'exhibitio' ),
				'not_found'     => __( 'No events found.', 'exhibitio' ),
			),
			'public'       => true,
			'has_archive'  => true,
			'rewrite'      => false,
			'show_in_rest' => true,
			'menu_icon'    => 'dashicons-calendar-alt',
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
		) );
		if ( $registered instanceof WP_Post_Type ) {
			register_taxonomy( 'event_category', 'event', array(
				'labels'            => array(
					'name'          => __( 'Event Categories', 'exhibitio' ),
					'singular_name' => __( 'Event Category', 'exhibitio' ),
				),
				'public'            => false,
				'show_ui'           => true,
				'show_admin_column' => true,
				'show_in_rest'      => true,
				'hierarchical'      => true,
				'rewrite'           => false,
				'query_var'         => false,
			) );
		}
	}
	return $registered instanceof WP_Post_Type && $registered === get_post_type_object( 'event' );
}

add_action( 'init', static function () {
	exhibitio_event_post_type( true );
}, 90 );

function exhibitio_seed_event_categories() {
	if ( ! exhibitio_event_post_type() || ! current_user_can( 'manage_categories' ) || get_option( 'exhibitio_event_categories_seeded' ) ) {
		return;
	}
	$categories = array(
		'lectures'             => __( 'Lectures', 'exhibitio' ),
		'guided-tours'         => __( 'Guided Tours', 'exhibitio' ),
		'workshops'            => __( 'Workshops', 'exhibitio' ),
		'family-programs'      => __( 'Family Programs', 'exhibitio' ),
		'special-events'       => __( 'Special Events', 'exhibitio' ),
		'educational-programs' => __( 'Educational Programs', 'exhibitio' ),
		'virtual-events'       => __( 'Virtual Events', 'exhibitio' ),
	);
	foreach ( $categories as $slug => $name ) {
		if ( ! term_exists( $slug, 'event_category' ) ) {
			$result = wp_insert_term( $name, 'event_category', array( 'slug' => $slug ) );
			if ( is_wp_error( $result ) && 'term_exists' !== $result->get_error_code() ) {
				return;
			}
		}
	}
	update_option( 'exhibitio_event_categories_seeded', 1 );
}
add_action( 'admin_init', 'exhibitio_seed_event_categories' );

add_action( 'wp_enqueue_scripts', static function () {
	if ( exhibitio_event_post_type() && ( is_post_type_archive( 'event' ) || is_singular( 'event' ) ) ) {
		wp_enqueue_style( 'exhibitio-events', get_theme_file_uri( 'assets/css/events.css' ), array( 'exhibitio-root' ), filemtime( get_theme_file_path( 'assets/css/events.css' ) ) );
	}
} );
