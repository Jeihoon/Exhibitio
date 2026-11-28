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
                <input type="checkbox" name="menu-item-is-mega[<?php echo esc_attr( $item_id ); ?>]" <?php checked( $is_mega, 'on' ); ?> />
                <?php _e( 'Enable Mega Menu', 'exhibitio' ); ?>
            </label>
        </p>

        <!-- Column Count -->
        <p class="description description-wide">
            <label for="edit-menu-item-mega-columns-<?php echo esc_attr( $item_id ); ?>">
                <?php _e( 'Mega Menu Columns (1–3):', 'exhibitio' ); ?><br />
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
                <?php _e( 'Mega Menu Image URL (optional):', 'exhibitio' ); ?><br />
                <input type="text"
                       class="widefat mega-img-input"
                       name="menu-item-mega-img[<?php echo esc_attr( $item_id ); ?>]"
                       id="mega_img_<?php echo esc_attr( $item_id ); ?>"
                       value="<?php echo esc_url( $mega_img ); ?>" />
            </label>
            <button class="button upload-mega-img" data-target="#mega_img_<?php echo esc_attr( $item_id ); ?>">Upload</button>
        </p>
    <?php endif; ?>
    <?php
}
add_action( 'wp_nav_menu_item_custom_fields', 'exhibitio_add_custom_menu_fields', 10, 4 );

/**
 * Save mega menu field values
 */
add_action( 'wp_update_nav_menu_item', function ( $menu_id, $menu_item_db_id, $args ) {
    // Enable mega menu checkbox
    if ( isset( $_POST['menu-item-is-mega'][ $menu_item_db_id ] ) ) {
        update_post_meta( $menu_item_db_id, '_is_mega', 'on' );
    } else {
        delete_post_meta( $menu_item_db_id, '_is_mega' );
    }

    // Column count (1–3)
    if ( isset( $_POST['menu-item-mega-columns'][ $menu_item_db_id ] ) ) {
        $cols = max( 1, min( 3, intval( $_POST['menu-item-mega-columns'][ $menu_item_db_id ] ) ) );
        update_post_meta( $menu_item_db_id, '_mega_columns', $cols );
    }

    // Image URL
    if ( isset( $_POST['menu-item-mega-img'][ $menu_item_db_id ] ) ) {
        $img_url = esc_url_raw( $_POST['menu-item-mega-img'][ $menu_item_db_id ] );
        update_post_meta( $menu_item_db_id, '_mega_img', $img_url );
    }
}, 10, 3 );
