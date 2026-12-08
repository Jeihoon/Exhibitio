<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
$types = get_terms( array( 'taxonomy' => 'publication_type', 'hide_empty' => true ) );
$selected_type = exhibitio_publication_filter_id();
?>
<main id="primary" class="site-main container exhibitio-books">
	<header class="books-heading">
		<h1 class="books-archive-title"><?php esc_html_e( 'Publications', 'exhibitio' ); ?></h1>
		<?php if ( $types && ! is_wp_error( $types ) ) : ?>
			<form class="book-filter" method="get" action="<?php echo esc_url( get_post_type_archive_link( 'book' ) ); ?>">
				<?php if ( ! get_option( 'permalink_structure' ) ) : ?>
					<input type="hidden" name="post_type" value="book">
				<?php endif; ?>
				<label for="exhibitio-publication-type"><?php esc_html_e( 'Publication type', 'exhibitio' ); ?></label>
				<select id="exhibitio-publication-type" name="exhibitio_publication_type">
					<option value="0"><?php esc_html_e( 'All types', 'exhibitio' ); ?></option>
					<?php foreach ( $types as $type ) : ?>
						<option value="<?php echo esc_attr( $type->term_id ); ?>" <?php selected( $selected_type, $type->term_id ); ?>><?php echo esc_html( $type->name ); ?></option>
					<?php endforeach; ?>
				</select>
				<button type="submit"><?php esc_html_e( 'Filter', 'exhibitio' ); ?></button>
				<?php if ( $selected_type ) : ?>
					<a href="<?php echo esc_url( get_post_type_archive_link( 'book' ) ); ?>"><?php esc_html_e( 'Clear filter', 'exhibitio' ); ?></a>
				<?php endif; ?>
			</form>
		<?php endif; ?>
	</header>
	<?php if ( have_posts() ) : ?>
		<div class="exhibitio-publication-grid">
			<?php while ( have_posts() ) : the_post(); ?>
				<?php get_template_part( 'template-parts/book/content', 'book' ); ?>
			<?php endwhile; ?>
		</div>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p><?php echo $selected_type ? esc_html__( 'No publications match this type.', 'exhibitio' ) : esc_html__( 'No publications found.', 'exhibitio' ); ?></p>
	<?php endif; ?>
</main>
<?php get_footer(); ?>
