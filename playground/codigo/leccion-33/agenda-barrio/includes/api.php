<?php
/**
 * La agenda en la API REST: leerla y ponerle día a una actividad.
 *
 * @package AgendaBarrio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Da de alta las rutas y el campo de la fecha.
 */
function agenda_barrio_registrar_api() {
	// Leer: GET /wp-json/agenda-barrio/v1/actividades
	register_rest_route(
		'agenda-barrio/v1', // El plugin y la versión.
		'/actividades',     // La ruta.
		array(
			'methods'             => WP_REST_Server::READABLE, // GET.
			'callback'            => 'agenda_barrio_api_leer',
			'permission_callback' => '__return_true', // Pública a propósito: es lo mismo que enseña la web.
			'args'                => array(
				'cantidad' => array(
					'description' => __( 'Cuántas actividades, como máximo.', 'agenda-barrio' ),
					'type'        => 'integer',
					'minimum'     => 1,
					'maximum'     => 20,
					'default'     => agenda_barrio_ajustes()['cantidad'],
				),
				'lugar'    => array(
					'description'       => __( 'Solo las de este lugar.', 'agenda-barrio' ),
					'type'              => 'string',
					'default'           => '',
					'validate_callback' => 'rest_validate_request_arg', // Con una limpieza propia, el tipo hay que comprobarlo aparte.
					'sanitize_callback' => 'sanitize_text_field',
				),
			),
		)
	);

	// Cambiar el día: POST /wp-json/agenda-barrio/v1/actividades/25
	register_rest_route(
		'agenda-barrio/v1',
		'/actividades/(?P<id>\d+)', // Solo cifras. Llegan en $peticion['id'].
		array(
			'methods'             => WP_REST_Server::EDITABLE, // POST, PUT y PATCH.
			'callback'            => 'agenda_barrio_api_poner_dia',
			'permission_callback' => 'agenda_barrio_api_puede_editar',
			'args'                => array(
				'fecha' => array(
					'description'       => __( 'El día, como AAAA-MM-DD. Un texto vacío lo quita.', 'agenda-barrio' ),
					'type'              => 'string',
					'required'          => true,
					'validate_callback' => 'agenda_barrio_api_validar_fecha',
				),
			),
		)
	);

	// La fecha, también en la ruta de WordPress: /wp-json/wp/v2/agenda_actividad
	register_rest_field(
		'agenda_actividad',
		'agenda_barrio_fecha',
		array(
			'get_callback' => function ( $actividad ) {
				return get_post_meta( $actividad['id'], 'agenda_barrio_fecha', true );
			},
			'schema'       => array(
				'description' => __( 'El día de la actividad, como AAAA-MM-DD.', 'agenda-barrio' ),
				'type'        => 'string',
				'readonly'    => true, // Para cambiarla está nuestra ruta.
			),
		)
	);
}
add_action( 'rest_api_init', 'agenda_barrio_registrar_api' );

/**
 * Devuelve las próximas actividades.
 *
 * @param WP_REST_Request $peticion Los datos ya vienen comprobados.
 * @return WP_REST_Response
 */
function agenda_barrio_api_leer( $peticion ) {
	$respuesta = array();

	foreach ( agenda_barrio_proximas( $peticion['cantidad'], $peticion['lugar'] ) as $actividad ) {
		// Se elige qué sale. Los textos van limpios de HTML: los escapa quien los muestre.
		$respuesta[] = array(
			'fecha'         => $actividad['fecha'],
			'fecha_escrita' => agenda_barrio_fecha_escrita( $actividad['fecha'] ),
			'titulo'        => agenda_barrio_texto_plano( $actividad['titulo'] ),
			'lugar'         => agenda_barrio_texto_plano( $actividad['lugar'] ),
			'enlace'        => empty( $actividad['enlace'] ) ? '' : esc_url_raw( $actividad['enlace'] ),
		);
	}

	return rest_ensure_response( $respuesta );
}

/**
 * Dice si quien hace la petición puede cambiar esa actividad.
 *
 * @param WP_REST_Request $peticion La petición.
 * @return bool|WP_Error
 */
function agenda_barrio_api_puede_editar( $peticion ) {
	if ( 'agenda_actividad' !== get_post_type( $peticion['id'] ) ) {
		return new WP_Error( 'agenda_barrio_no_existe', __( 'Esa actividad no existe.', 'agenda-barrio' ), array( 'status' => 404 ) );
	}

	// Con false, WordPress responde 401 si no hay sesión y 403 si la hay.
	return current_user_can( 'edit_post', $peticion['id'] );
}

/**
 * Comprueba la fecha antes de llegar a guardarla.
 *
 * @param mixed $fecha Lo que ha llegado.
 * @return true|WP_Error
 */
function agenda_barrio_api_validar_fecha( $fecha ) {
	if ( '' === $fecha || '' !== agenda_barrio_limpiar_fecha( $fecha ) ) {
		return true;
	}

	return new WP_Error( 'agenda_barrio_fecha', __( 'Escribe una fecha que exista, como 2027-01-27.', 'agenda-barrio' ) );
}

/**
 * Guarda el día y devuelve cómo ha quedado.
 *
 * @param WP_REST_Request $peticion Con el permiso y la fecha ya comprobados.
 * @return WP_REST_Response
 */
function agenda_barrio_api_poner_dia( $peticion ) {
	$id = (int) $peticion['id']; // De la dirección llega como texto.

	if ( '' === $peticion['fecha'] ) {
		delete_post_meta( $id, 'agenda_barrio_fecha' );
	} else {
		update_post_meta( $id, 'agenda_barrio_fecha', $peticion['fecha'] );
	}

	// Se lee otra vez: se devuelve lo guardado, no lo que se ha pedido.
	$fecha = get_post_meta( $id, 'agenda_barrio_fecha', true );

	return rest_ensure_response(
		array(
			'id'            => $id,
			'fecha'         => $fecha,
			'fecha_escrita' => agenda_barrio_dia_escrito( $fecha ),
		)
	);
}

/**
 * Quita las etiquetas y convierte los códigos de HTML en letras.
 *
 * @param string $texto Un título o un lugar.
 * @return string
 */
function agenda_barrio_texto_plano( $texto ) {
	return html_entity_decode( wp_strip_all_tags( $texto ), ENT_QUOTES, 'UTF-8' );
}
