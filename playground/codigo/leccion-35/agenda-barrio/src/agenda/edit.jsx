/**
 * Lo que se ve en el editor: los ajustes, en el panel lateral, y la vista previa.
 */
import { __ } from '@wordpress/i18n';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import {
	Disabled,
	PanelBody,
	RangeControl,
	SelectControl,
	TextControl,
} from '@wordpress/components';
import { useEntityRecords } from '@wordpress/core-data';
import { decodeEntities } from '@wordpress/html-entities';
import { ServerSideRender } from '@wordpress/server-side-render';

import metadata from './block.json';

export default function Edit( { attributes, setAttributes } ) {
	const { titulo, cantidad, lugar } = attributes;

	// Los lugares llegan de la API REST: /wp/v2/agenda_lugar.
	const { records: lugares } = useEntityRecords( 'taxonomy', 'agenda_lugar', {
		per_page: 100,
	} );

	const opciones = [
		{ label: __( 'Todos', 'agenda-barrio' ), value: '' },
		...( lugares ?? [] ).map( ( { name } ) => ( {
			label: decodeEntities( name ),
			value: name,
		} ) ),
	];

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Qué se muestra', 'agenda-barrio' ) }>
					<TextControl
						label={ __( 'Título', 'agenda-barrio' ) }
						value={ titulo }
						onChange={ ( valor ) =>
							setAttributes( { titulo: valor } )
						}
					/>
					<RangeControl
						label={ __(
							'Cantidad de actividades',
							'agenda-barrio'
						) }
						min={ 1 }
						max={ 20 }
						value={ cantidad }
						onChange={ ( valor ) =>
							setAttributes( { cantidad: valor } )
						}
					/>
					<SelectControl
						label={ __( 'Lugar', 'agenda-barrio' ) }
						options={ opciones }
						value={ lugar }
						onChange={ ( valor ) =>
							setAttributes( { lugar: valor } )
						}
					/>
				</PanelBody>
			</InspectorControls>

			<div { ...useBlockProps() }>
				{ /* Disabled: en el editor, los enlaces de la lista no se abren. */ }
				<Disabled>
					<ServerSideRender
						block={ metadata.name }
						attributes={ attributes }
						skipBlockSupportAttributes
					/>
				</Disabled>
			</div>
		</>
	);
}
