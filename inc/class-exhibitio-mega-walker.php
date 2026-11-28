<?php
// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) exit;

class Exhibitio_Mega_Walker extends Walker_Nav_Menu {

    private $mega_mode = false;
    private $mega_image_html = '';
    private $mega_column_class = '';
    private $mega_title_html = '';
    private $column_count = 0;
    private $item_count = 0;

    public function start_lvl( &$output, $depth = 0, $args = [] ) {
        if ( $depth === 0 && $this->mega_mode ) {
            $output .= '<div class="mega-menu ' . esc_attr($this->mega_column_class) . '">';
            $output .= '<div class="mega-menu-inner">';
            $output .= '<div class="mega-left">';
            if ( $this->mega_image_html ) {
                $output .= '<div class="mega-image">' . $this->mega_image_html . '</div>';
            }
            $output .= '</div>'; // .mega-left
            $output .= '<div class="mega-columns">';
            $output .= '<div class="mega-col"><ul class="mega-links">';
            $this->column_count = 1;
            $this->item_count = 0;
            return;
        }

        // ✅ Offcanvas submenus hidden by default
        if ( isset($args->theme_location) && $args->theme_location === 'mobile' ) {
            $output .= '<ul class="sub-menu" hidden>';
        } else {
            $output .= '<ul class="sub-menu">';
        }
    }

    public function end_lvl( &$output, $depth = 0, $args = [] ) {
        if ( $depth === 0 && $this->mega_mode ) {
            $output .= '</ul></div>'; // close last mega-col
            $output .= '</div>';       // .mega-columns
            $output .= '</div>';       // .mega-menu-inner
            $output .= '</div>';       // .mega-menu
            return;
        }

        $output .= '</ul>';
    }

    public function start_el( &$output, $item, $depth = 0, $args = [], $id = 0 ) {
        $classes = empty( $item->classes ) ? [] : (array) $item->classes;
        $class_str = implode( ' ', array_map( 'sanitize_html_class', $classes ) );

        // Top-level item
        if ( $depth === 0 ) {
            $this->mega_mode = get_post_meta( $item->ID, '_is_mega', true ) === 'on';

            // Reset mega state
            $this->mega_image_html = '';
            $this->mega_column_class = '';
            $this->mega_title_html = '';

            if ( $this->mega_mode ) {
                $img_url = get_post_meta( $item->ID, '_mega_img', true );
                if ( $img_url && filter_var( $img_url, FILTER_VALIDATE_URL ) ) {
                    $this->mega_image_html = '<img src="' . esc_url($img_url) . '" alt="" loading="lazy">';
                }

                $cols = (int) get_post_meta( $item->ID, '_mega_columns', true );
                $cols = ($cols >= 2 && $cols <= 6) ? $cols : 3;
                $this->mega_column_class = 'mega-cols-' . $cols;
                $this->mega_title_html = esc_html($item->title);

                $class_str .= ' has-mega';
            }

            $output .= '<li class="' . esc_attr(trim($class_str)) . '">';
            $output .= '<a class="menu-item-title' . ($this->mega_mode ? ' is-mega-parent' : '') . '" href="' . esc_url($item->url) . '">' . esc_html($item->title) . '</a>';

            // ✅ Add submenu toggle only for offcanvas/mobile menu
            if ( isset($args->theme_location) && $args->theme_location === 'mobile' && in_array( 'menu-item-has-children', $classes ) ) {
                $output .= '<button class="submenu-toggle" aria-expanded="false" aria-label="Toggle submenu"><span class="icon">+</span></button>';
            }

            return;
        }

        // Depth 1 — inside mega menu
        if ( $depth === 1 && $this->mega_mode ) {
            if ( $this->item_count >= 4 ) {
                $output .= '</ul></div>'; // close current column
                $output .= '<div class="mega-col"><ul class="mega-links">'; // start new column
                $this->item_count = 0;
                $this->column_count++;
            }

            $output .= '<li class="mega-link-item ' . esc_attr($class_str) . '">';
            $output .= '<a class="mega-title" href="' . esc_url($item->url) . '">' . esc_html($item->title) . '</a>';

            // ✅ Submenu toggle inside offcanvas for depth 1
            if ( isset($args->theme_location) && $args->theme_location === 'mobile' && in_array( 'menu-item-has-children', $classes ) ) {
                $output .= '<button class="submenu-toggle" aria-expanded="false" aria-label="Toggle submenu"><span class="icon">+</span></button>';
            }

            $this->item_count++;
            return;
        }

        // Depth 2 — links under mega headings
        if ( $depth === 2 && $this->mega_mode ) {
            $output .= '<li class="mega-link-item ' . esc_attr($class_str) . '">';
            $output .= '<a href="' . esc_url($item->url) . '">' . esc_html($item->title) . '</a></li>';
            $this->item_count++;
            return;
        }

        // Normal submenu item (non-mega)
        $output .= '<li class="' . esc_attr($class_str) . '"><a href="' . esc_url($item->url) . '">' . esc_html($item->title) . '</a>';

        // ✅ Submenu toggle inside offcanvas for non-mega
        if ( isset($args->theme_location) && $args->theme_location === 'mobile' && in_array( 'menu-item-has-children', $classes ) ) {
            $output .= '<button class="submenu-toggle" aria-expanded="false" aria-label="Toggle submenu"><span class="icon">+</span></button>';
        }
    }

    public function end_el( &$output, $item, $depth = 0, $args = [] ) {
        $output .= '</li>';

        if ( $depth === 0 ) {
            $this->mega_mode = false;
            $this->mega_image_html = '';
            $this->mega_column_class = '';
            $this->mega_title_html = '';
        }
    }
}
