<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function exhibitio_event_meta( $id, $key ) {
	return get_post_meta( $id, '_exhibitio_event_' . $key, true );
}

function exhibitio_event_options( $field ) {
	$options = array(
		'event_status' => array(
			'scheduled' => __( 'Scheduled', 'exhibitio' ),
			'postponed' => __( 'Postponed', 'exhibitio' ),
			'canceled'  => __( 'Canceled', 'exhibitio' ),
		),
		'registration_status' => array(
			'none'     => __( 'Not Required', 'exhibitio' ),
			'open'     => __( 'Open', 'exhibitio' ),
			'closed'   => __( 'Closed', 'exhibitio' ),
			'sold_out' => __( 'Sold Out', 'exhibitio' ),
		),
		'admission' => array(
			'free'    => __( 'Free', 'exhibitio' ),
			'general' => __( 'General Admission', 'exhibitio' ),
			'paid'    => __( 'Paid Admission', 'exhibitio' ),
		),
	);
	return $options[ $field ] ?? array();
}

function exhibitio_event_label( $id, $field ) {
	return exhibitio_event_options( $field )[ exhibitio_event_meta( $id, $field ) ] ?? '';
}

/**
 * Find the instants that round-trip to a wall clock time in the site timezone.
 * Reject gaps and ambiguous repeated hours rather than guessing which time the editor meant.
 */
function exhibitio_event_wall_candidates( $date, $time, DateTimeZone $zone ) {
	if ( ! exhibitio_exhibition_valid_date( $date ) || ! preg_match( '/^(?:[01][0-9]|2[0-3]):[0-5][0-9]$/D', $time ) ) {
		return array();
	}
	$wall = $date . ' ' . $time;
	$utc  = new DateTimeImmutable( $wall, new DateTimeZone( 'UTC' ) );
	$base = $utc->getTimestamp();
	$offsets = array( $zone->getOffset( $utc ) );
	foreach ( $zone->getTransitions( $base - 172800, $base + 172800 ) ?: array() as $transition ) {
		$offsets[] = $transition['offset'];
	}
	$matches = array();
	foreach ( array_unique( $offsets ) as $offset ) {
		$instant = $base - $offset;
		if ( ( new DateTimeImmutable( '@' . $instant ) )->setTimezone( $zone )->format( 'Y-m-d H:i' ) === $wall ) {
			$matches[] = $instant;
		}
	}
	sort( $matches );
	return $matches;
}

function exhibitio_event_wall_timestamp( $date, $time, DateTimeZone $zone ) {
	$matches = exhibitio_event_wall_candidates( $date, $time, $zone );
	return 1 === count( $matches ) ? $matches[0] : null;
}

function exhibitio_event_schedule( $input, DateTimeZone $zone ) {
	$start_date = $input['start_date'];
	$end_date   = $input['end_date'];
	if ( ! exhibitio_exhibition_valid_date( $start_date ) || ! exhibitio_exhibition_valid_date( $end_date ) || $end_date < $start_date ) {
		return null;
	}
	if ( '1' === $input['all_day'] ) {
		$from = new DateTimeImmutable( $start_date . ' 00:00', $zone );
		$last = new DateTimeImmutable( $end_date . ' 00:00', $zone );
		if ( $from->format( 'Y-m-d' ) !== $start_date || $last->format( 'Y-m-d' ) !== $end_date ) {
			return null;
		}
		// Derive the next calendar date independently of a DST shift at midnight.
		$next_date = ( new DateTimeImmutable( $end_date, new DateTimeZone( 'UTC' ) ) )->modify( '+1 day' )->format( 'Y-m-d' );
		$until     = new DateTimeImmutable( $next_date . ' 00:00', $zone );
		$starts    = exhibitio_event_wall_candidates( $start_date, '00:00', $zone );
		$ends      = exhibitio_event_wall_candidates( $next_date, '00:00', $zone );
		$start     = $starts[0] ?? $from->getTimestamp();
		$end       = $ends[0] ?? $until->getTimestamp();
	} else {
		$start = exhibitio_event_wall_timestamp( $start_date, $input['start_time'], $zone );
		$end   = exhibitio_event_wall_timestamp( $end_date, $input['end_time'], $zone );
	}
	return null !== $start && null !== $end && $end > $start ? array( $start, $end ) : null;
}

