<?php
/**
 * Title: Franja azul con botón
 * Slug: barrio/franja-azul
 * Categories: banner, call-to-action, biblioteca
 * Keywords: franja, destacado, portada
 * Description: Franja azul a todo el ancho con un titular, un párrafo y un botón.
 * Viewport Width: 1280
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"azul","textColor":"blanco","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-blanco-color has-azul-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Escribe aquí el titular', 'barrio' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Una o dos frases que expliquen la actividad o el servicio.', 'barrio' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"blanco","textColor":"azul"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-azul-color has-blanco-background-color has-text-color has-background wp-element-button"><?php esc_html_e( 'Más información', 'barrio' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
