/* Pen marks (inc/pen.php): underlines, circles, highlights and brackets drawn
   by hand, stroke by stroke, when the words come into view. The words keep
   their plain mark without this file, and readers who ask for less motion get
   the ink at rest.

   Credits: LICENSES.md. */
( function () {
	'use strict';
	var NS = 'http://www.w3.org/2000/svg';
	var words = document.querySelectorAll( '.paulus-pen, .paulus-pullquote strong' );
	if ( ! words.length ) {
		return;
	}
	var still = ! ( 'IntersectionObserver' in window ) || ( window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches );

	/* The same words always get the same hand. */
	function hand( text ) {
		var s = 7, i;
		for ( i = 0; i < text.length; i++ ) {
			s = ( s * 31 + text.charCodeAt( i ) ) % 2147483647;
		}
		return function ( reach ) {
			s = ( s * 48271 ) % 2147483647;
			return ( s / 2147483647 - 0.5 ) * 2 * reach;
		};
	}

	function n( v ) {
		return Math.round( v * 10 ) / 10;
	}

	/* One pull of the pen from a to b, with a slight bow. */
	function pull( ax, ay, bx, by, off, r ) {
		var dx = bx - ax, dy = by - ay;
		return 'M' + n( ax + r( off ) ) + ' ' + n( ay + r( off ) ) +
			'C' + n( ax + dx * 0.33 ) + ' ' + n( ay + dy * 0.33 + r( off * 1.4 ) ) + ' ' +
			n( ax + dx * 0.67 ) + ' ' + n( ay + dy * 0.67 + r( off * 1.4 ) ) + ' ' +
			n( bx + r( off ) ) + ' ' + n( by + r( off ) );
	}

	/* A loop round the words that runs past its own start. */
	function loop( cx, cy, rx, ry, r ) {
		var pts = [], i, a, d, turn = -2.4 + r( 0.3 );
		for ( i = 0; i <= 14; i++ ) {
			a = turn + i / 12 * Math.PI * 2;
			d = 1 + i * 0.004;
			pts.push( [ cx + Math.cos( a ) * rx * d + r( 1.4 ), cy + Math.sin( a ) * ry * d + r( 1.2 ) ] );
		}
		d = 'M' + n( pts[ 0 ][ 0 ] ) + ' ' + n( pts[ 0 ][ 1 ] );
		for ( i = 0; i < pts.length - 1; i++ ) {
			var p0 = pts[ i - 1 ] || pts[ i ], p1 = pts[ i ], p2 = pts[ i + 1 ], p3 = pts[ i + 2 ] || p2;
			d += 'C' + n( p1[ 0 ] + ( p2[ 0 ] - p0[ 0 ] ) / 6 ) + ' ' + n( p1[ 1 ] + ( p2[ 1 ] - p0[ 1 ] ) / 6 ) + ' ' +
				n( p2[ 0 ] - ( p3[ 0 ] - p1[ 0 ] ) / 6 ) + ' ' + n( p2[ 1 ] - ( p3[ 1 ] - p1[ 1 ] ) / 6 ) + ' ' + n( p2[ 0 ] ) + ' ' + n( p2[ 1 ] );
		}
		return d;
	}

	function lines( el ) {
		return Array.prototype.filter.call( el.getClientRects(), function ( b ) {
			return b.width > 1 && b.height > 1;
		} );
	}

	/* The strokes for one element: [ path, share of the time, width ]. */
	function strokes( el, svg, style, r ) {
		var o = svg.getBoundingClientRect(), out = [], all = lines( el );
		if ( 'bracket' === style ) {
			var host = el.closest( 'p, li, blockquote' ) || el, b = host.getBoundingClientRect();
			var x = b.left - o.left - 7, t = b.top - o.top + 3, f = b.bottom - o.top - 3;
			out.push( [ pull( x + 6, t, x, t, 0.8, r ), 0.4 ], [ pull( x, t, x, f, 1, r ), 1 ], [ pull( x, f, x + 6, f, 0.8, r ), 0.4 ] );
			return out;
		}
		if ( 'circle' === style && 1 === all.length ) {
			var c = all[ 0 ];
			out.push( [ loop( c.left - o.left + c.width / 2, c.top - o.top + c.height / 2, c.width / 2 + 7, c.height / 2 + 3, r ), 1.6 ] );
			return out;
		}
		all.forEach( function ( b ) {
			var x = b.left - o.left, y = b.top - o.top, e = x + b.width;
			if ( 'highlight' === style ) {
				out.push( [ pull( x - 3, y + b.height / 2, e + 3, y + b.height / 2, 1.2, r ), b.width / 260, b.height * 0.82 ] );
				return;
			}
			y += b.height * 0.96;
			out.push( [ pull( x, y, e, y, 1.3, r ), b.width / 300 ], [ pull( e - 4, y + 2.2, x + 6, y + 2.6, 1.3, r ), b.width / 380 ] );
		} );
		return out;
	}

	function ink( el, move ) {
		var style = el.getAttribute( 'data-pen' ) || 'underline';
		var svg = el.querySelector( '.paulus-pen__ink' );
		if ( ! svg ) {
			svg = document.createElementNS( NS, 'svg' );
			svg.setAttribute( 'class', 'paulus-pen__ink' );
			svg.setAttribute( 'aria-hidden', 'true' );
			svg.setAttribute( 'focusable', 'false' );
			el.appendChild( svg );
		}
		while ( svg.firstChild ) {
			svg.removeChild( svg.firstChild );
		}
		svg.classList.toggle( 'is-drawing', move );
		var wait = 120;
		strokes( el, svg, style, hand( el.textContent ) ).forEach( function ( s ) {
			var path = document.createElementNS( NS, 'path' ), time = Math.round( Math.max( 120, Math.min( 900, s[ 1 ] * 450 ) ) );
			path.setAttribute( 'd', s[ 0 ] );
			path.setAttribute( 'pathLength', '1' );
			if ( s[ 2 ] ) {
				path.style.strokeWidth = n( s[ 2 ] ) + 'px';
			}
			path.style.setProperty( '--pen-time', time + 'ms' );
			path.style.setProperty( '--pen-wait', wait + 'ms' );
			wait += time;
			svg.appendChild( path );
		} );
		el.penAt = where( el );
	}

	/* Where the words sit inside their paragraph: a change means new lines. */
	function where( el ) {
		var host = el.closest( 'p, li, blockquote' ) || el, h = host.getBoundingClientRect();
		return [ h.width, h.height ].concat( lines( el ).map( function ( b ) {
			return [ b.left - h.left, b.top - h.top, b.width ].map( Math.round ).join( ' ' );
		} ) ).join( '|' );
	}

	var size = 'ResizeObserver' in window ? new ResizeObserver( function ( list ) {
		list.forEach( function ( entry ) {
			Array.prototype.forEach.call( entry.target.querySelectorAll( '.paulus-pen, .paulus-pullquote__text strong' ), function ( el ) {
				if ( el.penAt && lines( el ).length && el.penAt !== where( el ) ) {
					ink( el, false );
				}
			} );
		} );
	} ) : null;

	function start( el, move ) {
		ink( el, move );
		if ( size ) {
			size.observe( el.closest( 'p, li, blockquote' ) || el );
		}
	}

	function begin() {
		var view = still ? null : new IntersectionObserver( function ( list ) {
			list.forEach( function ( entry ) {
				if ( entry.isIntersecting ) {
					view.unobserve( entry.target );
					start( entry.target, true );
				}
			} );
		}, { rootMargin: '0px 0px -18% 0px' } );
		Array.prototype.forEach.call( words, function ( el ) {
			el.classList.add( 'is-armed' );
			if ( view ) {
				view.observe( el );
			} else {
				start( el, false );
			}
		} );
	}

	/* The lines are measured in the page's own typefaces. */
	if ( document.fonts && document.fonts.ready ) {
		document.fonts.ready.then( begin );
	} else {
		begin();
	}
}() );
