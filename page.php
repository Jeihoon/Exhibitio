<?php
/**
 * Exhibitio default page template.
 *
 * @package Exhibitio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary" class="site-main container" style="margin-top: 30px;">
	<div class="content-area">
		<?php
		while ( have_posts() ) :
			the_post();

			get_template_part( 'template-parts/page/content', 'page' );

			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
		endwhile;
		?>
	</div><!-- .content-area -->
</main><!-- .site-main -->

<?php
get_footer();
