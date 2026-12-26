// Cambia el día de una actividad desde la lista, sin recargar la página.
( function ( apiFetch ) {
	document.addEventListener( 'click', function ( evento ) {
		const boton = evento.target.closest( '.agenda-barrio-guardar-dia' );
		if ( ! boton ) {
			return;
		}

		const celda = boton.closest( 'td' );
		const texto = celda.querySelector( '.agenda-barrio-dia' );
		const campo = celda.querySelector( 'input' );

		// Una fecha a medio escribir llegaría vacía y borraría el día.
		if ( ! campo.reportValidity() ) {
			return;
		}
		boton.disabled = true;

		// apiFetch pone la dirección de la API y el sello.
		apiFetch( {
			path: '/agenda-barrio/v1/actividades/' + boton.dataset.actividad,
			method: 'POST',
			data: { fecha: campo.value },
		} )
			.then( function ( respuesta ) {
				texto.textContent = respuesta.fecha_escrita;
			} )
			.catch( function ( error ) {
				texto.textContent = error.message;
			} )
			.finally( function () {
				boton.disabled = false;
			} );
	} );
} )( window.wp.apiFetch );
