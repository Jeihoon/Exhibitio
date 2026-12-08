<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function exhibitio_book_fields() {
	return array(
		'subtitle'  => array( __( 'Subtitle', 'exhibitio' ), 'text' ),
		'author'    => array( __( 'Author or editor', 'exhibitio' ), 'text' ),
		'type'      => array( __( 'Literary format', 'exhibitio' ), 'select', array(
			'Novel'       => __( 'Novel', 'exhibitio' ),
			'Novella'     => __( 'Novella', 'exhibitio' ),
			'Novelette'   => __( 'Novelette', 'exhibitio' ),
			'Short Story' => __( 'Short Story', 'exhibitio' ),
			'Anthology'   => __( 'Anthology', 'exhibitio' ),
			'Other'       => __( 'Other', 'exhibitio' ),
		) ),
		'publisher' => array( __( 'Publisher', 'exhibitio' ), 'text' ),
		'release'   => array( __( 'Release date', 'exhibitio' ), 'date' ),
		'isbn'      => array( __( 'ISBN', 'exhibitio' ), 'text' ),
		'pages'     => array( __( 'Number of pages', 'exhibitio' ), 'text' ),
		'language'  => array( __( 'Publication language', 'exhibitio' ), 'text' ),
		'status'    => array( __( 'Publication status', 'exhibitio' ), 'select', array(
			'Published'         => __( 'Published', 'exhibitio' ),
			'Coming Soon'       => __( 'Coming Soon', 'exhibitio' ),
			'Currently Writing' => __( 'Currently Writing', 'exhibitio' ),
		) ),
		'price'     => array( __( 'Price', 'exhibitio' ), 'text' ),
		'currency'  => array( __( 'Currency (three-letter code)', 'exhibitio' ), 'text' ),
		'pdf'       => array( __( 'Public PDF', 'exhibitio' ), 'text' ),
	);
}

add_action( 'add_meta_boxes_book', function () {
	add_meta_box( 'exhibitio-book-details', __( 'Publication Details', 'exhibitio' ), 'exhibitio_book_box', 'book', 'normal', 'high' );
} );

add_action( 'admin_enqueue_scripts', function ( $hook ) {
	$screen = get_current_screen();
	if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) || ! $screen || 'book' !== $screen->post_type ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_script(
		'exhibitio-publication-editor',
		get_template_directory_uri() . '/assets/js/publication-editor.js',
		array( 'media-editor' ),
		filemtime( get_template_directory() . '/assets/js/publication-editor.js' ),
		true
	);
} );

