<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function exhibitio_exhibition_types() {
	return array(
		'permanent' => __( 'Permanent Exhibitions', 'exhibitio' ),
		'special'   => __( 'Special Exhibitions', 'exhibitio' ),
	);
}

function exhibitio_exhibition_admission_types() {
	return array(
		'free'      => __( 'Free', 'exhibitio' ),
		'general'   => __( 'General Admission', 'exhibitio' ),
		'separate'  => __( 'Separate Ticket Required', 'exhibitio' ),
	);
}

function exhibitio_exhibition_type( $id ) {
	$terms = get_the_terms( $id, 'exhibition_type' );
	if ( ! is_array( $terms ) || 1 !== count( $terms ) ) {
		return '';
	}
	$term = reset( $terms );
	return isset( exhibitio_exhibition_types()[ $term->slug ] ) ? $term->slug : '';
}

function exhibitio_exhibition_term_id( $slug ) {
	$types = exhibitio_exhibition_types();
	if ( ! isset( $types[ $slug ] ) ) {
		return 0;
	}
	$term = get_term_by( 'slug', $slug, 'exhibition_type' );
	if ( $term ) {
		return (int) $term->term_id;
	}
	$result = wp_insert_term( $types[ $slug ], 'exhibition_type', array( 'slug' => $slug ) );
	return is_wp_error( $result ) ? (int) $result->get_error_data( 'term_exists' ) : (int) $result['term_id'];
}

function exhibitio_exhibition_meta( $id, $key ) {
	return get_post_meta( $id, '_exhibitio_exhibition_' . $key, true );
}

/** Validate a calendar date independently of server time or daylight-saving changes. */
function exhibitio_exhibition_valid_date( $value ) {
	return is_string( $value ) && preg_match( '/^(\d{4})-(\d{2})-(\d{2})$/D', $value, $parts )
		&& checkdate( (int) $parts[2], (int) $parts[3], (int) $parts[1] );
}

function exhibitio_exhibition_schedule_valid( $type, $opening, $closing ) {
	if ( 'permanent' === $type ) {
		return '' === $opening || exhibitio_exhibition_valid_date( $opening );
	}
	return 'special' === $type && exhibitio_exhibition_valid_date( $opening )
		&& exhibitio_exhibition_valid_date( $closing ) && $closing >= $opening;
}

function exhibitio_exhibition_status( $id ) {
	$type    = exhibitio_exhibition_type( $id );
	$opening = exhibitio_exhibition_meta( $id, 'opening_date' );
	$closing = exhibitio_exhibition_meta( $id, 'closing_date' );
	if ( ! exhibitio_exhibition_schedule_valid( $type, $opening, $closing ) ) {
		return '';
	}
	$today = current_datetime()->format( 'Y-m-d' );
	if ( $opening && $today < $opening ) {
		return 'upcoming';
	}
	if ( 'permanent' === $type ) {
		return 'ongoing';
	}
	return $today <= $closing ? 'current' : 'past';
}

function exhibitio_exhibition_status_label( $status ) {
	$labels = array(
		'upcoming' => __( 'Coming Soon', 'exhibitio' ),
		'ongoing'  => __( 'Ongoing', 'exhibitio' ),
		'current'  => __( 'Now Open', 'exhibitio' ),
		'past'     => __( 'Past', 'exhibitio' ),
	);
	return $labels[ $status ] ?? '';
}

function exhibitio_exhibition_date_label( $value ) {
	if ( ! exhibitio_exhibition_valid_date( $value ) ) {
		return '';
	}
	$timezone = wp_timezone();
	$date     = new DateTimeImmutable( $value . ' 12:00:00', $timezone );
	return wp_date( get_option( 'date_format' ), $date->getTimestamp(), $timezone );
}

function exhibitio_exhibition_date_range( $id ) {
	$opening = exhibitio_exhibition_meta( $id, 'opening_date' );
	$closing = exhibitio_exhibition_meta( $id, 'closing_date' );
	$type    = exhibitio_exhibition_type( $id );
	if ( ! exhibitio_exhibition_schedule_valid( $type, $opening, $closing ) || ! $opening ) {
		return '';
	}
	$start = exhibitio_exhibition_date_label( $opening );
	if ( 'special' === $type && $closing !== $opening ) {
		/* translators: 1: opening date, 2: closing date. */
		return sprintf( __( '%1$s – %2$s', 'exhibitio' ), $start, exhibitio_exhibition_date_label( $closing ) );
	}
	return $start;
}

