<?php
/**
 * Rocatina Theme — Functions
 *
 * Entry point del theme. Solo requiere los archivos modulares de inc/.
 * No agregar lógica acá directamente.
 *
 * @package Rocatina
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ROCATINA_VERSION', '0.1.0' );
define( 'ROCATINA_THEME_DIR', get_template_directory() );
define( 'ROCATINA_THEME_URI', get_template_directory_uri() );

/**
 * Archivos modulares del theme.
 * Cada uno tiene una responsabilidad clara.
 */
$rocatina_includes = array(
	'inc/setup.php',              // theme_support, menus, post_thumbnails
	'inc/enqueue.php',            // CSS, JS, fonts
	'inc/disable-gutenberg.php',  // Editor clásico forzado
	'inc/customizer.php',         // WhatsApp, Instagram, email globales
	'inc/acf-fields.php',         // Registro de campos ACF por código
);

foreach ( $rocatina_includes as $file ) {
	$path = ROCATINA_THEME_DIR . '/' . $file;
	if ( file_exists( $path ) ) {
		require_once $path;
	}
}
