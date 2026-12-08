<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Check the attachment and its stored file extension. Downloads are public.
 */
function exhibitio_publication_pdf_url( $id ) {
	if ( ! $id || 'attachment' !== get_post_type( $id ) || 'application/pdf' !== get_post_mime_type( $id ) || 'trash' === get_post_status( $id ) ) {
		return '';
	}
	$file = get_attached_file( $id );
	$url  = wp_get_attachment_url( $id );
	return $file && 'pdf' === strtolower( pathinfo( $file, PATHINFO_EXTENSION ) ) && $url
		? esc_url_raw( $url, array( 'http', 'https' ) )
		: '';
}

function exhibitio_publication_release_date( $value ) {
	if ( ! is_string( $value ) || ! preg_match( '/^(\d{4})-(\d{2})-(\d{2})$/D', $value, $date ) ||
		! checkdate( (int) $date[2], (int) $date[3], (int) $date[1] ) ) {
		return '';
	}
	$timezone = new DateTimeZone( 'UTC' );
	$release  = new DateTimeImmutable( $value, $timezone );
	return wp_date( get_option( 'date_format' ), $release->getTimestamp(), $timezone );
}

function exhibitio_publication_detail_updates( $input, $id ) {
	$updates = array();
	foreach ( exhibitio_book_fields() as $key => $field ) {
		if ( ! array_key_exists( $key, $input ) ) {
			continue;
		}
		$value = $input[ $key ];
		if ( ! is_string( $value ) ) {
			return null;
		}

		// Keep unchanged stored values even if they predate today's validation.
		if ( get_post_meta( $id, '_book_' . $key, true ) === $value ) {
			continue;
		}
		if ( 'select' === $field[1] && '' !== $value && ! array_key_exists( $value, $field[2] ) ) {
			return null;
		}

		$value = trim( $value );
		if ( '' !== $value ) {
			switch ( $key ) {
				case 'release':
					if ( '' === exhibitio_publication_release_date( $value ) ) {
						return null;
					}
					break;
				case 'isbn':
					$isbn = strtoupper( str_replace( array( ' ', '-' ), '', $value ) );
					if ( ! preg_match( '/^(?:[0-9]{9}[0-9X]|[0-9]{13})$/D', $isbn ) ) {
						return null;
					}
					$sum = 0;
					$length = strlen( $isbn );
					for ( $index = 0; $index < $length; ++$index ) {
						$digit = 'X' === $isbn[ $index ] ? 10 : (int) $isbn[ $index ];
						$sum += $digit * ( 10 === $length ? 10 - $index : ( $index % 2 ? 3 : 1 ) );
					}
					if ( 0 !== $sum % ( 10 === $length ? 11 : 10 ) ) {
						return null;
					}
					break;
				case 'pages':
				case 'pdf':
					$number = filter_var( $value, FILTER_VALIDATE_INT, array( 'options' => array( 'min_range' => 1 ) ) );
					if ( false === $number || ( 'pdf' === $key && ! exhibitio_publication_pdf_url( $number ) ) ) {
						return null;
					}
					break;
				case 'price':
					if ( ! preg_match( '/^\d{1,12}(?:\.\d{1,3})?$/D', $value ) ) {
						return null;
					}
					break;
				case 'currency':
					$value = strtoupper( $value );
					if ( ! preg_match( '/^[A-Z]{3}$/D', $value ) ) {
						return null;
					}
					break;
			}
		}
		$updates[ '_book_' . $key ] = sanitize_text_field( $value );
	}

	if ( array_key_exists( '_book_price', $updates ) || array_key_exists( '_book_currency', $updates ) ) {
		$price    = $updates['_book_price'] ?? get_post_meta( $id, '_book_price', true );
		$currency = $updates['_book_currency'] ?? get_post_meta( $id, '_book_currency', true );
		if ( '' !== $price && ! preg_match( '/^[A-Z]{3}$/D', $currency ) ) {
			return null;
		}
	}

	return $updates;
}
