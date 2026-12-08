<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/publication-queries.php';
require_once __DIR__ . '/publication-metadata.php';

function exhibitio_register_books_post_type() {
	$slug = exhibitio_publication_archive_slug();
	register_post_type(
		'book',
		array(
			'labels' => array(
				'name'               => __( 'Publications', 'exhibitio' ),
				'singular_name'      => __( 'Publication', 'exhibitio' ),
				'menu_name'          => __( 'Publications', 'exhibitio' ),
				'add_new_item'       => __( 'Add New Publication', 'exhibitio' ),
				'edit_item'          => __( 'Edit Publication', 'exhibitio' ),
				'new_item'           => __( 'New Publication', 'exhibitio' ),
				'view_item'          => __( 'View Publication', 'exhibitio' ),
				'search_items'       => __( 'Search Publications', 'exhibitio' ),
				'not_found'          => __( 'No publications found.', 'exhibitio' ),
				'not_found_in_trash' => __( 'No publications found in Trash.', 'exhibitio' ),
				'all_items'          => __( 'All Publications', 'exhibitio' ),
				'featured_image'     => __( 'Publication Cover', 'exhibitio' ),
				'set_featured_image' => __( 'Set Publication Cover', 'exhibitio' ),
			),
			'public'       => true,
			'has_archive'  => $slug,
			'rewrite'      => array( 'slug' => $slug, 'with_front' => false ),
			'menu_icon'    => 'dashicons-book-alt',
			'show_in_rest' => true,
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions', 'page-attributes' ),
		)
	);
	register_taxonomy(
		'publication_type',
		'book',
		array(
			'labels' => array(
				'name'          => __( 'Publication Types', 'exhibitio' ),
				'singular_name' => __( 'Publication Type', 'exhibitio' ),
				'add_new_item'  => __( 'Add Publication Type', 'exhibitio' ),
				'edit_item'     => __( 'Edit Publication Type', 'exhibitio' ),
			),
			'public'            => false,
			'publicly_queryable' => false,
			'show_ui'           => true,
			'show_in_rest'      => true,
			'show_admin_column' => true,
			'hierarchical'      => true,
			'rewrite'           => false,
			'query_var'         => false,
		)
	);
}
add_action( 'init', 'exhibitio_register_books_post_type' );

function exhibitio_seed_publication_types() {
	if ( get_option( 'exhibitio_publication_types_seeded' ) || ! current_user_can( 'manage_categories' ) ) {
		return;
	}

	$terms = array(
		'books'                 => __( 'Books', 'exhibitio' ),
		'exhibition-catalogs'   => __( 'Exhibition Catalogs', 'exhibitio' ),
		'research-publications' => __( 'Research Publications', 'exhibitio' ),
		'museum-guides'         => __( 'Museum Guides', 'exhibitio' ),
		'journals'              => __( 'Journals', 'exhibitio' ),
	);
	foreach ( $terms as $slug => $name ) {
		if ( ! term_exists( $slug, 'publication_type' ) ) {
			$result = wp_insert_term( $name, 'publication_type', array( 'slug' => $slug ) );
			if ( is_wp_error( $result ) && 'term_exists' !== $result->get_error_code() ) {
				return;
			}
		}
	}
	update_option( 'exhibitio_publication_types_seeded', 1 );
}
add_action( 'admin_init', 'exhibitio_seed_publication_types' );
add_action( 'after_switch_theme', function () {
	exhibitio_register_books_post_type();
	flush_rewrite_rules( false );
} );

require_once dirname( __DIR__ ) . '/admin/book-details.php';
add_action( 'wp_enqueue_scripts', function () {
	if ( is_post_type_archive( 'book' ) || is_singular( 'book' ) ) {
		wp_enqueue_style( 'exhibitio-books', get_template_directory_uri() . '/assets/css/books.css', array(), filemtime( get_template_directory() . '/assets/css/books.css' ) );
	}
} );
