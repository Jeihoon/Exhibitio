<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
if ( ! exhibitio_event_post_type() ) {
	get_template_part( 'archive' );
	return;
}
get_header();
$past = 'past' === get_query_var( 'exhibitio_event_view' );
$selected = exhibitio_event_category_id( get_query_var( 'exhibitio_event_category' ) );
$terms = get_terms( array( 'taxonomy' => 'event_category', 'hide_empty' => true ) );
?>
<main id="primary" class="site-main container exhibitio-events">
	<header class="exhibitio-event-header">
		<h1><?php echo $past ? esc_html__( 'Past Events', 'exhibitio' ) : esc_html__( 'Upcoming Events', 'exhibitio' ); ?></h1>
		<nav class="exhibitio-event-navigation" aria-label="<?php esc_attr_e( 'Event listings', 'exhibitio' ); ?>">
			<ul>
				<li><a href="<?php echo esc_url( exhibitio_event_archive_url( false, $selected ) ); ?>" <?php if ( ! $past ) : ?>aria-current="page"<?php endif; ?>><?php esc_html_e( 'Upcoming Events', 'exhibitio' ); ?></a></li>
				<li><a href="<?php echo esc_url( exhibitio_event_archive_url( true, $selected ) ); ?>" <?php if ( $past ) : ?>aria-current="page"<?php endif; ?>><?php esc_html_e( 'Past Events', 'exhibitio' ); ?></a></li>
			</ul>
		</nav>
		<?php if ( $terms && ! is_wp_error( $terms ) ) : ?>
			<form class="exhibitio-event-filter" method="get" action="<?php echo esc_url( exhibitio_event_archive_url( $past ) ); ?>">
				<?php if ( ! exhibitio_event_pretty_urls() ) : ?>
					<input type="hidden" name="post_type" value="event">
					<?php if ( $past ) : ?><input type="hidden" name="exhibitio_event_view" value="past"><?php endif; ?>
				<?php endif; ?>
				<label for="exhibitio-event-category"><?php esc_html_e( 'Event category', 'exhibitio' ); ?></label>
				<select name="exhibitio_event_category" id="exhibitio-event-category">
					<option value="0"><?php esc_html_e( 'All categories', 'exhibitio' ); ?></option>
					<?php foreach ( $terms as $term ) : ?>
						<option value="<?php echo esc_attr( $term->term_id ); ?>" <?php selected( $selected, $term->term_id ); ?>><?php echo esc_html( $term->name ); ?></option>
					<?php endforeach; ?>
				</select>
				<button type="submit" class="exhibitio-event-button"><?php esc_html_e( 'Filter', 'exhibitio' ); ?></button>
				<?php if ( $selected ) : ?><a href="<?php echo esc_url( exhibitio_event_archive_url( $past ) ); ?>"><?php esc_html_e( 'Clear filter', 'exhibitio' ); ?></a><?php endif; ?>
			</form>
		<?php endif; ?>
	</header>
	<?php if ( have_posts() ) : ?>
		<div class="exhibitio-event-list">
			<?php while ( have_posts() ) : ?>
				<?php the_post(); ?>
				<?php get_template_part( 'template-parts/event/row' ); ?>
			<?php endwhile; ?>
		</div>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p><?php echo $selected ? esc_html__( 'No events match this category.', 'exhibitio' ) : esc_html__( 'No events to display in this listing.', 'exhibitio' ); ?></p>
	<?php endif; ?>
</main>
<?php get_footer(); ?>
