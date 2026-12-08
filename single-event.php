<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
if ( ! exhibitio_event_post_type() ) {
	get_template_part( 'single' );
	return;
}
get_header();
$archive = exhibitio_event_archive_url();
?>
<main id="primary" class="site-main container exhibitio-events">
	<?php while ( have_posts() ) : ?>
		<?php
		the_post();
		$id = get_the_ID();
		$protected = post_password_required();
		$category = exhibitio_event_category_names( $id );
		$subtitle = exhibitio_event_meta( $id, 'subtitle' );
		$dates    = exhibitio_event_date_parts( $id );
		$state    = exhibitio_event_meta( $id, 'event_status' );
		$phase    = exhibitio_event_phase( $id );
		?>
		<nav class="exhibitio-event-navigation" aria-label="<?php esc_attr_e( 'Breadcrumb', 'exhibitio' ); ?>">
			<ol>
				<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'exhibitio' ); ?></a></li>
				<li><a href="<?php echo esc_url( $archive ); ?>"><?php esc_html_e( 'Events', 'exhibitio' ); ?></a></li>
				<li aria-current="page"><?php the_title(); ?></li>
			</ol>
		</nav>
		<article <?php post_class( 'exhibitio-event-detail' ); ?>>
			<header class="exhibitio-event-header">
				<?php if ( ! $protected && $category ) : ?><p class="exhibitio-event-kicker"><?php echo esc_html( $category ); ?></p><?php endif; ?>
				<h1><?php the_title(); ?></h1>
				<?php if ( ! $protected && $subtitle ) : ?><p class="exhibitio-event-subtitle"><?php echo esc_html( $subtitle ); ?></p><?php endif; ?>
				<?php if ( ! $protected && $dates ) : ?><p class="exhibitio-event-schedule"><?php echo esc_html( $dates['date'] . ' · ' . $dates['time'] ); ?></p><?php endif; ?>
			</header>
			<?php
			if ( $protected ) {
				the_content();
				echo '</article>';
				continue;
			}
			$notices = array(
				'canceled'  => __( 'This event has been canceled.', 'exhibitio' ),
				'postponed' => __( 'This event has been postponed. The listed dates were originally scheduled.', 'exhibitio' ),
				'completed' => __( 'This event has ended.', 'exhibitio' ),
			);
			$notice = $notices[ $state ] ?? $notices[ $phase ] ?? '';
			if ( $notice ) :
				?><p class="exhibitio-event-notice"><?php echo esc_html( $notice ); ?></p><?php
			endif;

			$banner = absint( exhibitio_event_meta( $id, 'banner' ) );
			if ( ! exhibitio_exhibition_image_valid( $banner ) ) {
				$banner = (int) get_post_thumbnail_id( $id );
			}
			if ( $banner ) :
				?>
				<div class="exhibitio-event-banner"><?php echo wp_get_attachment_image( $banner, 'large' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WordPress image markup. ?></div>
				<?php
			endif;
			$registration = exhibitio_event_registration_url( $id );
			$price = exhibitio_event_meta( $id, 'price' );
			$details = array_filter( array(
				__( 'Location', 'exhibitio' ) => exhibitio_event_meta( $id, 'location' ),
				__( 'Admission', 'exhibitio' ) => exhibitio_event_label( $id, 'admission' ),
				__( 'Price', 'exhibitio' ) => '' === $price ? '' : exhibitio_event_meta( $id, 'currency' ) . ' ' . $price,
				__( 'Registration', 'exhibitio' ) => 'scheduled' === $state && 'completed' !== $phase ? exhibitio_event_label( $id, 'registration_status' ) : '',
			), static function ( $value ) { return '' !== $value; } );
			?>
			<div class="exhibitio-event-body">
				<div class="entry-content"><?php the_content(); ?><?php wp_link_pages(); ?></div>
				<?php if ( $details || $registration ) : ?>
					<aside class="exhibitio-event-information" aria-labelledby="exhibitio-event-information-title">
						<h2 id="exhibitio-event-information-title"><?php esc_html_e( 'Event information', 'exhibitio' ); ?></h2>
						<?php if ( $details ) : ?>
							<dl>
								<?php foreach ( $details as $label => $value ) : ?>
									<dt><?php echo esc_html( $label ); ?></dt>
									<dd><?php echo esc_html( $value ); ?></dd>
								<?php endforeach; ?>
							</dl>
						<?php endif; ?>
						<?php if ( $registration ) : ?><a class="exhibitio-event-button" href="<?php echo esc_url( $registration ); ?>"><?php esc_html_e( 'Register for this event', 'exhibitio' ); ?></a><?php endif; ?>
					</aside>
				<?php endif; ?>
			</div>
			<?php
			$speaker = exhibitio_event_meta( $id, 'speaker' );
			$bio     = exhibitio_event_meta( $id, 'speaker_bio' );
			$portrait = absint( exhibitio_event_meta( $id, 'speaker_image' ) );
			if ( $speaker || $bio || exhibitio_exhibition_image_valid( $portrait ) ) :
				?>
				<section class="exhibitio-event-speaker" aria-labelledby="exhibitio-event-speaker-title">
					<h2 id="exhibitio-event-speaker-title"><?php esc_html_e( 'Speaker information', 'exhibitio' ); ?></h2>
					<?php if ( exhibitio_exhibition_image_valid( $portrait ) ) : ?>
						<?php echo wp_get_attachment_image( $portrait, 'medium' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WordPress image markup. ?>
					<?php endif; ?>
					<?php if ( $speaker ) : ?><p><strong><?php echo esc_html( $speaker ); ?></strong></p><?php endif; ?>
					<?php if ( $bio ) : ?><p class="exhibitio-event-speaker-bio"><?php echo esc_html( $bio ); ?></p><?php endif; ?>
				</section>
			<?php endif; ?>
		</article>
		<?php
		foreach ( array( 'exhibitions' => array( 'exhibit', __( 'Related Exhibitions', 'exhibitio' ) ), 'publications' => array( 'book', __( 'Related Publications', 'exhibitio' ) ) ) as $key => list( $type, $heading ) ) {
			get_template_part( 'template-parts/exhibition/related', null, array(
				'id'      => 'exhibitio-event-related-' . $key,
				'heading' => $heading,
				'posts'   => exhibitio_event_related_posts( $id, $key, $type ),
			) );
		}
		?>
		<p><a href="<?php echo esc_url( $archive ); ?>"><?php esc_html_e( 'Back to Events', 'exhibitio' ); ?></a></p>
	<?php endwhile; ?>
</main>
<?php get_footer(); ?>
