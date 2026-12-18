<?php
/**
 * La caja «Agenda del barrio» del escritorio.
 *
 * @package AgendaBarrio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Añade la caja a la portada del escritorio.
 */
function agenda_barrio_registrar_caja() {
	wp_add_dashboard_widget(
		'agenda_barrio_caja',
		__( 'Agenda del barrio', 'agenda-barrio' ),
		'agenda_barrio_pintar_caja'
	);
}
add_action( 'wp_dashboard_setup', 'agenda_barrio_registrar_caja' );

/**
 * Escribe el contenido de la caja.
 */
function agenda_barrio_pintar_caja() {
	$ajustes     = get_option( 'agenda_barrio_ajustes', array( 'cantidad' => 3 ) );
	$actividades = agenda_barrio_proximas( $ajustes['cantidad'] );

	echo '<ul class="agenda-barrio">';
	foreach ( $actividades as $actividad ) {
		// wp_date() escribe la fecha en el idioma del sitio. Con las 12:00 el día no cambia por la zona horaria.
		$fecha = wp_date( 'j \d\e F', strtotime( $actividad['fecha'] . ' 12:00' ) );
		printf(
			'<li><strong>%1$s</strong> %2$s <span>%3$s</span></li>',
			esc_html( $fecha ),
			esc_html( $actividad['titulo'] ),
			esc_html( $actividad['lugar'] )
		);
	}
	echo '</ul>';
}

/**
 * Carga el CSS solo en la portada del escritorio.
 *
 * @param string $pantalla La pantalla del escritorio que se está abriendo.
 */
function agenda_barrio_estilos( $pantalla ) {
	if ( 'index.php' !== $pantalla ) {
		return;
	}
	wp_enqueue_style(
		'agenda-barrio-escritorio',
		AGENDA_BARRIO_URL . 'assets/css/escritorio.css',
		array(),
		AGENDA_BARRIO_VERSION
	);
}
add_action( 'admin_enqueue_scripts', 'agenda_barrio_estilos' );

/**
 * Muestra la bienvenida una sola vez, justo después de activar.
 */
function agenda_barrio_bienvenida() {
	if ( ! get_transient( 'agenda_barrio_bienvenida' ) ) {
		return;
	}
	delete_transient( 'agenda_barrio_bienvenida' );

	printf(
		'<div class="notice notice-success is-dismissible"><p>%1$s <a href="%2$s">%3$s</a></p></div>',
		esc_html__( 'Agenda del barrio ya funciona.', 'agenda-barrio' ),
		esc_url( admin_url( 'index.php#agenda_barrio_caja' ) ),
		esc_html__( 'Ver las próximas actividades', 'agenda-barrio' )
	);
}
add_action( 'admin_notices', 'agenda_barrio_bienvenida' );
