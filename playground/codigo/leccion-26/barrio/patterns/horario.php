<?php
/**
 * Title: Horario de la biblioteca
 * Slug: barrio/horario
 * Categories: text, biblioteca
 * Keywords: horario, abierto, cerrado
 * Description: Caja oscura con el horario de apertura de la biblioteca.
 */
?>
<!-- wp:group {"className":"is-style-seccion-oscura","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-seccion-oscura"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Horario', 'barrio' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li><?php esc_html_e( 'Lunes a viernes: de 9:00 a 20:00', 'barrio' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Sábados: de 10:00 a 14:00', 'barrio' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Domingos y festivos: cerrado', 'barrio' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->
