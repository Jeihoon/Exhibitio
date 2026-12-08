<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function exhibitio_museum_wpbakery_post_option( $post, $type ) {
	if ( ! $post instanceof WP_Post || $type !== $post->post_type || 'publish' !== $post->post_status || '' !== $post->post_password ) {
		return false;
	}
	return array( 'value' => (string) $post->ID, 'label' => wp_strip_all_tags( get_the_title( $post ) ) );
}

function exhibitio_museum_wpbakery_fields( $component ) {
	$counts = array();
	foreach ( range( 1, exhibitio_museum_component_limit() ) as $count ) {
		$counts[ $count ] = (string) $count;
	}
	$fields = array(
		array( 'type' => 'textfield', 'heading' => __( 'Section heading', 'exhibitio' ), 'param_name' => 'heading', 'value' => $component['heading'], 'admin_label' => true, 'save_always' => true ),
		array( 'type' => 'textarea', 'heading' => __( 'Introductory text', 'exhibitio' ), 'param_name' => 'intro', 'description' => __( 'Optional plain text displayed before the list.', 'exhibitio' ) ),
		array( 'type' => 'dropdown', 'heading' => __( 'Number of items', 'exhibitio' ), 'param_name' => 'count', 'value' => $counts, 'std' => '3' ),
		array(
			'type' => 'dropdown', 'heading' => __( 'Content selection', 'exhibitio' ), 'param_name' => 'selection',
			'value' => array( __( 'Automatic', 'exhibitio' ) => 'automatic', __( 'Manual', 'exhibitio' ) => 'manual' ),
		),
		array(
			'type' => 'autocomplete', 'heading' => __( 'Selected records', 'exhibitio' ), 'param_name' => 'ids',
			'settings' => array( 'multiple' => true, 'sortable' => true, 'unique_values' => true, 'min_length' => 2 ),
			'description' => __( 'Search for published records and drag them into display order.', 'exhibitio' ),
			'dependency' => array( 'element' => 'selection', 'value' => 'manual' ),
		),
	);
	$views = exhibitio_museum_component_views( $component['type'] );
	if ( count( $views ) > 1 ) {
		$fields[] = array(
			'type' => 'dropdown', 'heading' => __( 'Listing', 'exhibitio' ), 'param_name' => 'view',
			'value' => array_flip( $views ), 'std' => $component['view'],
			'dependency' => array( 'element' => 'selection', 'value' => 'automatic' ),
		);
	}
	if ( isset( $component['taxonomy'] ) ) {
		$fields[] = array(
			'type' => 'textfield', 'heading' => 'book' === $component['type'] ? __( 'Publication type filter', 'exhibitio' ) : __( 'Event category filter', 'exhibitio' ),
			'param_name' => 'filter', 'description' => __( 'Enter a term slug or ID, or leave blank for all terms.', 'exhibitio' ),
			'dependency' => array( 'element' => 'selection', 'value' => 'automatic' ),
		);
	}
	foreach ( array(
		'show_image' => __( 'Show featured images', 'exhibitio' ),
		'show_description' => __( 'Show descriptions', 'exhibitio' ),
		'show_view_all' => __( 'Show View All button', 'exhibitio' ),
	) as $key => $title ) {
		$fields[] = array(
			'type' => 'checkbox', 'heading' => $title, 'param_name' => $key,
			'value' => array( __( 'Yes', 'exhibitio' ) => 'yes' ), 'std' => 'yes', 'save_always' => true,
		);
	}
	$fields[] = array(
		'type' => 'textfield', 'heading' => __( 'View All button label', 'exhibitio' ), 'param_name' => 'view_all_label',
		'description' => __( 'Leave blank to use the default label for this content type.', 'exhibitio' ),
		'dependency' => array( 'element' => 'show_view_all', 'value' => 'yes' ),
	);
	return $fields;
}

add_action( 'vc_before_init', static function () {
	if ( ! function_exists( 'vc_map' ) ) {
		return;
	}
	$labels = array(
		'exhibitio_exhibitions' => __( 'Exhibitio Exhibitions', 'exhibitio' ),
		'exhibitio_events' => __( 'Exhibitio Events', 'exhibitio' ),
		'exhibitio_publications' => __( 'Exhibitio Publications', 'exhibitio' ),
	);
	foreach ( exhibitio_museum_components() as $tag => $component ) {
		vc_map( array(
			'name' => $labels[ $tag ], 'base' => $tag, 'category' => __( 'Exhibitio', 'exhibitio' ),
			'params' => exhibitio_museum_wpbakery_fields( $component ),
		) );
		$type = $component['type'];
		add_filter( 'vc_autocomplete_' . $tag . '_ids_callback', static function ( $query ) use ( $type ) {
			$term = is_string( $query ) ? trim( sanitize_text_field( $query ) ) : '';
			if ( ! current_user_can( 'edit_posts' ) || strlen( $term ) < 2 ) {
				return array();
			}
			$args = array( 'post_type' => $type, 'post_status' => 'publish', 'has_password' => false, 'posts_per_page' => 10 );
			if ( ctype_digit( $term ) ) {
				$id = filter_var( $term, FILTER_VALIDATE_INT, array( 'options' => array( 'min_range' => 1 ) ) );
				if ( ! $id ) {
					return array();
				}
				$args['p'] = $id;
			} else {
				$args['s'] = $term;
			}
			$options = array();
			foreach ( get_posts( $args ) as $post ) {
				$option = exhibitio_museum_wpbakery_post_option( $post, $type );
				if ( $option ) {
					$options[] = $option;
				}
			}
			return $options;
		} );
		add_filter( 'vc_autocomplete_' . $tag . '_ids_render', static function ( $query ) use ( $type ) {
			$value = is_array( $query ) ? ( $query['value'] ?? '' ) : '';
			$id = is_scalar( $value ) ? exhibitio_museum_component_ids( (string) $value )[0] ?? 0 : 0;
			return $id && current_user_can( 'edit_posts' ) ? exhibitio_museum_wpbakery_post_option( get_post( $id ), $type ) : false;
		} );
	}
} );
