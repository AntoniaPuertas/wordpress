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
	$ajustes     = agenda_barrio_ajustes();
	$actividades = agenda_barrio_proximas( 100 );
	$total       = count( $actividades );

	// agenda_barrio_lista() ya devuelve cada texto escapado.
	echo agenda_barrio_lista( array_slice( $actividades, 0, $ajustes['cantidad'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

	if ( $total > 0 ) {
		printf(
			'<p>%s</p>',
			esc_html(
				sprintf(
					/* translators: %s: cuántas actividades hay. */
					_n( 'Hay %s actividad prevista.', 'Hay %s actividades previstas.', $total, 'agenda-barrio' ),
					number_format_i18n( $total )
				)
			)
		);
	}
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