function exhibitio_exhibition_image_valid( $id ) {
	return $id > 0 && 'attachment' === get_post_type( $id ) && 'trash' !== get_post_status( $id ) && wp_attachment_is_image( $id );
}

/** A present but malformed ID list invalidates the entire metabox submission. */
function exhibitio_exhibition_parse_ids( $value, $self, $type ) {
	if ( '' === trim( $value ) ) {
		return array();
	}
	$parts = preg_split( '/\s*,\s*/', trim( $value ) );
	if ( count( $parts ) > 50 ) {
		return null;
	}
	$ids = array();
	foreach ( $parts as $part ) {
		$id = filter_var( $part, FILTER_VALIDATE_INT, array( 'options' => array( 'min_range' => 1 ) ) );
		if ( false === $id || $self === $id ) {
			return null;
		}
		if ( 'attachment' === $type ) {
			if ( ! exhibitio_exhibition_image_valid( $id ) ) {
				return null;
			}
		} elseif ( $type !== get_post_type( $id ) || in_array( get_post_status( $id ), array( 'trash', 'auto-draft' ), true ) ||
			( 'publish' !== get_post_status( $id ) && ! current_user_can( 'read_post', $id ) ) ) {
			return null;
		}
		$ids[] = $id;
	}
	return array_values( array_unique( $ids ) );
}

/** Validate the complete editor payload before replacing any stored values. */
function exhibitio_exhibition_validate( $input, $id ) {
	$keys = array( 'type', 'opening_date', 'closing_date', 'subtitle', 'location', 'curator', 'banner', 'gallery',
		'admission_type', 'admission_info', 'ticket_url', 'visitor_info', 'publications', 'related_exhibitions' );
	foreach ( $keys as $key ) {
		if ( ! isset( $input[ $key ] ) || ! is_string( $input[ $key ] ) ) {
			return null;
		}
	}
	$input = array_map( 'trim', array_intersect_key( $input, array_flip( $keys ) ) );
	$type  = $input['type'];
	if ( ( '' !== $type && ! isset( exhibitio_exhibition_types()[ $type ] ) ) ||
		( '' !== $input['admission_type'] && ! isset( exhibitio_exhibition_admission_types()[ $input['admission_type'] ] ) ) ) {
		return null;
	}
	if ( 'permanent' === $type ) {
		$input['closing_date'] = '';
	}
	foreach ( array( 'opening_date', 'closing_date' ) as $key ) {
		if ( $input[ $key ] && ! exhibitio_exhibition_valid_date( $input[ $key ] ) ) {
			return null;
		}
	}
	if ( $input['opening_date'] && $input['closing_date'] && $input['closing_date'] < $input['opening_date'] ) {
		return null;
	}

	foreach ( array( 'subtitle', 'location', 'curator' ) as $key ) {
		$input[ $key ] = sanitize_text_field( $input[ $key ] );
	}
	foreach ( array( 'admission_info', 'visitor_info' ) as $key ) {
		$input[ $key ] = sanitize_textarea_field( $input[ $key ] );
	}
	if ( $input['ticket_url'] ) {
		$url = esc_url_raw( $input['ticket_url'], array( 'http', 'https' ) );
		if ( ! preg_match( '~^https?://~i', $input['ticket_url'] ) || ! wp_parse_url( $url, PHP_URL_HOST ) ) {
			return null;
		}
		$input['ticket_url'] = $url;
	}

	foreach ( array( 'banner' => 'attachment', 'gallery' => 'attachment', 'publications' => 'book', 'related_exhibitions' => 'exhibit' ) as $key => $post_type ) {
		$ids = exhibitio_exhibition_parse_ids( $input[ $key ], $id, $post_type );
		if ( null === $ids || ( 'banner' === $key && count( $ids ) > 1 ) ) {
			return null;
		}
		$input[ $key ] = 'banner' === $key ? ( $ids[0] ?? '' ) : $ids;
	}
	return $input;
}

