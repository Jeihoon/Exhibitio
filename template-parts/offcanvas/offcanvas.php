<?php if ( ! defined( 'ABSPATH' ) ) exit;
$panel_id    = 'exhibitio-offcanvas';
$backdrop_id = 'exhibitio-offcanvas-backdrop';

// Get customizer values
$logo_id  = get_theme_mod( 'exhibitio_offcanvas_logo', 0 );
$address  = get_theme_mod( 'exhibitio_offcanvas_address', '' );
$socials  = [
    'facebook'  => get_theme_mod( 'exhibitio_offcanvas_facebook', '' ),
    'twitter'   => get_theme_mod( 'exhibitio_offcanvas_twitter', '' ),
    'instagram' => get_theme_mod( 'exhibitio_offcanvas_instagram', '' ),
    'youtube'   => get_theme_mod( 'exhibitio_offcanvas_youtube', '' ),
];
?>
<div id="<?php echo esc_attr( $backdrop_id ); ?>" class="offcanvas-backdrop" hidden></div>

<aside id="<?php echo esc_attr( $panel_id ); ?>"
       class="offcanvas-panel"
       role="dialog"
		aria-modal="true"
       aria-label="<?php esc_attr_e( 'Off-Canvas Menu', 'exhibitio' ); ?>"
       aria-hidden="true"
		inert
       tabindex="-1">

  <button type="button" class="offcanvas-close" aria-label="<?php esc_attr_e( 'Close panel', 'exhibitio' ); ?>">×</button>

  <div class="offcanvas-inner">

    <?php if ( $logo_id ) : ?>
      <div class="offcanvas-branding">
        <?php echo wp_get_attachment_image( $logo_id, 'full', false, [ 'class' => 'offcanvas-logo' ] ); ?>
      </div>
    <?php endif; ?>

    <?php if ( has_nav_menu( 'mobile' ) ) : ?>
      <nav class="offcanvas-nav" aria-label="<?php esc_attr_e( 'Mobile Menu', 'exhibitio' ); ?>">
        <?php
        wp_nav_menu([
          'theme_location' => 'mobile',
          'container'      => false,
          'menu_class'     => 'menu offcanvas-menu',
          'depth'          => 3,
          'walker'         => new Exhibitio_Offcanvas_Walker(),
        ]);
        ?>
      </nav>
    <?php else : ?>
      <p><?php esc_html_e( 'Assign a menu to the Mobile / Off Canvas location.', 'exhibitio' ); ?></p>
    <?php endif; ?>

    <?php if ( $address || array_filter( $socials ) ) : ?>
      <div class="offcanvas-footer">
  <?php if ($addr = get_theme_mod('exhibitio_offcanvas_address')) : ?>
    <div class="offcanvas-address">
      <?php echo wp_kses_post(nl2br($addr)); ?>
    </div>
  <?php endif; ?>

  <?php if ($phone = get_theme_mod('exhibitio_offcanvas_phone')) : ?>
    <div class="offcanvas-phone">
      <i class="fas fa-phone"></i>
      <a href="tel:<?php echo esc_attr($phone); ?>"><?php echo esc_html($phone); ?></a>
    </div>
  <?php endif; ?>

  <?php if ($email = get_theme_mod('exhibitio_offcanvas_email')) : ?>
    <div class="offcanvas-email">
      <i class="fas fa-envelope"></i>
      <a href="mailto:<?php echo antispambot($email); ?>"><?php echo esc_html($email); ?></a>
    </div>
  <?php endif; ?>

  <?php if (
    get_theme_mod('exhibitio_offcanvas_facebook') ||
    get_theme_mod('exhibitio_offcanvas_twitter') ||
    get_theme_mod('exhibitio_offcanvas_instagram')
  ) : ?>
    <div class="offcanvas-social">
      <ul class="social-links">
        <?php if ($fb = get_theme_mod('exhibitio_offcanvas_facebook')) : ?>
          <li><a href="<?php echo esc_url($fb); ?>"><i class="fab fa-facebook-f"></i></a></li>
        <?php endif; ?>
        <?php if ($tw = get_theme_mod('exhibitio_offcanvas_twitter')) : ?>
          <li><a href="<?php echo esc_url($tw); ?>"><i class="fab fa-twitter"></i></a></li>
        <?php endif; ?>
        <?php if ($ig = get_theme_mod('exhibitio_offcanvas_instagram')) : ?>
          <li><a href="<?php echo esc_url($ig); ?>"><i class="fab fa-instagram"></i></a></li>
        <?php endif; ?>
      </ul>
    </div>
  <?php endif; ?>
</div>

    <?php endif; ?>

  </div>
</aside>