function exhibitio_event_phase( $id, $now = null ) {
	$start = exhibitio_event_meta( $id, 'start_utc' );
	$end   = exhibitio_event_meta( $id, 'end_utc' );
	if ( '' === $start || '' === $end || (int) $end <= (int) $start ) {
		return '';
	}
	$now = $now ?? time();
	return $now < (int) $start ? 'upcoming' : ( $now < (int) $end ? 'ongoing' : 'completed' );
}

function exhibitio_event_registration_url( $id ) {
	return 'scheduled' === exhibitio_event_meta( $id, 'event_status' ) &&
		'open' === exhibitio_event_meta( $id, 'registration_status' ) &&
		in_array( exhibitio_event_phase( $id ), array( 'upcoming', 'ongoing' ), true )
		? esc_url( exhibitio_event_meta( $id, 'registration_url' ), array( 'http', 'https' ) ) : '';
}

/** Keep one delimiter-wrapped ID list so reverse queries can match whole IDs. */
function exhibitio_event_related_ids( $id, $key ) {
	$value = trim( exhibitio_event_meta( $id, $key ), ',' );
	return '' === $value ? array() : array_map( 'absint', explode( ',', $value ) );
}

function exhibitio_event_fields() {
	return array(
		'subtitle' => array( __( 'Subtitle', 'exhibitio' ), 'text', 'information' ),
		'event_status' => array( __( 'Event status', 'exhibitio' ), 'select', 'information' ),
		'banner' => array( __( 'Event banner image', 'exhibitio' ), 'image', 'information' ),
		'all_day' => array( __( 'All-day event', 'exhibitio' ), 'checkbox', 'schedule' ),
		'start_date' => array( __( 'Start date', 'exhibitio' ), 'date', 'schedule' ),
		'start_time' => array( __( 'Start time', 'exhibitio' ), 'time', 'schedule' ),
		'end_date' => array( __( 'End date', 'exhibitio' ), 'date', 'schedule' ),
		'end_time' => array( __( 'End time', 'exhibitio' ), 'time', 'schedule' ),
		'location' => array( __( 'Venue or location', 'exhibitio' ), 'text', 'location' ),
		'speaker' => array( __( 'Speaker or presenter', 'exhibitio' ), 'text', 'speaker' ),
		'speaker_bio' => array( __( 'Speaker biography', 'exhibitio' ), 'textarea', 'speaker' ),
		'speaker_image' => array( __( 'Speaker image', 'exhibitio' ), 'image', 'speaker' ),
		'admission' => array( __( 'Admission type', 'exhibitio' ), 'select', 'admission' ),
		'price' => array( __( 'Admission price', 'exhibitio' ), 'text', 'admission' ),
		'currency' => array( __( 'Currency (three-letter code)', 'exhibitio' ), 'text', 'admission' ),
		'registration_status' => array( __( 'Registration status', 'exhibitio' ), 'select', 'admission' ),
		'registration_url' => array( __( 'Registration URL', 'exhibitio' ), 'url', 'admission' ),
		'exhibitions' => array( __( 'Related exhibition IDs', 'exhibitio' ), 'ids', 'related' ),
		'publications' => array( __( 'Related publication IDs', 'exhibitio' ), 'ids', 'related' ),
	);
}

