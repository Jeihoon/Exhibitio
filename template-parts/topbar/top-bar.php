<?php
if ( ! defined( 'ABSPATH' ) ) exit;

if ( ! is_active_sidebar( 'top-bar' ) ) {
  return;
}
?>
<div class="top-bar" role="region" aria-label="<?php esc_attr_e( 'Top Bar', 'exhibitio' ); ?>">
  <div class="container top-bar-inner">
    <?php dynamic_sidebar( 'top-bar' ); ?>
  </div>
</div>
