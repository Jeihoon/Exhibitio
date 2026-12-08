<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$id = get_the_ID();
$dates = exhibitio_event_date_parts( $id );
$category = exhibitio_event_category_names( $id );
$subtitle = exhibitio_event_meta( $id, 'subtitle' );
$location = exhibitio_event_meta( $id, 'location' );
$state = exhibitio_event_meta( $id, 'event_status' );
$phase = exhibitio_event_phase( $id );
$heading = empty( $args['grouped'] ) ? 'h2' : 'h3';
$registration = 'scheduled' === $state && in_array( $phase, array( 'upcoming', 'ongoing' ), true ) && 'none' !== exhibitio_event_meta( $id, 'registration_status' )
	? exhibitio_event_label( $id, 'registration_status' ) : '';
?>
<article <?php post_class( 'exhibitio-event-row' ); ?>>
	<?php if ( $dates ) : ?>
		<time class="exhibitio-event-date-block" datetime="<?php echo esc_attr( $dates['iso'] ); ?>">
			<span><?php echo esc_html( $dates['month'] ); ?></span>
			<strong><?php echo esc_html( $dates['day'] ); ?></strong>
			<span><?php echo esc_html( $dates['year'] ); ?></span>
		</time>
	<?php endif; ?>
	<?php if ( ( $args['show_image'] ?? true ) && has_post_thumbnail() ) : ?>
		<a class="exhibitio-event-row-image" href="<?php the_permalink(); ?>" aria-label="<?php
			/* translators: %s: event title. */
			echo esc_attr( sprintf( __( 'Details for %s', 'exhibitio' ), get_the_title() ) );
		?>"><?php the_post_thumbnail( 'exhibit-card' ); ?></a>
	<?php endif; ?>
	<div class="exhibitio-event-row-content">
		<?php if ( $category ) : ?><p class="exhibitio-event-kicker"><?php echo esc_html( $category ); ?></p><?php endif; ?>
		<?php if ( 'canceled' === $state || 'postponed' === $state ) : ?>
			<p class="exhibitio-event-kicker"><?php echo esc_html( exhibitio_event_label( $id, 'event_status' ) ); ?></p>
		<?php endif; ?>
		<<?php echo esc_html( $heading ); ?>><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></<?php echo esc_html( $heading ); ?>>
		<?php if ( $subtitle ) : ?><p class="exhibitio-event-subtitle"><?php echo esc_html( $subtitle ); ?></p><?php endif; ?>
		<?php if ( $dates ) : ?><p class="exhibitio-event-schedule"><?php echo esc_html( $dates['date'] . ' · ' . $dates['time'] ); ?></p><?php endif; ?>
		<?php if ( $location ) : ?><p><?php echo esc_html( $location ); ?></p><?php endif; ?>
		<?php if ( $args['show_description'] ?? true ) : ?>
			<div class="exhibitio-event-description"><?php the_excerpt(); ?></div>
		<?php endif; ?>
		<?php if ( $registration ) : ?>
			<p class="exhibitio-event-kicker">
				<?php
				/* translators: %s: registration status. */
				printf( esc_html__( 'Registration: %s', 'exhibitio' ), esc_html( $registration ) );
				?>
			</p>
		<?php endif; ?>
		<a class="exhibitio-event-button" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Event Details', 'exhibitio' ); ?></a>
	</div>
</article>
