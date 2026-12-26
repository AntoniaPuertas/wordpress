<?php
/**
 * El HTML de la lista. Lo usan la caja del escritorio, el shortcode y el bloque.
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
	$ajustes = agenda_barrio_ajustes();

	if ( ! $actividades ) {
		$texto = '' !== $ajustes['texto_vacio'] ? $ajustes['texto_vacio'] : __( 'No hay actividades previstas.', 'agenda-barrio' );
		return '<p>' . esc_html( $texto ) . '</p>';
	}

	$html = '<ul class="agenda-barrio">';
	foreach ( $actividades as $actividad ) {
		$titulo = esc_html( $actividad['titulo'] );

		// Las actividades que añade otro plugin pueden no tener página.
		if ( ! empty( $actividad['enlace'] ) ) {
			$titulo = '<a href="' . esc_url( $actividad['enlace'] ) . '">' . $titulo . '</a>';
		}

		$lugar = $ajustes['mostrar_lugar'] ? '<span>' . esc_html( $actividad['lugar'] ) . '</span>' : '';

		$html .= sprintf(
			'<li><strong>%1$s</strong> %2$s %3$s</li>',
			esc_html( agenda_barrio_fecha_escrita( $actividad['fecha'] ) ),
			$titulo,
			$lugar
		);
	}

	return $html . '</ul>';
}
