<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! exhibitio_exhibition_post_type() ) {
	get_template_part( 'template-parts/exhibition/legacy-archive' );
	return;
}

get_header();
$view  = exhibitio_exhibition_view();
$views = exhibitio_exhibition_views();
?>
<main id="primary" class="site-main container exhibitio-exhibitions">
	<header class="exhibitio-exhibition-header">
		<h1><?php echo esc_html( $views[ $view ] ?? __( 'Exhibitions', 'exhibitio' ) ); ?></h1>
		<nav class="exhibitio-exhibition-filters" aria-label="<?php esc_attr_e( 'Exhibition listings', 'exhibitio' ); ?>">
			<ul>
				<?php foreach ( array( '' => __( 'All exhibitions', 'exhibitio' ) ) + $views as $key => $label ) : ?>
					<li><a href="<?php echo esc_url( exhibitio_exhibition_view_url( $key ) ); ?>" <?php if ( $key === $view ) : ?>aria-current="page"<?php endif; ?>><?php echo esc_html( $label ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</nav>
	</header>

	<?php if ( $view ) : ?>
		<?php if ( have_posts() ) : ?>
			<div class="exhibitio-exhibition-list">
				<?php while ( have_posts() ) : ?>
					<?php the_post(); ?>
					<?php get_template_part( 'template-parts/exhibition/row' ); ?>
				<?php endwhile; ?>
			</div>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<p><?php esc_html_e( 'No exhibitions to display in this listing.', 'exhibitio' ); ?></p>
		<?php endif; ?>
	<?php else : ?>
		<?php foreach ( array( 'permanent', 'special', 'upcoming' ) as $section ) : ?>
			<?php $preview = exhibitio_exhibition_preview( $section ); ?>
			<section class="exhibitio-exhibition-group" aria-labelledby="<?php echo esc_attr( 'exhibition-group-' . $section ); ?>">
				<h2 id="<?php echo esc_attr( 'exhibition-group-' . $section ); ?>"><?php echo esc_html( $views[ $section ] ); ?></h2>
				<?php if ( $preview->have_posts() ) : ?>
					<div class="exhibitio-exhibition-list">
						<?php while ( $preview->have_posts() ) : ?>
							<?php $preview->the_post(); ?>
							<?php get_template_part( 'template-parts/exhibition/row', null, array( 'grouped' => true ) ); ?>
						<?php endwhile; ?>
					</div>
				<?php else : ?>
					<p><?php esc_html_e( 'No exhibitions to display in this listing.', 'exhibitio' ); ?></p>
				<?php endif; ?>
				<p class="exhibitio-exhibition-group-link">
					<a href="<?php echo esc_url( exhibitio_exhibition_view_url( $section ) ); ?>">
						<?php
						/* translators: %s: exhibition listing title. */
						printf( esc_html__( 'View all %s', 'exhibitio' ), esc_html( $views[ $section ] ) );
						?>
					</a>
				</p>
			</section>
			<?php wp_reset_postdata(); ?>
		<?php endforeach; ?>
		<p><a href="<?php echo esc_url( exhibitio_exhibition_view_url( 'past' ) ); ?>"><?php esc_html_e( 'Browse Past Exhibitions', 'exhibitio' ); ?></a></p>
	<?php endif; ?>
</main>
<?php get_footer(); ?>
