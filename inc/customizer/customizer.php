<?php
if ( ! defined( 'ABSPATH' ) ) exit;



/**
 * Register the existing Exhibitio theme controls only after
 * WordPress initializes WP_Customize_Manager.
 */
add_action( 'customize_register', function ( $wp_customize ) {
    if ( ! $wp_customize->get_panel( 'exhibitio_panel' ) ) {
        $wp_customize->add_panel( 'exhibitio_panel', [
            'title'       => __( 'Exhibitio Options', 'exhibitio' ),
            'description' => __( 'Theme-wide settings.', 'exhibitio' ),
            'priority'    => 160,
        ] );
    }

    /**
     * ========================
     * TICKET BUTTON
     * ========================
     */
    $wp_customize->add_section( 'exhibitio_ticket_button', [
        'title'    => __( 'Ticket Button', 'exhibitio' ),
        'priority' => 40,
        'panel'    => 'exhibitio_panel',
    ] );

    $wp_customize->add_setting( 'exhibitio_ticket_button_url', [
        'default'           => '#',
        'sanitize_callback' => 'esc_url_raw',
    ] );
    $wp_customize->add_control( 'exhibitio_ticket_button_url', [
        'label'   => __( 'Button URL', 'exhibitio' ),
        'section' => 'exhibitio_ticket_button',
        'type'    => 'url',
    ] );

    $wp_customize->add_setting( 'exhibitio_ticket_button_text', [
        'default'           => __( 'Ticket & Admission', 'exhibitio' ),
        'sanitize_callback' => 'sanitize_text_field',
    ] );
    $wp_customize->add_control( 'exhibitio_ticket_button_text', [
        'label'   => __( 'Button Text', 'exhibitio' ),
        'section' => 'exhibitio_ticket_button',
        'type'    => 'text',
    ] );

    /**
     * ========================
     * COLORS
     * ========================
     */
    $wp_customize->add_section( 'exhibitio_colors', [
        'title'       => __( 'Colors', 'exhibitio' ),
        'description' => __( 'Choose the main and accent colors for the theme.', 'exhibitio' ),
        'priority'    => 10,
        'panel'       => 'exhibitio_panel',
    ] );

    $wp_customize->add_setting( 'exhibitio_main_color', [
        'default'           => '#373e43',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'postMessage',
    ] );
    $wp_customize->add_control( new WP_Customize_Color_Control(
        $wp_customize,
        'exhibitio_main_color',
        [
            'section'     => 'exhibitio_colors',
            'label'       => __( 'Main Color', 'exhibitio' ),
            'description' => __( 'Used for headings and primary theme elements.', 'exhibitio' ),
        ]
    ) );

    $wp_customize->add_setting( 'exhibitio_accent_color', [
        'default'           => '#503AA8',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'postMessage',
    ] );
    $wp_customize->add_control( new WP_Customize_Color_Control(
        $wp_customize,
        'exhibitio_accent_color',
        [
            'section'     => 'exhibitio_colors',
            'label'       => __( 'Accent Color', 'exhibitio' ),
            'description' => __( 'Used for links, buttons and highlights.', 'exhibitio' ),
        ]
    ) );

    /**
     * ========================
     * TOP BAR
     * ========================
     */
    $wp_customize->add_section( 'exhibitio_topbar', [
        'title'    => __( 'Top Bar', 'exhibitio' ),
        'priority' => 20,
        'panel'    => 'exhibitio_panel',
    ] );

    $wp_customize->add_setting( 'exhibitio_topbar_visibility', [
        'default'           => 'both',
        'sanitize_callback' => function( $value ) {
            $valid = [ 'both', 'desktop', 'mobile', 'none' ];
            return in_array( $value, $valid, true ) ? $value : 'both';
        },
        'transport'         => 'refresh',
    ] );
    $wp_customize->add_control( 'exhibitio_topbar_visibility', [
        'type'     => 'radio',
        'section'  => 'exhibitio_topbar',
        'label'    => __( 'Top Bar Visibility', 'exhibitio' ),
        'choices'  => [
            'both'    => __( 'Show on desktop & mobile', 'exhibitio' ),
            'desktop' => __( 'Show on desktop only', 'exhibitio' ),
            'mobile'  => __( 'Show on mobile only', 'exhibitio' ),
            'none'    => __( 'Hide completely', 'exhibitio' ),
        ],
    ] );

    // Top bar appearance: background, text, links and link hover.
    $topbar_colors = [
        'exhibitio_topbar_bg_color' => [ 'Top Bar Background Color', '#ffffff' ],
        'exhibitio_topbar_text_color' => [ 'Top Bar Text Color', '#7b7e86' ],
        'exhibitio_topbar_link_color' => [ 'Top Bar Link Color', '#222222' ],
        'exhibitio_topbar_link_hover_color' => [ 'Top Bar Link Hover Color', '#503AA8' ],
    ];

    foreach ( $topbar_colors as $setting_id => $details ) {
        $wp_customize->add_setting( $setting_id, [
            'default'           => $details[1],
            'sanitize_callback' => 'sanitize_hex_color',
            'transport'         => 'postMessage',
        ] );
        $wp_customize->add_control( new WP_Customize_Color_Control(
            $wp_customize,
            $setting_id,
            [
                'section' => 'exhibitio_topbar',
                'label'   => __( $details[0], 'exhibitio' ),
            ]
        ) );
    }

    /**
     * ========================
     * HEADER
     * ========================
     */
    $wp_customize->add_section( 'exhibitio_header', [
        'title'    => __( 'Header', 'exhibitio' ),
        'priority' => 30,
        'panel'    => 'exhibitio_panel',
    ] );

    $wp_customize->add_setting( 'exhibitio_sticky_header', [
        'default'           => false,
        'sanitize_callback' => function( $value ) { return (bool) $value; },
        'transport'         => 'refresh',
    ] );
    $wp_customize->add_control( 'exhibitio_sticky_header', [
        'type'     => 'checkbox',
        'section'  => 'exhibitio_header',
        'label'    => __( 'Enable Sticky Header', 'exhibitio' ),
        'description' => __( 'Keeps the header fixed to the top when scrolling.', 'exhibitio' ),
    ] );

	$wp_customize->add_setting(
		'exhibitio_transparent_header',
		array(
			'type'              => 'theme_mod',
			'default'           => false,
			'sanitize_callback' => 'wp_validate_boolean',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		'exhibitio_transparent_header',
		array(
			'type'        => 'checkbox',
			'section'     => 'exhibitio_header',
			'label'       => __( 'Enable transparent homepage header', 'exhibitio' ),
			'description' => __( 'Overlays the header on the homepage hero when the slider has valid content.', 'exhibitio' ),
		)
	);

    // Logo settings
    $logos = [
        'default'     => __( 'Default Logo', 'exhibitio' ),
        'sticky'      => __( 'Sticky Logo', 'exhibitio' ),
        'transparent' => __( 'Transparent Header Logo', 'exhibitio' ),
    ];
    foreach ( $logos as $slug => $label ) {
        $key = "exhibitio_logo_{$slug}";
        $wp_customize->add_setting( $key, [
            'default'           => 0,
            'sanitize_callback' => 'absint',
            'transport'         => 'refresh',
        ] );
        $wp_customize->add_control( new WP_Customize_Media_Control(
            $wp_customize,
            $key,
            [
                'section'   => 'exhibitio_header',
                'label'     => $label,
                'mime_type' => 'image',
            ]
        ) );
    }

    $wp_customize->add_setting( 'exhibitio_logo_width', [
        'default'           => 160,
        'sanitize_callback' => 'absint',
        'transport'         => 'postMessage',
    ] );
    $wp_customize->add_control( 'exhibitio_logo_width', [
        'type'        => 'number',
        'section'     => 'exhibitio_header',
        'label'       => __( 'Logo Width (px)', 'exhibitio' ),
        'input_attrs' => [ 'min' => 60, 'max' => 400, 'step' => 1 ],
    ] );

    $wp_customize->add_setting( 'exhibitio_logo_pad_y', [
        'default'           => 0,
        'sanitize_callback' => 'absint',
        'transport'         => 'postMessage',
    ] );
    $wp_customize->add_control( 'exhibitio_logo_pad_y', [
        'type'        => 'number',
        'section'     => 'exhibitio_header',
        'label'       => __( 'Logo Padding Y (px)', 'exhibitio' ),
        'input_attrs' => [ 'min' => 0, 'max' => 60, 'step' => 1 ],
    ] );

    $wp_customize->add_setting( 'exhibitio_logo_pad_x', [
        'default'           => 0,
        'sanitize_callback' => 'absint',
        'transport'         => 'postMessage',
    ] );
    $wp_customize->add_control( 'exhibitio_logo_pad_x', [
        'type'        => 'number',
        'section'     => 'exhibitio_header',
        'label'       => __( 'Logo Padding X (px)', 'exhibitio' ),
        'input_attrs' => [ 'min' => 0, 'max' => 60, 'step' => 1 ],
    ] );

    /**
     * ========================
     * OFF-CANVAS PANEL
     * ========================
     */
    $wp_customize->add_section( 'exhibitio_offcanvas', [
        'title'    => __( 'Off-Canvas Panel', 'exhibitio' ),
        'priority' => 50,
        'panel'    => 'exhibitio_panel',
    ] );

    $wp_customize->add_setting( 'exhibitio_offcanvas_logo', [
        'default'           => 0,
        'sanitize_callback' => 'absint',
    ] );
    $wp_customize->add_control( new WP_Customize_Media_Control(
        $wp_customize,
        'exhibitio_offcanvas_logo',
        [
            'section'   => 'exhibitio_offcanvas',
            'label'     => __( 'Off-Canvas Logo', 'exhibitio' ),
            'mime_type' => 'image',
        ]
    ) );
    
    // Off-Canvas Address
    
    $wp_customize->add_setting( 'exhibitio_offcanvas_address', [
        'default'           => '',
        'sanitize_callback' => 'sanitize_textarea_field',
    ] );
    $wp_customize->add_control( 'exhibitio_offcanvas_address', [
        'type'    => 'textarea',
        'section' => 'exhibitio_offcanvas',
        'label'   => __( 'Off-Canvas Address', 'exhibitio' ),
    ] );
    
     // Phone

    $wp_customize->add_setting( 'exhibitio_offcanvas_phone', [
        'default'           => '',
        'sanitize_callback' => 'sanitize_text_field',
    ] );
    $wp_customize->add_control( 'exhibitio_offcanvas_phone', [
        'label'   => __( 'Phone Number', 'exhibitio' ),
        'section' => 'exhibitio_offcanvas',
        'type'    => 'text',
    ] );
    
    // Email

    $wp_customize->add_setting( 'exhibitio_offcanvas_email', [
        'default'           => '',
        'sanitize_callback' => 'sanitize_email',
    ] );
    $wp_customize->add_control( 'exhibitio_offcanvas_email', [
        'label'   => __( 'Email Address', 'exhibitio' ),
        'section' => 'exhibitio_offcanvas',
        'type'    => 'email',
    ] );
    
    // Social Links

    $socials = [ 'facebook' => 'Facebook', 'twitter' => 'Twitter', 'instagram' => 'Instagram', 'youtube' => 'YouTube' ];
    foreach ( $socials as $key => $label ) {
        $wp_customize->add_setting( "exhibitio_offcanvas_{$key}", [
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
        ] );
        $wp_customize->add_control( "exhibitio_offcanvas_{$key}", [
            'type'    => 'url',
            'section' => 'exhibitio_offcanvas',
            'label'   => sprintf( __( '%s URL', 'exhibitio' ), $label ),
        ] );
    }
    
 
/* ==========================================================
   HEADER — SEARCH VISIBILITY
========================================================== */

$wp_customize->add_setting(
    'exhibitio_show_search',
    array(
        'default'           => true,
        'sanitize_callback' => 'wp_validate_boolean',
        'transport'         => 'refresh',
    )
);

$wp_customize->add_control(
    'exhibitio_show_search',
    array(
        'type'        => 'checkbox',
        'section'     => 'exhibitio_header',
        'label'       => __( 'Display Search', 'exhibitio' ),
        'description' => __( 'Show or hide the search icon and search dropdown in the header.', 'exhibitio' ),
    )
);

   
/* ==========================================================
   FOOTER COPYRIGHT TEXT
========================================================== */

$wp_customize->add_setting( 'exhibitio_footer_copyright', [
    'default'           => '© {year} {site_name}. All Rights Reserved.',
    'sanitize_callback' => 'sanitize_text_field',
    'transport'         => 'refresh',
] );

$wp_customize->add_control( 'exhibitio_footer_copyright', [
    'label'       => __( 'Footer Copyright Text', 'exhibitio' ),
    'description' => __( 'Use {year} for the current year and {site_name} for your website name.', 'exhibitio' ),
    'section'     => 'exhibitio_footer_colors',
    'type'        => 'text',
] );


    /**
     * ========================
     * FOOTER COLORS
     * ========================
     */
    $wp_customize->add_section( 'exhibitio_footer_colors', [
        'title'    => __( 'Footer Colors', 'exhibitio' ),
        'priority' => 60,
        'panel'    => 'exhibitio_panel',
    ] );

    $wp_customize->add_setting( 'exhibitio_footer_bg', [
        'default'           => '#111111',
        'sanitize_callback' => 'sanitize_hex_color',
    ] );
    $wp_customize->add_control( new WP_Customize_Color_Control(
        $wp_customize,
        'exhibitio_footer_bg',
        [
            'label'   => __( 'Footer Background Color', 'exhibitio' ),
            'section' => 'exhibitio_footer_colors',
        ]
    ) );

    /* Footer background image and optional color overlay. */
    $wp_customize->add_setting( 'exhibitio_footer_background_image', [
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
        'transport'         => 'refresh',
    ] );
    $wp_customize->add_control( new WP_Customize_Image_Control(
        $wp_customize,
        'exhibitio_footer_background_image',
        [
            'label'       => __( 'Footer Background Image', 'exhibitio' ),
            'description' => __( 'Choose an image from the Media Library. Leave empty to use the footer background color.', 'exhibitio' ),
            'section'     => 'exhibitio_footer_colors',
        ]
    ) );

    $wp_customize->add_setting( 'exhibitio_footer_overlay_color', [
        'default'           => '#111111',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'refresh',
    ] );
    $wp_customize->add_control( new WP_Customize_Color_Control(
        $wp_customize,
        'exhibitio_footer_overlay_color',
        [
            'label'       => __( 'Footer Overlay Color', 'exhibitio' ),
            'description' => __( 'Color layered over the background image.', 'exhibitio' ),
            'section'     => 'exhibitio_footer_colors',
        ]
    ) );

    $wp_customize->add_setting( 'exhibitio_footer_overlay_opacity', [
        'default'           => 65,
        'sanitize_callback' => function ( $value ) {
            return max( 0, min( 100, absint( $value ) ) );
        },
        'transport'         => 'refresh',
    ] );
    $wp_customize->add_control( 'exhibitio_footer_overlay_opacity', [
        'label'       => __( 'Footer Overlay Opacity (%)', 'exhibitio' ),
        'description' => __( '0 = transparent image; 100 = solid overlay color.', 'exhibitio' ),
        'section'     => 'exhibitio_footer_colors',
        'type'        => 'number',
        'input_attrs' => [ 'min' => 0, 'max' => 100, 'step' => 1 ],
    ] );

    $wp_customize->add_setting( 'exhibitio_footer_background_position', [
        'default'           => 'center center',
        'sanitize_callback' => function ( $value ) {
            $allowed = [ 'center center', 'center top', 'center bottom', 'left center', 'right center' ];
            return in_array( $value, $allowed, true ) ? $value : 'center center';
        },
        'transport'         => 'refresh',
    ] );
    $wp_customize->add_control( 'exhibitio_footer_background_position', [
        'label'   => __( 'Footer Background Position', 'exhibitio' ),
        'section' => 'exhibitio_footer_colors',
        'type'    => 'select',
        'choices' => [
            'center center' => __( 'Center', 'exhibitio' ),
            'center top'    => __( 'Top', 'exhibitio' ),
            'center bottom' => __( 'Bottom', 'exhibitio' ),
            'left center'   => __( 'Left', 'exhibitio' ),
            'right center'  => __( 'Right', 'exhibitio' ),
        ],
    ] );

    $wp_customize->add_setting( 'exhibitio_footer_title_color', [
        'default'           => '#ffffff',
        'sanitize_callback' => 'sanitize_hex_color',
    ] );
    $wp_customize->add_control( new WP_Customize_Color_Control(
        $wp_customize,
        'exhibitio_footer_title_color',
        [
            'label'   => __( 'Footer Title Color', 'exhibitio' ),
            'section' => 'exhibitio_footer_colors',
        ]
    ) );

    $wp_customize->add_setting( 'exhibitio_footer_text_color', [
        'default'           => '#cccccc',
        'sanitize_callback' => 'sanitize_hex_color',
    ] );
    $wp_customize->add_control( new WP_Customize_Color_Control(
        $wp_customize,
        'exhibitio_footer_text_color',
        [
            'label'   => __( 'Footer Text Color', 'exhibitio' ),
            'section' => 'exhibitio_footer_colors',
        ]
    ) );


    // Footer hyperlink colors.
    $footer_link_colors = [
        'exhibitio_footer_link_color' => [
            'label'   => __( 'Footer Link Color', 'exhibitio' ),
            'default' => '#cccccc',
        ],
        'exhibitio_footer_link_hover_color' => [
            'label'   => __( 'Footer Link Hover Color', 'exhibitio' ),
            'default' => '#503AA8',
        ],
    ];

    foreach ( $footer_link_colors as $setting_id => $config ) {
        $wp_customize->add_setting( $setting_id, [
            'default'           => $config['default'],
            'sanitize_callback' => 'sanitize_hex_color',
            'transport'         => 'postMessage',
        ] );

        $wp_customize->add_control( new WP_Customize_Color_Control(
            $wp_customize,
            $setting_id,
            [
                'label'   => $config['label'],
                'section' => 'exhibitio_footer_colors',
            ]
        ) );
    }

} ); // End registration of general theme controls.

    /* ==========================================================
   TYPOGRAPHY HELPERS
========================================================== */
function exhibitio_google_font_choices() {
    return [
        'Jost' => 'Jost',
        'Roboto' => 'Roboto',
        'Open Sans' => 'Open Sans',
        'Lato' => 'Lato',
        'Montserrat' => 'Montserrat',
        'Poppins' => 'Poppins',
        'Inter' => 'Inter',
        'Nunito Sans' => 'Nunito Sans',
        'Raleway' => 'Raleway',
        'Oswald' => 'Oswald',
        'Ubuntu' => 'Ubuntu',
        'Source Sans 3' => 'Source Sans 3',
        'Work Sans' => 'Work Sans',
        'DM Sans' => 'DM Sans',
        'Manrope' => 'Manrope',
        'Merriweather' => 'Merriweather',
        'Playfair Display' => 'Playfair Display',
        'Lora' => 'Lora',
        'Libre Baskerville' => 'Libre Baskerville',
        'PT Sans' => 'PT Sans',
        'PT Serif' => 'PT Serif',
        'Noto Sans' => 'Noto Sans',
        'Noto Serif' => 'Noto Serif',
        'Roboto Slab' => 'Roboto Slab',
        'Cormorant Garamond' => 'Cormorant Garamond',
        'Bitter' => 'Bitter',
        'Figtree' => 'Figtree',
        'Outfit' => 'Outfit',

        // Additional Google Fonts
        'Old Standard TT' => 'Old Standard TT',
        'Cinzel' => 'Cinzel',
        'Diphylleia' => 'Diphylleia',
    ];
}
function exhibitio_sanitize_google_font( $value ) {
    $choices = exhibitio_google_font_choices();
    return isset( $choices[ $value ] ) ? $value : 'Jost';
}
function exhibitio_sanitize_typography_weight( $value ) {
    $allowed = [ '100', '200', '300', '400', '500', '600', '700', '800', '900' ];
    $value = (string) $value;
    return in_array( $value, $allowed, true ) ? $value : '400';
}
function exhibitio_sanitize_typography_size( $value ) {
    return max( 8, min( 120, absint( $value ) ) );
}

// Enqueue media scripts for logo uploaders
add_action( 'customize_controls_enqueue_scripts', function () {
    wp_enqueue_media();
} );

add_action( 'customize_register', function( $wp_customize ) {

    // PANEL
    if ( ! $wp_customize->get_panel( 'exhibitio_panel' ) ) {
        $wp_customize->add_panel( 'exhibitio_panel', [
            'title'       => __( 'Exhibitio Options', 'exhibitio' ),
            'description' => __( 'Theme-wide settings.', 'exhibitio' ),
            'priority'    => 160,
        ] );
    }

    /* ==========================================================
       TYPOGRAPHY — BODY AND H1–H6
    ========================================================== */
    $wp_customize->add_section( 'exhibitio_typography', [
        'title'       => __( 'Typography', 'exhibitio' ),
        'description' => __( 'Google Fonts, sizes and colors for body text and headings.', 'exhibitio' ),
        'priority'    => 35,
        'panel'       => 'exhibitio_panel',
    ] );

    foreach ( [
        'exhibitio_body_font'    => [ 'Body Google Font', 'Jost' ],
        'exhibitio_heading_font' => [ 'H1–H6 Google Font', 'Playfair Display' ],
    ] as $id => $config ) {
        $wp_customize->add_setting( $id, [
            'default' => $config[1],
            'sanitize_callback' => 'exhibitio_sanitize_google_font',
            'transport' => 'postMessage',
        ] );
        $wp_customize->add_control( $id, [
            'label' => $config[0],
            'section' => 'exhibitio_typography',
            'type' => 'select',
            'choices' => exhibitio_google_font_choices(),
        ] );
    }

    $sizes = [ 'body' => 17, 'h1' => 48, 'h2' => 40, 'h3' => 32, 'h4' => 26, 'h5' => 22, 'h6' => 18 ];
    foreach ( $sizes as $element => $default_size ) {
        $size_id = 'exhibitio_' . $element . '_font_size';
        $color_id = 'exhibitio_' . $element . '_color';
        $weight_id = 'exhibitio_' . $element . '_font_weight';
        $default_weight = $element === 'body' ? '400' : '700';
        $default_color = $element === 'body' ? '#7b7e86' : '#373e43';
        $label = strtoupper( $element );
        $wp_customize->add_setting( $size_id, [
            'default' => $default_size,
            'sanitize_callback' => 'exhibitio_sanitize_typography_size',
            'transport' => 'postMessage',
        ] );
        $wp_customize->add_control( $size_id, [
            'label' => sprintf( __( '%s Font Size (px)', 'exhibitio' ), $label ),
            'section' => 'exhibitio_typography',
            'type' => 'number',
            'input_attrs' => [ 'min' => 8, 'max' => 120, 'step' => 1 ],
        ] );
        $wp_customize->add_setting( $weight_id, [
            'default'           => $default_weight,
            'sanitize_callback' => 'exhibitio_sanitize_typography_weight',
            'transport'         => 'postMessage',
        ] );
        $wp_customize->add_control( $weight_id, [
            'label'   => sprintf( __( '%s Font Weight', 'exhibitio' ), $label ),
            'section' => 'exhibitio_typography',
            'type'    => 'select',
            'choices' => [
                '100' => __( '100 — Thin', 'exhibitio' ),
                '200' => __( '200 — Extra Light', 'exhibitio' ),
                '300' => __( '300 — Light', 'exhibitio' ),
                '400' => __( '400 — Regular', 'exhibitio' ),
                '500' => __( '500 — Medium', 'exhibitio' ),
                '600' => __( '600 — Semi Bold', 'exhibitio' ),
                '700' => __( '700 — Bold', 'exhibitio' ),
                '800' => __( '800 — Extra Bold', 'exhibitio' ),
                '900' => __( '900 — Black', 'exhibitio' ),
            ],
        ] );
        $wp_customize->add_setting( $color_id, [
            'default' => $default_color,
            'sanitize_callback' => 'sanitize_hex_color',
            'transport' => 'postMessage',
        ] );
        $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, $color_id, [
            'label' => sprintf( __( '%s Text Color', 'exhibitio' ), $label ),
            'section' => 'exhibitio_typography',
        ] ) );
    }

} ); // END customize_register



