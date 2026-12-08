<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$id      = get_the_ID();
$component = ! empty( $args['component'] );
$single  = ! $component && is_singular( 'book' );
$heading = empty( $args['grouped'] ) ? 'h2' : 'h3';
$types   = wp_get_post_terms( $id, 'publication_type', array( 'fields' => 'names' ) );
$format  = get_post_meta( $id, '_book_type', true );
$type    = $types && ! is_wp_error( $types ) ? implode( ', ', $types ) : $format;
$author  = get_post_meta( $id, '_book_author', true );
$release = exhibitio_publication_release_date( get_post_meta( $id, '_book_release', true ) );
?>
<article <?php post_class( 'exhibitio-book-card' ); ?> <?php if ( ! $component ) : ?>id="post-<?php the_ID(); ?>"<?php endif; ?>>
	<?php if ( ( $args['show_image'] ?? true ) && has_post_thumbnail() ) : ?>
		<div class="book-cover"><?php the_post_thumbnail( $single ? 'large' : 'medium_large' ); ?></div>
	<?php endif; ?>
	<div class="book-info">
		<?php if ( $type ) : ?>
			<p class="book-kicker"><?php echo esc_html( $type ); ?></p>
		<?php endif; ?>
		<?php if ( $single ) : ?>
			<h1><?php the_title(); ?></h1>
			<?php $subtitle = get_post_meta( $id, '_book_subtitle', true ); ?>
			<?php if ( $subtitle ) : ?>
				<p class="book-subtitle"><?php echo esc_html( $subtitle ); ?></p>
			<?php endif; ?>
		<?php else : ?>
			<<?php echo esc_html( $heading ); ?>><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></<?php echo esc_html( $heading ); ?>>
		<?php endif; ?>
		<?php if ( $author ) : ?>
			<p class="book-author"><?php echo esc_html( $author ); ?></p>
		<?php endif; ?>
		<?php if ( ! $single && $release ) : ?>
			<p class="book-release"><?php echo esc_html( $release ); ?></p>
		<?php endif; ?>
		<?php if ( ! $single && ( $args['show_description'] ?? true ) && ( $component || has_excerpt() ) ) : ?>
			<div class="book-description"><?php the_excerpt(); ?></div>
		<?php endif; ?>
		<?php if ( $single ) : ?>
			<?php
			$price = get_post_meta( $id, '_book_price', true );
			$currency = get_post_meta( $id, '_book_currency', true );
			$details = array(
				array( __( 'Publisher', 'exhibitio' ), get_post_meta( $id, '_book_publisher', true ) ),
				array( __( 'Release date', 'exhibitio' ), $release ),
				array( __( 'ISBN', 'exhibitio' ), get_post_meta( $id, '_book_isbn', true ) ),
				array( __( 'Pages', 'exhibitio' ), get_post_meta( $id, '_book_pages', true ) ),
				array( __( 'Language', 'exhibitio' ), get_post_meta( $id, '_book_language', true ) ),
				array( __( 'Literary format', 'exhibitio' ), $format !== $type ? $format : '' ),
				array( __( 'Status', 'exhibitio' ), get_post_meta( $id, '_book_status', true ) ),
				array( __( 'Price', 'exhibitio' ), '' !== $price && $currency ? $currency . ' ' . $price : '' ),
			);
			$details = array_filter( $details, static function ( $detail ) {
				return is_scalar( $detail[1] ) && '' !== (string) $detail[1];
			} );
			if ( $details ) :
				?>
				<dl class="book-meta">
					<?php foreach ( $details as list( $label, $value ) ) : ?>
						<dt><?php echo esc_html( $label ); ?></dt>
						<dd><?php echo esc_html( $value ); ?></dd>
					<?php endforeach; ?>
				</dl>
			<?php endif; ?>
			<div class="book-description">
				<?php the_content(); ?>
				<?php wp_link_pages(); ?>
			</div>
			<?php $pdf = exhibitio_publication_pdf_url( absint( get_post_meta( $id, '_book_pdf', true ) ) ); ?>
			<?php if ( $pdf ) : ?>
				<p class="book-download"><a href="<?php echo esc_url( $pdf ); ?>" download><?php esc_html_e( 'Download publication PDF', 'exhibitio' ); ?></a></p>
			<?php endif; ?>
		<?php endif; ?>
		<?php get_template_part( 'template-parts/book/purchase-links' ); ?>
	</div>
</article>
