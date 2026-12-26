<?php
/**
 * La página de cada actividad.
 *
 * @package AgendaBarrio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Escribe el día y el lugar encima del texto.
 *
 * @param string $contenido El texto de la actividad.
 * @return string
 */
function agenda_barrio_ficha( $contenido ) {
	if ( ! is_singular( 'agenda_actividad' ) || ! in_the_loop() || ! is_main_query() ) {
		return $contenido;
	}

	$datos = array();
	$fecha = get_post_meta( get_the_ID(), 'agenda_barrio_fecha', true );
	if ( $fecha ) {
		/* translators: Formato de fecha de PHP: con el día de la semana. Ejemplo: miércoles, 27 de enero de 2027. */
		$datos[] = agenda_barrio_fecha_escrita( $fecha, _x( 'l, j \d\e F \d\e Y', 'formato de fecha con el día de la semana', 'agenda-barrio' ) );
	}
	$lugar = agenda_barrio_lugar( get_the_ID() );
	if ( '' !== $lugar ) {
		$datos[] = $lugar;
	}
	if ( ! $datos ) {
		return $contenido;
	}

	return '<p class="agenda-barrio-ficha"><strong>' . esc_html( implode( ' · ', $datos ) ) . '</strong></p>' . $contenido;
}
add_filter( 'the_content', 'agenda_barrio_ficha' );

/**
 * Ofrece una plantilla para las actividades. Si el tema trae la suya, gana la del tema.
 */
function agenda_barrio_registrar_plantilla() {
	register_block_template(
		'agenda-barrio//single-agenda_actividad',
		array(
			'title'       => __( 'Actividad de la agenda', 'agenda-barrio' ),
			'description' => __( 'La página de una actividad, sin la fecha de publicación.', 'agenda-barrio' ),
			'post_types'  => array( 'agenda_actividad' ),
			'content'     => file_get_contents( AGENDA_BARRIO_DIR . 'templates/single-agenda_actividad.html' ),
		)
	);
}
add_action( 'init', 'agenda_barrio_registrar_plantilla' );
