<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function exhibitio_exhibition_save_notice() {
	add_filter( 'redirect_post_location', static function ( $location ) {
		return add_query_arg( 'exhibitio_exhibition_error', '1', $location );
	} );
}

add_action( 'admin_notices', static function () {
	$screen = get_current_screen();
	if ( exhibitio_exhibition_post_type() && $screen && 'exhibit' === $screen->post_type &&
		'1' === ( $_GET['exhibitio_exhibition_error'] ?? '' ) ) {
		echo '<div class="notice notice-error"><p>' . esc_html__( 'Exhibition details were kept as previously saved. Check the type, dates, ticket URL, images, and related content IDs.', 'exhibitio' ) . '</p></div>';
	}
} );

add_action( 'add_meta_boxes_exhibit', static function () {
	if ( exhibitio_exhibition_post_type() ) {
		add_meta_box( 'exhibitio-exhibition-details', __( 'Exhibition Details', 'exhibitio' ), 'exhibitio_exhibition_details_box', 'exhibit', 'normal', 'high' );
	}
} );

add_action( 'admin_enqueue_scripts', static function ( $hook ) {
	$screen = get_current_screen();
	if ( ! exhibitio_exhibition_post_type() || ! $screen || 'exhibit' !== $screen->post_type ||
		! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_script(
		'exhibitio-exhibition-editor',
		get_theme_file_uri( 'assets/js/exhibition-editor.js' ),
		array( 'media-editor', 'wp-api-fetch', 'wp-i18n' ),
		filemtime( get_theme_file_path( 'assets/js/exhibition-editor.js' ) ),
		true
	);
	wp_set_script_translations( 'exhibitio-exhibition-editor', 'exhibitio' );
} );

function exhibitio_exhibition_admin_field( $id, $key, $label, $control = 'text', $options = array(), $help = '' ) {
	$value = 'type' === $key ? exhibitio_exhibition_type( $id ) : exhibitio_exhibition_meta( $id, $key );
	$value = is_array( $value ) ? implode( ', ', $value ) : $value;
	$field = 'exhibitio-exhibition-' . $key;
	$name  = 'exhibitio_exhibition[' . $key . ']';
	?>
	<div class="exhibitio-exhibition-editor-field" id="<?php echo esc_attr( $field . '-field' ); ?>">
		<p>
			<label for="<?php echo esc_attr( $field ); ?>"><strong><?php echo esc_html( $label ); ?></strong></label><br>
			<?php if ( 'select' === $control ) : ?>
				<select id="<?php echo esc_attr( $field ); ?>" name="<?php echo esc_attr( $name ); ?>">
					<option value=""><?php esc_html_e( 'Select', 'exhibitio' ); ?></option>
					<?php foreach ( $options as $option => $text ) : ?>
						<option value="<?php echo esc_attr( $option ); ?>" <?php selected( $option, $value ); ?>><?php echo esc_html( $text ); ?></option>
					<?php endforeach; ?>
				</select>
			<?php elseif ( 'textarea' === $control ) : ?>
				<textarea class="widefat" rows="3" id="<?php echo esc_attr( $field ); ?>" name="<?php echo esc_attr( $name ); ?>"><?php echo esc_textarea( $value ); ?></textarea>
			<?php else : ?>
				<input class="widefat" type="<?php echo esc_attr( $control ); ?>" id="<?php echo esc_attr( $field ); ?>" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $value ); ?>" <?php if ( $help ) : ?>aria-describedby="<?php echo esc_attr( $field . '-help' ); ?>"<?php endif; ?>>
			<?php endif; ?>
			<?php if ( $help ) : ?>
				<span class="description" id="<?php echo esc_attr( $field . '-help' ); ?>"><?php echo esc_html( $help ); ?></span>
			<?php endif; ?>
		</p>
	</div>
	<?php
}

