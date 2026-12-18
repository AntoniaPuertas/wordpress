<?php
/**
 * El HTML de la lista. Lo usan la caja del escritorio y el shortcode.
 *
 * @package AgendaBarrio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Convierte las actividades en una lista de HTML.
 *
 * @param array $actividades Lo que devuelve agenda_barrio_proximas().
 * @return string El HTML, con cada texto ya escapado.
 */
function agenda_barrio_lista( $actividades ) {
	if ( ! $actividades ) {
		return '<p>' . esc_html__( 'No hay actividades previstas.', 'agenda-barrio' ) . '</p>';
	}

	$html = '<ul class="agenda-barrio">';
	foreach ( $actividades as $actividad ) {
		// wp_date() escribe la fecha en el idioma del sitio. Con las 12:00 el día no cambia por la zona horaria.
		$fecha = wp_date( 'j \d\e F', strtotime( $actividad['fecha'] . ' 12:00' ) );
		$html .= sprintf(
			'<li><strong>%1$s</strong> %2$s <span>%3$s</span></li>',
			esc_html( $fecha ),
			esc_html( $actividad['titulo'] ),
			esc_html( $actividad['lugar'] )
		);
	}

	return $html . '</ul>';
}
