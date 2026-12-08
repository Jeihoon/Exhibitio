<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'add_meta_boxes_event', static function () {
	if ( exhibitio_event_post_type() ) {
		add_meta_box( 'exhibitio-event-details', __( 'Event Details', 'exhibitio' ), 'exhibitio_event_details_box', 'event', 'normal', 'high' );
	}
} );

add_action( 'admin_enqueue_scripts', static function ( $hook ) {
	$screen = get_current_screen();
	if ( exhibitio_event_post_type() && $screen && 'event' === $screen->post_type && in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		wp_enqueue_media();
		wp_enqueue_script( 'exhibitio-event-editor', get_theme_file_uri( 'assets/js/event-editor.js' ), array( 'media-editor', 'wp-i18n' ), filemtime( get_theme_file_path( 'assets/js/event-editor.js' ) ), true );
		wp_set_script_translations( 'exhibitio-event-editor', 'exhibitio' );
	}
} );

add_action( 'admin_notices', static function () {
	$screen = get_current_screen();
	if ( exhibitio_event_post_type() && $screen && 'event' === $screen->post_type && '1' === ( $_GET['exhibitio_event_error'] ?? '' ) ) {
		echo '<div class="notice notice-error"><p>' . esc_html__( 'Event details were kept as previously saved. Check the complete schedule, daylight-saving time, admission price and currency, registration link, images, and related IDs.', 'exhibitio' ) . '</p></div>';
	}
} );

function exhibitio_event_details_box( $post ) {
	$id = $post->ID;
	wp_nonce_field( 'exhibitio_save_event', 'exhibitio_event_nonce' );
	$sections = array(
		'information' => __( 'Event information', 'exhibitio' ),
		'schedule'    => __( 'Date and time', 'exhibitio' ),
		'location'    => __( 'Location', 'exhibitio' ),
		'speaker'     => __( 'Speaker information', 'exhibitio' ),
		'admission'   => __( 'Admission and registration', 'exhibitio' ),
		'related'     => __( 'Related content', 'exhibitio' ),
	);
	foreach ( $sections as $group => $heading ) :
		?>
		<h3><?php echo esc_html( $heading ); ?></h3>
		<?php if ( 'schedule' === $group ) : ?>
			<p><?php
				/* translators: %s: WordPress site timezone. */
				printf( esc_html__( 'Times use the site timezone (%s). Choose an unambiguous time during daylight-saving transitions. In the block editor, save the schedule as a draft before publishing.', 'exhibitio' ), esc_html( wp_timezone_string() ) );
			?></p>
		<?php elseif ( 'related' === $group ) : ?>
			<p><?php esc_html_e( 'Enter post IDs separated by commas, in display order.', 'exhibitio' ); ?></p>
		<?php endif; ?>
		<?php
		foreach ( exhibitio_event_fields() as $key => list( $label, $control, $section ) ) {
			if ( $section === $group ) {
				exhibitio_event_admin_field( $id, $key, $label, $control );
			}
		}
	endforeach;
}

