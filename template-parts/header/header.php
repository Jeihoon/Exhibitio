
<?php
/**
 * ==========================================================
 * EXHIBITIO — HEADER TEMPLATE
 * ==========================================================
 *
 * File: template-parts/header/header.php
 *
 * Features:
 * - Non-sticky top bar
 * - Customizer-controlled search visibility
 * - Sliding search dropdown
 * - Default, sticky and transparent logos
 * - Left and right navigation menus
 * - Mega menu support
 * - Ticket button
 * - Off-canvas panel
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * ==========================================================
 * HEADER SETTINGS
 * ==========================================================
 */

$show_search = (bool) get_theme_mod(
    'exhibitio_show_search',
    true
);

$ticket_url = get_theme_mod(
    'exhibitio_ticket_button_url',
    '#'
);

$ticket_text = get_theme_mod(
    'exhibitio_ticket_button_text',
    'Ticket & Admission'
);

/**
 * ==========================================================
 * LOGO SETTINGS
 * ==========================================================
 */

$alt_text              = get_bloginfo( 'name' );
$exhibitio_logo_markup = array(
	'img' => array_fill_keys(
		array( 'alt', 'class', 'decoding', 'fetchpriority', 'height', 'loading', 'sizes', 'src', 'srcset', 'width' ),
		true
	),
);
$exhibitio_render_logo = static function ( $setting, $state, $attributes = array() ) use ( $alt_text ) {
	$id = (int) get_theme_mod( $setting, 0 );
	if ( $id <= 0 || ! wp_attachment_is_image( $id ) ) {
		return '';
	}

	$image = wp_get_attachment_image(
		$id,
		'full',
		false,
		array_merge(
			array(
				'class' => 'logo-img logo-' . $state,
				'alt'   => $alt_text,
			),
			'custom_logo' === $setting ? array() : array(
				'decoding' => 'async',
				'loading'  => 'lazy',
				'sizes'    => '(max-width: 768px) 180px, 240px',
			),
			$attributes
		)
	);

	return is_string( $image ) ? trim( $image ) : '';
};

$exhibitio_logo_default = $exhibitio_render_logo( 'exhibitio_logo_default', 'default', array( 'loading' => 'eager' ) );
if ( '' === $exhibitio_logo_default ) {
	$exhibitio_logo_default = $exhibitio_render_logo( 'custom_logo', 'default', array( 'loading' => 'eager' ) );
}
$exhibitio_logo_sticky      = $exhibitio_render_logo( 'exhibitio_logo_sticky', 'sticky' );
$exhibitio_logo_transparent = $exhibitio_render_logo( 'exhibitio_logo_transparent', 'transparent', array( 'fetchpriority' => 'low' ) );
$exhibitio_header_classes   = array( 'site-header' );
if ( ! empty( $args['exhibitio_transparent_hero'] ) ) {
	$exhibitio_header_classes[] = 'has-transparent-hero';
}
if ( '' !== $exhibitio_logo_sticky ) {
	$exhibitio_header_classes[] = 'has-sticky-logo';
}
if ( '' !== $exhibitio_logo_transparent ) {
	$exhibitio_header_classes[] = 'has-transparent-logo';
}

?>

<?php
/**
 * ==========================================================
 * TOP BAR
 * ==========================================================
 *
 * Outside the sticky header.
 */

get_template_part(
    'template-parts/topbar/top-bar'
);
?>


<?php if ( get_theme_mod( 'exhibitio_sticky_header', false ) ) : ?>
	<span id="exhibitio-sticky-anchor" aria-hidden="true"></span>
<?php endif; ?>

<!-- ======================================================
     MAIN HEADER
====================================================== -->

<header
    class="<?php echo esc_attr( implode( ' ', $exhibitio_header_classes ) ); ?>"
    role="banner"
    id="site-header"
>

    <!-- Skip Link -->
    <a
        class="skip-link screen-reader-text"
        href="#primary"
    >
        <?php
        esc_html_e(
            'Skip to content',
            'exhibitio'
        );
        ?>
    </a>


    <div class="container header-grid">



<!-- ==================================================
     LEFT — BURGER / OFF-CANVAS TOGGLE
================================================== -->

<div class="header-left">

    <button
        type="button"
        class="offcanvas-toggle"
        aria-label="<?php esc_attr_e( 'Open Menu', 'exhibitio' ); ?>"
		data-close-label="<?php esc_attr_e( 'Close Menu', 'exhibitio' ); ?>"
        aria-controls="exhibitio-offcanvas"
        aria-expanded="false"
    >
        <span class="burger-bar"></span>
        <span class="burger-bar"></span>
        <span class="burger-bar"></span>
    </button>

