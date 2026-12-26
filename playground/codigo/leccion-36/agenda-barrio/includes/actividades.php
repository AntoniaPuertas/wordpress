<?php
/**
 * De dónde salen las actividades: de la base de datos.
 *
 * @package AgendaBarrio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Devuelve las próximas actividades, de la más cercana a la más lejana.
 *
 * @param int    $cantidad Cuántas actividades como máximo.
 * @param string $lugar    Si se indica, solo las actividades de ese lugar.
 * @return array Cada una con 'fecha' (AAAA-MM-DD), 'titulo', 'lugar' y, si tiene página, 'enlace'.
 */
function agenda_barrio_proximas( $cantidad = 3, $lugar = '' ) {
	$hoy      = wp_date( 'Y-m-d' );
	$consulta = new WP_Query(
		array(
			'post_type'      => 'agenda_actividad',
			'post_status'    => 'publish',
			'posts_per_page' => 100,
			'no_found_rows'  => true, // No hace falta saber cuántas hay en total.
			// Buscar por un campo es más lento. Con cientos de actividades no se nota, y así se ordena por día.
			'meta_key'       => 'agenda_barrio_fecha', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'orderby'        => 'meta_value',
			'order'          => 'ASC',
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
				array(
					'key'     => 'agenda_barrio_fecha',
					'value'   => $hoy,
					'compare' => '>=',
					'type'    => 'DATE',
				),
			),
		)
	);

	$actividades = array();
	foreach ( $consulta->posts as $actividad ) {
		$actividades[] = array(
			'fecha'  => get_post_meta( $actividad->ID, 'agenda_barrio_fecha', true ),
			'titulo' => get_the_title( $actividad ),
			'lugar'  => agenda_barrio_lugar( $actividad->ID ),
			'enlace' => get_permalink( $actividad ),
		);
	}

	/**
	 * Permite añadir, quitar o cambiar actividades.
	 *
	 * @since 0.2.0
	 * @since 0.3.0 Las actividades de la base de datos llevan también 'enlace'.
	 *
	 * @param array $actividades Cada una con 'fecha' (AAAA-MM-DD), 'titulo', 'lugar' y, si tiene página, 'enlace'.
	 */
	$actividades = apply_filters( 'agenda_barrio_actividades', $actividades );

	// Si un plugin se olvida del return, llega null. Con (array) la agenda queda vacía, pero la web no se rompe.
	$actividades = (array) $actividades;

	// La fecha se mira otra vez: los otros plugins también pueden traer actividades pasadas.
	$actividades = array_filter(
		$actividades,
		function ( $actividad ) use ( $hoy, $lugar ) {
			return $actividad['fecha'] >= $hoy && ( '' === $lugar || $actividad['lugar'] === $lugar );
		}
	);

	// Se ordena después del filtro: quien añade una actividad no tiene que buscarle el sitio.
	usort(
		$actividades,
		function ( $a, $b ) {
			return strcmp( $a['fecha'], $b['fecha'] );
		}
	);

	return array_slice( $actividades, 0, $cantidad );
}

/**
 * Devuelve el nombre del lugar de una actividad.
 *
 * @param int $id El número de la actividad.
 * @return string Si hay varios lugares, el primero. Si no hay ninguno, un texto vacío.
 */
function agenda_barrio_lugar( $id ) {
	$lugares = get_the_terms( $id, 'agenda_lugar' );

	return $lugares && ! is_wp_error( $lugares ) ? $lugares[0]->name : '';
}

/**
 * Escribe una fecha en el idioma del sitio.
 *
 * @param string $fecha   La fecha, como AAAA-MM-DD.
 * @param string $formato El formato de PHP. Si no se indica, el día y el mes.
 * @return string
 */
function agenda_barrio_fecha_escrita( $fecha, $formato = '' ) {
	if ( '' === $formato ) {
		/* translators: Formato de fecha de PHP: el día y el mes. Ejemplo: 27 de enero. */
		$formato = _x( 'j \d\e F', 'formato de fecha corta', 'agenda-barrio' );
	}

	// Con las 12:00 el día no cambia por la zona horaria.
	return wp_date( $formato, strtotime( $fecha . ' 12:00' ) );
}

/**
 * Escribe el día completo, también cuando no hay ninguno.
 *
 * @param string $fecha La fecha, como AAAA-MM-DD, o un texto vacío.
 * @return string
 */
function agenda_barrio_dia_escrito( $fecha ) {
	if ( ! $fecha ) {
		return __( 'Sin fecha', 'agenda-barrio' );
	}

	/* translators: Formato de fecha de PHP: el día, el mes y el año. Ejemplo: 27 de enero de 2027. */
	return agenda_barrio_fecha_escrita( $fecha, _x( 'j \d\e F \d\e Y', 'formato de fecha completa', 'agenda-barrio' ) );
}