function exhibitio_event_validate( $input, $id ) {
	$values = array();
	foreach ( exhibitio_event_fields() as $key => $field ) {
		if ( ! isset( $input[ $key ] ) || ! is_string( $input[ $key ] ) ) {
			return null;
		}
		$value = trim( $input[ $key ] );
		switch ( $field[1] ) {
			case 'select':
				if ( ( 'admission' !== $key || '' !== $value ) && ! isset( exhibitio_event_options( $key )[ $value ] ) ) {
					return null;
				}
				break;
			case 'image':
			case 'ids':
				$types = array( 'exhibitions' => 'exhibit', 'publications' => 'book' );
				$ids = exhibitio_exhibition_parse_ids( $value, $id, $types[ $key ] ?? 'attachment' );
				if ( null === $ids || ( 'image' === $field[1] && count( $ids ) > 1 ) ) {
					return null;
				}
				$value = 'image' === $field[1] ? (string) ( $ids[0] ?? '' ) : ( $ids ? ',' . implode( ',', $ids ) . ',' : '' );
				break;
			case 'url':
				if ( '' !== $value ) {
					$url = esc_url_raw( $value, array( 'http', 'https' ) );
					if ( ! preg_match( '~^https?://~i', $value ) || ! wp_parse_url( $url, PHP_URL_HOST ) ) {
						return null;
					}
					$value = $url;
				}
				break;
			case 'checkbox':
				if ( ! in_array( $value, array( '0', '1' ), true ) ) {
					return null;
				}
				break;
			case 'date':
			case 'time':
				break;
			case 'textarea':
				$value = sanitize_textarea_field( $value );
				break;
			default:
				if ( ! in_array( $key, array( 'price', 'currency' ), true ) ) {
					$value = sanitize_text_field( $value );
				}
		}
		$values[ $key ] = $value;
	}
	$values['currency'] = strtoupper( $values['currency'] );
	if ( ( '' !== $values['currency'] && ! preg_match( '/^[A-Z]{3}$/D', $values['currency'] ) ) ||
		( '' !== $values['price'] && ( ! preg_match( '/^\d{1,12}(?:\.\d{1,3})?$/D', $values['price'] ) || '' === $values['currency'] ) ) ) {
		return null;
	}
	if ( '1' === $values['all_day'] ) {
		$values['start_time'] = '';
		$values['end_time']   = '';
	}
	$values['start_utc'] = '';
	$values['end_utc']   = '';
	$schedule_fields = array_intersect_key( $values, array_flip( array( 'start_date', 'start_time', 'end_date', 'end_time' ) ) );
	if ( array_filter( $schedule_fields, static function ( $value ) {
		return '' !== $value;
	} ) ) {
		$schedule = exhibitio_event_schedule( $values, wp_timezone() );
		if ( null === $schedule ) {
			return null;
		}
		list( $values['start_utc'], $values['end_utc'] ) = $schedule;
	}
	return $values;
}

function exhibitio_event_editor_input( $id ) {
	$nonce = $_POST['exhibitio_event_nonce'] ?? null;
	$input = $_POST['exhibitio_event'] ?? null;
	return $id && current_user_can( 'edit_post', $id ) && is_string( $nonce ) && is_array( $input ) &&
		wp_verify_nonce( sanitize_text_field( wp_unslash( $nonce ) ), 'exhibitio_save_event' )
		? exhibitio_event_validate( wp_unslash( $input ), $id ) : null;
}

add_filter( 'wp_insert_post_data', static function ( $data, $postarr ) {
	if ( 'event' !== $data['post_type'] || ! in_array( $data['post_status'], array( 'publish', 'future' ), true ) || ! exhibitio_event_post_type() ) {
		return $data;
	}
	$id = (int) ( $postarr['ID'] ?? 0 );
	$input = exhibitio_event_editor_input( $id );
	if ( ( null === $input || '' === $input['start_utc'] ) && ( ! $id || '' === exhibitio_event_phase( $id ) ) ) {
		$data['post_status'] = 'draft';
	}
	return $data;
}, 10, 2 );

add_filter( 'rest_pre_insert_event', static function ( $post, $request ) {
	if ( exhibitio_event_post_type() && in_array( $post->post_status ?? '', array( 'publish', 'future' ), true ) &&
		'' === exhibitio_event_phase( (int) $request['id'] ) ) {
		return new WP_Error( 'exhibitio_event_incomplete', __( 'Save a valid event schedule as a draft before publishing.', 'exhibitio' ), array( 'status' => 400 ) );
	}
	return $post;
}, 10, 2 );

add_action( 'save_post_event', static function ( $id, $post ) {
	if ( ! exhibitio_event_post_type() || wp_is_post_autosave( $id ) || wp_is_post_revision( $id ) ||
		( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! isset( $_POST['exhibitio_event_nonce'] ) ) {
		return;
	}
	$values = exhibitio_event_editor_input( $id );
	if ( null === $values || ( '' === $values['start_utc'] && in_array( $post->post_status, array( 'publish', 'future' ), true ) ) ) {
		add_filter( 'redirect_post_location', static function ( $location ) {
			return add_query_arg( 'exhibitio_event_error', '1', $location );
		} );
		return;
	}
	foreach ( $values as $key => $value ) {
		update_post_meta( $id, '_exhibitio_event_' . $key, wp_slash( $value ) );
	}
}, 10, 2 );

add_action( 'wp_after_insert_post', static function ( $id, $post ) {
	if ( 'event' === $post->post_type && exhibitio_event_post_type() &&
		in_array( $post->post_status, array( 'publish', 'future' ), true ) && '' === exhibitio_event_phase( $id ) ) {
		wp_update_post( array( 'ID' => $id, 'post_status' => 'draft' ) );
	}
}, 10, 2 );
