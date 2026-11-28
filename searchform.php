<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
  <label>
    <span class="screen-reader-text"><?php _e( 'Search for:', 'exhibitio' ); ?></span>
    <input type="search" class="search-field" placeholder="<?php esc_attr_e( 'Search …', 'exhibitio' ); ?>" value="<?php echo get_search_query(); ?>" name="s" />
  </label>
  <button type="submit" class="search-submit"><i class="fas fa-search"></i></button>
</form>
