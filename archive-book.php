<?php if(!defined('ABSPATH'))exit;get_header(); ?>
<main id="primary" class="site-main container exhibitio-books"><header class="books-heading"><h2 class="books-archive-title">
    <?php esc_html_e( 'Books & Stories', 'exhibitio' ); ?>
</h2></header>
<?php if(have_posts()): while(have_posts()):the_post();get_template_part('template-parts/book/content','book');endwhile;the_posts_pagination();else: ?><p><?php esc_html_e('No books found.','exhibitio'); ?></p><?php endif; ?></main>
<?php get_footer(); ?>
