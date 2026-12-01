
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

$logo_default_id = (int) get_theme_mod(
    'exhibitio_logo_default',
    0
);

$logo_sticky_id = (int) get_theme_mod(
    'exhibitio_logo_sticky',
    0
);

$logo_transparent_id = (int) get_theme_mod(
    'exhibitio_logo_transparent',
    0
);

$alt_text = get_bloginfo( 'name' );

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


<?php if ( $show_search ) : ?>

    <!-- ==================================================
         SEARCH DROPDOWN
         ==================================================
         Appears behind header and slides down.
    ================================================== -->

    <div
        id="searchBarDropdown"
        class="search-bar-dropdown"
        aria-hidden="true"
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


<!-- ======================================================
     MAIN HEADER
====================================================== -->

<header
    class="site-header"
    role="banner"
    id="site-header"
>

    <!-- Skip Link -->
    <a
        class="skip-link screen-reader-text"
        href="#site-content"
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

                    /**
                     * TRANSPARENT LOGO
                     */

                    if ( $logo_transparent_id ) {

                        echo wp_get_attachment_image(
                            $logo_transparent_id,
                            'full',
                            false,
                            array(
                                'class'         => 'logo-img logo-transparent',
                                'alt'           => $alt_text,
                                'decoding'      => 'async',
                                'loading'       => 'lazy',
                                'sizes'         => '(max-width: 768px) 180px, 240px',
                                'fetchpriority' => 'low',
                            )
                        );
                    }


                    /**
                     * STICKY LOGO
                     */

                    if ( $logo_sticky_id ) {

                        echo wp_get_attachment_image(
                            $logo_sticky_id,
                            'full',
                            false,
                            array(
                                'class'    => 'logo-img logo-sticky',
                                'alt'      => $alt_text,
                                'decoding' => 'async',
                                'loading'  => 'lazy',
                                'sizes'    => '(max-width: 768px) 180px, 240px',
                            )
                        );
                    }


                    /**
                     * DEFAULT LOGO
                     */

                    if ( $logo_default_id ) {

                        echo wp_get_attachment_image(
                            $logo_default_id,
                            'full',
                            false,
                            array(
                                'class'    => 'logo-img logo-default',
                                'alt'      => $alt_text,
                                'decoding' => 'async',
                                'loading'  => 'eager',
                                'sizes'    => '(max-width: 768px) 180px, 240px',
                            )
                        );

                    } elseif ( has_custom_logo() ) {

                        /**
                         * WordPress custom logo fallback.
                         */

                        $custom_logo_id = (int) get_theme_mod(
                            'custom_logo'
                        );

                        echo wp_get_attachment_image(
                            $custom_logo_id,
                            'full',
                            false,
                            array(
                                'class'   => 'logo-img logo-default',
                                'alt'     => $alt_text,
                                'loading' => 'eager',
                            )
                        );

                    } else {

                        /**
                         * Site title fallback.
                         */

                        echo '<span class="site-title site-title-text">'
                            . esc_html( $alt_text )
                            . '</span>';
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



</header><!-- .site-header -->
