/**
 * Read More gate: settings screen behaviour.
 *
 * Tabs (with arrow-key support and remembered selection), colour
 * pickers, conditional rows and the live preview.
 *
 * @package Read_More_Gate
 * @version 1.1.0
 */
( function ( $ ) {
	'use strict';

	var OPTION = 'paulus_read_more';
	var STORAGE_KEY = 'paulusReadMoreTab';
	var data = window.paulusReadMoreAdmin || { schemes: {} };

	function field( key ) {
		return $( '[name="' + OPTION + '[' + key + ']"]' );
	}

	function value( key ) {
		var $field = field( key );
		if ( $field.is( ':radio' ) ) {
			return $field.filter( ':checked' ).val();
		}
		return $field.val();
	}

	/* Tabs ---------------------------------------------------------------- */

	function activate( name, moveFocus ) {
		var $tabs = $( '.paulus-read-more-tabs__tab' );

		if ( ! $tabs.filter( '[data-tab="' + name + '"]' ).length ) {
			name = $tabs.first().data( 'tab' );
		}

		$tabs.each( function () {
			var on = this.getAttribute( 'data-tab' ) === name;
			this.setAttribute( 'aria-selected', on ? 'true' : 'false' );
			this.setAttribute( 'tabindex', on ? '0' : '-1' );
			this.classList.toggle( 'is-active', on );
			if ( on && moveFocus ) {
				this.focus();
			}
		} );

		$( '.paulus-read-more-panel' ).each( function () {
			this.hidden = this.getAttribute( 'data-panel' ) !== name;
		} );

		try {
			window.sessionStorage.setItem( STORAGE_KEY, name );
		} catch ( error ) {
			// Storage unavailable; the first tab opens next time.
		}
	}

	function bindTabs() {
		var $tabs = $( '.paulus-read-more-tabs__tab' );
		var saved = null;

		$tabs.on( 'click', function () {
			activate( this.getAttribute( 'data-tab' ), false );
		} );

		$tabs.on( 'keydown', function ( event ) {
			var index = $tabs.index( this );
			var next = null;

			switch ( event.key ) {
				case 'ArrowRight':
					next = ( index + 1 ) % $tabs.length;
					break;
				case 'ArrowLeft':
					next = ( index - 1 + $tabs.length ) % $tabs.length;
					break;
				case 'Home':
					next = 0;
					break;
				case 'End':
					next = $tabs.length - 1;
					break;
			}

			if ( null !== next ) {
				event.preventDefault();
				activate( $tabs.eq( next ).data( 'tab' ), true );
			}
		} );

		try {
			saved = window.sessionStorage.getItem( STORAGE_KEY );
		} catch ( error ) {
			saved = null;
		}
		if ( saved ) {
			activate( saved, false );
		}
	}

	/* Conditional rows ---------------------------------------------------- */

	function refreshConditions() {
		$( '[data-paulus-read-more-show]' ).each( function () {
			var rule = this.getAttribute( 'data-paulus-read-more-show' ).split( '=' );
			this.hidden = value( rule[ 0 ] ) !== rule[ 1 ];
		} );
	}

	/* Preview ------------------------------------------------------------- */

	function colours() {
		var scheme = value( 'scheme' );
		var result = {};

		if ( 'custom' !== scheme && data.schemes[ scheme ] ) {
			return data.schemes[ scheme ];
		}

		$( '.paulus-read-more-colour__input' ).each( function () {
			result[ this.getAttribute( 'data-key' ) ] = this.value || this.getAttribute( 'data-default-color' );
		} );
		return result;
	}

	function refreshPreview() {
		var preview = document.getElementById( 'paulus-read-more-preview' );
		var c = colours();
		var fade = parseInt( value( 'fade_height' ), 10 ) || 160;
		var radius = parseInt( value( 'radius' ), 10 );
		var label = $.trim( value( 'label' ) ) || field( 'label' ).attr( 'placeholder' );

		if ( ! preview ) {
			return;
		}

		preview.style.setProperty( '--paulus-read-more-p-fade', c.fade );
		preview.style.setProperty( '--paulus-read-more-p-bg', c.button_bg );
		preview.style.setProperty( '--paulus-read-more-p-text', c.button_text );
		preview.style.setProperty( '--paulus-read-more-p-border', c.button_border );
		preview.style.setProperty( '--paulus-read-more-p-hover-bg', c.button_hover_bg );
		preview.style.setProperty( '--paulus-read-more-p-hover-text', c.button_hover_text );
		preview.style.setProperty( '--paulus-read-more-p-fade-height', Math.min( fade, 180 ) + 'px' );
		preview.style.setProperty( '--paulus-read-more-p-radius', ( isNaN( radius ) ? 4 : radius ) + 'px' );

		$( '.paulus-read-more-preview__button', preview ).text( label );
	}

	/* Boot ---------------------------------------------------------------- */

	$( function () {
		bindTabs();

		$( '.paulus-read-more-colour__input' ).wpColorPicker( {
			change: function ( event, ui ) {
				event.target.value = ui.color.toString();
				refreshPreview();
			},
			clear: function () {
				window.setTimeout( refreshPreview, 0 );
			}
		} );

		$( '.paulus-read-more-form' ).on( 'input change', 'input', function () {
			refreshConditions();
			refreshPreview();
		} );

		refreshConditions();
		refreshPreview();
	} );
}( jQuery ) );
