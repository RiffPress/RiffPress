/* Install: the browser's own prompt where it has one (Chrome, Edge), the steps where it has none
 * (Safari), and nothing where it cannot install (Firefox) or already has. The card waits for a
 * listener's second visit, and stays away once dismissed. */

import { read, write } from 'riff-app/helpers';

export function installOffer( ctx ) {
	const { nav } = ctx;
	let installPrompt = null;
	const ua = navigator.userAgent;
	const ios =
		/iPhone|iPad|iPod/.test( ua ) ||
		( /Macintosh/.test( ua ) && navigator.maxTouchPoints > 1 );
	const mac =
		! ios &&
		( navigator.userAgentData?.platform === 'macOS' ||
			/Macintosh/.test( ua ) );
	const safari =
		/^((?!chrome|chromium|crios|fxios|edg|android).)*safari/i.test( ua );
	const installHow = () => {
		if ( installPrompt ) {
			return 'prompt';
		}
		if ( safari ) {
			return ios ? 'ios' : 'mac';
		}
		return '';
	};
	const stored = ( key, value ) => {
		if ( value !== undefined ) {
			write( 'local', key, value );
		}
		return read( 'local', key );
	};
	let visits = Number( stored( 'riff-visits' ) ) || 0;
	// A visit counts once its mark is kept, so a tab that cannot keep one never counts each page as a visit.
	if ( ! read( 'session', 'riff-visit' ) && write( 'session', 'riff-visit', '1' ) ) {
		visits = Number( stored( 'riff-visits', String( visits + 1 ) ) );
	}
	function installShow() {
		const offer = nav?.querySelector( '[data-riff-install]' );
		if ( ! offer ) {
			return;
		}
		// A site icon whose file is gone shows Riff's own, not a broken image.
		const icon = offer.querySelector( 'img[data-riff-fallback]' );
		if ( icon && ! icon.dataset.riffWatched ) {
			icon.dataset.riffWatched = '1';
			const fall = () => {
				if ( icon.src !== icon.dataset.riffFallback ) {
					icon.src = icon.dataset.riffFallback;
				}
			};
			icon.addEventListener( 'error', fall, { once: true } );
			if ( icon.complete && ! icon.naturalWidth ) {
				fall();
			}
		}
		// Where it would live: a phone's Home Screen, a Mac's Dock, or another computer's. Add's
		// name says it too.
		const screen =
			ios || window.matchMedia( '(pointer: coarse)' ).matches
				? 'phone'
				: mac
				? 'mac'
				: 'computer';
		for ( const why of offer.querySelectorAll( '[data-riff-install-why]' ) ) {
			why.hidden = why.dataset.riffInstallWhy !== screen;
			if ( ! why.hidden && why.dataset.riffInstallLabel ) {
				offer
					.querySelector( '[data-riff-app-action="install"]' )
					?.setAttribute( 'aria-label', why.dataset.riffInstallLabel );
			}
		}
		offer.hidden =
			window.matchMedia(
				'(display-mode: standalone), (display-mode: window-controls-overlay)'
			).matches ||
			!! stored( 'riff-install-dismissed' ) ||
			visits < 2 ||
			! installHow();
	}
	window.addEventListener( 'beforeinstallprompt', ( e ) => {
		e.preventDefault();
		installPrompt = e;
		installShow();
	} );
	window.addEventListener( 'appinstalled', () => {
		installPrompt = null;
		stored( 'riff-install-dismissed', '1' );
		installShow();
	} );
	installShow();
	function install( action ) {
		const offer = action.closest( '[data-riff-install]' );
		if ( action.dataset.riffAppAction === 'install-dismiss' ) {
			stored( 'riff-install-dismissed', '1' );
			installShow();
			// The card is gone with the focus in it: the bar it sat in takes it.
			[ ...( nav?.querySelectorAll( 'a[href], button, input' ) || [] ) ]
				.find( ( el ) => el.checkVisibility() )
				?.focus();
			return;
		}
		if ( installPrompt ) {
			installPrompt.prompt();
			installPrompt.userChoice.finally( () => {
				installPrompt = null;
				installShow();
			} );
			return;
		}
		// Safari: the steps take the button's place, and the line's.
		const how = offer?.querySelector(
			`[data-riff-install-how="${ installHow() }"]`
		);
		if ( how ) {
			how.hidden = false;
			action.hidden = true;
			for ( const why of offer.querySelectorAll(
				'[data-riff-install-why]'
			) ) {
				why.hidden = true;
			}
			// The steps replace the focused button, so they take the focus and are read.
			how.tabIndex = -1;
			how.focus();
		}
	}

	return { installShow, install };
}
