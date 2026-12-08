<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$events = exhibitio_events_for_exhibition( $args['exhibition_id'] ?? 0 );
if ( ! $events ) {
	return;
}
?>
<section class="exhibitio-exhibition-related" aria-labelledby="exhibitio-exhibition-related-events">
	<h2 id="exhibitio-exhibition-related-events"><?php esc_html_e( 'Related Events', 'exhibitio' ); ?></h2>
	<ul>
		<?php foreach ( $events as $event ) : ?>
			<?php $dates = exhibitio_event_date_parts( $event->ID ); ?>
			<li>
				<a href="<?php echo esc_url( get_permalink( $event ) ); ?>"><?php echo esc_html( get_the_title( $event ) ); ?></a>
				<?php if ( $dates ) : ?>
					<time datetime="<?php echo esc_attr( $dates['iso'] ); ?>"><?php echo esc_html( $dates['date'] ); ?></time>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ul>
</section>
