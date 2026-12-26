<?php
/**
 * Los ajustes del plugin: cuáles son, cómo se leen y qué valores se aceptan.
 *
 * @package AgendaBarrio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Los valores de partida.
 *
 * @return array
 */
function agenda_barrio_ajustes_iniciales() {
	return array(
		'cantidad'      => 3,
		'mostrar_lugar' => 1,
		'texto_vacio'   => '',
	);
}

/**
 * Devuelve los ajustes, siempre completos.
 *
 * @return array
 */
function agenda_barrio_ajustes() {
	// Quien viene de la 0.3.0 solo tiene «cantidad» guardada: lo que falte sale de los valores de partida.
	return wp_parse_args( get_option( 'agenda_barrio_ajustes', array() ), agenda_barrio_ajustes_iniciales() );
}

/**
 * Da de alta la opción: a qué grupo pertenece y quién la limpia.
 */
function agenda_barrio_registrar_ajustes() {
	register_setting(
		'agenda_barrio',         // El grupo: lo usa el formulario.
		'agenda_barrio_ajustes', // La opción: así se llama en la base de datos.
		array(
			'type'              => 'object', // Un grupo de valores con nombre.
			'default'           => agenda_barrio_ajustes_iniciales(),
			'sanitize_callback' => 'agenda_barrio_limpiar_ajustes',
		)
	);
}
// En init, y no en admin_init: así también se limpia lo que llega de WP-CLI o de otro plugin.
add_action( 'init', 'agenda_barrio_registrar_ajustes' );

/**
 * Deja pasar solo los valores correctos.
 *
 * @param mixed $nuevos Lo que se quiere guardar.
 * @return array Lo que se guarda de verdad.
 */
function agenda_barrio_limpiar_ajustes( $nuevos ) {
	// Se parte de lo que ya había: lo que no llega, o llega mal, se queda como estaba.
	$ajustes = agenda_barrio_ajustes();
	$nuevos  = is_array( $nuevos ) ? $nuevos : array();

	if ( isset( $nuevos['cantidad'] ) ) {
		$cantidad = (int) $nuevos['cantidad'];

		if ( $cantidad >= 1 && $cantidad <= 20 ) {
			$ajustes['cantidad'] = $cantidad;
		} elseif ( function_exists( 'add_settings_error' ) ) { // Solo existe en el escritorio.
			add_settings_error(
				'agenda_barrio_ajustes',
				'cantidad',
				sprintf(
					/* translators: %d: la cantidad de actividades que había antes. */
					__( 'La cantidad tiene que estar entre 1 y 20. Se queda en %d. Los demás ajustes se han guardado.', 'agenda-barrio' ),
					$ajustes['cantidad']
				)
			);
		}
	}

	if ( isset( $nuevos['mostrar_lugar'] ) ) {
		$ajustes['mostrar_lugar'] = $nuevos['mostrar_lugar'] ? 1 : 0;
	}

	if ( isset( $nuevos['texto_vacio'] ) ) {
		$ajustes['texto_vacio'] = sanitize_text_field( $nuevos['texto_vacio'] );
	}

	return $ajustes;
}
