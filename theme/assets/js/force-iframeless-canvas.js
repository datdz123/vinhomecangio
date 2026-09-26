/**
 * Force the WordPress block editor to render inline instead of inside its iframe canvas.
 * Official compatibility solution by Advanced Custom Fields (ACF) for WordPress 7.1+.
 *
 * WordPress 7.1+ mounts the editor inside an iframe by passing shouldIframe: true
 * to the editor's root component. ACF blocks V2 rely on the inline editor canvas
 * to render their input fields in the main editor area rather than squished into the sidebar.
 */
(function () {
	'use strict';

	function withoutIframe( props ) {
		if ( props && typeof props === 'object' && 'shouldIframe' in props && props.shouldIframe === true ) {
			return Object.assign( {}, props, { shouldIframe: false } );
		}
		return props;
	}

	function patchFn( obj, name ) {
		if ( ! obj || typeof obj[ name ] !== 'function' ) {
			return false;
		}
		var current = obj[ name ];
		if ( current.__abicPatched || current.__abicUnpatchable ) {
			return true;
		}
		var wrapper = function ( type, props ) {
			var args = Array.prototype.slice.call( arguments );
			args[ 1 ] = withoutIframe( props );
			return current.apply( this, args );
		};
		wrapper.__abicPatched = true;
		try {
			obj[ name ] = wrapper;
			if ( obj[ name ] === wrapper ) {
				return true;
			}
		} catch ( e ) {
			// Non-writable slot
		}
		try {
			current.__abicUnpatchable = true;
		} catch ( e ) {
			// Frozen function
		}
		return true;
	}

	function patchAll() {
		var jsxRuntimeReady = false;
		var wpElementReady  = false;

		if ( window.ReactJSXRuntime ) {
			jsxRuntimeReady = patchFn( window.ReactJSXRuntime, 'jsx' )
				&& patchFn( window.ReactJSXRuntime, 'jsxs' );
			patchFn( window.ReactJSXRuntime, 'jsxDEV' );
		}
		if ( window.React ) {
			patchFn( window.React, 'createElement' );
		}
		if ( window.wp && wp.element ) {
			wpElementReady = patchFn( wp.element, 'createElement' );
			patchFn( wp.element, 'jsx' );
			patchFn( wp.element, 'jsxs' );
		}

		var hasJsxRuntime = !! window.ReactJSXRuntime;
		return ( ! hasJsxRuntime || jsxRuntimeReady ) && wpElementReady;
	}

	if ( ! patchAll() ) {
		var tries = 0;
		var timer = window.setInterval( function () {
			tries += 1;
			if ( patchAll() || tries > 40 ) {
				window.clearInterval( timer );
			}
		}, 25 );
	}
})();