function exhibitio_book_box( $post ) {
	wp_nonce_field( 'exhibitio_save_book', 'exhibitio_book_nonce' );
	$fields = exhibitio_book_fields();
	$groups = array(
		array( __( 'Publication information', 'exhibitio' ), array( 'subtitle', 'author', 'type', 'language' ) ),
		array( __( 'Publishing details', 'exhibitio' ), array( 'publisher', 'release', 'isbn', 'pages' ) ),
		array( __( 'Availability', 'exhibitio' ), array( 'status', 'price', 'currency' ) ),
	);
	foreach ( $groups as list( $heading, $keys ) ) :
		?>
		<h3><?php echo esc_html( $heading ); ?></h3>
		<?php foreach ( $keys as $key ) :
			$field = $fields[ $key ];
			$value = get_post_meta( $post->ID, '_book_' . $key, true );
			if ( 'release' === $key && $value && ! exhibitio_publication_release_date( $value ) ) {
				$field[1] = 'text';
			}
			?>
			<p>
				<label for="book_<?php echo esc_attr( $key ); ?>"><strong><?php echo esc_html( $field[0] ); ?></strong></label><br>
				<?php if ( 'select' === $field[1] ) : ?>
					<select id="book_<?php echo esc_attr( $key ); ?>" name="book_details[<?php echo esc_attr( $key ); ?>]">
						<option value=""><?php esc_html_e( 'Select', 'exhibitio' ); ?></option>
						<?php
						$options = $field[2];
						if ( is_string( $value ) && '' !== $value && ! isset( $options[ $value ] ) ) {
							$options[ $value ] = $value;
						}
						foreach ( $options as $stored => $label ) :
							?>
							<option value="<?php echo esc_attr( $stored ); ?>" <?php selected( $value, $stored ); ?>><?php echo esc_html( $label ); ?></option>
						<?php endforeach; ?>
					</select>
				<?php else : ?>
					<input class="widefat" id="book_<?php echo esc_attr( $key ); ?>" type="<?php echo esc_attr( $field[1] ); ?>" name="book_details[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( is_scalar( $value ) ? $value : '' ); ?>">
				<?php endif; ?>
			</p>
		<?php endforeach; ?>
	<?php endforeach; ?>
	<h3><?php esc_html_e( 'Purchase links', 'exhibitio' ); ?></h3>
	<p><?php esc_html_e( 'Add retailer names and direct URLs. Leave unused rows empty.', 'exhibitio' ); ?></p>
	<?php
	$links = get_post_meta( $post->ID, '_book_links', true );
	$links = is_array( $links ) ? $links : array();
	?>
	<div id="book-link-rows">
		<?php foreach ( $links as $link ) { exhibitio_book_link_row( is_array( $link ) ? $link : array() ); } ?>
	</div>
	<button type="button" class="button" id="book-add-link"><?php esc_html_e( 'Add Purchase Link', 'exhibitio' ); ?></button>
	<template id="book-link-template"><?php exhibitio_book_link_row( array() ); ?></template>
	<h3><?php esc_html_e( 'Digital downloads', 'exhibitio' ); ?></h3>
	<?php $pdf = get_post_meta( $post->ID, '_book_pdf', true ); ?>
	<p><?php esc_html_e( 'The selected PDF will be available as a public download.', 'exhibitio' ); ?></p>
	<input type="hidden" id="book-pdf" name="book_details[pdf]" value="<?php echo esc_attr( $pdf ); ?>">
	<p id="book-pdf-selection" role="status"><?php echo esc_html( $pdf ? get_the_title( (int) $pdf ) : '' ); ?></p>
	<button type="button" class="button" id="book-select-pdf" data-title="<?php esc_attr_e( 'Select a publication PDF', 'exhibitio' ); ?>" data-select="<?php esc_attr_e( 'Use this PDF', 'exhibitio' ); ?>"><?php esc_html_e( 'Select PDF', 'exhibitio' ); ?></button>
	<button type="button" class="button" id="book-remove-pdf" <?php echo $pdf ? '' : 'hidden'; ?>><?php esc_html_e( 'Remove PDF', 'exhibitio' ); ?></button>
	<input type="hidden" id="book-link-count" name="book_link_count" value="<?php echo esc_attr( count( $links ) ); ?>">
	<?php
}

function exhibitio_book_link_row( $link ) {
	?>
	<div class="book-link-row" style="display:flex;gap:8px;margin:10px 0;flex-wrap:wrap">
		<input type="text" aria-label="<?php esc_attr_e( 'Retailer label', 'exhibitio' ); ?>" name="book_link_label[]" value="<?php echo esc_attr( $link['label'] ?? '' ); ?>" style="flex:1;min-width:120px">
		<input type="url" aria-label="<?php esc_attr_e( 'Destination URL', 'exhibitio' ); ?>" name="book_link_url[]" value="<?php echo esc_attr( $link['url'] ?? '' ); ?>" style="flex:2;min-width:180px">
		<button type="button" class="button book-remove"><?php esc_html_e( 'Remove link', 'exhibitio' ); ?></button>
	</div>
	<?php
}

add_filter( 'manage_book_posts_columns', function ( $columns ) {
	$columns['exhibitio_publication_author']  = __( 'Author or Editor', 'exhibitio' );
	$columns['exhibitio_publication_release'] = __( 'Release Date', 'exhibitio' );
	return $columns;
} );

