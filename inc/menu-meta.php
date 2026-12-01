<?php
// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Display custom mega menu fields in Appearance > Menus
 */
function exhibitio_add_custom_menu_fields( $item_id, $item, $depth, $args ) {
    $is_mega  = get_post_meta( $item_id, '_is_mega', true );
    $mega_img = get_post_meta( $item_id, '_mega_img', true );
    $columns  = get_post_meta( $item_id, '_mega_columns', true );
    ?>
    <?php if ( $depth === 0 ) : ?>
        <!-- Enable Mega Menu -->
        <p class="description description-wide">
            <label>
                <input type="checkbox" name="menu-item-is-mega[<?php echo esc_attr( $item_id ); ?>]" value="on" <?php checked( $is_mega, 'on' ); ?> />
                <?php esc_html_e( 'Enable Mega Menu', 'exhibitio' ); ?>
            </label>
        </p>

        <!-- Column Count -->
        <p class="description description-wide">
            <label for="edit-menu-item-mega-columns-<?php echo esc_attr( $item_id ); ?>">
                <?php esc_html_e( 'Mega Menu Columns (1–3):', 'exhibitio' ); ?><br />
                <input type="number"
                       class="widefat"
                       name="menu-item-mega-columns[<?php echo esc_attr( $item_id ); ?>]"
                       id="edit-menu-item-mega-columns-<?php echo esc_attr( $item_id ); ?>"
                       value="<?php echo esc_attr( $columns ); ?>"
                       min="1" max="3" />
            </label>
        </p>

        <!-- Image URL -->
        <p class="description description-wide">
            <label for="mega_img_<?php echo esc_attr( $item_id ); ?>">
                <?php esc_html_e( 'Mega Menu Image URL (optional):', 'exhibitio' ); ?><br />
                <input type="text"
                       class="widefat mega-img-input"
                       name="menu-item-mega-img[<?php echo esc_attr( $item_id ); ?>]"
                       id="mega_img_<?php echo esc_attr( $item_id ); ?>"
                       value="<?php echo esc_url( $mega_img ); ?>" />
            </label>
            <button type="button" class="button upload-mega-img" data-target="#mega_img_<?php echo esc_attr( $item_id ); ?>"><?php esc_html_e( 'Upload', 'exhibitio' ); ?></button>
        </p>
        <input type="hidden" name="menu-item-mega-present[<?php echo esc_attr( $item_id ); ?>]" value="1" />
    <?php endif; ?>
    <?php
}
add_action( 'wp_nav_menu_item_custom_fields', 'exhibitio_add_custom_menu_fields', 10, 4 );

/**
 * Save mega menu field values
 */
function exhibitio_save_mega_menu_fields( $menu_id, $menu_item_db_id ) {
	global $pagenow;

	if ( 'nav-menus.php' !== $pagenow || ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	// Read original form values before WordPress adds slashes to request globals.
	$nonce = filter_input( INPUT_POST, 'update-nav-menu-nonce' );
	if ( ! is_string( $nonce ) || ! wp_verify_nonce( $nonce, 'update-nav_menu' ) ||
		'update' !== filter_input( INPUT_POST, 'action' ) ) {
		return;
	}

	$present = filter_input( INPUT_POST, 'menu-item-mega-present', FILTER_UNSAFE_RAW, FILTER_REQUIRE_ARRAY );
	if ( ! is_array( $present ) || '1' !== ( $present[ $menu_item_db_id ] ?? null ) ) {
		return;
	}

	$enabled = filter_input( INPUT_POST, 'menu-item-is-mega', FILTER_UNSAFE_RAW, FILTER_REQUIRE_ARRAY ) ?? array();
	if ( is_array( $enabled ) ) {
		if ( ! array_key_exists( $menu_item_db_id, $enabled ) ) {
			delete_post_meta( $menu_item_db_id, '_is_mega' );
		} elseif ( 'on' === $enabled[ $menu_item_db_id ] ) {
			update_post_meta( $menu_item_db_id, '_is_mega', 'on' );
		}
	}

	$columns = filter_input( INPUT_POST, 'menu-item-mega-columns', FILTER_UNSAFE_RAW, FILTER_REQUIRE_ARRAY );
	$count   = is_array( $columns ) ? ( $columns[ $menu_item_db_id ] ?? null ) : null;
	if ( in_array( $count, array( '1', '2', '3' ), true ) ) {
		update_post_meta( $menu_item_db_id, '_mega_columns', (int) $count );
	}

	$images = filter_input( INPUT_POST, 'menu-item-mega-img', FILTER_UNSAFE_RAW, FILTER_REQUIRE_ARRAY );
	$image  = is_array( $images ) ? ( $images[ $menu_item_db_id ] ?? null ) : null;
	if ( is_string( $image ) ) {
		$image = trim( $image );
		$url   = esc_url_raw( $image, array( 'http', 'https' ) );
		if ( '' === $image ) {
			delete_post_meta( $menu_item_db_id, '_mega_img' );
		} elseif ( in_array( strtolower( (string) wp_parse_url( $image, PHP_URL_SCHEME ) ), array( 'http', 'https' ), true )
			&& filter_var( $url, FILTER_VALIDATE_URL ) ) {
			update_post_meta( $menu_item_db_id, '_mega_img', $url );
		}
	}
}
add_action( 'wp_update_nav_menu_item', 'exhibitio_save_mega_menu_fields', 10, 2 );
