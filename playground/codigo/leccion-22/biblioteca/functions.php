<?php
/**
 * Funciones del tema hijo «Biblioteca».
 *
 * WordPress carga este archivo ANTES que el functions.php del tema padre.
 *
 * @package Biblioteca
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Carga el style.css del tema hijo.
 *
 * Twenty Twenty-Five ya carga su propia hoja de estilos con
 * get_parent_theme_file_uri(), así que aquí solo añadimos la del hijo.
 */
function biblioteca_estilos() {
	wp_enqueue_style(
		'biblioteca-style',
		get_stylesheet_uri(),
		array( 'twentytwentyfive-style' ),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'biblioteca_estilos' );