add_action( 'manage_book_posts_custom_column', function ( $column, $id ) {
	if ( 'exhibitio_publication_author' === $column ) {
		echo esc_html( get_post_meta( $id, '_book_author', true ) );
	} elseif ( 'exhibitio_publication_release' === $column ) {
		echo esc_html( exhibitio_publication_release_date( get_post_meta( $id, '_book_release', true ) ) );
	}
}, 10, 2 );

function exhibitio_publication_save_error() {
	add_filter( 'redirect_post_location', static function ( $location ) {
		return add_query_arg( 'exhibitio_publication_error', '1', $location );
	} );
}

add_action( 'admin_notices', function () {
	$screen = get_current_screen();
	if ( $screen && 'book' === $screen->post_type && '1' === ( $_GET['exhibitio_publication_error'] ?? '' ) ) {
		echo '<div class="notice notice-error"><p>' . esc_html__( 'Publication details were kept as previously saved. Check the field values, currency when pricing is supplied, PDF selection, and each retailer link.', 'exhibitio' ) . '</p></div>';
	}
} );

add_action(
	'save_post_book',
	function ( $id ) {
		if (
			! isset( $_POST['exhibitio_book_nonce'] ) ||
			! is_string( $_POST['exhibitio_book_nonce'] ) ||
			! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['exhibitio_book_nonce'] ) ), 'exhibitio_save_book' ) ||
			wp_is_post_autosave( $id ) ||
			wp_is_post_revision( $id ) ||
			! current_user_can( 'edit_post', $id )
		) {
			return;
		}

		$updates = array();
		if ( array_key_exists( 'book_details', $_POST ) ) {
			if ( ! is_array( $_POST['book_details'] ) ) {
				exhibitio_publication_save_error();
				return;
			}
			$updates = exhibitio_publication_detail_updates( wp_unslash( $_POST['book_details'] ), $id );
			if ( null === $updates ) {
				exhibitio_publication_save_error();
				return;
			}
		}

		// The count follows both link inputs and distinguishes an intentional clear.
		$count  = $_POST['book_link_count'] ?? null;
		$labels = array_key_exists( 'book_link_label', $_POST ) ? $_POST['book_link_label'] : array();
		$urls   = array_key_exists( 'book_link_url', $_POST ) ? $_POST['book_link_url'] : array();
		if (
			! is_string( $count ) ||
			! is_array( $labels ) ||
			! is_array( $urls ) ||
			(string) count( $labels ) !== $count ||
			array_keys( $labels ) !== array_keys( $urls )
		) {
			exhibitio_publication_save_error();
			return;
		}

		$labels = wp_unslash( $labels );
		$urls   = wp_unslash( $urls );
		$links  = array();
		foreach ( $labels as $index => $raw_label ) {
			if ( ! is_int( $index ) || $index < 0 || ! is_string( $raw_label ) || ! is_string( $urls[ $index ] ) ) {
				exhibitio_publication_save_error();
				return;
			}

			$raw_url = trim( $urls[ $index ] );
			if ( '' === trim( $raw_label ) && '' === $raw_url ) {
				continue;
			}

			$label = sanitize_text_field( $raw_label );
			$url   = esc_url_raw( $raw_url, array( 'http', 'https' ) );
			if ( '' === $label || '' === $url ||
				! in_array( wp_parse_url( $url, PHP_URL_SCHEME ), array( 'http', 'https' ), true ) ||
				! wp_parse_url( $url, PHP_URL_HOST ) ) {
				exhibitio_publication_save_error();
				return;
			}

			$links[] = array(
				'label' => $label,
				'url'   => $url,
			);
		}

		foreach ( $updates as $key => $value ) {
			if ( get_post_meta( $id, $key, true ) !== $value &&
				( '' !== $value || metadata_exists( 'post', $id, $key ) ) ) {
				update_post_meta( $id, $key, wp_slash( $value ) );
			}
		}

		$stored_links = get_post_meta( $id, '_book_links', true );
		if ( $stored_links !== $links && ( array() !== $links || metadata_exists( 'post', $id, '_book_links' ) ) ) {
			update_post_meta( $id, '_book_links', wp_slash( $links ) );
		}
	}
);
