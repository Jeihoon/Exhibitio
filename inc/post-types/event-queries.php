<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function exhibitio_event_pretty_urls() {
	return exhibitio_event_post_type() && get_option( 'permalink_structure' ) &&
		'1' === (string) get_option( 'exhibitio_events_canonical' ) && ! get_page_by_path( 'events', OBJECT, array( 'page', 'post' ) );
}

function exhibitio_event_reserved_slug( $slug ) {
	return in_array( $slug, array( 'past', 'page', 'feed', 'embed', 'rdf', 'rss', 'rss2', 'atom' ), true );
}

add_filter( 'wp_unique_post_slug_is_bad_flat_slug', static function ( $bad, $slug, $type ) {
	return $bad || ( 'event' === $type && exhibitio_event_post_type() && exhibitio_event_reserved_slug( $slug ) );
}, 10, 3 );

add_filter( 'post_type_archive_link', static function ( $link, $type ) {
	return 'event' === $type && exhibitio_event_pretty_urls() ? home_url( user_trailingslashit( '/events', 'post_type_archive' ) ) : $link;
}, 10, 2 );

add_filter( 'post_type_link', static function ( $link, $post ) {
	if ( 'event' === $post->post_type && 'publish' === $post->post_status && $post->post_name &&
		! exhibitio_event_reserved_slug( $post->post_name ) && exhibitio_event_pretty_urls() ) {
		return home_url( user_trailingslashit( '/events/' . $post->post_name, 'single' ) );
	}
	return $link;
}, 10, 2 );

add_filter( 'query_vars', static function ( $vars ) {
	return array_merge( $vars, array( 'exhibitio_event_view', 'exhibitio_event_category' ) );
} );

add_filter( 'request', static function ( $vars ) {
	global $wp, $wp_rewrite;
	if ( ! exhibitio_event_pretty_urls() || ! preg_match( '~^events(?:/|$)~D', $wp->request ) ||
		preg_match( '~^\^?events(?:/|\$|$)~', $wp->matched_rule ?? '' ) ) {
		return $vars;
	}
	parse_str( $wp->matched_query ?? '', $matched );
	if ( '[^/]+/([^/]+)/?$' === $wp->matched_rule && isset( $matched['attachment'] ) &&
		! get_page_by_path( $matched['attachment'], OBJECT, array( 'attachment' ) ) ) {
		unset( $matched['attachment'] );
	}
	if ( array_diff_key( $matched, array_flip( array( 'pagename', 'name', 'page', 'paged' ) ) ) ) {
		return $vars;
	}
	$pagination = preg_quote( $wp_rewrite->pagination_base, '~' );
	if ( preg_match( '~^events(?:/(past))?(?:/' . $pagination . '/([1-9][0-9]*))?$~D', $wp->request, $matches ) ) {
		$query = array( 'post_type' => 'event', 'exhibitio_event_view' => $matches[1] ?? '' );
		if ( isset( $vars['exhibitio_event_category'] ) ) {
			$query['exhibitio_event_category'] = $vars['exhibitio_event_category'];
		}
		if ( ! empty( $matches[2] ) ) {
			$page = filter_var( $matches[2], FILTER_VALIDATE_INT, array( 'options' => array( 'min_range' => 1 ) ) );
			if ( false === $page || $page > max( 1, (int) wp_count_posts( 'event' )->publish ) ) {
				return array( 'error' => '404' );
			}
			$query['paged'] = $page;
		}
		return $query;
	}
	if ( preg_match( '~^events/([^/]+)(?:/([1-9][0-9]*))?$~D', $wp->request, $matches ) && ! exhibitio_event_reserved_slug( $matches[1] ) ) {
		$query = array( 'post_type' => 'event', 'name' => sanitize_title_for_query( $matches[1] ) );
		if ( ! empty( $matches[2] ) ) {
			$query['page'] = $matches[2];
		}
		return $query;
	}
	return $vars;
} );

function exhibitio_event_archive_url( $past = false, $category = 0 ) {
	$url = get_post_type_archive_link( 'event' );
	if ( $past ) {
		$url = exhibitio_event_pretty_urls() ? user_trailingslashit( trailingslashit( $url ) . 'past', 'post_type_archive' ) :
			add_query_arg( 'exhibitio_event_view', 'past', $url );
	}
	return $category ? add_query_arg( 'exhibitio_event_category', $category, $url ) : $url;
}

function exhibitio_event_category_id( $input ) {
	return is_string( $input ) || is_int( $input )
		? (int) filter_var( $input, FILTER_VALIDATE_INT, array( 'options' => array( 'min_range' => 1 ) ) ) : 0;
}

