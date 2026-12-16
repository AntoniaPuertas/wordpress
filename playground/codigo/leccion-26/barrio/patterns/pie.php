<?php
/**
 * Title: Pie con los datos de la biblioteca
 * Slug: barrio/pie
 * Categories: footer
 * Inserter: no
 * Description: Fila del pie con la dirección, el horario y el año actual. Se usa en parts/footer.html.
 */
?>
<!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide"><!-- wp:paragraph -->
<p><strong><?php esc_html_e( 'Biblioteca del barrio', 'barrio' ); ?></strong><br><?php esc_html_e( 'Calle del Libro, 7 · Lunes a viernes de 9:00 a 20:00', 'barrio' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"pequena"} -->
<p class="has-pequena-font-size">© <?php echo esc_html( wp_date( 'Y' ) ); ?> · <?php esc_html_e( 'Tema Barrio, hecho desde cero', 'barrio' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
