<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$related = $args['posts'] ?? array();
if ( ! $related ) {
	return;
}
?>
<section class="exhibitio-exhibition-related" aria-labelledby="<?php echo esc_attr( $args['id'] ); ?>">
	<h2 id="<?php echo esc_attr( $args['id'] ); ?>"><?php echo esc_html( $args['heading'] ); ?></h2>
	<ul>
		<?php foreach ( $related as $related_post ) : ?>
			<li><a href="<?php echo esc_url( get_permalink( $related_post ) ); ?>"><?php echo esc_html( get_the_title( $related_post ) ); ?></a></li>
		<?php endforeach; ?>
	</ul>
</section>