function exhibitio_exhibition_editor_input( $id ) {
	$nonce = $_POST['exhibitio_exhibition_nonce'] ?? null;
	if ( ! $id || ! current_user_can( 'edit_post', $id ) || ! is_string( $nonce ) ||
		! wp_verify_nonce( sanitize_text_field( wp_unslash( $nonce ) ), 'exhibitio_save_exhibition' ) ) {
		return null;
	}
	$input = $_POST['exhibitio_exhibition'] ?? null;
	return is_array( $input ) ? exhibitio_exhibition_validate( wp_unslash( $input ), $id ) : null;
}

function exhibitio_exhibition_can_publish( $id, $input = null ) {
	if ( is_array( $input ) ) {
		return exhibitio_exhibition_schedule_valid( $input['type'], $input['opening_date'], $input['closing_date'] );
	}
	return $id && exhibitio_exhibition_schedule_valid(
		exhibitio_exhibition_type( $id ),
		exhibitio_exhibition_meta( $id, 'opening_date' ),
		exhibitio_exhibition_meta( $id, 'closing_date' )
	);
}

add_filter( 'wp_insert_post_data', static function ( $data, $postarr ) {
	if ( 'exhibit' !== $data['post_type'] || ! in_array( $data['post_status'], array( 'publish', 'future' ), true ) ||
		! exhibitio_exhibition_post_type() ) {
		return $data;
	}
	$id = (int) ( $postarr['ID'] ?? 0 );
	if ( ! exhibitio_exhibition_can_publish( $id, exhibitio_exhibition_editor_input( $id ) ) &&
		! exhibitio_exhibition_can_publish( $id ) ) {
		$data['post_status'] = 'draft';
	}
	return $data;
}, 10, 2 );

add_filter( 'rest_pre_insert_exhibit', static function ( $post, $request ) {
	if ( ! exhibitio_exhibition_post_type() ) {
		return $post;
	}
	$status = $post->post_status ?? '';
	if ( in_array( $status, array( 'publish', 'future' ), true ) && ! exhibitio_exhibition_can_publish( (int) $request['id'] ) ) {
		return new WP_Error(
			'exhibitio_exhibition_incomplete',
			__( 'Save the exhibition as a draft with a valid type and schedule before publishing.', 'exhibitio' ),
			array( 'status' => 400 )
		);
	}
	return $post;
}, 10, 2 );

add_action( 'save_post_exhibit', static function ( $id, $post ) {
	if ( ! exhibitio_exhibition_post_type() || wp_is_post_autosave( $id ) || wp_is_post_revision( $id ) ||
		( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! isset( $_POST['exhibitio_exhibition_nonce'] ) ) {
		return;
	}
	$input = exhibitio_exhibition_editor_input( $id );
	if ( null === $input || ( in_array( $post->post_status, array( 'publish', 'future' ), true ) &&
		! exhibitio_exhibition_can_publish( $id, $input ) ) ) {
		exhibitio_exhibition_save_notice();
		return;
	}

	$term_id = '' === $input['type'] ? 0 : exhibitio_exhibition_term_id( $input['type'] );
	if ( ( $input['type'] && ! $term_id ) ||
		is_wp_error( wp_set_object_terms( $id, $term_id ? array( $term_id ) : array(), 'exhibition_type' ) ) ) {
		exhibitio_exhibition_save_notice();
		return;
	}

	unset( $input['type'] );
	foreach ( $input as $key => $value ) {
		update_post_meta( $id, '_exhibitio_exhibition_' . $key, wp_slash( $value ) );
	}
}, 10, 2 );

// Recheck after core has processed its own taxonomy and metadata inputs.
add_action( 'wp_after_insert_post', static function ( $id, $post ) {
	if ( 'exhibit' === $post->post_type && exhibitio_exhibition_post_type() &&
		in_array( $post->post_status, array( 'publish', 'future' ), true ) && ! exhibitio_exhibition_can_publish( $id ) ) {
		wp_update_post( array( 'ID' => $id, 'post_status' => 'draft' ) );
	}
}, 10, 2 );
