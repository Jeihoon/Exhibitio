
<?php
/**
 * Exhibitio — Main Header
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<?php
get_template_part(
	'template-parts/header/header',
	null,
	array( 'exhibitio_transparent_hero' => ! empty( $args['exhibitio_transparent_hero'] ) )
);

// Render off-canvas outside the sticky header.
get_template_part( 'template-parts/offcanvas/offcanvas' );
?>
