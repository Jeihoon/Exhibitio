<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! exhibitio_exhibition_post_type() ) {
	get_template_part( 'template-parts/exhibition/legacy-single' );
	return;
}

get_header();
$archive = get_post_type_archive_link( 'exhibit' );
?>
<main id="primary" class="site-main container exhibitio-exhibitions">
	<?php while ( have_posts() ) : ?>
		<?php
		the_post();
		if ( post_password_required() ) {
			?>
			<article <?php post_class( 'exhibitio-exhibition-detail' ); ?>>
				<h1><?php the_title(); ?></h1>
				<?php the_content(); ?>
			</article>
			<?php
			continue;
		}
		$id        = get_the_ID();
		$type      = exhibitio_exhibition_types()[ exhibitio_exhibition_type( $id ) ] ?? '';
		$status    = exhibitio_exhibition_status( $id );
		$dates     = exhibitio_exhibition_date_range( $id );
		$subtitle  = exhibitio_exhibition_meta( $id, 'subtitle' );
		$banner    = absint( exhibitio_exhibition_meta( $id, 'banner' ) );
		$banner    = exhibitio_exhibition_image_valid( $banner ) ? $banner : 0;
		$gallery   = exhibitio_exhibition_meta( $id, 'gallery' );
		$gallery   = is_array( $gallery ) ? array_filter( $gallery, 'exhibitio_exhibition_image_valid' ) : array();
		$admission = exhibitio_exhibition_admission_types()[ exhibitio_exhibition_meta( $id, 'admission_type' ) ] ?? '';
		$ticket    = in_array( $status, array( 'upcoming', 'current', 'ongoing' ), true )
			? esc_url( exhibitio_exhibition_meta( $id, 'ticket_url' ), array( 'http', 'https' ) ) : '';
		$details   = array_filter(
			array(
				array( __( 'Gallery or location', 'exhibitio' ), exhibitio_exhibition_meta( $id, 'location' ) ),
				array( __( 'Curator', 'exhibitio' ), exhibitio_exhibition_meta( $id, 'curator' ) ),
				array( __( 'Admission', 'exhibitio' ), $admission ),
				array( __( 'Admission information', 'exhibitio' ), exhibitio_exhibition_meta( $id, 'admission_info' ) ),
				array( __( 'Visitor information', 'exhibitio' ), exhibitio_exhibition_meta( $id, 'visitor_info' ) ),
			),
			static function ( $detail ) {
				return is_string( $detail[1] ) && '' !== $detail[1];
			}
		);
		?>
		<nav class="exhibitio-exhibition-breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'exhibitio' ); ?>">
			<ol>
				<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'exhibitio' ); ?></a></li>
				<li><a href="<?php echo esc_url( $archive ); ?>"><?php esc_html_e( 'Exhibitions', 'exhibitio' ); ?></a></li>
				<li aria-current="page"><?php the_title(); ?></li>
			</ol>
		</nav>
		<article <?php post_class( 'exhibitio-exhibition-detail' ); ?>>
			<header class="exhibitio-exhibition-header">
				<?php if ( $type || $status ) : ?>
					<p class="exhibitio-exhibition-status"><?php echo esc_html( implode( ' · ', array_filter( array( $type, exhibitio_exhibition_status_label( $status ) ) ) ) ); ?></p>
				<?php endif; ?>
				<h1><?php the_title(); ?></h1>
				<?php if ( $subtitle ) : ?><p class="exhibitio-exhibition-subtitle"><?php echo esc_html( $subtitle ); ?></p><?php endif; ?>
				<?php if ( $dates ) : ?><p class="exhibitio-exhibition-dates"><?php echo esc_html( $dates ); ?></p><?php endif; ?>
			</header>
			<?php if ( $banner || has_post_thumbnail() ) : ?>
				<div class="exhibitio-exhibition-banner">
					<?php
					if ( $banner ) {
						echo wp_get_attachment_image( $banner, 'large' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WordPress image markup.
					} else {
						the_post_thumbnail( 'large' );
					}
					?>
				</div>
			<?php endif; ?>
			<div class="exhibitio-exhibition-body">
				<div class="entry-content">
					<?php the_content(); ?>
					<?php wp_link_pages(); ?>
				</div>
				<?php if ( $details || $ticket ) : ?>
					<aside class="exhibitio-exhibition-info" aria-labelledby="exhibitio-exhibition-info-heading">
						<h2 id="exhibitio-exhibition-info-heading"><?php esc_html_e( 'Exhibition information', 'exhibitio' ); ?></h2>
						<?php if ( $details ) : ?>
							<dl>
								<?php foreach ( $details as list( $label, $value ) ) : ?>
									<dt><?php echo esc_html( $label ); ?></dt>
									<dd><?php echo esc_html( $value ); ?></dd>
								<?php endforeach; ?>
							</dl>
						<?php endif; ?>
						<?php if ( $ticket ) : ?>
							<p><a class="exhibitio-exhibition-ticket" href="<?php echo esc_url( $ticket ); ?>"><?php esc_html_e( 'Tickets and reservations', 'exhibitio' ); ?></a></p>
						<?php endif; ?>
					</aside>
				<?php endif; ?>
			</div>
			<?php if ( $gallery ) : ?>
				<section aria-labelledby="exhibitio-exhibition-gallery-heading" class="exhibitio-exhibition-gallery">
					<h2 id="exhibitio-exhibition-gallery-heading"><?php esc_html_e( 'Exhibition gallery', 'exhibitio' ); ?></h2>
					<div class="exhibitio-exhibition-grid">
						<?php foreach ( $gallery as $image ) : ?>
							<?php $caption = wp_get_attachment_caption( $image ); ?>
							<figure>
								<?php echo wp_get_attachment_image( $image, 'large' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WordPress image markup. ?>
								<?php if ( $caption ) : ?><figcaption><?php echo esc_html( $caption ); ?></figcaption><?php endif; ?>
							</figure>
						<?php endforeach; ?>
					</div>
				</section>
			<?php endif; ?>
		</article>
		<?php
		get_template_part( 'template-parts/exhibition/related', null, array(
			'id'      => 'exhibitio-exhibition-related-publications',
			'heading' => __( 'Related Publications', 'exhibitio' ),
			'posts'   => exhibitio_exhibition_related_posts( $id, 'publications', 'book' ),
		) );
		get_template_part( 'template-parts/exhibition/related', null, array(
			'id'      => 'exhibitio-exhibition-related-exhibitions',
			'heading' => __( 'Related Exhibitions', 'exhibitio' ),
			'posts'   => exhibitio_exhibition_related_posts( $id, 'related_exhibitions', 'exhibit' ),
		) );
		get_template_part( 'template-parts/event/related-exhibition-events', null, array( 'exhibition_id' => $id ) );
		?>
		<p><a href="<?php echo esc_url( $archive ); ?>"><?php esc_html_e( 'Back to Exhibitions', 'exhibitio' ); ?></a></p>
		<?php comments_template(); ?>
	<?php endwhile; ?>
</main>
<?php get_footer(); ?>