</div>


        <!-- ==================================================
             CENTER — NAVIGATION + LOGO
        ================================================== -->

        <div class="header-center">


            <!-- LEFT NAVIGATION -->

            <?php if ( has_nav_menu( 'header_left' ) ) : ?>

                <nav
                    class="nav-left"
                    aria-label="<?php echo esc_attr__( 'Primary Left', 'exhibitio' ); ?>"
                >

                    <?php
                    wp_nav_menu(
                        array(
                            'theme_location' => 'header_left',
                            'container'      => false,
                            'fallback_cb'    => false,
                            'menu_class'     => 'menu header-left-menu',
                            'depth'          => 3,
                            'walker'         => new Exhibitio_Mega_Walker(),
                        )
                    );
                    ?>

                </nav>

            <?php endif; ?>


            <!-- ==================================================
                 SITE BRANDING / LOGO
            ================================================== -->

            <div class="site-branding">

                <a
                    class="header-logo"
                    href="<?php echo esc_url( home_url( '/' ) ); ?>"
                    aria-label="<?php echo esc_attr( $alt_text ); ?>"
                >

					<?php
					echo wp_kses( $exhibitio_logo_transparent, $exhibitio_logo_markup );
					echo wp_kses( $exhibitio_logo_sticky, $exhibitio_logo_markup );
					if ( '' !== $exhibitio_logo_default ) {
						echo wp_kses( $exhibitio_logo_default, $exhibitio_logo_markup );
					} else {
						echo '<span class="site-title site-title-text">' . esc_html( $alt_text ) . '</span>';
					}
					?>

                </a>

            </div><!-- .site-branding -->


            <!-- RIGHT NAVIGATION -->

            <?php if ( has_nav_menu( 'header_right' ) ) : ?>

                <nav
                    class="nav-right"
                    aria-label="<?php echo esc_attr__( 'Primary Right', 'exhibitio' ); ?>"
                >

                    <?php
                    wp_nav_menu(
                        array(
                            'theme_location' => 'header_right',
                            'container'      => false,
                            'fallback_cb'    => false,
                            'menu_class'     => 'menu header-right-menu',
                            'depth'          => 3,
                            'walker'         => new Exhibitio_Mega_Walker(),
                        )
                    );
                    ?>

                </nav>

            <?php endif; ?>


        </div><!-- .header-center -->


        <!-- ==================================================
             RIGHT — TICKET BUTTON + SEARCH
        ================================================== -->

        <div class="header-right">


            <!-- TICKET BUTTON -->

            <?php if ( ! empty( $ticket_url ) ) : ?>

                <a
                    href="<?php echo esc_url( $ticket_url ); ?>"
                    class="menu-button-link"
                >
                    <?php echo esc_html( $ticket_text ); ?>
                </a>

            <?php endif; ?>


            <!-- ==================================================
                 SEARCH ICON
                 Controlled by Customizer.
            ================================================== -->

            <?php if ( $show_search ) : ?>

                <div class="header-search-wrapper">

                    <button
                        type="button"
                        class="header-search-toggle"
                        aria-label="<?php esc_attr_e( 'Open Search', 'exhibitio' ); ?>"
                        aria-controls="searchBarDropdown"
                        aria-expanded="false"
                    >

                        <i
                            class="fas fa-search"
                            aria-hidden="true"
                        ></i>

                    </button>

                </div>

            <?php endif; ?>


        </div><!-- .header-right -->


    </div><!-- .container.header-grid -->



<?php if ( $show_search ) : ?>

    <div
        id="searchBarDropdown"
        class="search-bar-dropdown"
        aria-hidden="true"
        inert
    >

        <div class="container">

            <form
                role="search"
                method="get"
                action="<?php echo esc_url( home_url( '/' ) ); ?>"
            >

                <input
                    type="search"
                    name="s"
                    placeholder="<?php esc_attr_e( 'Search...', 'exhibitio' ); ?>"
                    aria-label="<?php esc_attr_e( 'Search...', 'exhibitio' ); ?>"
                />

                <button type="submit">
                    <?php esc_html_e( 'Search', 'exhibitio' ); ?>
                </button>

            </form>

        </div>

    </div>

<?php endif; ?>

</header><!-- .site-header -->
