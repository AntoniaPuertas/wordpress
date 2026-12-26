<?php
/**
 * Lo que pasa al activar y al desactivar el plugin.
 *
 * @package AgendaBarrio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Al activar: guarda los ajustes iniciales, prepara las direcciones y la bienvenida.
 */
function agenda_barrio_activar() {
	// add_option() solo guarda si la opción no existe: no pisa lo que ya hubiera.
	add_option( 'agenda_barrio_ajustes', agenda_barrio_ajustes_iniciales() );

	// init ya ha pasado: hay que dar de alta el tipo antes de rehacer las direcciones /actividad/….
	agenda_barrio_registrar_contenido();
	flush_rewrite_rules();

	// Un dato temporal: caduca solo a los 60 segundos.
	set_transient( 'agenda_barrio_bienvenida', 1, MINUTE_IN_SECONDS );
}

/**
 * Al desactivar: borra lo temporal y quita las direcciones. Los ajustes y las actividades se conservan.
 */
function agenda_barrio_desactivar() {
	delete_transient( 'agenda_barrio_bienvenida' );

	unregister_post_type( 'agenda_actividad' );
	flush_rewrite_rules();
}
