<?php
// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Exhibitio_Offcanvas_Walker
 *
 * Mobile/off-canvas walker that outputs accordion-ready markup.
 */
class Exhibitio_Offcanvas_Walker extends Walker_Nav_Menu {

    public function start_lvl( &$output, $depth = 0, $args = [] ) {
        $indent = str_repeat("\t", $depth);
        $output .= "\n$indent<ul class=\"sub-menu\">\n";
    }

    public function start_el( &$output, $item, $depth = 0, $args = [], $id = 0 ) {
        $indent  = ( $depth ) ? str_repeat( "\t", $depth ) : '';
        $classes = empty( $item->classes ) ? [] : (array) $item->classes;
        $classes[] = 'menu-item-' . $item->ID;

        if ( in_array( 'menu-item-has-children', $classes, true ) ) {
            $classes[] = 'has-children';
        }

        $class_names = join( ' ', array_filter( $classes ) );
        $class_names = $class_names ? ' class="' . esc_attr( $class_names ) . '"' : '';

        $output .= $indent . '<li' . $class_names . '>';

        // Link attributes
        $atts = [];
        $atts['title']  = ! empty( $item->attr_title ) ? $item->attr_title : '';
        $atts['target'] = ! empty( $item->target )     ? $item->target     : '';
        $atts['rel']    = ! empty( $item->xfn )        ? $item->xfn        : '';
        $atts['href']   = ! empty( $item->url )        ? $item->url        : '';

        if ( in_array( 'menu-item-has-children', $classes, true ) ) {
            $atts['aria-haspopup'] = 'true';
        }

        $atts = apply_filters( 'nav_menu_link_attributes', $atts, $item, $args );
        $attributes = '';
        foreach ( $atts as $attr => $value ) {
            if ( ! empty( $value ) ) {
                $value = ( 'href' === $attr ) ? esc_url( $value ) : esc_attr( $value );
                $attributes .= ' ' . $attr . '="' . $value . '"';
            }
        }

        // Menu item inner wrapper
        $item_output  = $args->before ?? '';
        $item_output .= '<div class="menu-item-inner">';

        // Link
        $item_output .= '<a'. $attributes .'>';
        $item_output .= $args->link_before ?? '';
        $item_output .= apply_filters( 'the_title', $item->title, $item->ID );
        $item_output .= $args->link_after ?? '';
        $item_output .= '</a>';

        // Toggle (if has children)
        if ( in_array( 'menu-item-has-children', $classes, true ) ) {
            $item_output .= '<button class="submenu-toggle" aria-expanded="false">'
                         . '<span class="icon">+</span>'
                         . '<span class="screen-reader-text">' . esc_html__( 'Toggle submenu', 'exhibitio' ) . '</span>'
                         . '</button>';
        }

        $item_output .= '</div>'; // .menu-item-inner
        $item_output .= $args->after ?? '';

        $output .= apply_filters( 'walker_nav_menu_start_el', $item_output, $item, $depth, $args );
    }

    public function end_el( &$output, $item, $depth = 0, $args = [] ) {
        $output .= "</li>\n";
    }

    public function end_lvl( &$output, $depth = 0, $args = [] ) {
        $indent = str_repeat("\t", $depth);
        $output .= "$indent</ul>\n";
    }
}
