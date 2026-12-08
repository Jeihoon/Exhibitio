<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/exhibition-metadata.php';
require_once __DIR__ . '/exhibition-queries.php';
require_once dirname( __DIR__ ) . '/admin/exhibition-details.php';

/** Keep an existing plugin-owned post type or taxonomy under its original owner. */
function exhibitio_exhibition_post_type( $register = false ) {
	static $registered = null;
	if ( $register ) {
		if ( post_type_exists( 'exhibit' ) || taxonomy_exists( 'exhibition_type' ) ) {
			return false;
		}
		$registered = register_post_type(
			'exhibit',
			array(
				'labels'       => array(
					'name'          => __( 'Exhibitions', 'exhibitio' ),
					'singular_name' => __( 'Exhibition', 'exhibitio' ),
					'add_new_item'  => __( 'Add Exhibition', 'exhibitio' ),
					'edit_item'     => __( 'Edit Exhibition', 'exhibitio' ),
					'view_item'     => __( 'View Exhibition', 'exhibitio' ),
					'search_items'  => __( 'Search Exhibitions', 'exhibitio' ),
					'not_found'     => __( 'No exhibitions found.', 'exhibitio' ),
					'all_items'     => __( 'All Exhibitions', 'exhibitio' ),
				),
				'public'       => true,
				'has_archive'  => true,
				'rewrite'      => false,
				'show_in_rest' => true,
				'menu_icon'    => 'dashicons-format-gallery',
				'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions', 'page-attributes' ),
			)
		);
		if ( is_wp_error( $registered ) ) {
			return false;
		}
		register_taxonomy(
			'exhibition_type',
			'exhibit',
			array(
				'labels'    => array(
					'name'          => __( 'Exhibition Types', 'exhibitio' ),
					'singular_name' => __( 'Exhibition Type', 'exhibitio' ),
				),
				'public'    => false,
				'show_ui'   => false,
				'query_var' => false,
				'rewrite'   => false,
			)
		);
	}

	return $registered instanceof WP_Post_Type && $registered === get_post_type_object( 'exhibit' );
}
add_action( 'init', static function () {
	exhibitio_exhibition_post_type( true );
}, 90 );

add_action( 'admin_init', static function () {
	if ( ! exhibitio_exhibition_post_type() || ! current_user_can( 'manage_categories' ) ||
		get_option( 'exhibitio_exhibition_types_seeded' ) ) {
		return;
	}
	foreach ( array_keys( exhibitio_exhibition_types() ) as $type ) {
		if ( ! exhibitio_exhibition_term_id( $type ) ) {
			return;
		}
	}
	update_option( 'exhibitio_exhibition_types_seeded', 1 );
} );

add_action( 'wp_enqueue_scripts', static function () {
	if ( exhibitio_exhibition_post_type() && ( is_post_type_archive( 'exhibit' ) || is_singular( 'exhibit' ) ) ) {
		wp_enqueue_style(
			'exhibitio-exhibitions',
			get_theme_file_uri( 'assets/css/exhibitions.css' ),
			array( 'exhibitio-root' ),
			filemtime( get_theme_file_path( 'assets/css/exhibitions.css' ) )
		);
	}
} );