/* ==========================================================
   LOAD SELECTED GOOGLE FONTS
========================================================== */
add_action( 'wp_enqueue_scripts', function () {
    $choices = exhibitio_google_font_choices();
    $body = get_theme_mod( 'exhibitio_body_font', 'Jost' );
    $headings = get_theme_mod( 'exhibitio_heading_font', 'Playfair Display' );
    $body = isset( $choices[ $body ] ) ? $body : 'Jost';
    $headings = isset( $choices[ $headings ] ) ? $headings : 'Playfair Display';
    $families = [];
    foreach ( array_unique( [ $body, $headings ] ) as $family ) {
        $families[] = 'family=' . str_replace( '%20', '+', rawurlencode( $family ) ) . ':wght@100;200;300;400;500;600;700;800;900';
    }
    $url = 'https://fonts.googleapis.com/css2?' . implode( '&', $families ) . '&display=swap';
    wp_enqueue_style( 'exhibitio-customizer-google-fonts', $url, [], null );
}, 20 );

// === OUTPUT CUSTOM CSS ===
add_action( 'wp_head', function () {

    $main         = sanitize_hex_color( get_theme_mod( 'exhibitio_main_color', '#373e43' ) ) ?: '#373e43';
    $accent       = sanitize_hex_color( get_theme_mod( 'exhibitio_accent_color', '#503AA8' ) ) ?: '#503AA8';
    $footer_bg    = sanitize_hex_color( get_theme_mod( 'exhibitio_footer_bg', '#111111' ) ) ?: '#111111';
    $footer_image = esc_url( get_theme_mod( 'exhibitio_footer_background_image', '' ) );

	$footer_overlay_value = get_theme_mod( 'exhibitio_footer_overlay_color', '#111111' );
	$footer_overlay_hex   = is_string( $footer_overlay_value ) ? sanitize_hex_color( $footer_overlay_value ) : null;
	$footer_overlay_hex   = $footer_overlay_hex ?: '#111111';

    $footer_overlay_opacity = max( 0, min( 100, absint( get_theme_mod( 'exhibitio_footer_overlay_opacity', 65 ) ) ) ) / 100;
    $footer_position = get_theme_mod( 'exhibitio_footer_background_position', 'center center' );
    $allowed_footer_positions = [ 'center center', 'center top', 'center bottom', 'left center', 'right center' ];
    if ( ! in_array( $footer_position, $allowed_footer_positions, true ) ) {
        $footer_position = 'center center';
    }
    // Convert a validated hex color to CSS rgba for the overlay.
	$footer_overlay_digits = substr( $footer_overlay_hex, 1 );
	if ( 3 === strlen( $footer_overlay_digits ) ) {
		$footer_overlay_digits = preg_replace( '/(.)/', '$1$1', $footer_overlay_digits );
	}

	$footer_overlay_rgb = sscanf( $footer_overlay_digits, '%02x%02x%02x' );

    $footer_overlay_rgba = sprintf(
        'rgba(%d, %d, %d, %.2f)',
        $footer_overlay_rgb[0],
        $footer_overlay_rgb[1],
        $footer_overlay_rgb[2],
        $footer_overlay_opacity
    );
    $footer_title = sanitize_hex_color( get_theme_mod( 'exhibitio_footer_title_color', '#ffffff' ) ) ?: '#ffffff';
    $footer_text  = sanitize_hex_color( get_theme_mod( 'exhibitio_footer_text_color', '#cccccc' ) ) ?: '#cccccc';
    $footer_link = sanitize_hex_color( get_theme_mod( 'exhibitio_footer_link_color', '#cccccc' ) ) ?: '#cccccc';
    $footer_link_hover = sanitize_hex_color( get_theme_mod( 'exhibitio_footer_link_hover_color', '#503AA8' ) ) ?: '#503AA8';

    $topbar_bg = sanitize_hex_color( get_theme_mod( 'exhibitio_topbar_bg_color', '#ffffff' ) ) ?: '#ffffff';
    $topbar_text = sanitize_hex_color( get_theme_mod( 'exhibitio_topbar_text_color', '#7b7e86' ) ) ?: '#7b7e86';
    $topbar_link = sanitize_hex_color( get_theme_mod( 'exhibitio_topbar_link_color', '#222222' ) ) ?: '#222222';
    $topbar_link_hover = sanitize_hex_color( get_theme_mod( 'exhibitio_topbar_link_hover_color', '#503AA8' ) ) ?: '#503AA8';

    $logo_w = absint( get_theme_mod( 'exhibitio_logo_width', 160 ) );
    $pad_y  = absint( get_theme_mod( 'exhibitio_logo_pad_y', 0 ) );
    $pad_x  = absint( get_theme_mod( 'exhibitio_logo_pad_x', 0 ) );

    // Typography values: validated against the dropdown allowlist.
    $font_choices = exhibitio_google_font_choices();
    $body_font = get_theme_mod( 'exhibitio_body_font', 'Jost' );
    $heading_font = get_theme_mod( 'exhibitio_heading_font', 'Playfair Display' );
    $body_font = isset( $font_choices[ $body_font ] ) ? $body_font : 'Jost';
    $heading_font = isset( $font_choices[ $heading_font ] ) ? $heading_font : 'Playfair Display';
    $type_sizes = [ 'body' => 17, 'h1' => 48, 'h2' => 40, 'h3' => 32, 'h4' => 26, 'h5' => 22, 'h6' => 18 ];
    $type_colors = [];
    $type_weights = [];
    foreach ( $type_sizes as $element => $default_size ) {
        $type_sizes[ $element ] = exhibitio_sanitize_typography_size( get_theme_mod( 'exhibitio_' . $element . '_font_size', $default_size ) );
        $type_weights[ $element ] = exhibitio_sanitize_typography_weight( get_theme_mod( 'exhibitio_' . $element . '_font_weight', $element === 'body' ? '400' : '700' ) );
        $default_color = $element === 'body' ? '#7b7e86' : '#373e43';
        $type_colors[ $element ] = sanitize_hex_color( get_theme_mod( 'exhibitio_' . $element . '_color', $default_color ) ) ?: $default_color;
    }
    ?>
    <style id="exhibitio-vars">
    :root {
        --exhibitio-main: <?php echo esc_html( $main ); ?>;
        --exhibitio-heading: var(--exhibitio-main);
        --exhibitio-accent: <?php echo esc_html( $accent ); ?>;
        --exhibitio-topbar-bg: <?php echo esc_html( $topbar_bg ); ?>;
        --exhibitio-topbar-text: <?php echo esc_html( $topbar_text ); ?>;
        --exhibitio-topbar-link: <?php echo esc_html( $topbar_link ); ?>;
        --exhibitio-topbar-link-hover: <?php echo esc_html( $topbar_link_hover ); ?>;
        --footer-bg: <?php echo esc_html( $footer_bg ); ?>;
        --footer-title-color: <?php echo esc_html( $footer_title ); ?>;
        --footer-text-color: <?php echo esc_html( $footer_text ); ?>;
        --footer-link-color: <?php echo esc_html( $footer_link ); ?>;
        --footer-link-hover-color: <?php echo esc_html( $footer_link_hover ); ?>;
        --exhibitio-body-font: "<?php echo esc_attr( $body_font ); ?>", sans-serif;
        --exhibitio-heading-font: "<?php echo esc_attr( $heading_font ); ?>", serif;
<?php foreach ( $type_sizes as $element => $size ) : ?>
        --exhibitio-<?php echo esc_attr( $element ); ?>-size: <?php echo (int) $size; ?>px;
        --exhibitio-<?php echo esc_attr( $element ); ?>-color: <?php echo esc_html( $type_colors[ $element ] ); ?>;
        --exhibitio-<?php echo esc_attr( $element ); ?>-weight: <?php echo esc_html( $type_weights[ $element ] ); ?>;
<?php endforeach; ?>
        --logo-w: <?php echo absint( $logo_w ); ?>px;
        --logo-pad-y: <?php echo absint( $pad_y ); ?>px;
        --logo-pad-x: <?php echo absint( $pad_x ); ?>px;
    }
    /* Typography: output after the theme stylesheet to override old defaults. */
    body {
        font-family: var(--exhibitio-body-font);
        font-size: var(--exhibitio-body-size);
        font-weight: var(--exhibitio-body-weight);
        color: var(--exhibitio-body-color);
    }
    h1, h2, h3, h4, h5, h6,
    .page-title, .blog-title, .comments-title {
        font-family: var(--exhibitio-heading-font);
    }
<?php foreach ( [ 'h1', 'h2', 'h3', 'h4', 'h5', 'h6' ] as $heading ) : ?>
    <?php echo esc_html( $heading ); ?> {
        font-size: var(--exhibitio-<?php echo esc_attr( $heading ); ?>-size);
        font-weight: var(--exhibitio-<?php echo esc_attr( $heading ); ?>-weight);
        color: var(--exhibitio-<?php echo esc_attr( $heading ); ?>-color);
    }
<?php endforeach; ?>


    /* Top bar colors: target navigation links as well as widget links. */
    .top-bar {
        background-color: var(--exhibitio-topbar-bg);
        color: var(--exhibitio-topbar-text);
    }
    .top-bar a,
    .top-bar .menu a,
    .top-bar .widget_nav_menu a {
        color: var(--exhibitio-topbar-link);
    }
    .top-bar a:hover,
    .top-bar a:focus-visible,
    .top-bar .menu a:hover,
    .top-bar .menu a:focus-visible,
    .top-bar .widget_nav_menu a:hover,
    .top-bar .widget_nav_menu a:focus-visible {
        color: var(--exhibitio-topbar-link-hover);
    }
    .site-header .site-branding {
        padding: var(--logo-pad-y) var(--logo-pad-x);
    }
    .site-header .site-branding img {
        max-width: var(--logo-w);
        height: auto;
        width: auto;
    }
    .site-footer {
        background-color: var(--footer-bg);
        color: var(--footer-text-color);
<?php if ( $footer_image ) : ?>
        background-image: linear-gradient(<?php echo esc_html( $footer_overlay_rgba ); ?>, <?php echo esc_html( $footer_overlay_rgba ); ?>), url("<?php echo esc_url( $footer_image ); ?>");
        background-position: <?php echo esc_html( $footer_position ); ?>;
        background-size: cover;
        background-repeat: no-repeat;
<?php else : ?>
        background-image: none;
<?php endif; ?>
    }
    .site-footer h1, .site-footer h2, .site-footer h3,
    .site-footer h4, .site-footer h5, .site-footer h6 {
        color: var(--footer-title-color);
    }
    .site-footer a,
    .site-footer a:visited {
        color: var(--footer-link-color);
    }
    .site-footer a:hover,
    .site-footer a:focus-visible {
        color: var(--footer-link-hover-color);
    }
    </style>
    <?php

    // Top bar visibility.
    $vis = get_theme_mod( 'exhibitio_topbar_visibility', 'both' );
    $css = '';
    switch ( $vis ) {
        case 'none':
            $css = '.top-bar{display:none !important;}';
            break;
        case 'desktop':
            $css = '@media (max-width:767px){.top-bar{display:none !important;}}';
            break;
        case 'mobile':
            $css = '@media (min-width:768px){.top-bar{display:none !important;}}';
            break;
    }
    if ( $css ) {
        echo '<style id="exhibitio-topbar-visibility">' . $css . '</style>';
    }
}, 99 );


