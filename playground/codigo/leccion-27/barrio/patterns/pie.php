<?php
/**
 * Title: Pie con los datos del sitio
 * Slug: barrio/pie
 * Categories: footer
 * Inserter: no
 * Description: Fila del pie con el nombre y la descripción del sitio y el año actual. Se usa en parts/footer.html.
 */
?>
<!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"style":{"spacing":{"blockGap":"0.25rem"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:site-title {"level":0,"isLink":false,"fontSize":"normal"} /-->
<!-- wp:site-tagline /--></div>
<!-- /wp:group -->

<!-- wp:paragraph {"fontSize":"pequena"} -->
<p class="has-pequena-font-size"><?php
	/* translators: 1: año actual, 2: nombre del sitio. */
	echo esc_html( sprintf( __( '© %1$s %2$s', 'barrio' ), wp_date( 'Y' ), get_bloginfo( 'name', 'display' ) ) );
?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
