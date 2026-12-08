<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function exhibitio_publication_archive_slug() {
	return '1' === (string) get_option( 'exhibitio_publications_canonical' ) ? 'publications' : 'books';
}

function exhibitio_publication_filter_id() {
	// Archive filters are read-only and accept one positive numeric term ID.
	$input = $_GET['exhibitio_publication_type'] ?? '';
	return is_string( $input ) && preg_match( '/^[1-9][0-9]*$/D', $input )
		? (int) $input
		: 0;
}

function exhibitio_publication_archive_order() {
	return array( 'menu_order' => 'ASC', 'date' => 'DESC' );
}

add_action( 'pre_get_posts', function ( $query ) {
	if ( is_admin() || ! $query->is_main_query() || ! $query->is_post_type_archive( 'book' ) ) {
		return;
	}
	$query->set( 'orderby', exhibitio_publication_archive_order() );
	$type = exhibitio_publication_filter_id();
	if ( $type ) {
		$existing = $query->get( 'tax_query' );
		$filter = array( 'taxonomy' => 'publication_type', 'field' => 'term_id', 'terms' => array( $type ) );
		$query->set( 'tax_query', $existing ? array( 'relation' => 'AND', $existing, $filter ) : array( $filter ) );
	}
} );

function exhibitio_related_publications( $id ) {
	$types = wp_get_post_terms( $id, 'publication_type', array( 'fields' => 'ids' ) );
	if ( ! $types || is_wp_error( $types ) ) {
		return array();
	}
	return get_posts(
		array(
			'post_type'      => 'book',
			'post_status'    => 'publish',
			'posts_per_page' => 3,
			'post__not_in'   => array( $id ),
			'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
			'tax_query'      => array(
				array( 'taxonomy' => 'publication_type', 'field' => 'term_id', 'terms' => $types, 'include_children' => false ),
			),
		)
	);
}

function exhibitio_legacy_publication_path() {
	global $wp;
	if ( 'publications' !== exhibitio_publication_archive_slug() || ! get_option( 'permalink_structure' ) ) {
		return null;
	}
	$request = $wp->request ?? '';
	if ( 'books' === $request ) {
		return '';
	}
	return 0 === strpos( $request, 'books/' ) ? substr( $request, 6 ) : null;
}

add_filter( 'do_redirect_guess_404_permalink', function ( $guess ) {
	return null === exhibitio_legacy_publication_path() ? $guess : false;
} );

add_action( 'template_redirect', function () {
	$path = exhibitio_legacy_publication_path();
	if ( null === $path || ! in_array( $_SERVER['REQUEST_METHOD'] ?? '', array( 'GET', 'HEAD' ), true ) ) {
		return;
	}

	global $wp_rewrite;
	$feed_pattern = '~^(?:' . preg_quote( $wp_rewrite->feed_base, '~' ) . '/)?(feed|rdf|rss|rss2|atom)$~D';
	$is_legacy_feed = preg_match( $feed_pattern, $path, $feed );
	// Core may treat a retired archive feed URL as a generic feed even without a matching object.
	if ( ! is_404() && ! ( $is_legacy_feed && is_feed() && ! get_queried_object() ) ) {
		return;
	}
	$archive = get_post_type_archive_link( 'book' );
	$target  = '';
	$type    = exhibitio_publication_filter_id();
	if ( '' === $path ) {
		$target = $archive;
	} elseif ( preg_match( '~^' . preg_quote( $wp_rewrite->pagination_base, '~' ) . '/([1-9][0-9]*)$~D', $path, $match ) ) {
		$page = filter_var( $match[1], FILTER_VALIDATE_INT, array( 'options' => array( 'min_range' => 1 ) ) );
		if ( false === $page || $page > (int) wp_count_posts( 'book' )->publish ) {
			return;
		}
		$args = array( 'post_type' => 'book', 'post_status' => 'publish', 'paged' => $page, 'fields' => 'ids' );
		if ( $type ) {
			$args['tax_query'] = array( array( 'taxonomy' => 'publication_type', 'field' => 'term_id', 'terms' => array( $type ) ) );
		}
		if ( ( new WP_Query( $args ) )->have_posts() ) {
			$target = 1 === $page ? $archive : trailingslashit( $archive ) . user_trailingslashit( $wp_rewrite->pagination_base . '/' . $page, 'paged' );
		}
	} elseif ( $is_legacy_feed ) {
		$target = get_post_type_archive_feed_link( 'book', 'feed' === $feed[1] ? '' : $feed[1] );
	} elseif ( false === strpos( $path, '/' ) ) {
		$post = get_page_by_path( $path, OBJECT, 'book' );
		if ( $post && 'book' === $post->post_type && 'publish' === $post->post_status ) {
			$target = get_permalink( $post );
			$type   = 0;
		}
	}
	if ( $target && $type ) {
		$target = add_query_arg( 'exhibitio_publication_type', $type, $target );
	}
	if ( $target && wp_safe_redirect( $target, 301, 'Exhibitio' ) ) {
		exit;
	}
}, 1 );
