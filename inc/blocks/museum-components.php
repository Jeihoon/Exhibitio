<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function exhibitio_museum_components() {
	return array(
		'exhibitio_exhibitions' => array(
			'type' => 'exhibit', 'heading' => __( 'Current Exhibitions', 'exhibitio' ), 'view' => 'current',
			'all' => __( 'View All Exhibitions', 'exhibitio' ), 'template' => 'template-parts/exhibition/row',
			'container' => 'exhibitio-exhibitions', 'list' => 'exhibitio-exhibition-list',
			'style' => 'exhibitio-exhibitions', 'file' => 'exhibitions.css',
			'empty' => __( 'No exhibitions to display.', 'exhibitio' ),
		),
		'exhibitio_events' => array(
			'type' => 'event', 'heading' => __( 'Upcoming Events', 'exhibitio' ), 'view' => 'upcoming',
			'all' => __( 'View All Events', 'exhibitio' ), 'template' => 'template-parts/event/row',
			'container' => 'exhibitio-events', 'list' => 'exhibitio-event-list',
			'style' => 'exhibitio-events', 'file' => 'events.css', 'taxonomy' => 'event_category',
			'empty' => __( 'No events to display.', 'exhibitio' ),
		),
		'exhibitio_publications' => array(
			'type' => 'book', 'heading' => __( 'Publications', 'exhibitio' ), 'view' => 'all',
			'all' => __( 'View All Publications', 'exhibitio' ), 'template' => 'template-parts/book/content',
			'container' => 'exhibitio-books', 'list' => 'exhibitio-publication-grid',
			'style' => 'exhibitio-books', 'file' => 'books.css', 'taxonomy' => 'publication_type',
			'empty' => __( 'No publications to display.', 'exhibitio' ),
		),
	);
}

function exhibitio_museum_component_views( $type ) {
	switch ( $type ) {
		case 'exhibit':
			return array( 'current' => __( 'Current Exhibitions', 'exhibitio' ) ) + exhibitio_exhibition_views();
		case 'event':
			return array( 'upcoming' => __( 'Upcoming and Ongoing Events', 'exhibitio' ), 'past' => __( 'Past Events', 'exhibitio' ) );
		default:
			return array( 'all' => __( 'All Publications', 'exhibitio' ) );
	}
}

function exhibitio_museum_component_limit() {
	return 12;
}

function exhibitio_museum_component_options( $input, $tag, $component ) {
	$defaults = array(
		'heading' => $component['heading'], 'intro' => '', 'count' => '3', 'view' => $component['view'],
		'filter' => '', 'selection' => 'automatic', 'ids' => '', 'show_image' => 'yes',
		'show_description' => 'yes', 'show_view_all' => 'yes', 'view_all_label' => '',
	);
	$input = shortcode_atts( $defaults, $input, $tag );
	foreach ( $defaults as $key => $value ) {
		$input[ $key ] = is_scalar( $input[ $key ] ?? null ) ? trim( (string) $input[ $key ] ) : $value;
	}
	foreach ( array( 'heading', 'view_all_label' ) as $key ) {
		$input[ $key ] = sanitize_text_field( $input[ $key ] );
	}
	$input['intro'] = sanitize_textarea_field( $input['intro'] );
	$input['count'] = ctype_digit( $input['count'] ) ? max( 1, min( exhibitio_museum_component_limit(), (int) $input['count'] ) ) : 3;
	$input['view'] = isset( exhibitio_museum_component_views( $component['type'] )[ $input['view'] ] ) ? $input['view'] : $component['view'];
	foreach ( array( 'show_image', 'show_description', 'show_view_all' ) as $key ) {
		$input[ $key ] = in_array( strtolower( $input[ $key ] ), array( 'yes', 'true', '1', 'on' ), true );
	}
	return $input;
}

