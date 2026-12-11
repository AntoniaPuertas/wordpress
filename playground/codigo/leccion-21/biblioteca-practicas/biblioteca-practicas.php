<?php
/**
 * Plugin Name: Biblioteca – Prácticas de código
 * Description: Archivo para practicar PHP, HTML, CSS y JavaScript (lección 17), hooks (lección 19) y consultas con WP_Query (lección 20). En la lección 21 se trabaja con él en local con wp-env y Git. Añade el shortcode [horario].
 * Version: 1.4.0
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

/**
 * A. Acción wp_footer: imprime un aviso al final de todas las páginas públicas.
 * Una acción no devuelve nada: hace algo (aquí, echo).
 */
function biblioteca_aviso_pie() {
	echo '<p class="aviso-pie" style="margin:0;padding:12px;text-align:center;background:#1D2327;color:#F6F7F7;font-size:15px">Préstamo gratuito con el carné de socio · Biblioteca del barrio</p>';
}
add_action( 'wp_footer', 'biblioteca_aviso_pie' );

/**
 * B. Filtro the_content: añade una nota al final de cada entrada.
 * Un filtro recibe un valor, lo cambia y lo DEVUELVE con return.
 */
function biblioteca_nota_entradas( $contenido ) {
	if ( is_singular( 'post' ) && is_main_query() ) {
		$contenido .= '<p class="aviso-destacado">¿Te ha gustado? En la biblioteca tienes más lecturas como esta.</p>';
	}
	return $contenido;
}
add_filter( 'the_content', 'biblioteca_nota_entradas' );

/**
 * C. Filtro admin_footer_text: cambia el texto del pie del escritorio.
 */
function biblioteca_pie_escritorio( $texto ) {
	return 'Escritorio de la <strong>Biblioteca del barrio</strong>';
}
add_filter( 'admin_footer_text', 'biblioteca_pie_escritorio' );

/**
 * D. Acción admin_notices: muestra un aviso solo en la portada del escritorio.
 */
function biblioteca_aviso_escritorio() {
	$pantalla = get_current_screen();
	if ( $pantalla && 'dashboard' === $pantalla->id ) {
		echo '<div class="notice notice-info"><p>Recuerda: el club de lectura vuelve el jueves 7 de enero.</p></div>';
	}
}
add_action( 'admin_notices', 'biblioteca_aviso_escritorio' );

/**
 * E. Quitar un hook del núcleo: la etiqueta <meta name="generator"> que dice
 * qué versión de WordPress usa la web.
 */
remove_action( 'wp_head', 'wp_generator' );

/**
 * F. Usar el filtro propio biblioteca_horario: añade los días especiales de diciembre.
 * La prioridad 20 hace que se ejecute después de las funciones con prioridad 10.
 */
function biblioteca_horario_navidad( $horario ) {
	$horario['24 y 31 de diciembre'] = '10:00 a 14:00';
	return $horario;
}
add_filter( 'biblioteca_horario', 'biblioteca_horario_navidad', 20 );


/*
 * ------------------------------------------------------------------
 * Lección 20: The Loop y WP_Query
 * Escribe aquí, debajo de esta línea, las funciones de la práctica.
 * ------------------------------------------------------------------
 */

/**
 * A y B. Shortcode [ultimas_noticias]: una consulta propia con WP_Query.
 * Muestra las 3 últimas entradas publicadas de la categoría Noticias.
 */
function biblioteca_ultimas_noticias() {
	// 1. Los argumentos: qué entradas queremos.
	$args = array(
		'post_type'           => 'post',
		'category_name'       => 'noticias', // El slug de la categoría.
		'posts_per_page'      => 3,
		'orderby'             => 'date',
		'order'               => 'DESC',
		'ignore_sticky_posts' => true,
	);

	// 2. La consulta.
	$noticias = new WP_Query( $args );

	// 3. El Loop: igual que el de las plantillas, pero con $noticias->.
	if ( ! $noticias->have_posts() ) {
		return '<p>Todavía no hay noticias.</p>';
	}

	$html = '<ul class="ultimas-noticias">';
	while ( $noticias->have_posts() ) {
		$noticias->the_post(); // Prepara la entrada actual para las funciones the_… y get_the_…
		$html .= '<li>';
		$html .= '<a href="' . esc_url( get_permalink() ) . '">' . esc_html( get_the_title() ) . '</a>';
		$html .= ' <span class="fecha">(' . esc_html( get_the_date() ) . ')</span>';
		$html .= '</li>';
	}
	$html .= '</ul>';

	// 4. Devuelve la entrada global a la de la consulta principal.
	wp_reset_postdata();

	return $html;
}
add_shortcode( 'ultimas_noticias', 'biblioteca_ultimas_noticias' );

/**
 * C. pre_get_posts: cambia la consulta PRINCIPAL antes de que se ejecute.
 * En la página de entradas (Noticias): 4 por página y sin la categoría General.
 */
function biblioteca_ajustar_noticias( $query ) {
	// Solo en la parte pública, solo la consulta principal y solo en la página de entradas.
	if ( is_admin() || ! $query->is_main_query() || ! $query->is_home() ) {
		return;
	}
	$query->set( 'posts_per_page', 4 );
	$general = get_category_by_slug( 'general' );
	if ( $general ) {
		$query->set( 'category__not_in', array( $general->term_id ) );
	}
}
add_action( 'pre_get_posts', 'biblioteca_ajustar_noticias' );
