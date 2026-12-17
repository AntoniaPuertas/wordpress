<?php
/**
 * Funciones del tema «Barrio».
 *
 * WordPress carga este archivo en cada página, en la web y en el escritorio.
 * Aquí solo va lo que tiene que ver con el DISEÑO. Lo que deba seguir
 * funcionando al cambiar de tema (shortcodes, tipos de contenido…) va en un plugin.
 *
 * @package Barrio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Nadie abre este archivo directamente.
}

/**
 * Versión del tema, leída de style.css. Se añade a la dirección de cada archivo
 * (…?ver=1.0.0) para que el navegador descargue la nueva al actualizar el tema.
 */
function barrio_version() {
	return wp_get_theme( get_template() )->get( 'Version' );
}

/**
 * Soportes del tema.
 */
function barrio_soportes() {
	// Las traducciones están en languages/. WordPress 6.8 o posterior las encuentra
	// solo con «Domain Path» (style.css); esta línea sirve para la 6.7.
	load_theme_textdomain( 'barrio', get_template_directory() . '/languages' );

	// El editor también usa los estilos de la web.
	add_editor_style( 'assets/css/barrio.css' );

	// Quita los patrones de WordPress: en el insertador solo salen los del sitio.
	remove_theme_support( 'core-block-patterns' );
}
add_action( 'after_setup_theme', 'barrio_soportes' );

/**
 * Estilos y scripts de la web.
 */
function barrio_estilos_y_scripts() {
	wp_enqueue_style(
		'barrio-estilos',
		get_parent_theme_file_uri( 'assets/css/barrio.css' ),
		array(),
		barrio_version()
	);

	wp_enqueue_script(
		'barrio-volver-arriba',
		get_parent_theme_file_uri( 'assets/js/volver-arriba.js' ),
		array(),
		barrio_version(),
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);

	// Datos de PHP para el script: el texto del botón, traducible.
	$datos = array( 'texto' => __( 'Volver arriba', 'barrio' ) );
	wp_add_inline_script(
		'barrio-volver-arriba',
		'const barrioVolverArriba = ' . wp_json_encode( $datos ) . ';',
		'before'
	);
}
add_action( 'wp_enqueue_scripts', 'barrio_estilos_y_scripts' );

/**
 * Estilos por bloque: cada archivo se carga solo si su bloque está en la página.
 */
function barrio_estilos_de_bloques() {
	foreach ( array( 'latest-posts', 'list' ) as $bloque ) {
		wp_enqueue_block_style(
			"core/$bloque",
			array(
				'handle' => "barrio-bloque-$bloque",
				'src'    => get_parent_theme_file_uri( "assets/css/blocks/$bloque.css" ),
				'path'   => get_parent_theme_file_path( "assets/css/blocks/$bloque.css" ),
				'ver'    => barrio_version(),
			)
		);
	}

	// Un estilo nuevo en el panel Estilos del bloque Lista. Su CSS está en list.css.
	register_block_style(
		'core/list',
		array(
			'name'  => 'con-marcas',
			'label' => __( 'Con marcas', 'barrio' ),
		)
	);
}
add_action( 'init', 'barrio_estilos_de_bloques' );

/**
 * Categoría propia para los patrones del tema.
 */
function barrio_categoria_de_patrones() {
	register_block_pattern_category(
		'biblioteca',
		array(
			'label'       => __( 'Biblioteca', 'barrio' ),
			'description' => __( 'Patrones del tema Barrio.', 'barrio' ),
		)
	);
}
add_action( 'init', 'barrio_categoria_de_patrones' );
