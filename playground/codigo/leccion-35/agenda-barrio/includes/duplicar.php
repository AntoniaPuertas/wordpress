<?php
/**
 * El enlace «Duplicar» de la lista de actividades.
 *
 * @package AgendaBarrio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Dice si quien está usando el escritorio puede duplicar una actividad.
 *
 * @param int $id El número de la actividad.
 * @return bool
 */
function agenda_barrio_puede_duplicar( $id ) {
	$tipo = get_post_type_object( 'agenda_actividad' );

	// Dos permisos: editar esta actividad en concreto y crear actividades nuevas.
	return current_user_can( 'edit_post', $id ) && current_user_can( $tipo->cap->create_posts );
}

/**
 * Añade «Duplicar» debajo del título, junto a «Editar» y «Papelera».
 *
 * @param array   $acciones  Los enlaces que ya tiene.
 * @param WP_Post $actividad La actividad de esa fila.
 * @return array
 */
function agenda_barrio_enlace_duplicar( $acciones, $actividad ) {
	// Quien no puede hacerlo no ve el enlace. Pero esto no protege: la comprobación buena está al recibir la petición.
	if ( 'agenda_actividad' !== $actividad->post_type || ! agenda_barrio_puede_duplicar( $actividad->ID ) ) {
		return $acciones;
	}

	$direccion = add_query_arg(
		array(
			'action'    => 'agenda_barrio_duplicar',
			'actividad' => $actividad->ID,
		),
		admin_url( 'admin-post.php' )
	);

	// El sello vale solo para esta acción, esta actividad y esta persona.
	$direccion = wp_nonce_url( $direccion, 'agenda_barrio_duplicar_' . $actividad->ID, 'agenda_barrio_sello' );

	$acciones['agenda_barrio_duplicar'] = sprintf(
		'<a href="%1$s" aria-label="%2$s">%3$s</a>',
		esc_url( $direccion ),
		/* translators: %s: el título de la actividad. */
		esc_attr( sprintf( __( 'Duplicar «%s»', 'agenda-barrio' ), get_the_title( $actividad ) ) ),
		esc_html__( 'Duplicar', 'agenda-barrio' )
	);

	return $acciones;
}
add_filter( 'post_row_actions', 'agenda_barrio_enlace_duplicar', 10, 2 );

/**
 * Recibe la petición y crea la copia.
 */
function agenda_barrio_duplicar() {
	// 1. Limpiar: de la dirección solo interesa un número.
	$id = isset( $_GET['actividad'] ) ? absint( $_GET['actividad'] ) : 0;

	// 2. El sello: ¿la petición ha salido de nuestro enlace? Si no, WordPress se para aquí.
	check_admin_referer( 'agenda_barrio_duplicar_' . $id, 'agenda_barrio_sello' );

	// 3. El dato: ¿existe y es una actividad?
	$original = get_post( $id );
	if ( ! $original || 'agenda_actividad' !== $original->post_type ) {
		wp_die( esc_html__( 'Esa actividad no existe.', 'agenda-barrio' ), '', array( 'response' => 404, 'back_link' => true ) );
	}

	// 4. El permiso: ¿esta persona puede?
	if ( ! agenda_barrio_puede_duplicar( $id ) ) {
		wp_die( esc_html__( 'No tienes permiso para duplicar esta actividad.', 'agenda-barrio' ), '', array( 'response' => 403, 'back_link' => true ) );
	}

	// Todo en orden. La copia es un borrador, sin día: así nadie publica por error la fecha antigua.
	$copia = wp_insert_post(
		wp_slash( // wp_insert_post() quita una capa de barras invertidas: se la ponemos antes.
			array(
				'post_type'    => 'agenda_actividad',
				'post_status'  => 'draft',
				/* translators: %s: el título de la actividad original. */
				'post_title'   => sprintf( __( '%s (copia)', 'agenda-barrio' ), $original->post_title ),
				'post_content' => $original->post_content,
			)
		),
		true
	);
	if ( is_wp_error( $copia ) ) {
		wp_die( esc_html( $copia->get_error_message() ), '', array( 'back_link' => true ) );
	}

	wp_set_object_terms( $copia, wp_get_object_terms( $id, 'agenda_lugar', array( 'fields' => 'ids' ) ), 'agenda_lugar' );
	if ( has_post_thumbnail( $id ) ) {
		set_post_thumbnail( $copia, get_post_thumbnail_id( $id ) );
	}

	// Vuelve a la lista. Así, al recargar la página no se hace otra copia.
	wp_safe_redirect( add_query_arg( 'agenda_barrio_copia', $copia, admin_url( 'edit.php?post_type=agenda_actividad' ) ) );
	exit;
}
add_action( 'admin_post_agenda_barrio_duplicar', 'agenda_barrio_duplicar' );

/**
 * Avisa de que la copia está hecha.
 */
function agenda_barrio_aviso_copia() {
	// Aquí no hace falta sello: solo se lee un número para enseñar un mensaje. No se cambia nada.
	$id = isset( $_GET['agenda_barrio_copia'] ) ? absint( $_GET['agenda_barrio_copia'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

	// El permiso sí: el aviso enseña el título de un borrador.
	if ( ! $id || 'agenda_actividad' !== get_post_type( $id ) || ! current_user_can( 'edit_post', $id ) ) {
		return;
	}

	printf(
		'<div class="notice notice-success is-dismissible"><p>%1$s <a href="%2$s">%3$s</a></p></div>',
		/* translators: %s: el título de la copia. */
		esc_html( sprintf( __( 'Se ha creado el borrador «%s».', 'agenda-barrio' ), get_the_title( $id ) ) ),
		esc_url( get_edit_post_link( $id, 'raw' ) ),
		esc_html__( 'Ponerle día', 'agenda-barrio' )
	);
}
add_action( 'admin_notices', 'agenda_barrio_aviso_copia' );
