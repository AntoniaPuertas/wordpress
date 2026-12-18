<?php
/**
 * De dónde salen las actividades.
 *
 * @package AgendaBarrio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Devuelve las próximas actividades, de la más cercana a la más lejana.
 *
 * En la lección 30 dejarán de estar escritas aquí y vendrán de la base de datos.
 *
 * @param int    $cantidad Cuántas actividades como máximo.
 * @param string $lugar    Si se indica, solo las actividades de ese lugar.
 * @return array Cada una con 'fecha' (AAAA-MM-DD), 'titulo' y 'lugar'.
 */
function agenda_barrio_proximas( $cantidad = 3, $lugar = '' ) {
	$actividades = array(
		array(
			'fecha'  => '2027-01-07',
			'titulo' => 'Club de lectura',
			'lugar'  => 'Sala de estudio',
		),
		array(
			'fecha'  => '2027-01-16',
			'titulo' => 'Cuentacuentos para peques',
			'lugar'  => 'Sala infantil',
		),
		array(
			'fecha'  => '2027-01-21',
			'titulo' => 'Taller de escritura',
			'lugar'  => 'Aula 2',
		),
		array(
			'fecha'  => '2027-02-04',
			'titulo' => 'Club de lectura',
			'lugar'  => 'Sala de estudio',
		),
	);

	/**
	 * Permite añadir, quitar o cambiar actividades.
	 *
	 * @since 0.2.0
	 *
	 * @param array $actividades Cada una con 'fecha' (AAAA-MM-DD), 'titulo' y 'lugar'.
	 */
	$actividades = apply_filters( 'agenda_barrio_actividades', $actividades );

	// Si un plugin se olvida del return, llega null. Con (array) la agenda queda vacía, pero la web no se rompe.
	$actividades = (array) $actividades;

	if ( '' !== $lugar ) {
		$actividades = array_filter(
			$actividades,
			function ( $actividad ) use ( $lugar ) {
				return $actividad['lugar'] === $lugar;
			}
		);
	}

	// Se ordena después del filtro: quien añade una actividad no tiene que buscarle el sitio.
	usort(
		$actividades,
		function ( $a, $b ) {
			return strcmp( $a['fecha'], $b['fecha'] );
		}
	);

	return array_slice( $actividades, 0, $cantidad );
}
