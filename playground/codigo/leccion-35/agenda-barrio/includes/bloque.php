<?php
/**
 * El bloque «Agenda del barrio».
 *
 * @package AgendaBarrio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Da de alta los bloques de la carpeta build.
 */
function agenda_barrio_registrar_bloques() {
	// La carpeta build la crea «npm run build». Sin ella no hay bloque, pero el resto funciona.
	if ( ! file_exists( AGENDA_BARRIO_DIR . 'build/blocks-manifest.php' ) ) {
		return;
	}

	wp_register_block_types_from_metadata_collection(
		AGENDA_BARRIO_DIR . 'build',
		AGENDA_BARRIO_DIR . 'build/blocks-manifest.php'
	);
}
add_action( 'init', 'agenda_barrio_registrar_bloques' );
