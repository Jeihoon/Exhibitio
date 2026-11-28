<article id="post-<?php the_ID(); ?>" <?php post_class('blog-card'); ?>>

  <!-- Featured Image -->
  <a href="<?php the_permalink(); ?>" class="blog-thumb">
    <?php if ( has_post_thumbnail() ) : ?>
      <?php the_post_thumbnail('medium_large', ['alt' => esc_attr(get_the_title())]); ?>
    <?php else : ?>
      <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/placeholder.jpg' ); ?>" alt="<?php the_title_attribute(); ?>">
    <?php endif; ?>
  </a>

  <div class="blog-content">

    <!-- Meta (moved above title) -->
    <div class="blog-meta">
      <!-- Date -->
      <span class="date">
        <a href="<?php echo esc_url( get_day_link( get_the_time('Y'), get_the_time('m'), get_the_time('d') ) ); ?>">
          <?php echo esc_html( get_the_date() ); ?>
        </a>
      </span>

      <!-- Author -->
      <span class="author">
        <a href="<?php echo esc_url( get_author_posts_url( get_the_author_meta('ID') ) ); ?>">
          <?php echo esc_html( get_the_author() ); ?>
        </a>
      </span>

      <!-- Categories -->
      <span class="category">
        <?php
        $categories = get_the_category();
        if ( ! empty( $categories ) ) {
          $cats = [];
          foreach ( $categories as $cat ) {
            $cats[] = sprintf(
              '<a href="%s">%s</a>',
              esc_url( get_category_link( $cat->term_id ) ),
              esc_html( $cat->name )
            );
          }
          echo implode( ', ', $cats );
        }
        ?>
      </span>
    </div><!-- /.blog-meta -->

    <!-- Title -->
    <h2 class="blog-title">
      <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
    </h2>

    <!-- Excerpt -->
    <div class="blog-excerpt">
      <?php
      // Generate excerpt if not manually set
      $excerpt = get_the_excerpt();
      if ( empty( $excerpt ) ) {
        $content = apply_filters('the_content', get_the_content());
        $excerpt = wp_trim_words( wp_strip_all_tags( $content ), 25, '...' );
      }
      echo '<p>' . wp_kses_post( $excerpt ) . '</p>';
      ?>
    </div>

    <!-- Read More -->
    <a href="<?php the_permalink(); ?>" class="read-more">
      <?php esc_html_e( 'Continue Reading', 'exhibitio' ); ?>
    </a>

  </div><!-- /.blog-content -->

</article>
