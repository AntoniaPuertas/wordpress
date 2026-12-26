<?php
/**
 * Plugin Name:       Agenda del barrio
 * Plugin URI:        https://github.com/AntoniaPuertas/wordpress
 * Description:       Las próximas actividades de tu asociación, biblioteca o centro, en el escritorio y en tu web.
 * Version:           1.0.0
 * Requires at least: 6.9
 * Requires PHP:      7.4
 * Author:            Tutorial de WordPress
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       agenda-barrio
 * Domain Path:       /languages
 * Update URI:        https://github.com/AntoniaPuertas/wordpress
 *
 * @package AgendaBarrio
 */

// Si alguien abre este archivo directamente, sin WordPress, no hace nada.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Datos que se usan en varios archivos.
define( 'AGENDA_BARRIO_VERSION', '1.0.0' );
define( 'AGENDA_BARRIO_DIR', plugin_dir_path( __FILE__ ) ); // Ruta en el servidor, para require.
define( 'AGENDA_BARRIO_URL', plugin_dir_url( __FILE__ ) );  // Dirección web, para CSS, JS e imágenes.

// Cada tarea, en su archivo.
require_once AGENDA_BARRIO_DIR . 'includes/ajustes.php';
require_once AGENDA_BARRIO_DIR . 'includes/contenido.php';
require_once AGENDA_BARRIO_DIR . 'includes/activacion.php';
require_once AGENDA_BARRIO_DIR . 'includes/actividades.php';
require_once AGENDA_BARRIO_DIR . 'includes/lista.php';
require_once AGENDA_BARRIO_DIR . 'includes/shortcode.php';
require_once AGENDA_BARRIO_DIR . 'includes/ficha.php';
require_once AGENDA_BARRIO_DIR . 'includes/bloque.php';
require_once AGENDA_BARRIO_DIR . 'includes/api.php'; // Aquí, y no en is_admin(): la API no es el escritorio.

// Lo que solo hace falta en el escritorio no se carga en la web pública.
if ( is_admin() ) {
	require_once AGENDA_BARRIO_DIR . 'includes/escritorio.php';
	require_once AGENDA_BARRIO_DIR . 'includes/edicion.php';
	require_once AGENDA_BARRIO_DIR . 'includes/duplicar.php';
	require_once AGENDA_BARRIO_DIR . 'includes/pantalla-ajustes.php';
}

// Qué hacer al activar y al desactivar. Van aquí porque necesitan __FILE__, el archivo principal.
register_activation_hook( __FILE__, 'agenda_barrio_activar' );
register_deactivation_hook( __FILE__, 'agenda_barrio_desactivar' );
