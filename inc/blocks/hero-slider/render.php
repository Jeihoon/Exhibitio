<?php
/**
 * Exhibitio — Homepage Hero Slider Renderer
 * File: inc/blocks/hero-slider/render.php
 * Works with _hero_slides from inc/admin/hero-slider-box.php.
 * Styles: assets/css/hero-author.css (enqueue separately).
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
if ( ! is_front_page() ) { return; }

static $exhibitio_slider_rendered = false;
if ( $exhibitio_slider_rendered ) { return; }

$page_id = 'page' === get_option( 'show_on_front' ) ? absint( get_option( 'page_on_front' ) ) : 0;
if ( ! $page_id || 'page' !== get_post_type( $page_id ) ) { return; }

$stored_slides = get_post_meta( $page_id, '_hero_slides', true );
if ( ! is_array( $stored_slides ) ) { return; }

$slides = array_values( array_filter( $stored_slides, static function ( $slide ) {
    if ( ! is_array( $slide ) ) { return false; }
    foreach ( array( 'image', 'eyebrow', 'author_name', 'title', 'subtitle', 'excerpt' ) as $key ) {
        if ( ! empty( $slide[ $key ] ) ) { return true; }
    }
    return false;
} ) );
if ( ! $slides ) { return; }
$exhibitio_slider_rendered = true;
$slider_id = wp_unique_id( 'exhibitio-hero-' );
?>
<section id="<?php echo esc_attr( $slider_id ); ?>" class="hero-slider exhibitio-author-hero swiper" aria-label="<?php esc_attr_e( 'Homepage Hero Slider', 'exhibitio' ); ?>">
    <div class="swiper-wrapper">
        <?php foreach ( $slides as $slide ) :
            $image = ! empty( $slide['image'] ) ? esc_url( $slide['image'] ) : '';
            $overlay = sanitize_hex_color( $slide['overlay'] ?? '#000000' ) ?: '#000000';
            $opacity = max( 0, min( 1, isset( $slide['opacity'] ) ? (float) $slide['opacity'] : 0.35 ) );
            $eyebrow = isset( $slide['eyebrow'] ) ? trim( (string) $slide['eyebrow'] ) : '';
            $author_name = isset( $slide['author_name'] ) ? trim( (string) $slide['author_name'] ) : '';
            $title = isset( $slide['title'] ) ? trim( (string) $slide['title'] ) : '';
            $subtitle = isset( $slide['subtitle'] ) ? trim( (string) $slide['subtitle'] ) : '';
            $excerpt = isset( $slide['excerpt'] ) ? trim( (string) $slide['excerpt'] ) : '';
            $button = isset( $slide['button'] ) ? trim( (string) $slide['button'] ) : '';
            $link = isset( $slide['link'] ) ? trim( (string) $slide['link'] ) : '';
            $button_secondary = isset( $slide['button_secondary'] ) ? trim( (string) $slide['button_secondary'] ) : '';
            $link_secondary = isset( $slide['link_secondary'] ) ? trim( (string) $slide['link_secondary'] ) : '';
            $divider = array_key_exists( 'divider', $slide ) ? ! empty( $slide['divider'] ) : true;
            $alignment = isset( $slide['alignment'] ) && in_array( $slide['alignment'], array( 'left', 'center', 'right' ), true ) ? $slide['alignment'] : 'center';
            $position = isset( $slide['image_position'] ) && in_array( $slide['image_position'], array( 'center', 'left', 'right', 'top', 'bottom' ), true ) ? $slide['image_position'] : 'center';
        ?>
        <div class="swiper-slide exhibitio-author-hero__slide align-<?php echo esc_attr( $alignment ); ?> position-<?php echo esc_attr( $position ); ?>"<?php if ( $image ) : ?> style="background-image:url('<?php echo esc_url( $image ); ?>');"<?php endif; ?>>
            <div class="overlay exhibitio-author-hero__overlay" aria-hidden="true" style="background-color:<?php echo esc_attr( $overlay ); ?>;opacity:<?php echo esc_attr( $opacity ); ?>;"></div>
            <div class="hero-content exhibitio-author-hero__content">
                <?php if ( $eyebrow ) : ?><div class="exhibitio-author-hero__eyebrow"><?php echo esc_html( $eyebrow ); ?></div><?php endif; ?>
                <?php if ( $author_name ) : ?><div class="exhibitio-author-hero__author"><?php echo esc_html( $author_name ); ?></div><?php endif; ?>
                <?php if ( $divider && ( $eyebrow || $author_name ) ) : ?>
                    <div class="exhibitio-author-hero__divider" aria-hidden="true"><span>✦</span></div>
                <?php endif; ?>
                <?php if ( $title ) : ?><h2 class="exhibitio-author-hero__title"><?php echo esc_html( $title ); ?></h2><?php endif; ?>
                <?php if ( $subtitle ) : ?><div class="subtitle exhibitio-author-hero__subtitle"><?php echo esc_html( $subtitle ); ?></div><?php endif; ?>
                <?php if ( $excerpt ) : ?><div class="hero-excerpt exhibitio-author-hero__description"><?php echo wp_kses_post( wpautop( $excerpt ) ); ?></div><?php endif; ?>
                <?php if ( ( $button && $link ) || ( $button_secondary && $link_secondary ) ) : ?>
                    <div class="exhibitio-author-hero__actions">
                        <?php if ( $button && $link ) : ?><a class="button exhibitio-author-hero__button exhibitio-author-hero__button--primary" href="<?php echo esc_url( $link ); ?>"><?php echo esc_html( $button ); ?></a><?php endif; ?>
                        <?php if ( $button_secondary && $link_secondary ) : ?><a class="button exhibitio-author-hero__button exhibitio-author-hero__button--secondary" href="<?php echo esc_url( $link_secondary ); ?>"><?php echo esc_html( $button_secondary ); ?></a><?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php if ( count( $slides ) > 1 ) : ?>
        <div class="swiper-pagination"></div>
        <div class="swiper-button-prev" aria-label="<?php esc_attr_e( 'Previous slide', 'exhibitio' ); ?>"></div>
        <div class="swiper-button-next" aria-label="<?php esc_attr_e( 'Next slide', 'exhibitio' ); ?>"></div>
    <?php endif; ?>
</section>
