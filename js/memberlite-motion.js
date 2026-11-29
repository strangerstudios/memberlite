/**
 * Memberlite in-view hook for child themes.
 *
 * Adds `is-inview` to each `[data-memberlite-inview]` element once 30% of it is visible
 * (or, for an element taller than the screen, once it fills 30% of the screen).
 * Adds `memberlite-motion` to <html> only while motion is allowed, so CSS that hides an
 * element before it comes into view should be scoped to `.memberlite-motion`.
 *
 * Elements are shown at once when the "Add Subtle Motion" setting is off, the visitor
 * prefers reduced motion, IntersectionObserver is missing, the element is inside
 * `.memberlite-no-motion`, the element is already on screen, or the page is printed.
 *
 * Not enqueued by the theme. Child themes load it with wp_enqueue_script( 'memberlite-motion' ).
 */
( function () {
	var SELECTOR = '[data-memberlite-inview]';
	var root = document.documentElement;
	var reduce = window.matchMedia( '(prefers-reduced-motion: reduce)' );
	var observer = null;

	function show( el ) {
		el.classList.add( 'is-inview' );
	}

	function showAll() {
		if ( observer ) {
			observer.disconnect();
			observer = null;
		}
		root.classList.remove( 'memberlite-motion' );
		document.querySelectorAll( SELECTOR ).forEach( show );
	}

	function isOnScreen( el ) {
		var rect = el.getBoundingClientRect();
		return rect.top < window.innerHeight && rect.bottom > 0;
	}

	function init() {
		if ( ! document.body.classList.contains( 'memberlite-has-motion' ) || reduce.matches || ! ( 'IntersectionObserver' in window ) ) {
			showAll();
			return;
		}

		// Low thresholds let elements taller than the viewport qualify by visible height.
		observer = new IntersectionObserver( function ( entries ) {
			entries.forEach( function ( entry ) {
				if ( entry.isIntersecting && ( entry.intersectionRatio >= 0.3 || entry.intersectionRect.height >= 0.3 * window.innerHeight ) ) {
					show( entry.target );
					observer.unobserve( entry.target );
				}
			} );
		}, { threshold: [ 0, 0.01, 0.03, 0.1, 0.3 ] } );

		document.querySelectorAll( SELECTOR ).forEach( function ( el ) {
			if ( el.closest( '.memberlite-no-motion' ) || isOnScreen( el ) ) {
				show( el );
			} else {
				observer.observe( el );
			}
		} );

		root.classList.add( 'memberlite-motion' );
	}

	function onReduceChange() {
		if ( reduce.matches ) {
			showAll();
		}
	}

	// Safari 13 and older only support addListener.
	if ( reduce.addEventListener ) {
		reduce.addEventListener( 'change', onReduceChange );
	} else if ( reduce.addListener ) {
		reduce.addListener( onReduceChange );
	}
	window.addEventListener( 'beforeprint', showAll );

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
} )();