// === LIVE PREVIEW ===
add_action( 'customize_preview_init', function () {
    wp_add_inline_script( 'customize-preview', <<<'JS'
(function(wp) {
    'use strict';
    if (!wp || !wp.customize) return;

    const root = document.documentElement;
    const set = (name, value) => root.style.setProperty(name, value);
    const isColor = value => /^#(?:[0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/.test(value);

    wp.customize('exhibitio_main_color', setting => setting.bind(value => {
        if (isColor(value)) {
            set('--exhibitio-main', value);
            set('--exhibitio-heading', value);
        }
    }));
    wp.customize('exhibitio_accent_color', setting => setting.bind(value => {
        if (isColor(value)) set('--exhibitio-accent', value);
    }));
    const topbarColors = {
        exhibitio_topbar_bg_color: '--exhibitio-topbar-bg',
        exhibitio_topbar_text_color: '--exhibitio-topbar-text',
        exhibitio_topbar_link_color: '--exhibitio-topbar-link',
        exhibitio_topbar_link_hover_color: '--exhibitio-topbar-link-hover'
    };
    Object.keys(topbarColors).forEach(settingId => {
        wp.customize(settingId, setting => setting.bind(value => {
            if (isColor(value)) set(topbarColors[settingId], value);
        }));
    });
    const footerColors = {
        exhibitio_footer_link_color: '--footer-link-color',
        exhibitio_footer_link_hover_color: '--footer-link-hover-color'
    };
    Object.keys(footerColors).forEach(settingId => {
        wp.customize(settingId, setting => setting.bind(value => {
            if (isColor(value)) set(footerColors[settingId], value);
        }));
    });

    const loadPreviewFont = font => {
        if (!font || !/^[a-zA-Z0-9 ]+$/.test(font)) return;
        const id = 'exhibitio-font-' + font.toLowerCase().replace(/\s+/g, '-');
        if (document.getElementById(id)) return;
        const link = document.createElement('link');
        link.id = id;
        link.rel = 'stylesheet';
        link.href = 'https://fonts.googleapis.com/css2?family=' + encodeURIComponent(font).replace(/%20/g, '+') + ':wght@300;400;500;600;700&display=swap';
        document.head.appendChild(link);
    };
    wp.customize('exhibitio_body_font', setting => setting.bind(value => {
        loadPreviewFont(value);
        set('--exhibitio-body-font', '"' + value + '", sans-serif');
    }));
    wp.customize('exhibitio_heading_font', setting => setting.bind(value => {
        loadPreviewFont(value);
        set('--exhibitio-heading-font', '"' + value + '", serif');
    }));
    ['body', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6'].forEach(element => {
        wp.customize('exhibitio_' + element + '_font_size', setting => setting.bind(value => {
            const size = parseInt(value, 10);
            if (Number.isFinite(size) && size >= 8 && size <= 120) {
                set('--exhibitio-' + element + '-size', size + 'px');
            }
        }));
        wp.customize('exhibitio_' + element + '_color', setting => setting.bind(value => {
            if (isColor(value)) set('--exhibitio-' + element + '-color', value);
        }));
        wp.customize('exhibitio_' + element + '_font_weight', setting => setting.bind(value => {
            const weight = String(value);
            if (/^(100|200|300|400|500|600|700|800|900)$/.test(weight)) {
                set('--exhibitio-' + element + '-weight', weight);
            }
        }));
    });

    wp.customize('exhibitio_logo_width', setting => setting.bind(value => set('--logo-w', parseInt(value, 10) + 'px')));
    wp.customize('exhibitio_logo_pad_y', setting => setting.bind(value => set('--logo-pad-y', parseInt(value, 10) + 'px')));
    wp.customize('exhibitio_logo_pad_x', setting => setting.bind(value => set('--logo-pad-x', parseInt(value, 10) + 'px')));
})(wp);
JS
    );
    
});
