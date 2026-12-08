<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$id       = get_the_ID();
$title    = get_the_title();
$link     = get_permalink();
$heading  = empty( $args['grouped'] ) ? 'h2' : 'h3';
$status   = exhibitio_exhibition_status_label( exhibitio_exhibition_status( $id ) );
$type     = exhibitio_exhibition_types()[ exhibitio_exhibition_type( $id ) ] ?? '';
$subtitle = exhibitio_exhibition_meta( $id, 'subtitle' );
$location = exhibitio_exhibition_meta( $id, 'location' );
$dates    = exhibitio_exhibition_date_range( $id );
?>
<article <?php post_class( 'exhibitio-exhibition-row' ); ?>>
	<?php if ( ( $args['show_image'] ?? true ) && has_post_thumbnail() ) : ?>
		<a class="exhibitio-exhibition-row-image" href="<?php echo esc_url( $link ); ?>" aria-label="<?php
			/* translators: %s: exhibition title. */
			echo esc_attr( sprintf( __( 'Explore %s', 'exhibitio' ), $title ) );
		?>">
			<?php the_post_thumbnail( 'exhibit-card' ); ?>
		</a>
	<?php endif; ?>

	<div class="exhibitio-exhibition-row-content">
		<?php if ( $status || $type ) : ?>
			<p class="exhibitio-exhibition-status"><?php echo esc_html( $status ?: $type ); ?></p>
		<?php endif; ?>
		<<?php echo esc_html( $heading ); ?>><a class="exhibitio-exhibition-row-title" href="<?php echo esc_url( $link ); ?>"><?php echo esc_html( $title ); ?></a></<?php echo esc_html( $heading ); ?>>
		<?php if ( $subtitle ) : ?>
			<p class="exhibitio-exhibition-subtitle"><?php echo esc_html( $subtitle ); ?></p>
		<?php endif; ?>
		<?php if ( $dates ) : ?>
			<p class="exhibitio-exhibition-row-dates"><?php echo esc_html( $dates ); ?></p>
		<?php endif; ?>
		<?php if ( $location ) : ?>
			<p><?php echo esc_html( $location ); ?></p>
		<?php endif; ?>
		<?php if ( $args['show_description'] ?? true ) : ?>
			<div class="exhibitio-exhibition-row-description"><?php the_excerpt(); ?></div>
		<?php endif; ?>
		<a class="exhibitio-exhibition-explore" href="<?php echo esc_url( $link ); ?>"><?php esc_html_e( 'Explore Exhibition', 'exhibitio' ); ?></a>
	</div>
</article>