function exhibitio_event_listing_args( $past, $now = null ) {
	$now = $now ?? time();
	return array(
		'meta_query' => array(
			'start' => array( 'key' => '_exhibitio_event_start_utc', 'compare' => 'EXISTS', 'type' => 'SIGNED' ),
			'end'   => array( 'key' => '_exhibitio_event_end_utc', 'value' => $now, 'compare' => $past ? '<=' : '>', 'type' => 'SIGNED' ),
			array( 'key' => '_exhibitio_event_event_status', 'value' => 'scheduled' ),
		),
		'orderby' => $past ? array( 'end' => 'DESC', 'start' => 'DESC', 'ID' => 'DESC' ) : array( 'start' => 'ASC', 'ID' => 'ASC' ),
	);
}

add_action( 'pre_get_posts', static function ( $query ) {
	if ( ! $query->is_main_query() || ! exhibitio_event_post_type() ) {
		return;
	}
	if ( is_admin() ) {
		if ( 'event' !== $query->get( 'post_type' ) ) {
			return;
		}
		$category = exhibitio_event_category_id( $_GET['exhibitio_event_category'] ?? '' );
	} else {
		if ( ! $query->is_post_type_archive( 'event' ) ) {
			return;
		}
		foreach ( exhibitio_event_listing_args( 'past' === $query->get( 'exhibitio_event_view' ) ) as $key => $value ) {
			$query->set( $key, $value );
		}
		$category = exhibitio_event_category_id( $query->get( 'exhibitio_event_category' ) );
	}
	if ( $category ) {
		$tax   = (array) $query->get( 'tax_query' );
		$tax[] = array( 'taxonomy' => 'event_category', 'field' => 'term_id', 'terms' => array( $category ) );
		$query->set( 'tax_query', $tax );
	}
} );

function exhibitio_events_for_exhibition( $id ) {
	if ( ! exhibitio_event_post_type() || $id < 1 ) {
		return array();
	}
	$args = exhibitio_event_listing_args( false );
	// Delimiters prevent exhibition ID 2 from also matching 12 or 20.
	$args['meta_query'][] = array( 'key' => '_exhibitio_event_exhibitions', 'value' => ',' . $id . ',', 'compare' => 'LIKE' );
	return get_posts( $args + array( 'post_type' => 'event', 'post_status' => 'publish', 'posts_per_page' => 6 ) );
}

function exhibitio_event_related_posts( $id, $key, $type ) {
	$ids = exhibitio_event_related_ids( $id, $key );
	return $ids ? get_posts( array(
		'post_type'      => $type,
		'post_status'    => 'publish',
		'posts_per_page' => count( $ids ),
		'post__in'       => $ids,
		'orderby'        => 'post__in',
	) ) : array();
}

function exhibitio_event_category_names( $id ) {
	$terms = get_the_terms( $id, 'event_category' );
	return is_array( $terms ) ? implode( ', ', wp_list_pluck( $terms, 'name' ) ) : '';
}

function exhibitio_event_date_parts( $id ) {
	$start = exhibitio_event_meta( $id, 'start_utc' );
	$end   = exhibitio_event_meta( $id, 'end_utc' );
	if ( '' === $start || '' === $end ) {
		return array();
	}
	$zone = wp_timezone();
	$start = (int) $start;
	$end   = (int) $end;
	$all_day = '1' === exhibitio_event_meta( $id, 'all_day' );
	if ( $all_day ) {
		// An all-day event's recorded dates describe inclusive calendar dates.
		$utc = new DateTimeZone( 'UTC' );
		$start = ( new DateTimeImmutable( exhibitio_event_meta( $id, 'start_date' ) . ' 12:00', $utc ) )->getTimestamp();
		$end   = ( new DateTimeImmutable( exhibitio_event_meta( $id, 'end_date' ) . ' 12:00', $utc ) )->getTimestamp();
		$zone  = $utc;
	}
	$format = get_option( 'date_format' );
	$date = wp_date( $format, $start, $zone );
	if ( wp_date( 'Y-m-d', $start, $zone ) !== wp_date( 'Y-m-d', $end, $zone ) ) {
		/* translators: 1: start date, 2: end date. */
		$date = sprintf( __( '%1$s – %2$s', 'exhibitio' ), $date, wp_date( $format, $end, $zone ) );
	}
	$format = get_option( 'time_format' );
	$time   = __( 'All day', 'exhibitio' );
	if ( ! $all_day ) {
		$start_format = wp_date( 'T', $start, $zone ) === wp_date( 'T', $end, $zone ) ? $format : $format . ' T';
		/* translators: 1: start time, 2: end time and timezone. */
		$time = sprintf( __( '%1$s – %2$s', 'exhibitio' ), wp_date( $start_format, $start, $zone ), wp_date( $format . ' T', $end, $zone ) );
	}
	return array(
		'date'  => $date,
		'time'  => $time,
		'iso'   => wp_date( 'Y-m-d', $start, $zone ),
		'month' => wp_date( 'M', $start, $zone ),
		'day'   => wp_date( 'j', $start, $zone ),
		'year'  => wp_date( 'Y', $start, $zone ),
	);
}
