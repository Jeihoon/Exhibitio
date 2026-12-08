<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function exhibitio_exhibition_views() {
	return array(
		'permanent' => __( 'Permanent Exhibitions', 'exhibitio' ),
		'special'   => __( 'Current Special Exhibitions', 'exhibitio' ),
		'upcoming'  => __( 'Upcoming Special Exhibitions', 'exhibitio' ),
		'past'      => __( 'Past Exhibitions', 'exhibitio' ),
	);
}

/**
 * Pretty URLs are optional. An existing or newly created Page has priority
 * over the entire exhibitions namespace, including its child pages.
 */
function exhibitio_exhibition_pretty_urls() {
	return exhibitio_exhibition_post_type() && get_option( 'permalink_structure' )
		&& '1' === (string) get_option( 'exhibitio_exhibitions_canonical' )
		&& ! get_page_by_path( 'exhibitions', OBJECT, array( 'page', 'post' ) );
}

function exhibitio_exhibition_reserved_slug( $slug ) {
	return isset( exhibitio_exhibition_views()[ $slug ] ) || in_array( $slug, array( 'page', 'feed', 'embed', 'rdf', 'rss', 'rss2', 'atom' ), true );
}

add_filter( 'wp_unique_post_slug_is_bad_flat_slug', static function ( $bad, $slug, $post_type ) {
	return $bad || ( 'exhibit' === $post_type && exhibitio_exhibition_post_type() && exhibitio_exhibition_reserved_slug( $slug ) );
}, 10, 3 );

add_filter( 'post_type_archive_link', static function ( $link, $post_type ) {
	return 'exhibit' === $post_type && exhibitio_exhibition_pretty_urls()
		? home_url( user_trailingslashit( '/exhibitions', 'post_type_archive' ) )
		: $link;
}, 10, 2 );

add_filter( 'post_type_link', static function ( $link, $post ) {
	if ( 'exhibit' === $post->post_type && 'publish' === $post->post_status && $post->post_name
		&& ! exhibitio_exhibition_reserved_slug( $post->post_name ) && exhibitio_exhibition_pretty_urls() ) {
		return home_url( user_trailingslashit( '/exhibitions/' . $post->post_name, 'single' ) );
	}
	return $link;
}, 10, 2 );

add_filter( 'query_vars', static function ( $vars ) {
	$vars[] = 'exhibitio_exhibition_view';
	return $vars;
} );

add_filter( 'request', static function ( $vars ) {
	global $wp, $wp_rewrite;
	if ( ! exhibitio_exhibition_pretty_urls() || ! preg_match( '~^exhibitions(?:/|$)~D', $wp->request ) ) {
		return $vars;
	}

	// A request already claimed by a custom rewrite stays under that route's control.
	if ( preg_match( '~^\^?exhibitions(?:/|\$|$)~', $wp->matched_rule ?? '' ) ) {
		return $vars;
	}
	$matched = array();
	parse_str( $wp->matched_query ?? '', $matched );
	// Core's catch-all attachment rule can match a two-segment path without a real attachment.
	if ( '[^/]+/([^/]+)/?$' === $wp->matched_rule && isset( $matched['attachment'] ) &&
		! get_page_by_path( $matched['attachment'], OBJECT, array( 'attachment' ) ) ) {
		unset( $matched['attachment'] );
	}
	if ( array_diff_key( $matched, array_flip( array( 'pagename', 'name', 'page', 'paged' ) ) ) ) {
		return $vars;
	}

	$pagination = preg_quote( $wp_rewrite->pagination_base, '~' );
	$views      = implode( '|', array_keys( exhibitio_exhibition_views() ) );
	if ( preg_match( '~^exhibitions(?:/(' . $views . '))?(?:/' . $pagination . '/([1-9][0-9]*))?$~D', $wp->request, $matches ) ) {
		$query = array( 'post_type' => 'exhibit' );
		if ( ! empty( $matches[1] ) ) {
			$query['exhibitio_exhibition_view'] = $matches[1];
		}
		if ( ! empty( $matches[2] ) ) {
			$page = filter_var( $matches[2], FILTER_VALIDATE_INT, array( 'options' => array( 'min_range' => 1 ) ) );
			if ( false === $page || $page > max( 1, (int) wp_count_posts( 'exhibit' )->publish ) ) {
				return array( 'error' => '404' );
			}
			$query['paged'] = $page;
		}
		return $query;
	}
	if ( preg_match( '~^exhibitions/([^/]+)(?:/([1-9][0-9]*))?$~D', $wp->request, $matches ) && ! exhibitio_exhibition_reserved_slug( $matches[1] ) ) {
		$query = array( 'post_type' => 'exhibit', 'name' => sanitize_title_for_query( $matches[1] ) );
		if ( ! empty( $matches[2] ) ) {
			$query['page'] = $matches[2];
		}
		return $query;
	}
	return $vars;
} );

