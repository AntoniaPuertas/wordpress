<?php
/**
 * El HTML del bloque en la web y en la vista previa del editor.
 *
 * Aquí ya existen tres variables: $attributes, $content y $block.
 *
 * @package AgendaBarrio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div <?php echo get_block_wrapper_attributes(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WordPress ya lo escapa. ?>>
	<?php echo agenda_barrio_shortcode( $attributes ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Cada texto se escapa dentro. ?>
</div>
