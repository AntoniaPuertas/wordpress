<?php
/**
 * El shortcode [agenda_barrio], que muestra la agenda en la web.
 *
 * @package AgendaBarrio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Da de alta el shortcode y su CSS.
 */
function agenda_barrio_registrar_shortcode() {
	add_shortcode( 'agenda_barrio', 'agenda_barrio_shortcode' );

	// Registrar no carga nada: solo le dice a WordPress dónde está el archivo.
	wp_register_style(
		'agenda-barrio',
		AGENDA_BARRIO_URL . 'assets/css/agenda.css',
		array(),
		AGENDA_BARRIO_VERSION
	);
}
add_action( 'init', 'agenda_barrio_registrar_shortcode' );

/**
 * Devuelve el HTML que sustituye a [agenda_barrio].
 *
 * @param array|string $atributos Lo que se ha escrito dentro de los corchetes.
 * @return string
 */
function agenda_barrio_shortcode( $atributos ) {
	$ajustes = get_option( 'agenda_barrio_ajustes', array( 'cantidad' => 3 ) );

	// Los valores por defecto. Lo que no esté en esta lista se descarta.
	$atributos = shortcode_atts(
		array(
			'cantidad' => $ajustes['cantidad'],
			'lugar'    => '',
			'titulo'   => '',
		),
		$atributos,
		'agenda_barrio'
	);

	// Los atributos llegan siempre como texto: absint() los convierte en un número entero y positivo.
	$actividades = agenda_barrio_proximas( absint( $atributos['cantidad'] ), $atributos['lugar'] );

	// Ahora sí: el CSS se carga solo en las páginas que usan el shortcode.
	wp_enqueue_style( 'agenda-barrio' );

	// Desde aquí, lo que se imprima se guarda en lugar de salir a la página.
	ob_start();

	if ( '' !== $atributos['titulo'] ) {
		echo '<h2>' . esc_html( $atributos['titulo'] ) . '</h2>';
	}

	/**
	 * Encima de la lista.
	 *
	 * @since 0.2.0
	 *
	 * @param array $actividades Las actividades que se van a mostrar.
	 */
	do_action( 'agenda_barrio_antes_de_la_lista', $actividades );

	echo agenda_barrio_lista( $actividades ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

	/**
	 * Debajo de la lista.
	 *
	 * @since 0.2.0
	 *
	 * @param array $actividades Las actividades que se han mostrado.
	 */
	do_action( 'agenda_barrio_despues_de_la_lista', $actividades );

	// Devuelve todo lo guardado.
	return ob_get_clean();
}
