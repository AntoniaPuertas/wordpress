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
 * @param int $cantidad Cuántas actividades como máximo.
 * @return array Cada una con 'fecha' (AAAA-MM-DD), 'titulo' y 'lugar'.
 */
function agenda_barrio_proximas( $cantidad = 3 ) {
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

	return array_slice( $actividades, 0, $cantidad );
}
