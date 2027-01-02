/**
 * The wax tablets of the front page ([paulus_tablets]).
 *
 * Each tablet holds two quotations. This pours wax over the wood on a canvas
 * and writes Paul's in it, word for word where the browser set the real
 * text, and lets the reader scrape it off: by drawing across it with a mouse,
 * a pen or a finger, or with the button. The real text stays in the document
 * for screen readers, search and copying.
 */
( function () {
	'use strict';
	var root = document.querySelector( '[data-tablets]' );
	if ( ! root || ! window.ResizeObserver || ! window.PointerEvent ) {
		return;
	}
	var still  = window.matchMedia( '(prefers-reduced-motion: reduce)' );
	var stack  = root.querySelector( '.pf-leaves' );
	var tabs   = Array.prototype.slice.call( root.querySelectorAll( '.pf-tab' ) );
	var tally  = root.querySelector( '.pf-charges__tally' );
	var COLS   = 20;
	var ROWS   = 12;
	var leaves = Array.prototype.map.call( root.querySelectorAll( '.pf-leaf' ), leaf );

	function leaf( el, index ) {
		var page   = el.querySelector( '.pf-leaf__page' );
		var over   = el.querySelector( '.pf-leaf__over' );
		var button = el.querySelector( '.pf-scrape' );
		var read   = el.querySelector( '.pf-read' );
		var canvas = document.createElement( 'canvas' );
		var ctx    = canvas.getContext( '2d' );
		var label  = button.textContent;
		var self   = { el: el, done: false, seen: false, draw: draw };
		var w = 0, h = 0, frame = 0, last = null, strokes = [], cells = {};

		canvas.setAttribute( 'aria-hidden', 'true' );
		page.appendChild( canvas );
		button.hidden = false;
		state();

		/* Paul's words, where the browser put them. */
		function write() {
			var box    = canvas.getBoundingClientRect();
			var walker = document.createTreeWalker( over, NodeFilter.SHOW_TEXT );
			var range  = document.createRange();
			var node, match, rect, style, words = /\S+/g;
			ctx.globalCompositeOperation = 'source-over';
			/* Cut by a point: the far lip of each stroke is in shadow. */
			ctx.shadowColor   = '#0d0402';
			ctx.shadowOffsetY = -2;
			ctx.textBaseline = 'alphabetic';
			while ( ( node = walker.nextNode() ) ) {
				style         = getComputedStyle( node.parentNode );
				ctx.font      = style.fontWeight + ' ' + style.fontSize + ' ' + style.fontFamily;
				ctx.fillStyle = '#f0dfb8';
				words.lastIndex = 0;
				while ( ( match = words.exec( node.data ) ) ) {
					range.setStart( node, match.index );
					range.setEnd( node, match.index + match[ 0 ].length );
					rect = range.getBoundingClientRect();
					var word = 'uppercase' === style.textTransform ? match[ 0 ].toUpperCase() : match[ 0 ];
					var m = ctx.measureText( word );
					var gap = ( rect.height - m.fontBoundingBoxAscent - m.fontBoundingBoxDescent ) / 2;
					ctx.fillText( word, rect.left - box.left, rect.top - box.top + gap + m.fontBoundingBoxAscent );
				}
			}
			ctx.shadowColor = 'transparent';
		}

		function draw() {
			var dpr = Math.min( window.devicePixelRatio || 1, 2 );
			w = page.clientWidth;
			h = page.clientHeight;
			if ( ! w || ! h ) {
				return;
			}
			canvas.width  = Math.round( w * dpr );
			canvas.height = Math.round( h * dpr );
			ctx.setTransform( dpr, 0, 0, dpr, 0, 0 );
			if ( ! self.done ) {
				var wash = ctx.createRadialGradient( w * 0.22, h * 0.1, 0, w * 0.22, h * 0.1, Math.max( w, h ) * 1.1 );
				wash.addColorStop( 0, '#5a2416' );
				wash.addColorStop( 0.45, '#451a10' );
				wash.addColorStop( 1, '#2f110a' );
				ctx.fillStyle   = wash;
				ctx.fillRect( 0, 0, w, h );
				write();
				strokes.forEach( function ( s ) {
					cut( s[ 0 ], s[ 1 ], s[ 2 ], s[ 3 ], s[ 4 ] );
				} );
			}
			page.classList.add( 'has-ink' );
		}

		/* One pass of the knife, as a row of bristles of uneven bite. */
		function cut( x1, y1, x2, y2, seed ) {
			var blade = Math.max( 58, Math.min( 96, w * 0.12 ) );
			var dx = ( x2 - x1 ) * w, dy = ( y2 - y1 ) * h;
			var len = Math.sqrt( dx * dx + dy * dy ) || 1;
			var nx = -dy / len, ny = dx / len, n = 22, i, o, r;
			ctx.globalCompositeOperation = 'destination-out';
			ctx.lineCap = 'round';
			for ( i = 0; i < n; i++ ) {
				r = Math.abs( Math.sin( ( seed + i ) * 12.9898 ) * 43758.5453 ) % 1;
				o = ( i / ( n - 1 ) - 0.5 ) * blade;
				ctx.lineWidth = blade / n * ( 0.55 + 1.1 * r );
				ctx.beginPath();
				ctx.moveTo( x1 * w + nx * o, y1 * h + ny * o );
				ctx.lineTo( x2 * w + nx * o, y2 * h + ny * o );
				ctx.stroke();
			}
			ctx.globalCompositeOperation = 'source-over';
		}

		function stroke( x1, y1, x2, y2 ) {
			var steps = Math.max( 1, Math.ceil( Math.abs( x2 - x1 ) * COLS * 2 ) );
			var seed  = self.seed = self.seed || index * 31 + 7;
			strokes.push( [ x1, y1, x2, y2, seed ] );
			cut( x1, y1, x2, y2, seed );
			for ( var i = 0; i <= steps; i++ ) {
				var c = Math.floor( ( x1 + ( x2 - x1 ) * i / steps ) * COLS );
				var r = Math.floor( ( y1 + ( y2 - y1 ) * i / steps ) * ROWS );
				for ( var k = -1; k <= 1; k++ ) {
					if ( c >= 0 && c < COLS && r + k >= 1 && r + k < ROWS - 1 ) {
						cells[ c + ':' + ( r + k ) ] = 1;
					}
				}
			}
		}

		function scraped() {
			return Object.keys( cells ).length / ( COLS * ( ROWS - 2 ) );
		}

		function finish() {
			self.done = true;
			self.seen = true;
			draw();
			state();
			count();
		}

		function state() {
			button.textContent = self.done ? button.getAttribute( 'data-on' ) : label;
			button.classList.toggle( 'is-first', ! self.done );
			read.classList.toggle( 'is-first', self.done );
		}

		/* The button makes the same strokes a hand would. */
		function sweep() {
			var rows = 6, span = 130, start = 0;
			if ( still.matches ) {
				finish();
				return;
			}
			var at = 0;
			function step( now ) {
				start = start || now;
				var to = Math.min( rows, ( now - start ) / span );
				while ( at < to ) {
					var row = Math.floor( at ), next = Math.min( row + 1, to );
					var a = at - row, b = next - row, y = ( row + 0.6 ) / ( rows + 0.2 );
					stroke( row % 2 ? 1 - a : a, y, row % 2 ? 1 - b : b, y );
					at = next;
				}
				if ( at < rows ) {
					frame = requestAnimationFrame( step );
				} else {
					frame = 0;
					finish();
				}
			}
			frame = requestAnimationFrame( step );
		}

		button.addEventListener( 'click', function () {
			if ( frame ) {
				return;
			}
			if ( self.done ) {
				self.done = false;
				strokes   = [];
				cells     = {};
				draw();
				state();
			} else {
				sweep();
			}
		} );

		function spot( e ) {
			var box = canvas.getBoundingClientRect();
			return [ ( e.clientX - box.left ) / box.width, ( e.clientY - box.top ) / box.height ];
		}
		/* A stroke must not select the words it uncovers. */
		page.addEventListener( 'mousedown', function ( e ) {
			if ( ! self.done ) {
				e.preventDefault();
			}
		} );
		page.addEventListener( 'pointerdown', function ( e ) {
			if ( self.done || frame || e.button ) {
				return;
			}
			last = spot( e );
			canvas.setPointerCapture( e.pointerId );
		} );
		canvas.addEventListener( 'pointermove', function ( e ) {
			if ( ! last || self.done ) {
				return;
			}
			var p = spot( e );
			if ( Math.abs( p[ 0 ] - last[ 0 ] ) * w + Math.abs( p[ 1 ] - last[ 1 ] ) * h < 5 ) {
				return;
			}
			stroke( last[ 0 ], last[ 1 ], p[ 0 ], p[ 1 ] );
			last = p;
			if ( scraped() > 0.55 ) {
				last = null;
				finish();
			}
		} );
		[ 'pointerup', 'pointercancel', 'lostpointercapture' ].forEach( function ( type ) {
			canvas.addEventListener( type, function () {
				last = null;
			} );
		} );

		/* The first tablet comes with one stroke already made: that is the hint. */
		if ( 0 === index ) {
			self.hint = function () {
				stroke( 0.04, 0.47, 0.5, 0.44 );
			};
		}
		return self;
	}

	function count() {
		var n = 0;
		leaves.forEach( function ( l, i ) {
			if ( l.seen ) {
				n++;
				tabs[ i ].classList.add( 'is-read' );
			}
		} );
		tally.firstElementChild.textContent = n ? tally.getAttribute( 'data-tally' ).replace( '%1$s', n ).replace( '%2$s', leaves.length ) : '';
	}

	function turn( to, focus ) {
		tabs.forEach( function ( tab, i ) {
			var on = i === to;
			tab.setAttribute( 'aria-selected', on ? 'true' : 'false' );
			tab.tabIndex = on ? 0 : -1;
			leaves[ i ].el.classList.toggle( 'is-on', on );
		} );
		if ( focus ) {
			tabs[ to ].focus( { preventScroll: true } );
		}
	}

	root.querySelector( '.pf-tabs' ).setAttribute( 'role', 'tablist' );
	tabs.forEach( function ( tab, i ) {
		var panel = leaves[ i ].el;
		tab.setAttribute( 'role', 'tab' );
		tab.setAttribute( 'aria-controls', panel.id );
		panel.setAttribute( 'role', 'tabpanel' );
		panel.setAttribute( 'aria-labelledby', tab.id );
		tab.addEventListener( 'click', function ( e ) {
			e.preventDefault();
			turn( i );
		} );
		tab.addEventListener( 'keydown', function ( e ) {
			var n = tabs.length;
			var to = { ArrowRight: i + 1, ArrowDown: i + 1, ArrowLeft: i - 1, ArrowUp: i - 1, Home: 0, End: n - 1 }[ e.key ];
			if ( ' ' === e.key ) {
				to = i;
			}
			if ( undefined !== to ) {
				e.preventDefault();
				turn( ( to + n ) % n, true );
			}
		} );
	} );
	stack.classList.add( 'is-live' );
	var start = tabs.findIndex( function ( t ) {
		return t.getAttribute( 'href' ) === location.hash;
	} );
	turn( Math.max( 0, start ) );

	document.fonts.ready.then( function () {
		leaves.forEach( function ( l ) {
			l.draw();
			if ( l.hint ) {
				l.hint();
			}
		} );
		var width = stack.clientWidth;
		new ResizeObserver( function () {
			if ( stack.clientWidth !== width ) {
				width = stack.clientWidth;
				leaves.forEach( function ( l ) {
					l.draw();
				} );
			}
		} ).observe( stack );
	} );
}() );
