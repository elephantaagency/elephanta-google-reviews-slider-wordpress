/**
 * Elephanta Review Slider – frontend slider (no dependencies).
 *
 * @package Elephanta\ReviewSlider
 */
( function () {
	'use strict';

	var i18n = window.elrsSlider || {};
	var reduceMotion = !! ( window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches );

	function t( key, fallback ) {
		return i18n[ key ] || fallback;
	}

	function initSlider( root ) {
		if ( root.getAttribute( 'data-elrs-ready' ) ) {
			return;
		}

		var viewport = root.querySelector( '.elrs-viewport' );
		var track = root.querySelector( '.elrs-track' );
		var slides = Array.prototype.slice.call( root.querySelectorAll( '.elrs-slide' ) );

		if ( ! viewport || ! track || ! slides.length ) {
			return;
		}

		root.setAttribute( 'data-elrs-ready', '1' );
		root.classList.add( 'is-ready' );

		var prev = root.querySelector( '.elrs-prev' );
		var next = root.querySelector( '.elrs-next' );
		var dotsWrap = root.querySelector( '.elrs-dots' );
		var toggle = root.querySelector( '.elrs-toggle' );
		var loop = root.getAttribute( 'data-loop' ) === '1';
		var autoplay = root.getAttribute( 'data-autoplay' ) === '1' && ! reduceMotion;
		var speed = Math.max( 2000, parseInt( root.getAttribute( 'data-speed' ), 10 ) || 5000 );

		var index = 0;
		var timer = null;
		var userPaused = false;
		var hovering = false;
		var focused = false;

		function isRtl() {
			return window.getComputedStyle( root ).direction === 'rtl';
		}

		function cssInt( name ) {
			return parseInt( window.getComputedStyle( root ).getPropertyValue( name ), 10 ) || 1;
		}

		function visibleCount() {
			var width = window.innerWidth;
			var count = cssInt( '--elrs-mobile' );
			if ( width > 991 ) {
				count = cssInt( '--elrs-desktop' );
			} else if ( width > 767 ) {
				count = cssInt( '--elrs-tablet' );
			}
			return Math.max( 1, Math.min( count, slides.length ) );
		}

		function maxIndex() {
			return Math.max( 0, slides.length - visibleCount() );
		}

		function offsetFor( i ) {
			return slides[ i ] ? slides[ i ].offsetLeft - slides[ 0 ].offsetLeft : 0;
		}

		function update() {
			var max = maxIndex();
			var visible = visibleCount();
			var scrollable = slides.length > visible;

			index = Math.max( 0, Math.min( index, max ) );
			track.style.transform = 'translate3d(' + ( -offsetFor( index ) ) + 'px,0,0)';

			slides.forEach( function ( slide, i ) {
				var shown = i >= index && i < index + visible;
				slide.classList.toggle( 'is-visible', shown );
				if ( shown ) {
					slide.removeAttribute( 'aria-hidden' );
					slide.inert = false;
				} else {
					slide.setAttribute( 'aria-hidden', 'true' );
					slide.inert = true;
				}
			} );

			if ( prev ) {
				prev.hidden = ! scrollable;
				prev.disabled = ! loop && index === 0;
			}
			if ( next ) {
				next.hidden = ! scrollable;
				next.disabled = ! loop && index >= max;
			}
			if ( toggle ) {
				toggle.hidden = ! scrollable || ! autoplay;
			}
			if ( dotsWrap ) {
				dotsWrap.hidden = ! scrollable;
				Array.prototype.forEach.call( dotsWrap.children, function ( dot, i ) {
					var active = i === index;
					dot.classList.toggle( 'is-active', active );
					if ( active ) {
						dot.setAttribute( 'aria-current', 'true' );
					} else {
						dot.removeAttribute( 'aria-current' );
					}
				} );
			}
		}

		function renderDots() {
			if ( ! dotsWrap ) {
				return;
			}
			var pages = maxIndex() + 1;
			if ( dotsWrap.children.length === pages ) {
				return;
			}
			dotsWrap.innerHTML = '';
			for ( var i = 0; i < pages; i++ ) {
				var dot = document.createElement( 'button' );
				dot.type = 'button';
				dot.className = 'elrs-dot';
				dot.setAttribute( 'aria-label', t( 'goTo', 'Go to slide %d' ).replace( '%d', i + 1 ) );
				dot.addEventListener( 'click', goTo.bind( null, i ) );
				dotsWrap.appendChild( dot );
			}
		}

		function goTo( i ) {
			index = i;
			update();
			start();
		}

		function move( direction ) {
			var max = maxIndex();
			if ( ! max ) {
				return;
			}
			index += direction;
			if ( index > max ) {
				index = loop ? 0 : max;
			}
			if ( index < 0 ) {
				index = loop ? max : 0;
			}
			update();
			start();
		}

		function stop() {
			if ( timer ) {
				window.clearInterval( timer );
				timer = null;
			}
		}

		function start() {
			stop();
			if ( ! autoplay || userPaused || hovering || focused || slides.length <= visibleCount() ) {
				return;
			}
			timer = window.setInterval( function () {
				if ( document.hidden ) {
					return;
				}
				if ( index >= maxIndex() ) {
					goTo( 0 );
				} else {
					move( 1 );
				}
			}, speed );
		}

		function setPaused( paused ) {
			userPaused = paused;
			if ( toggle ) {
				toggle.classList.toggle( 'is-paused', paused );
				toggle.setAttribute( 'aria-label', paused ? t( 'play', 'Start autoplay' ) : t( 'pause', 'Pause autoplay' ) );
			}
			start();
		}

		function checkClamp() {
			slides.forEach( function ( slide ) {
				var text = slide.querySelector( '.elrs-text--clamped' );
				var more = slide.querySelector( '.elrs-read-more' );
				if ( ! text || ! more || text.classList.contains( 'is-expanded' ) ) {
					return;
				}
				more.hidden = text.scrollHeight <= text.clientHeight + 2;
			} );
		}

		// Controls.
		if ( prev ) {
			prev.addEventListener( 'click', function () {
				move( -1 );
			} );
		}
		if ( next ) {
			next.addEventListener( 'click', function () {
				move( 1 );
			} );
		}
		if ( toggle ) {
			toggle.addEventListener( 'click', function () {
				setPaused( ! userPaused );
			} );
		}

		// Keyboard: arrow keys while focus is inside the slider.
		root.addEventListener( 'keydown', function ( event ) {
			if ( event.key !== 'ArrowLeft' && event.key !== 'ArrowRight' ) {
				return;
			}
			var forward = event.key === 'ArrowRight';
			if ( isRtl() ) {
				forward = ! forward;
			}
			event.preventDefault();
			move( forward ? 1 : -1 );
		} );

		// Pause while hovered or focused.
		root.addEventListener( 'mouseenter', function () {
			hovering = true;
			stop();
		} );
		root.addEventListener( 'mouseleave', function () {
			hovering = false;
			start();
		} );
		root.addEventListener( 'focusin', function () {
			focused = true;
			stop();
		} );
		root.addEventListener( 'focusout', function ( event ) {
			if ( ! root.contains( event.relatedTarget ) ) {
				focused = false;
				start();
			}
		} );

		// Swipe / drag.
		var pointerId = null;
		var startX = 0;
		var deltaX = 0;
		var baseOffset = 0;
		var dragging = false;
		var suppressClick = false;

		viewport.addEventListener( 'pointerdown', function ( event ) {
			if ( ( event.pointerType === 'mouse' && event.button !== 0 ) || slides.length <= visibleCount() ) {
				return;
			}
			pointerId = event.pointerId;
			startX = event.clientX;
			deltaX = 0;
			dragging = false;
			baseOffset = -offsetFor( index );
		} );

		viewport.addEventListener( 'pointermove', function ( event ) {
			if ( pointerId !== event.pointerId ) {
				return;
			}
			deltaX = event.clientX - startX;
			if ( ! dragging ) {
				if ( Math.abs( deltaX ) < 8 ) {
					return;
				}
				dragging = true;
				stop();
				track.classList.add( 'is-dragging' );
				try {
					viewport.setPointerCapture( event.pointerId );
				} catch ( e ) {}
			}
			track.style.transform = 'translate3d(' + ( baseOffset + deltaX ) + 'px,0,0)';
		} );

		function endDrag( event ) {
			if ( pointerId !== event.pointerId ) {
				return;
			}
			pointerId = null;
			if ( ! dragging ) {
				return;
			}
			dragging = false;
			track.classList.remove( 'is-dragging' );
			suppressClick = true;
			window.setTimeout( function () {
				suppressClick = false;
			}, 0 );

			if ( Math.abs( deltaX ) > 50 && event.type !== 'pointercancel' ) {
				var direction = deltaX < 0 ? 1 : -1;
				move( isRtl() ? -direction : direction );
			} else {
				update();
				start();
			}
		}

		viewport.addEventListener( 'pointerup', endDrag );
		viewport.addEventListener( 'pointercancel', endDrag );
		viewport.addEventListener( 'click', function ( event ) {
			if ( suppressClick ) {
				event.preventDefault();
				event.stopPropagation();
			}
		}, true );
		viewport.addEventListener( 'dragstart', function ( event ) {
			event.preventDefault();
		} );

		// Read more / less.
		slides.forEach( function ( slide ) {
			var text = slide.querySelector( '.elrs-text--clamped' );
			var more = slide.querySelector( '.elrs-read-more' );
			if ( ! text || ! more ) {
				return;
			}
			more.addEventListener( 'click', function () {
				var expanded = text.classList.toggle( 'is-expanded' );
				more.textContent = expanded ? t( 'readLess', 'Read less' ) : t( 'readMore', 'Read more' );
				more.setAttribute( 'aria-expanded', expanded ? 'true' : 'false' );
			} );
		} );

		// Google photo URLs can expire: fall back to the reviewer's initial.
		Array.prototype.forEach.call( root.querySelectorAll( '.elrs-avatar img' ), function ( img ) {
			function fallback() {
				var span = document.createElement( 'span' );
				span.setAttribute( 'aria-hidden', 'true' );
				span.textContent = ( Array.from( img.alt || '?' )[ 0 ] || '?' ).toUpperCase();
				img.parentNode.replaceChild( span, img );
			}
			if ( img.complete && ! img.naturalWidth ) {
				fallback();
			} else {
				img.addEventListener( 'error', fallback );
			}
		} );

		var resizeTimer = null;
		window.addEventListener( 'resize', function () {
			window.clearTimeout( resizeTimer );
			resizeTimer = window.setTimeout( function () {
				renderDots();
				update();
				checkClamp();
				start();
			}, 150 );
		} );

		window.addEventListener( 'load', checkClamp );

		renderDots();
		update();
		window.requestAnimationFrame( checkClamp );
		start();
	}

	function init() {
		Array.prototype.forEach.call( document.querySelectorAll( '.elrs-reviews' ), initSlider );
	}

	window.elrsInitSliders = init;

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
}() );