function exhibitio_museum_component_ids( $input ) {
	if ( strlen( $input ) > 1000 ) {
		return array();
	}
	$ids = array();
	foreach ( array_slice( explode( ',', $input, 51 ), 0, 50 ) as $entry ) {
		$id = filter_var( trim( $entry ), FILTER_VALIDATE_INT, array( 'options' => array( 'min_range' => 1 ) ) );
		if ( false !== $id ) {
			$ids[] = $id;
		}
	}
	return array_values( array_unique( $ids ) );
}

function exhibitio_museum_component_term( $taxonomy, $filter ) {
	if ( '' === $filter ) {
		return 0;
	}
	if ( ! $taxonomy || strlen( $filter ) > 200 ) {
		return null;
	}
	$key = ctype_digit( $filter ) ? 'id' : 'slug';
	$term = get_term_by( $key, $filter, $taxonomy );
	return $term instanceof WP_Term ? (int) $term->term_id : null;
}

/** Return only bounded queries. The combined current view fills with specials first. */
function exhibitio_museum_component_posts( $component, $options, $term ) {
	$type = $component['type'];
	$args = array(
		'post_type'      => $type,
		'post_status'    => 'publish',
		'has_password'   => false,
		'posts_per_page' => $options['count'],
		'no_found_rows'  => true,
	);
	if ( 'manual' === $options['selection'] ) {
		$ids = exhibitio_museum_component_ids( $options['ids'] );
		return $ids ? ( new WP_Query( $args + array( 'post__in' => $ids, 'orderby' => 'post__in' ) ) )->posts : array();
	}
	if ( null === $term ) {
		return array();
	}
	if ( $term ) {
		$args['tax_query'] = array(
			array( 'taxonomy' => $component['taxonomy'], 'field' => 'term_id', 'terms' => array( $term ) ),
		);
	}
	if ( 'event' === $type ) {
		return ( new WP_Query( $args + exhibitio_event_listing_args( 'past' === $options['view'] ) ) )->posts;
	}
	if ( 'book' === $type ) {
		return ( new WP_Query( $args + array( 'orderby' => exhibitio_publication_archive_order() ) ) )->posts;
	}
	if ( 'current' !== $options['view'] ) {
		return ( new WP_Query( $args + exhibitio_exhibition_query_args( $options['view'] ) ) )->posts;
	}
	$special = ( new WP_Query( $args + exhibitio_exhibition_query_args( 'special' ) ) )->posts;
	$remaining = $options['count'] - count( $special );
	if ( $remaining < 1 ) {
		return $special;
	}
	$args['posts_per_page'] = $remaining;
	return array_merge( $special, ( new WP_Query( $args + exhibitio_exhibition_current_permanent_args() ) )->posts );
}

function exhibitio_museum_component_archive( $type, $options, $term ) {
	$manual = 'manual' === $options['selection'];
	if ( 'event' === $type ) {
		return exhibitio_event_archive_url( ! $manual && 'past' === $options['view'], $manual ? 0 : $term );
	}
	if ( 'exhibit' === $type ) {
		return exhibitio_exhibition_view_url( $manual ? '' : $options['view'] );
	}
	$url = get_post_type_archive_link( 'book' );
	return ! $manual && $term ? add_query_arg( 'exhibitio_publication_type', $term, $url ) : $url;
}

function exhibitio_museum_component_styles( $component ) {
	$file = 'assets/css/' . $component['file'];
	$dependencies = 'book' === $component['type'] ? array() : array( 'exhibitio-root' );
	wp_enqueue_style( $component['style'], get_theme_file_uri( $file ), $dependencies, filemtime( get_theme_file_path( $file ) ) );
	$file = 'assets/css/museum-components.css';
	wp_enqueue_style( 'exhibitio-museum-components', get_theme_file_uri( $file ), array( 'exhibitio-root' ), filemtime( get_theme_file_path( $file ) ) );
}

