/**
 * Da de alta el bloque en el editor.
 */
import { registerBlockType } from '@wordpress/blocks';

import Edit from './edit';
import metadata from './block.json';

// No hay «save»: el HTML de la web lo escribe render.php en cada visita.
registerBlockType( metadata.name, {
	edit: Edit,
} );