function exhibitio_exhibition_details_box( $post ) {
	$id = $post->ID;
	wp_nonce_field( 'exhibitio_save_exhibition', 'exhibitio_exhibition_nonce' );
	?>
	<h3><?php esc_html_e( 'Exhibition classification', 'exhibitio' ); ?></h3>
	<p><?php esc_html_e( 'In the block editor, save the type and schedule with Save draft before publishing a new exhibition.', 'exhibitio' ); ?></p>
	<?php exhibitio_exhibition_admin_field( $id, 'type', __( 'Exhibition type', 'exhibitio' ), 'select', exhibitio_exhibition_types() ); ?>

	<h3><?php esc_html_e( 'Exhibition schedule', 'exhibitio' ); ?></h3>
	<p><?php esc_html_e( 'Special exhibitions require both dates. Permanent exhibitions can open on a specified date and have no closing date.', 'exhibitio' ); ?></p>
	<?php
	exhibitio_exhibition_admin_field( $id, 'opening_date', __( 'Opening date', 'exhibitio' ), 'date' );
	exhibitio_exhibition_admin_field( $id, 'closing_date', __( 'Closing date', 'exhibitio' ), 'date' );
	?>
	<h3><?php esc_html_e( 'Exhibition information', 'exhibitio' ); ?></h3>
	<?php
	exhibitio_exhibition_admin_field( $id, 'subtitle', __( 'Subtitle', 'exhibitio' ) );
	exhibitio_exhibition_admin_field( $id, 'location', __( 'Gallery or location', 'exhibitio' ) );
	exhibitio_exhibition_admin_field( $id, 'curator', __( 'Curator', 'exhibitio' ) );
	?>
	<h3><?php esc_html_e( 'Images and gallery', 'exhibitio' ); ?></h3>
	<p><?php esc_html_e( 'Set the featured image in the editor sidebar. Use the Media Library to edit each image’s alternative text and caption.', 'exhibitio' ); ?></p>
	<?php
	exhibitio_exhibition_admin_field( $id, 'banner', __( 'Banner attachment ID', 'exhibitio' ), 'text' );
	exhibitio_exhibition_admin_field( $id, 'gallery', __( 'Gallery attachment IDs', 'exhibitio' ), 'text', array(), __( 'Separate up to 50 IDs with commas in display order.', 'exhibitio' ) );
	?>
	<p>
		<button hidden type="button" class="button" id="exhibitio-exhibition-choose-banner"><?php esc_html_e( 'Choose banner', 'exhibitio' ); ?></button>
		<button hidden type="button" class="button" id="exhibitio-exhibition-choose-gallery"><?php esc_html_e( 'Add gallery images', 'exhibitio' ); ?></button>
	</p>
	<h3><?php esc_html_e( 'Admission and tickets', 'exhibitio' ); ?></h3>
	<?php
	exhibitio_exhibition_admin_field( $id, 'admission_type', __( 'Admission type', 'exhibitio' ), 'select', exhibitio_exhibition_admission_types() );
	exhibitio_exhibition_admin_field( $id, 'admission_info', __( 'Admission information', 'exhibitio' ), 'textarea' );
	exhibitio_exhibition_admin_field( $id, 'ticket_url', __( 'Ticket or reservation URL', 'exhibitio' ), 'url' );
	exhibitio_exhibition_admin_field( $id, 'visitor_info', __( 'Visitor information', 'exhibitio' ), 'textarea' );
	?>
	<h3><?php esc_html_e( 'Related content', 'exhibitio' ); ?></h3>
	<?php
	exhibitio_exhibition_admin_field( $id, 'publications', __( 'Related publication IDs', 'exhibitio' ), 'text', array(), __( 'Separate up to 50 IDs with commas.', 'exhibitio' ) );
	exhibitio_exhibition_admin_field( $id, 'related_exhibitions', __( 'Related exhibition IDs', 'exhibitio' ), 'text', array(), __( 'Separate up to 50 IDs with commas.', 'exhibitio' ) );
	?>
	<div id="exhibitio-exhibition-relationship" data-post-id="<?php echo esc_attr( $id ); ?>" hidden>
		<p>
			<label for="exhibitio-exhibition-related-type"><?php esc_html_e( 'Find related content', 'exhibitio' ); ?></label>
			<select id="exhibitio-exhibition-related-type">
				<option value="book"><?php esc_html_e( 'Publications', 'exhibitio' ); ?></option>
				<option value="exhibit"><?php esc_html_e( 'Exhibitions', 'exhibitio' ); ?></option>
			</select>
		</p>
		<p>
			<label for="exhibitio-exhibition-related-search"><?php esc_html_e( 'Search titles', 'exhibitio' ); ?></label>
			<input type="search" id="exhibitio-exhibition-related-search">
			<button type="button" class="button" id="exhibitio-exhibition-search-button"><?php esc_html_e( 'Search', 'exhibitio' ); ?></button>
		</p>
		<p hidden id="exhibitio-exhibition-search-controls">
			<label for="exhibitio-exhibition-search-results"><?php esc_html_e( 'Search results', 'exhibitio' ); ?></label>
			<select id="exhibitio-exhibition-search-results"></select>
			<button type="button" class="button" id="exhibitio-exhibition-add-related"><?php esc_html_e( 'Add related item', 'exhibitio' ); ?></button>
		</p>
		<p id="exhibitio-exhibition-editor-status" role="status"></p>
	</div>
	<?php
}