add_action( 'wp_enqueue_scripts', static function () {
	$page = is_singular() ? get_queried_object() : null;
	if ( ! $page instanceof WP_Post || post_password_required( $page ) ) {
		return;
	}
	foreach ( exhibitio_museum_components() as $tag => $component ) {
		if ( has_shortcode( $page->post_content, $tag ) ) {
			exhibitio_museum_component_styles( $component );
		}
	}
} );

function exhibitio_museum_component_shortcode( $input, $content, $tag ) {
	$component = exhibitio_museum_components()[ $tag ] ?? null;
	if ( ! $component ) {
		return '';
	}
	$type = $component['type'];
	if ( ( 'event' === $type && ! exhibitio_event_post_type() ) ||
		( 'exhibit' === $type && ! exhibitio_exhibition_post_type() ) || ! post_type_exists( $type ) ) {
		return '';
	}
	$options = exhibitio_museum_component_options( $input, $tag, $component );
	$term = 'manual' === $options['selection'] ? 0 : exhibitio_museum_component_term( $component['taxonomy'] ?? '', $options['filter'] );
	$posts = exhibitio_museum_component_posts( $component, $options, $term );
	exhibitio_museum_component_styles( $component );

	// Restore the caller's exact template state, including secondary and nested loops.
	$globals = array( 'post', 'id', 'authordata', 'currentday', 'currentmonth', 'page', 'pages', 'multipage', 'more', 'numpages' );
	$saved = array_intersect_key( $GLOBALS, array_flip( $globals ) );
	$heading_id = $options['heading'] ? wp_unique_id( 'exhibitio-component-heading-' ) : '';
	$archive = $options['show_view_all'] ? exhibitio_museum_component_archive( $type, $options, $term ) : '';
	$template = $component['template'];
	$row_args = array(
		'component' => true, 'grouped' => (bool) $heading_id, 'show_image' => $options['show_image'],
		'show_description' => $options['show_description'],
	);
	ob_start();
	try {
		?>
		<section class="<?php echo esc_attr( 'exhibitio-museum-component ' . $component['container'] ); ?>" <?php if ( $heading_id ) : ?>
			aria-labelledby="<?php echo esc_attr( $heading_id ); ?>"
		<?php else : ?>
			aria-label="<?php echo esc_attr( $component['heading'] ); ?>"
		<?php endif; ?>>
			<?php if ( $heading_id ) : ?><h2 id="<?php echo esc_attr( $heading_id ); ?>"><?php echo esc_html( $options['heading'] ); ?></h2><?php endif; ?>
			<?php if ( $options['intro'] ) : ?><p class="exhibitio-component-intro"><?php echo esc_html( $options['intro'] ); ?></p><?php endif; ?>
			<?php if ( $posts ) : ?>
				<div class="<?php echo esc_attr( $component['list'] ); ?>">
					<?php
					foreach ( $posts as $item ) {
						$GLOBALS['post'] = $item;
						setup_postdata( $item );
						get_template_part( $template, 'book' === $type ? 'book' : null, $row_args );
					}
					?>
				</div>
			<?php else : ?>
				<p><?php echo esc_html( $component['empty'] ); ?></p>
			<?php endif; ?>
			<?php if ( $archive ) : ?>
				<p class="exhibitio-component-view-all"><a class="exhibitio-component-button" href="<?php echo esc_url( $archive ); ?>"><?php echo esc_html( $options['view_all_label'] ?: $component['all'] ); ?></a></p>
			<?php endif; ?>
		</section>
		<?php
		$output = ob_get_contents();
	} finally {
		ob_end_clean();
		foreach ( $globals as $key ) {
			if ( array_key_exists( $key, $saved ) ) {
				$GLOBALS[ $key ] = $saved[ $key ];
			} else {
				unset( $GLOBALS[ $key ] );
			}
		}
	}
	return $output;
}

add_action( 'init', static function () {
	foreach ( array_keys( exhibitio_museum_components() ) as $tag ) {
		add_shortcode( $tag, 'exhibitio_museum_component_shortcode' );
	}
} );
