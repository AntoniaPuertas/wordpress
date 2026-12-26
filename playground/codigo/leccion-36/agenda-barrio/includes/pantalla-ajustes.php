<?php
/**
 * La pantalla Agenda › Ajustes.
 *
 * @package AgendaBarrio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Añade «Ajustes» al menú Agenda.
 */
function agenda_barrio_menu_ajustes() {
	add_submenu_page(
		'edit.php?post_type=agenda_actividad',           // El menú donde se cuelga.
		__( 'Ajustes de la agenda', 'agenda-barrio' ),   // El título de la pestaña del navegador.
		__( 'Ajustes', 'agenda-barrio' ),                // El texto del menú.
		'manage_options',                                // Quién puede entrar.
		'agenda-barrio-ajustes',                         // El nombre de la pantalla.
		'agenda_barrio_pintar_ajustes'                   // La función que la escribe.
	);
}
add_action( 'admin_menu', 'agenda_barrio_menu_ajustes' );

/**
 * Da de alta la sección y sus tres campos.
 */
function agenda_barrio_registrar_campos() {
	add_settings_section(
		'agenda_barrio_lista',
		__( 'La lista de actividades', 'agenda-barrio' ),
		'agenda_barrio_pintar_seccion',
		'agenda-barrio-ajustes'
	);

	add_settings_field(
		'agenda_barrio_cantidad',
		__( 'Cantidad', 'agenda-barrio' ),
		'agenda_barrio_campo_cantidad',
		'agenda-barrio-ajustes',
		'agenda_barrio_lista',
		array( 'label_for' => 'agenda_barrio_cantidad' )
	);

	add_settings_field(
		'agenda_barrio_mostrar_lugar',
		__( 'Lugar', 'agenda-barrio' ),
		'agenda_barrio_campo_mostrar_lugar',
		'agenda-barrio-ajustes',
		'agenda_barrio_lista'
	);

	add_settings_field(
		'agenda_barrio_texto_vacio',
		__( 'Texto sin actividades', 'agenda-barrio' ),
		'agenda_barrio_campo_texto_vacio',
		'agenda-barrio-ajustes',
		'agenda_barrio_lista',
		array( 'label_for' => 'agenda_barrio_texto_vacio' )
	);
}
add_action( 'admin_init', 'agenda_barrio_registrar_campos' );

/**
 * Escribe la frase que va debajo del título de la sección.
 */
function agenda_barrio_pintar_seccion() {
	printf(
		/* translators: %s: el shortcode. No se traduce. */
		'<p>' . esc_html__( 'Se aplican a la caja del escritorio, al bloque y al shortcode %s.', 'agenda-barrio' ) . '</p>',
		'<code>[agenda_barrio]</code>'
	);
}

/**
 * El campo de la cantidad.
 */
function agenda_barrio_campo_cantidad() {
	printf(
		'<input type="number" id="agenda_barrio_cantidad" name="agenda_barrio_ajustes[cantidad]" value="%1$s" min="1" max="20" class="small-text" aria-describedby="agenda_barrio_cantidad_ayuda">
		<p class="description" id="agenda_barrio_cantidad_ayuda">%2$s</p>',
		esc_attr( agenda_barrio_ajustes()['cantidad'] ),
		/* translators: «cantidad» es el nombre del atributo: no se traduce. */
		esc_html__( 'De 1 a 20. El atributo «cantidad» del shortcode tiene preferencia.', 'agenda-barrio' )
	);
}

/**
 * La casilla del lugar.
 */
function agenda_barrio_campo_mostrar_lugar() {
	// Una casilla sin marcar no envía nada. El campo oculto envía un 0 en su lugar.
	printf(
		'<input type="hidden" name="agenda_barrio_ajustes[mostrar_lugar]" value="0">
		<label><input type="checkbox" name="agenda_barrio_ajustes[mostrar_lugar]" value="1" %1$s> %2$s</label>',
		checked( agenda_barrio_ajustes()['mostrar_lugar'], 1, false ),
		esc_html__( 'Mostrar el lugar de cada actividad', 'agenda-barrio' )
	);
}

/**
 * El campo del texto.
 */
function agenda_barrio_campo_texto_vacio() {
	printf(
		'<input type="text" id="agenda_barrio_texto_vacio" name="agenda_barrio_ajustes[texto_vacio]" value="%1$s" placeholder="%2$s" class="regular-text" aria-describedby="agenda_barrio_texto_vacio_ayuda">
		<p class="description" id="agenda_barrio_texto_vacio_ayuda">%3$s</p>',
		esc_attr( agenda_barrio_ajustes()['texto_vacio'] ),
		esc_attr__( 'No hay actividades previstas.', 'agenda-barrio' ),
		esc_html__( 'Lo que se lee cuando la agenda está vacía. Si lo dejas en blanco, se usa el texto de ejemplo.', 'agenda-barrio' )
	);
}

/**
 * Escribe la pantalla.
 */
function agenda_barrio_pintar_ajustes() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	?>
	<div class="wrap">
		<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
		<?php settings_errors(); // Los avisos. En una pantalla del menú Ajustes salen solos. ?>
		<form action="options.php" method="post">
			<?php
			settings_fields( 'agenda_barrio' );              // Los campos ocultos: el grupo y el sello de seguridad.
			do_settings_sections( 'agenda-barrio-ajustes' ); // Las secciones con sus campos.
			submit_button();                                 // El botón «Guardar cambios».
			?>
		</form>
	</div>
	<?php
}

/**
 * Añade el enlace «Ajustes» a la fila del plugin, en la pantalla Plugins.
 *
 * @param array $enlaces Los enlaces que ya tiene: Desactivar…
 * @return array
 */
function agenda_barrio_enlace_ajustes( $enlaces ) {
	array_unshift(
		$enlaces,
		sprintf(
			'<a href="%1$s">%2$s</a>',
			esc_url( admin_url( 'edit.php?post_type=agenda_actividad&page=agenda-barrio-ajustes' ) ),
			esc_html__( 'Ajustes', 'agenda-barrio' )
		)
	);

	return $enlaces;
}
add_filter( 'plugin_action_links_agenda-barrio/agenda-barrio.php', 'agenda_barrio_enlace_ajustes' );
