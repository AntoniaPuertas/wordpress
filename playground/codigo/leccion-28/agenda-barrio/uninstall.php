<?php
/**
 * Se ejecuta al BORRAR el plugin desde el escritorio, no al desactivarlo.
 *
 * @package AgendaBarrio
 */

// Esta constante solo existe cuando es WordPress quien está borrando el plugin.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'agenda_barrio_ajustes' );
delete_transient( 'agenda_barrio_bienvenida' );