function exhibitio_exhibition_view_url( $view ) {
	$archive = get_post_type_archive_link( 'exhibit' );
	if ( ! isset( exhibitio_exhibition_views()[ $view ] ) ) {
		return $archive;
	}
	return exhibitio_exhibition_pretty_urls()
		? user_trailingslashit( trailingslashit( $archive ) . $view, 'post_type_archive' )
		: add_query_arg( 'exhibitio_exhibition_view', $view, $archive );
}

function exhibitio_exhibition_view() {
	$value = get_query_var( 'exhibitio_exhibition_view' );
	return is_string( $value ) && isset( exhibitio_exhibition_views()[ $value ] ) ? $value : '';
}

function exhibitio_exhibition_query_args( $view ) {
	$today = current_datetime()->format( 'Y-m-d' );
	$args  = array(
		'post_type'   => 'exhibit',
		'post_status' => 'publish',
		'tax_query'   => array(
			array(
				'taxonomy'         => 'exhibition_type',
				'field'            => 'slug',
				'terms'            => 'permanent' === $view ? 'permanent' : 'special',
				'include_children' => false,
			),
		),
		'orderby'     => array( 'menu_order' => 'ASC', 'title' => 'ASC', 'ID' => 'ASC' ),
	);
	if ( 'permanent' === $view ) {
		return $args;
	}

	$opening = array( 'key' => '_exhibitio_exhibition_opening_date', 'type' => 'DATE' );
	$closing = array( 'key' => '_exhibitio_exhibition_closing_date', 'type' => 'DATE' );

	if ( 'past' === $view ) {
		$opening += array( 'compare' => 'EXISTS' );
		$closing += array( 'value' => $today, 'compare' => '<' );
		$args['orderby'] = array( 'closing' => 'DESC', 'ID' => 'DESC' );
	} elseif ( 'upcoming' === $view ) {
		$opening += array( 'value' => $today, 'compare' => '>' );
		$closing += array( 'compare' => 'EXISTS' );
		$args['orderby'] = array( 'opening' => 'ASC', 'ID' => 'ASC' );
	} else {
		$opening += array( 'value' => $today, 'compare' => '<=' );
		$closing += array( 'value' => $today, 'compare' => '>=' );
		$args['orderby'] = array( 'closing' => 'ASC', 'ID' => 'ASC' );
	}
	$args['meta_query'] = array( 'opening' => $opening, 'closing' => $closing );
	return $args;
}

add_action( 'pre_get_posts', static function ( $query ) {
	if ( is_admin() || ! $query->is_main_query() || ! $query->is_post_type_archive( 'exhibit' ) || ! exhibitio_exhibition_post_type() ) {
		return;
	}
	$value = $query->get( 'exhibitio_exhibition_view' );
	if ( ! is_string( $value ) || ! isset( exhibitio_exhibition_views()[ $value ] ) ) {
		if ( ! $query->is_feed() ) {
			// The landing page renders three separately bounded previews.
			$query->set( 'posts_per_page', 1 );
			$query->set( 'no_found_rows', true );
		}
		return;
	}
	foreach ( exhibitio_exhibition_query_args( $value ) as $key => $setting ) {
		$query->set( $key, $setting );
	}
} );

function exhibitio_exhibition_current_permanent_args() {
	$args = exhibitio_exhibition_query_args( 'permanent' );
	$key  = '_exhibitio_exhibition_opening_date';
	$args['meta_query'] = array(
		'relation' => 'OR',
		array( 'key' => $key, 'compare' => 'NOT EXISTS' ),
		array( 'key' => $key, 'value' => '' ),
		array( 'key' => $key, 'value' => current_datetime()->format( 'Y-m-d' ), 'compare' => '<=', 'type' => 'DATE' ),
	);
	return $args;
}

function exhibitio_exhibition_preview( $view ) {
	return new WP_Query( exhibitio_exhibition_query_args( $view ) + array( 'posts_per_page' => 3, 'no_found_rows' => true ) );
}

function exhibitio_exhibition_related_posts( $id, $key, $post_type ) {
	$ids = exhibitio_exhibition_meta( $id, $key );
	if ( ! is_array( $ids ) || ! $ids ) {
		return array();
	}
	return get_posts(
		array(
			'post_type'      => $post_type,
			'post_status'    => 'publish',
			'posts_per_page' => min( 50, count( $ids ) ),
			'post__in'       => $ids,
			'orderby'        => 'post__in',
		)
	);
}
