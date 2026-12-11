/**
 * Carrousel « A la une » de l'accueil (liste .c19-carrousel, style dans style.css section 6).
 * Ajoute un point cliquable par article et fait avancer le carrousel toutes les 6 s.
 * Le défilement fait une pause quand la souris ou le clavier est dessus, et s'arrête pour de bon dès qu'on
 * clique sur un point (le visiteur a pris la main) ; il n'est pas automatique si le visiteur a demandé moins
 * d'animations. Sans ce script, on fait défiler au doigt.
 */
document.querySelectorAll( '.c19-carrousel' ).forEach( function ( liste ) {
	var n = liste.children.length;
	if ( n < 2 ) {
		return;
	}
	var calme = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	var actuel = 0;
	var arret = false;
	var points = document.createElement( 'div' );
	points.className = 'c19-points';

	var boutons = Array.prototype.map.call( liste.children, function ( article, k ) {
		var b = document.createElement( 'button' );
		b.type = 'button';
		b.setAttribute( 'aria-label', 'Article ' + ( k + 1 ) + ' sur ' + n );
		b.addEventListener( 'click', function () {
			arret = true;
			va( k );
		} );
		points.appendChild( b );
		return b;
	} );
	liste.after( points );

	// pas d'un article à l'autre : largeur d'un article + écart (gap) entre deux articles
	function pas() {
		return liste.children[ 1 ].offsetLeft - liste.children[ 0 ].offsetLeft;
	}
	function va( k ) {
		liste.scrollTo( { left: k * pas(), behavior: calme ? 'auto' : 'smooth' } );
	}
	// point allumé = article visible, que l'on ait cliqué, glissé au doigt ou laissé défiler
	function marque() {
		actuel = Math.round( liste.scrollLeft / pas() );
		boutons.forEach( function ( b, k ) {
			b.setAttribute( 'aria-current', k === actuel );
		} );
	}
	liste.addEventListener( 'scroll', marque, { passive: true } );
	marque();

	// pause tant que la souris ou le clavier est sur le carrousel ou ses points
	function survole() {
		return liste.matches( ':hover, :focus-within' ) || points.matches( ':hover, :focus-within' );
	}
	if ( ! calme ) {
		setInterval( function () {
			if ( ! arret && ! document.hidden && ! survole() ) {
				va( ( actuel + 1 ) % n );
			}
		}, 6000 );
	}
} );
