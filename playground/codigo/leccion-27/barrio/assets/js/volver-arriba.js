/* Botón «Volver arriba»: aparece al bajar más de 200 píxeles.
   El texto llega desde PHP en la constante barrioVolverArriba (functions.php). */
( function () {
	const boton = document.createElement( 'button' );
	boton.type = 'button';
	boton.className = 'volver-arriba';
	boton.textContent = barrioVolverArriba.texto;
	boton.hidden = true;

	boton.addEventListener( 'click', function () {
		const sinMovimiento = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
		window.scrollTo( { top: 0, behavior: sinMovimiento ? 'auto' : 'smooth' } );
	} );

	window.addEventListener(
		'scroll',
		function () {
			boton.hidden = window.scrollY < 200;
		},
		{ passive: true }
	);

	document.body.append( boton );
} )();
