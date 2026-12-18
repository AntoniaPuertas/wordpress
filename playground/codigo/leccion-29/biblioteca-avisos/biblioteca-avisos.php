<?php
/**
 * Plugin Name:       Biblioteca – Avisos
 * Description:       Lo que es solo de esta biblioteca: amplía «Agenda del barrio» sin tocar su código.
 * Version:           0.2.0
 * Requires at least: 6.7
 * Requires PHP:      7.4
 * Requires Plugins:  agenda-barrio
 * Author:            Tutorial de WordPress
 * License:           GPL-2.0-or-later
 * Text Domain:       biblioteca-avisos
 *
 * @package Biblioteca_Avisos
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Añade el mercadillo a la agenda.
 *
 * @param array $actividades La lista que llega de Agenda del barrio.
 * @return array
 */
function biblioteca_avisos_mercadillo( $actividades ) {
	$actividades[] = array(
		'fecha'  => '2027-01-09',
		'titulo' => 'Mercadillo solidario de libros',
		'lugar'  => 'Patio',
	);

	return $actividades; // Un filtro siempre devuelve.
}
add_filter( 'agenda_barrio_actividades', 'biblioteca_avisos_mercadillo' );

/**
 * Escribe una nota debajo de la lista.
 */
function biblioteca_avisos_gratis() {
	echo '<p>' . esc_html__( 'Todas las actividades son gratuitas. Solo necesitas el carné de socio.', 'biblioteca-avisos' ) . '</p>';
}
add_action( 'agenda_barrio_despues_de_la_lista', 'biblioteca_avisos_gratis' );
