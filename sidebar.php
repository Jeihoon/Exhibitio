<?php
if ( ! defined( 'ABSPATH' ) ) exit;
?>
<aside id="secondary" class="sidebar" role="complementary" aria-label="<?php esc_attr_e('Main Sidebar', 'exhibitio'); ?>">
  <?php
    if ( is_active_sidebar( 'sidebar-1' ) ) {
      dynamic_sidebar( 'sidebar-1' );
    } else {
      echo '<p>' . esc_html__( 'Add widgets to “Main Sidebar” in Appearance → Widgets.', 'exhibitio' ) . '</p>';
    }
  ?>
</aside>
