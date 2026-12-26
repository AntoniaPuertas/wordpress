<?php
/**
 * La fecha en el editor y en la lista de actividades.
 *
 * @package AgendaBarrio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Añade la caja «Fecha de la actividad» al editor.
 */
function agenda_barrio_registrar_caja_fecha() {
	add_meta_box(
		'agenda_barrio_fecha',
		__( 'Fecha de la actividad', 'agenda-barrio' ),
		'agenda_barrio_pintar_caja_fecha',
		'agenda_actividad',
		'side'
	);
}
add_action( 'add_meta_boxes', 'agenda_barrio_registrar_caja_fecha' );

/**
 * Escribe el campo.
 *
 * @param WP_Post $actividad La actividad que se está editando.
 */
function agenda_barrio_pintar_caja_fecha( $actividad ) {
	// El sello: demuestra que el formulario ha salido de aquí.
	wp_nonce_field( 'agenda_barrio_guardar_fecha', 'agenda_barrio_sello' );

	printf(
		'<label for="agenda_barrio_fecha_campo">%1$s</label> <input type="date" id="agenda_barrio_fecha_campo" name="agenda_barrio_fecha" value="%2$s">',
		esc_html__( 'Día', 'agenda-barrio' ),
		esc_attr( get_post_meta( $actividad->ID, 'agenda_barrio_fecha', true ) )
	);
}

/**
 * Guarda la fecha cuando se guarda la actividad.
 *
 * @param int $id El número de la actividad.
 */
function agenda_barrio_guardar_fecha( $id ) {
	// ¿Viene de nuestra caja? Las actividades también se guardan desde otros sitios, sin este campo.
	if ( ! isset( $_POST['agenda_barrio_sello'], $_POST['agenda_barrio_fecha'] ) ) {
		return;
	}
	// El sello.
	if ( ! wp_verify_nonce( sanitize_key( $_POST['agenda_barrio_sello'] ), 'agenda_barrio_guardar_fecha' ) ) {
		return;
	}
	// El permiso.
	if ( ! current_user_can( 'edit_post', $id ) ) {
		return;
	}

	// La limpieza. update_post_meta() pasa el valor por agenda_barrio_limpiar_fecha().
	update_post_meta( $id, 'agenda_barrio_fecha', sanitize_text_field( wp_unslash( $_POST['agenda_barrio_fecha'] ) ) );
}
add_action( 'save_post_agenda_actividad', 'agenda_barrio_guardar_fecha' );

/**
 * Pone la columna «Día» después del título.
 *
 * @param array $columnas Las columnas de la lista.
 * @return array
 */
function agenda_barrio_columnas( $columnas ) {
	$nuevas = array();
	foreach ( $columnas as $clave => $texto ) {
		$nuevas[ $clave ] = $texto;
		if ( 'title' === $clave ) {
			$nuevas['agenda_barrio_fecha'] = __( 'Día', 'agenda-barrio' );
		}
	}

	return $nuevas;
}
add_filter( 'manage_agenda_actividad_posts_columns', 'agenda_barrio_columnas' );

/**
 * Escribe el día de cada actividad en su columna.
 *
 * @param string $columna La columna que toca.
 * @param int    $id      El número de la actividad.
 */
function agenda_barrio_pintar_columna( $columna, $id ) {
	if ( 'agenda_barrio_fecha' !== $columna ) {
		return;
	}
	$fecha = get_post_meta( $id, 'agenda_barrio_fecha', true );

	// role="status": los lectores de pantalla leen el cambio.
	printf( '<span class="agenda-barrio-dia" role="status">%s</span>', esc_html( agenda_barrio_dia_escrito( $fecha ) ) );

	if ( current_user_can( 'edit_post', $id ) ) {
		printf(
			'<br><input type="date" value="%1$s" aria-label="%2$s"> <button type="button" class="button agenda-barrio-guardar-dia" data-actividad="%3$d">%4$s</button>',
			esc_attr( $fecha ),
			/* translators: %s: el título de la actividad. */
			esc_attr( sprintf( __( 'Día de «%s»', 'agenda-barrio' ), get_the_title( $id ) ) ),
			(int) $id,
			esc_html__( 'Guardar', 'agenda-barrio' )
		);
	}
}
add_action( 'manage_agenda_actividad_posts_custom_column', 'agenda_barrio_pintar_columna', 10, 2 );

/**
 * Carga el JavaScript de la columna «Día» solo en la lista de actividades.
 */
function agenda_barrio_guion_dia() {
	if ( 'edit-agenda_actividad' !== get_current_screen()->id ) {
		return;
	}
	wp_enqueue_script(
		'agenda-barrio-dia',
		AGENDA_BARRIO_URL . 'assets/js/dia.js',
		array( 'wp-api-fetch', 'wp-i18n' ), // La función que habla con la API y las que traducen.
		AGENDA_BARRIO_VERSION,
		true
	);

	// Sin esta línea, los textos de dia.js salen siempre en español.
	wp_set_script_translations( 'agenda-barrio-dia', 'agenda-barrio' );
}
add_action( 'admin_enqueue_scripts', 'agenda_barrio_guion_dia' );
