<?php
/**
 * Desktop menu walker with optional mega panels.
 *
 * @package Exhibitio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Exhibitio_Mega_Walker extends Walker_Nav_Menu {

	private $panel_id = '';
	private $image_url = '';
	private $columns = 0;
	private $group_count = 0;
	private $group_index = 0;
	private $column_index = 0;

	public function display_element( $element, &$children_elements, $max_depth, $depth, $args, &$output ) {
		if ( $element && 0 === (int) $depth ) {
			$this->panel_id    = '';
			$this->group_count = count( $children_elements[ $element->ID ] ?? array() );

			if ( $this->group_count && ( 0 === (int) $max_depth || $max_depth > 1 ) &&
				'on' === get_post_meta( $element->ID, '_is_mega', true )
			) {
				$count              = (int) get_post_meta( $element->ID, '_mega_columns', true );
				$this->columns      = min( $this->group_count, in_array( $count, array( 1, 2, 3 ), true ) ? $count : 3 );
				$this->panel_id     = wp_unique_id( 'exhibitio-mega-' );
				$this->image_url    = (string) get_post_meta( $element->ID, '_mega_img', true );
				$this->group_index  = 0;
				$this->column_index = 0;
			}
		}

		parent::display_element( $element, $children_elements, $max_depth, $depth, $args, $output );
	}

	public function start_lvl( &$output, $depth = 0, $args = null ) {
		if ( '' === $this->panel_id ) {
			parent::start_lvl( $output, $depth, $args );
			return;
		}

		if ( 0 !== $depth ) {
			$output .= '<ul class="mega-sublinks">';
			return;
		}

		$output .= '<div id="' . esc_attr( $this->panel_id ) . '" class="mega-menu mega-cols-' . esc_attr( $this->columns ) . '" inert>';
		$output .= '<div class="mega-menu-inner">';
		$image   = esc_url( $this->image_url, array( 'http', 'https' ) );
		if ( filter_var( $image, FILTER_VALIDATE_URL ) ) {
			$output .= '<div class="mega-left"><div class="mega-image"><img src="' . $image . '" alt="" loading="lazy"></div></div>';
		}
		$output .= '<div class="mega-columns"><div class="mega-col"><ul class="mega-links">';
	}

	public function end_lvl( &$output, $depth = 0, $args = null ) {
		if ( '' === $this->panel_id ) {
			parent::end_lvl( $output, $depth, $args );
		} elseif ( 0 === $depth ) {
			$output .= '</ul></div></div></div></div>';
		} else {
			$output .= '</ul>';
		}
	}

	public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ) {
		$item      = $data_object;
		$mega      = '' !== $this->panel_id;
		$is_parent = $mega && 0 === $depth;
		$is_group  = $mega && 1 === $depth;

		if ( $is_group ) {
			// Move whole groups between columns. Descendants stay with their heading.
			$column = intdiv( $this->group_index * $this->columns, $this->group_count );
			if ( $column !== $this->column_index ) {
				$output            .= '</ul></div><div class="mega-col"><ul class="mega-links">';
				$this->column_index = $column;
			}
			++$this->group_index;
		}

		$args    = apply_filters( 'nav_menu_item_args', $args, $item, $depth );
		$classes = (array) ( $item->classes ?? array() );
		if ( $mega ) {
			$classes[] = $is_parent ? 'has-mega' : 'mega-link-item';
		}
		$classes = apply_filters( 'nav_menu_css_class', array_filter( $classes ), $item, $args, $depth );
		$output .= '<li class="' . esc_attr( implode( ' ', $classes ) ) . '">';

		$title = apply_filters( 'the_title', $item->title, $item->ID );
		$title = apply_filters( 'nav_menu_item_title', $title, $item, $args, $depth );
		$text  = ( $args->link_before ?? '' ) . esc_html( $title ) . ( $args->link_after ?? '' );
		$atts  = array(
			'class'        => $is_group ? 'mega-title' : ( 0 === $depth ? 'menu-item-title' : '' ),
			'href'         => $item->url ?? '',
			'title'        => $item->attr_title ?? '',
			'target'       => $item->target ?? '',
			'rel'          => $item->xfn ?? '',
			'aria-current' => ! empty( $item->current ) ? 'page' : '',
		);
		$atts  = apply_filters( 'nav_menu_link_attributes', $atts, $item, $args, $depth );
		$href  = esc_url( $atts['href'] ?? '' );
		$link  = '' !== $href && '#' !== $href;

		$item_output = $args->before ?? '';
		if ( $link || ! $mega ) {
			$item_output .= '<a' . $this->build_atts( $atts ) . '>' . $text . '</a>';
		} elseif ( ! $is_parent ) {
			$item_output .= '<span class="' . ( $is_group ? 'mega-title' : 'mega-link-label' ) . '">' . $text . '</span>';
		}
		if ( $is_parent ) {
			/* translators: %s: Name of a desktop navigation item. */
			$label        = sprintf( __( 'Toggle submenu for %s', 'exhibitio' ), wp_strip_all_tags( $title ) );
			$item_output .= '<button type="button" class="mega-toggle' . ( $link ? ' mega-toggle-icon' : '' ) .
				'" aria-expanded="false" aria-controls="' . esc_attr( $this->panel_id ) . '" aria-label="' . esc_attr( $label ) . '">' .
				( $link ? '' : esc_html( $title ) . ' ' ) . '<span aria-hidden="true">&#9662;</span></button>';
		}
		$item_output .= $args->after ?? '';

		$output .= apply_filters( 'walker_nav_menu_start_el', $item_output, $item, $depth, $args );
	}

	public function end_el( &$output, $data_object, $depth = 0, $args = null ) {
		parent::end_el( $output, $data_object, $depth, $args );
		if ( 0 === $depth ) {
			$this->panel_id = '';
		}
	}
}
