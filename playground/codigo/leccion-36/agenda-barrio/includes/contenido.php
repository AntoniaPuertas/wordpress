<?php
/**
 * Qué es una actividad: el tipo de contenido, sus lugares y su fecha.
 *
 * @package AgendaBarrio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Da de alta el tipo de contenido, la taxonomía y el campo de la fecha.
 */
function agenda_barrio_registrar_contenido() {
	register_taxonomy(
		'agenda_lugar',
		'agenda_actividad',
		array(
			'labels'             => array(
				'name'          => __( 'Lugares', 'agenda-barrio' ),
				'singular_name' => __( 'Lugar', 'agenda-barrio' ),
				'all_items'     => __( 'Todos los lugares', 'agenda-barrio' ),
				'add_new_item'  => __( 'Añadir un lugar', 'agenda-barrio' ),
				'edit_item'     => __( 'Editar el lugar', 'agenda-barrio' ),
				'search_items'  => __( 'Buscar lugares', 'agenda-barrio' ),
				'not_found'     => __( 'No hay lugares.', 'agenda-barrio' ),
				'parent_item'   => __( 'Lugar superior', 'agenda-barrio' ),
			),
			'hierarchical'       => true,  // Casillas para marcar, como las categorías.
			'show_in_rest'       => true,  // Sin esto no sale en el editor de bloques.
			'show_admin_column'  => true,  // Una columna en la lista de actividades.
			'publicly_queryable' => false, // Sin páginas propias: para eso está la agenda.
			'rewrite'            => false,
		)
	);

	register_post_type(
		'agenda_actividad',
		array(
			'labels'       => array(
				'name'               => __( 'Actividades', 'agenda-barrio' ),
				'singular_name'      => __( 'Actividad', 'agenda-barrio' ),
				'menu_name'          => __( 'Agenda', 'agenda-barrio' ),
				'all_items'          => __( 'Todas las actividades', 'agenda-barrio' ),
				'add_new'            => __( 'Añadir actividad', 'agenda-barrio' ),
				'add_new_item'       => __( 'Añadir actividad', 'agenda-barrio' ),
				'edit_item'          => __( 'Editar la actividad', 'agenda-barrio' ),
				'view_item'          => __( 'Ver la actividad', 'agenda-barrio' ),
				'search_items'       => __( 'Buscar actividades', 'agenda-barrio' ),
				'not_found'          => __( 'No hay actividades.', 'agenda-barrio' ),
				'not_found_in_trash' => __( 'No hay actividades en la papelera.', 'agenda-barrio' ),
			),
			'public'       => true,
			'show_in_rest' => true, // Sin esto se abre el editor clásico.
			'has_archive'  => false, // La lista ya la enseña la página con el shortcode.
			'menu_icon'    => 'dashicons-calendar-alt',
			'supports'     => array( 'title', 'editor', 'thumbnail', 'revisions' ),
			'taxonomies'   => array( 'agenda_lugar' ),
			'rewrite'      => array( 'slug' => 'actividad' ),
		)
	);

	register_post_meta(
		'agenda_actividad',
		'agenda_barrio_fecha',
		array(
			'type'              => 'string',
			'single'            => true,
			'description'       => __( 'El día de la actividad, como AAAA-MM-DD.', 'agenda-barrio' ),
			'sanitize_callback' => 'agenda_barrio_limpiar_fecha',
		)
	);
}
add_action( 'init', 'agenda_barrio_registrar_contenido' );

/**
 * Acepta solo fechas reales escritas como AAAA-MM-DD.
 *
 * @param mixed $fecha Lo que se quiere guardar.
 * @return string La misma fecha o, si no vale, un texto vacío.
 */
function agenda_barrio_limpiar_fecha( $fecha ) {
	if ( ! is_string( $fecha ) || ! preg_match( '/^(\d{4})-(\d{2})-(\d{2})$/', $fecha, $partes ) ) {
		return '';
	}

	// checkdate() descarta el 31 de febrero.
	return checkdate( (int) $partes[2], (int) $partes[3], (int) $partes[1] ) ? $fecha : '';
}
