<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Exhibitio_Social_Icons_Widget extends WP_Widget {

    public function __construct() {

        parent::__construct(
            'exhibitio_social_icons',
            __( 'Exhibitio Social Icons', 'exhibitio' ),
            [
                'description' => __(
                    'Displays a list of social media icons with links.',
                    'exhibitio'
                )
            ]
        );
    }


    /* ======================================================
       FRONTEND OUTPUT
    ====================================================== */

    public function widget( $args, $instance ) {

        $title = apply_filters(
            'widget_title',
            $instance['title'] ?? '',
            $instance,
            $this->id_base
        );

		$icon_color  = self::sanitize_color( $instance['icon_color'] ?? null ) ?? '';
		$hover_color = self::sanitize_color( $instance['icon_hover_color'] ?? null ) ?? '';
		$bg_color    = self::sanitize_color( $instance['bg_color'] ?? null ) ?? '';
        $shape       = $instance['icon_shape'] ?? 'none';
        $icon_size   = absint( $instance['icon_size'] ?? 20 );
        $bg_size     = absint( $instance['bg_size'] ?? 40 );
        $unique_id   = 'social-icons-' . uniqid();

        $networks = [
            'facebook',
            'twitter',
            'instagram',
            'linkedin',
            'youtube',
            'tiktok',
            'github'
        ];

        echo $args['before_widget'];


        /* ==================================================
           WIDGET TITLE
        ================================================== */

        if ( ! empty( $title ) ) {

            echo $args['before_title'];
            echo esc_html( $title );
            echo $args['after_title'];

        }


        /* ==================================================
           INLINE HOVER CSS
        ================================================== */

        if ( $hover_color ) {

            echo '<style>
                #' . esc_attr( $unique_id ) . ' a:hover i {
                    color: ' . esc_attr( $hover_color ) . ' !important;
                }
            </style>';

        }


        /* ==================================================
           SOCIAL ICONS
        ================================================== */

        echo '<ul id="' . esc_attr( $unique_id ) . '"
                  class="exhibitio-social-icons">';

        foreach ( $networks as $network ) {

            $url = $instance[ $network ] ?? '';

            if ( empty( $url ) ) {
                continue;
            }

            $target = ( $url === '#' )
                ? ''
                : ' target="_blank" rel="noopener noreferrer"';

            $styles = [
                'color:' . esc_attr( $icon_color ),
                'background-color:' . esc_attr( $bg_color ),
                'font-size:' . $icon_size . 'px',
                'width:' . $bg_size . 'px',
                'height:' . $bg_size . 'px',
                'line-height:' . $bg_size . 'px',
                'display:inline-block',
                'text-align:center'
            ];


            /* Icon shape */

            switch ( $shape ) {

                case 'circle':
                    $styles[] = 'border-radius:50%';
                    break;

                case 'square':
                    $styles[] = 'border-radius:4px';
                    break;

                default:
                    $styles[] = 'border-radius:0';
                    break;

            }


            /* Render social icon */

            echo '<li>';

            echo '<a href="' . esc_url( $url ) . '"'
                . $target
                . ' aria-label="' . esc_attr( ucfirst( $network ) ) . '">';

            echo '<i class="fab fa-' . esc_attr( $network ) . '"
                     style="' . esc_attr( implode( ';', $styles ) ) . ';"
                     aria-hidden="true"></i>';

            echo '</a>';

            echo '</li>';

        }

        echo '</ul>';

        echo $args['after_widget'];

    }


    /* ======================================================
       WIDGET ADMIN FORM
    ====================================================== */

    public function form( $instance ) {

        $title = $instance['title'] ?? '';

        $networks = [
            'facebook',
            'twitter',
            'instagram',
            'linkedin',
            'youtube',
            'tiktok',
            'github'
        ];

        $icon_color  = $instance['icon_color'] ?? '';
        $hover_color = $instance['icon_hover_color'] ?? '';
        $bg_color    = $instance['bg_color'] ?? '';
        $shape       = $instance['icon_shape'] ?? 'none';
        $icon_size   = absint( $instance['icon_size'] ?? 20 );
        $bg_size     = absint( $instance['bg_size'] ?? 40 );

        ?>

        <!-- ==============================================
             WIDGET TITLE
        =============================================== -->

        <p>

            <label for="<?php echo esc_attr(
                $this->get_field_id( 'title' )
            ); ?>">

                <?php esc_html_e( 'Widget Title:', 'exhibitio' ); ?>

            </label>

            <input
                class="widefat"
                type="text"
                id="<?php echo esc_attr(
                    $this->get_field_id( 'title' )
                ); ?>"
                name="<?php echo esc_attr(
                    $this->get_field_name( 'title' )
                ); ?>"
                value="<?php echo esc_attr( $title ); ?>"
                placeholder="Follow Me"
            >

            <small>
                <?php esc_html_e(
                    'Leave empty to hide the widget title.',
                    'exhibitio'
                ); ?>
            </small>

        </p>

        <hr>


        <!-- ==============================================
             COLOR PICKERS
        =============================================== -->

        <p>

            <label for="<?php echo esc_attr(
                $this->get_field_id( 'icon_color' )
            ); ?>">

                <?php esc_html_e( 'Icon Color:', 'exhibitio' ); ?>

            </label>

            <br>

            <input
                class="exhibitio-color-picker"
                type="text"
                id="<?php echo esc_attr(
                    $this->get_field_id( 'icon_color' )
                ); ?>"
                name="<?php echo esc_attr(
                    $this->get_field_name( 'icon_color' )
                ); ?>"
                value="<?php echo esc_attr( $icon_color ); ?>"
                data-default-color="#000000"
            >

        </p>


        <p>

            <label for="<?php echo esc_attr(
                $this->get_field_id( 'icon_hover_color' )
            ); ?>">

                <?php esc_html_e( 'Hover Color:', 'exhibitio' ); ?>

            </label>

            <br>

            <input
                class="exhibitio-color-picker"
                type="text"
                id="<?php echo esc_attr(
                    $this->get_field_id( 'icon_hover_color' )
                ); ?>"
                name="<?php echo esc_attr(
                    $this->get_field_name( 'icon_hover_color' )
                ); ?>"
                value="<?php echo esc_attr( $hover_color ); ?>"
                data-default-color="#999999"
            >

        </p>


        <p>

            <label for="<?php echo esc_attr(
                $this->get_field_id( 'bg_color' )
            ); ?>">

                <?php esc_html_e(
                    'Background Color:',
                    'exhibitio'
                ); ?>

            </label>

            <br>

            <input
                class="exhibitio-color-picker"
                type="text"
                id="<?php echo esc_attr(
                    $this->get_field_id( 'bg_color' )
                ); ?>"
                name="<?php echo esc_attr(
                    $this->get_field_name( 'bg_color' )
                ); ?>"
                value="<?php echo esc_attr( $bg_color ); ?>"
                data-default-color="#ffffff"
            >

        </p>


        <!-- ==============================================
             ICON SHAPE
        =============================================== -->

        <p>

            <label for="<?php echo esc_attr(
                $this->get_field_id( 'icon_shape' )
            ); ?>">

                <?php esc_html_e( 'Icon Shape:', 'exhibitio' ); ?>

            </label>

            <br>

            <select
                class="widefat"
                id="<?php echo esc_attr(
                    $this->get_field_id( 'icon_shape' )
                ); ?>"
                name="<?php echo esc_attr(
                    $this->get_field_name( 'icon_shape' )
                ); ?>"
            >

                <option value="none"
                    <?php selected( $shape, 'none' ); ?>>
                    <?php esc_html_e( 'None', 'exhibitio' ); ?>
                </option>

                <option value="square"
                    <?php selected( $shape, 'square' ); ?>>
                    <?php esc_html_e( 'Square', 'exhibitio' ); ?>
                </option>

                <option value="circle"
                    <?php selected( $shape, 'circle' ); ?>>
                    <?php esc_html_e( 'Circle', 'exhibitio' ); ?>
                </option>

            </select>

        </p>


        <!-- ==============================================
             ICON SIZE
        =============================================== -->

        <p>

            <label for="<?php echo esc_attr(
                $this->get_field_id( 'icon_size' )
            ); ?>">

                <?php esc_html_e(
                    'Icon Size (px):',
                    'exhibitio'
                ); ?>

            </label>

            <br>

            <input
                type="number"
                id="<?php echo esc_attr(
                    $this->get_field_id( 'icon_size' )
                ); ?>"
                name="<?php echo esc_attr(
                    $this->get_field_name( 'icon_size' )
                ); ?>"
                value="<?php echo esc_attr( $icon_size ); ?>"
                min="10"
                max="100"
            >

        </p>


        <!-- ==============================================
             BACKGROUND SIZE
        =============================================== -->

        <p>

            <label for="<?php echo esc_attr(
                $this->get_field_id( 'bg_size' )
            ); ?>">

                <?php esc_html_e(
                    'Background Size (px):',
                    'exhibitio'
                ); ?>

            </label>

            <br>

            <input
                type="number"
                id="<?php echo esc_attr(
                    $this->get_field_id( 'bg_size' )
                ); ?>"
                name="<?php echo esc_attr(
                    $this->get_field_name( 'bg_size' )
                ); ?>"
                value="<?php echo esc_attr( $bg_size ); ?>"
                min="20"
                max="120"
            >

        </p>

        <hr>


        <!-- ==============================================
             SOCIAL MEDIA LINKS
        =============================================== -->

        <?php foreach ( $networks as $network ) : ?>

            <p>

                <label for="<?php echo esc_attr(
                    $this->get_field_id( $network )
                ); ?>">

                    <?php echo esc_html( ucfirst( $network ) ); ?> URL:

                </label>

                <input
                    class="widefat"
                    id="<?php echo esc_attr(
                        $this->get_field_id( $network )
                    ); ?>"
                    name="<?php echo esc_attr(
                        $this->get_field_name( $network )
                    ); ?>"
                    type="text"
                    placeholder="https://example.com or #"
                    value="<?php echo esc_attr(
                        $instance[ $network ] ?? ''
                    ); ?>"
                >

            </p>

        <?php endforeach;

    }


    /* ======================================================
       SAVE WIDGET SETTINGS
    ====================================================== */

	/**
	 * Validate an optional widget color.
	 *
	 * @param mixed $value Submitted or stored color.
	 * @return string|null Hex color or empty string when valid, null otherwise.
	 */
	private static function sanitize_color( $value ) {
		return is_string( $value ) ? sanitize_hex_color( $value ) : null;
	}

	public function update( $new_instance, $old_instance ) {
		$networks = array(
			'facebook',
			'twitter',
			'instagram',
			'linkedin',
			'youtube',
			'tiktok',
			'github',
		);
		$defaults = array(
			'title'            => '',
			'icon_color'       => '',
			'icon_hover_color' => '',
			'bg_color'         => '',
			'icon_shape'       => 'none',
			'icon_size'        => 20,
			'bg_size'          => 40,
		) + array_fill_keys( $networks, '' );
		$instance = array_replace( $defaults, is_array( $old_instance ) ? $old_instance : array() );

		if ( ! is_array( $new_instance ) ) {
			return $instance;
		}

		$title = $new_instance['title'] ?? null;
		if ( is_string( $title ) ) {
			$instance['title'] = sanitize_text_field( $title );
		}

		foreach ( array( 'icon_color', 'icon_hover_color', 'bg_color' ) as $key ) {
			$color = self::sanitize_color( $new_instance[ $key ] ?? null );
			if ( null !== $color ) {
				$instance[ $key ] = $color;
			}
		}

		$shape = $new_instance['icon_shape'] ?? null;
		if ( in_array( $shape, array( 'none', 'square', 'circle' ), true ) ) {
			$instance['icon_shape'] = $shape;
		}

		$size_limits = array(
			'icon_size' => array( 10, 100 ),
			'bg_size'   => array( 20, 120 ),
		);
		foreach ( $size_limits as $key => [ $minimum, $maximum ] ) {
			$size = $new_instance[ $key ] ?? null;
			if ( is_int( $size ) || ( is_string( $size ) && preg_match( '/^[+-]?[0-9]+$/D', $size ) ) ) {
				$instance[ $key ] = max( $minimum, min( $maximum, (int) $size ) );
			}
		}

		foreach ( $networks as $network ) {
			$value = $new_instance[ $network ] ?? null;
			if ( ! is_string( $value ) ) {
				continue;
			}

			$url = trim( $value );
			$url = '#' === $url ? '#' : esc_url_raw( $url );
			if ( '' === $value || '' !== $url ) {
				$instance[ $network ] = $url;
			}
		}

		return $instance;
	}

}