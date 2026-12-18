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
 * Al activar: guarda los ajustes iniciales y deja preparada la bienvenida.
 */
function agenda_barrio_activar() {
	// add_option() solo guarda si la opción no existe: no pisa lo que ya hubiera.
	add_option( 'agenda_barrio_ajustes', array( 'cantidad' => 3 ) );

	// Un dato temporal: caduca solo a los 60 segundos.
	set_transient( 'agenda_barrio_bienvenida', 1, MINUTE_IN_SECONDS );
}

/**
 * Al desactivar: borra lo temporal. Los ajustes se conservan por si vuelve.
 */
function agenda_barrio_desactivar() {
	delete_transient( 'agenda_barrio_bienvenida' );
}