function exhibitio_event_admin_field( $id, $key, $label, $control ) {
	$value = exhibitio_event_meta( $id, $key );
	$field = 'exhibitio-event-' . $key;
	$name  = 'exhibitio_event[' . $key . ']';
	?>
	<p id="<?php echo esc_attr( $field . '-field' ); ?>">
		<?php if ( 'checkbox' === $control ) : ?>
			<input type="hidden" name="<?php echo esc_attr( $name ); ?>" value="0">
			<label for="<?php echo esc_attr( $field ); ?>">
				<input type="checkbox" id="<?php echo esc_attr( $field ); ?>" name="<?php echo esc_attr( $name ); ?>" value="1" <?php checked( '1', $value ); ?>>
				<?php echo esc_html( $label ); ?>
			</label>
		<?php else : ?>
			<label for="<?php echo esc_attr( $field ); ?>"><strong><?php echo esc_html( $label ); ?></strong></label><br>
			<?php if ( 'select' === $control ) : ?>
				<?php $value = $value ?: ( array( 'event_status' => 'scheduled', 'registration_status' => 'none' )[ $key ] ?? '' ); ?>
				<select id="<?php echo esc_attr( $field ); ?>" name="<?php echo esc_attr( $name ); ?>">
					<?php if ( 'admission' === $key ) : ?><option value=""><?php esc_html_e( 'Select', 'exhibitio' ); ?></option><?php endif; ?>
					<?php foreach ( exhibitio_event_options( $key ) as $option => $text ) : ?>
						<option value="<?php echo esc_attr( $option ); ?>" <?php selected( $option, $value ); ?>><?php echo esc_html( $text ); ?></option>
					<?php endforeach; ?>
				</select>
			<?php elseif ( 'textarea' === $control ) : ?>
				<textarea class="widefat" rows="4" id="<?php echo esc_attr( $field ); ?>" name="<?php echo esc_attr( $name ); ?>"><?php echo esc_textarea( $value ); ?></textarea>
			<?php else : ?>
				<?php
				$type = in_array( $control, array( 'image', 'ids' ), true ) ? 'text' : $control;
				$value = 'ids' === $control ? implode( ', ', exhibitio_event_related_ids( $id, $key ) ) : $value;
				?>
				<input class="widefat" type="<?php echo esc_attr( $type ); ?>" id="<?php echo esc_attr( $field ); ?>" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $value ); ?>">
				<?php if ( 'image' === $control ) : ?>
					<button hidden type="button" class="button" data-event-image="<?php echo esc_attr( $field ); ?>"><?php esc_html_e( 'Choose image', 'exhibitio' ); ?></button>
					<span id="<?php echo esc_attr( $field . '-selection' ); ?>" role="status"><?php echo esc_html( $value ? get_the_title( (int) $value ) : '' ); ?></span>
				<?php endif; ?>
			<?php endif; ?>
		<?php endif; ?>
	</p>
	<?php
}

add_filter( 'manage_event_posts_columns', static function ( $columns ) {
	if ( ! exhibitio_event_post_type() ) {
		return $columns;
	}
	return $columns + array(
		'exhibitio_event_image'        => __( 'Featured Image', 'exhibitio' ),
		'exhibitio_event_start_date'   => __( 'Start Date', 'exhibitio' ),
		'exhibitio_event_end_date'     => __( 'End Date', 'exhibitio' ),
		'exhibitio_event_location'     => __( 'Location', 'exhibitio' ),
		'exhibitio_event_state'        => __( 'Event Status', 'exhibitio' ),
		'exhibitio_event_registration' => __( 'Registration Status', 'exhibitio' ),
	);
} );

add_action( 'manage_event_posts_custom_column', static function ( $column, $id ) {
	if ( ! exhibitio_event_post_type() ) {
		return;
	}
	switch ( $column ) {
		case 'exhibitio_event_image':
			echo get_the_post_thumbnail( $id, array( 64, 64 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WordPress image markup.
			break;
		case 'exhibitio_event_start_date':
		case 'exhibitio_event_end_date':
			$key = 'exhibitio_event_start_date' === $column ? 'start' : 'end';
			$date = exhibitio_event_meta( $id, $key . '_date' );
			$utc  = exhibitio_event_meta( $id, $key . '_utc' );
			echo esc_html( '1' === exhibitio_event_meta( $id, 'all_day' ) ? exhibitio_exhibition_date_label( $date ) :
				( '' !== $utc ? wp_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), (int) $utc ) : '' ) );
			break;
		case 'exhibitio_event_location':
			echo esc_html( exhibitio_event_meta( $id, 'location' ) );
			break;
		case 'exhibitio_event_state':
			echo esc_html( exhibitio_event_label( $id, 'event_status' ) );
			break;
		case 'exhibitio_event_registration':
			echo esc_html( exhibitio_event_label( $id, 'registration_status' ) );
			break;
	}
}, 10, 2 );

add_action( 'restrict_manage_posts', static function ( $type, $which ) {
	if ( 'event' === $type && 'top' === $which && exhibitio_event_post_type() ) {
		?>
		<label class="screen-reader-text" for="exhibitio-event-admin-category"><?php esc_html_e( 'Filter by event category', 'exhibitio' ); ?></label>
		<?php
		wp_dropdown_categories( array(
			'taxonomy'        => 'event_category',
			'show_option_all' => __( 'All event categories', 'exhibitio' ),
			'name'            => 'exhibitio_event_category',
			'id'              => 'exhibitio-event-admin-category',
			'hide_empty'      => false,
			'selected'        => exhibitio_event_category_id( $_GET['exhibitio_event_category'] ?? '' ),
		) );
	}
}, 10, 2 );