add_filter( 'manage_exhibit_posts_columns', static function ( $columns ) {
	if ( ! exhibitio_exhibition_post_type() ) {
		return $columns;
	}
	return $columns + array(
		'exhibitio_exhibition_cover'   => __( 'Featured Image', 'exhibitio' ),
		'exhibitio_exhibition_type'    => __( 'Exhibition Type', 'exhibitio' ),
		'exhibitio_exhibition_open'    => __( 'Opening Date', 'exhibitio' ),
		'exhibitio_exhibition_close'   => __( 'Closing Date', 'exhibitio' ),
		'exhibitio_exhibition_status'  => __( 'Exhibition Status', 'exhibitio' ),
		'exhibitio_exhibition_gallery' => __( 'Location', 'exhibitio' ),
	);
} );

add_action( 'manage_exhibit_posts_custom_column', static function ( $column, $id ) {
	if ( ! exhibitio_exhibition_post_type() ) {
		return;
	}
	switch ( $column ) {
		case 'exhibitio_exhibition_cover':
			echo get_the_post_thumbnail( $id, array( 64, 64 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WordPress image markup.
			break;
		case 'exhibitio_exhibition_type':
			echo esc_html( exhibitio_exhibition_types()[ exhibitio_exhibition_type( $id ) ] ?? '' );
			break;
		case 'exhibitio_exhibition_open':
			echo esc_html( exhibitio_exhibition_date_label( exhibitio_exhibition_meta( $id, 'opening_date' ) ) );
			break;
		case 'exhibitio_exhibition_close':
			echo esc_html( exhibitio_exhibition_date_label( exhibitio_exhibition_meta( $id, 'closing_date' ) ) );
			break;
		case 'exhibitio_exhibition_status':
			echo esc_html( exhibitio_exhibition_status_label( exhibitio_exhibition_status( $id ) ) );
			break;
		case 'exhibitio_exhibition_gallery':
			echo esc_html( exhibitio_exhibition_meta( $id, 'location' ) );
			break;
	}
}, 10, 2 );

add_action( 'restrict_manage_posts', static function ( $type, $where ) {
	if ( 'exhibit' !== $type || 'top' !== $where || ! exhibitio_exhibition_post_type() ) {
		return;
	}
	$selected = exhibitio_exhibition_admin_filter();
	?>
	<label class="screen-reader-text" for="exhibitio-exhibition-admin-type"><?php esc_html_e( 'Filter by exhibition type', 'exhibitio' ); ?></label>
	<select name="exhibitio_exhibition_type" id="exhibitio-exhibition-admin-type">
		<option value=""><?php esc_html_e( 'All exhibition types', 'exhibitio' ); ?></option>
		<?php foreach ( exhibitio_exhibition_types() as $slug => $label ) : ?>
			<option value="<?php echo esc_attr( $slug ); ?>" <?php selected( $selected, $slug ); ?>><?php echo esc_html( $label ); ?></option>
		<?php endforeach; ?>
	</select>
	<?php
}, 10, 2 );

function exhibitio_exhibition_admin_filter() {
	$type = $_GET['exhibitio_exhibition_type'] ?? '';
	return is_string( $type ) && isset( exhibitio_exhibition_types()[ $type ] ) ? $type : '';
}

add_action( 'pre_get_posts', static function ( $query ) {
	if ( ! is_admin() || ! $query->is_main_query() || 'exhibit' !== $query->get( 'post_type' ) || ! exhibitio_exhibition_post_type() ) {
		return;
	}
	$type = exhibitio_exhibition_admin_filter();
	if ( $type ) {
		$tax_query   = (array) $query->get( 'tax_query' );
		$tax_query[] = array( 'taxonomy' => 'exhibition_type', 'field' => 'slug', 'terms' => $type );
		$query->set( 'tax_query', $tax_query );
	}
} );
