<?php
/**
 * Plugin Name: Biblioteca – Prácticas de código
 * Description: Archivo para practicar PHP, HTML, CSS y JavaScript (lección 17) y hooks (lección 19). Añade el shortcode [horario].
 * Version: 1.2.0
 * Requires at least: 7.0
 * Requires PHP: 7.4
 * Author: Tutorial de WordPress
 * License: GPL-2.0-or-later
 */

// Seguridad: si alguien abre este archivo directamente, no hace nada.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Devuelve el horario de la biblioteca como una lista HTML.
 * Se usa escribiendo [horario] en un bloque Código corto.
 */
function biblioteca_horario() {
	// Un array asociativo: día => horas.
	$horario = array(
		'Lunes a viernes' => '9:00 a 20:00',
		'Sábados'         => '10:00 a 14:00',
		'Domingos'        => 'Cerrado',
		'Festivos'        => 'Cerrado',
	);

	// Lección 19: un filtro propio. Otro código puede cambiar el horario
	// con add_filter( 'biblioteca_horario', … ) sin tocar esta función.
	$horario = apply_filters( 'biblioteca_horario', $horario );

	// Una función de WordPress: el nombre del sitio (Ajustes › Generales).
	$nombre = get_bloginfo( 'name' );

	// Construimos el HTML poco a poco con el operador .= (añadir al final).
	$html  = '<p class="horario-titulo">Horario de ' . esc_html( $nombre ) . '</p>';
	$html .= '<ul class="horario-biblioteca">';
	foreach ( $horario as $dia => $horas ) {
		$html .= '<li><strong>' . esc_html( $dia ) . ':</strong> ' . esc_html( $horas ) . '</li>';
	}
	$html .= '</ul>';

	// Un condicional: wp_date( 'N' ) da el día de la semana (1 = lunes ... 7 = domingo).
	if ( '7' === wp_date( 'N' ) ) {
		$html .= '<p class="horario-aviso">Hoy es domingo: la biblioteca está cerrada.</p>';
	} else {
		$html .= '<p class="horario-aviso">Hoy abrimos. ¡Te esperamos!</p>';
	}

	return $html;
}
add_shortcode( 'horario', 'biblioteca_horario' );


/*
 * ------------------------------------------------------------------
 * Lección 19: hooks (acciones y filtros)
 * Escribe aquí, debajo de esta línea, las funciones de la práctica.
 * ------------------------------------------------------------------
 */
