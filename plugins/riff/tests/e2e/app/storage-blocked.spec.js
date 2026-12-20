/**
 * Where a site's policy blocks the browser's storage (cookies blocked for the site, or a sandboxed
 * frame), merely reaching localStorage or sessionStorage throws. The player and the Listen app reach
 * it only through read(), write() and drop() in the player's helpers, which do so inside their own
 * try, so the app still opens, plays and searches, remembering nothing.
 */
const { test, expect } = require( '@wordpress/e2e-test-utils-playwright' );
const { own } = require( '../helpers/own' );
const { playing, appSite } = require( '../helpers/site' );

const made = own();
let pageUrl;

test.beforeAll( async ( { requestUtils } ) => {
	( { pageUrl } = await appSite( made, requestUtils ) );
} );

test.afterAll( async ( { requestUtils } ) => {
	await made.cleanUp( requestUtils );
} );

// A visitor, so no admin bar's scripts reach for storage of their own.
test.use( { storageState: { cookies: [], origins: [] } } );

test( 'with storage blocked, the app opens, plays an album and searches, and none of Riff\'s scripts throws', async ( {
	page,
} ) => {
	await page.addInitScript( () => {
		for ( const name of [ 'localStorage', 'sessionStorage' ] ) {
			Object.defineProperty( window, name, {
				configurable: true,
				get() {
					throw new DOMException( 'The operation is insecure.', 'SecurityError' );
				},
			} );
		}
	} );
	const thrown = [];
	page.on( 'pageerror', ( error ) => {
		if ( /\/plugins\/riff\//.test( error.stack || '' ) ) {
			thrown.push( error.message );
		}
	} );

	await page.goto( pageUrl );
	// The block is in place: the page itself cannot reach storage.
	expect( await page.evaluate( () => {
		try {
			return Boolean( window.localStorage );
		} catch {
			return 'blocked';
		}
	} ) ).toBe( 'blocked' );

	await page.locator( '.riff-app-tab', { hasText: 'Albums' } ).click();
	await page
		.locator( '.riff-card[data-riff-album]', { hasText: 'Compositions' } )
		.first()
		.locator( '.riff-card-link' )
		.click();
	await page.locator( '[data-riff-app-action="play"]' ).click();
	await expect.poll( async () => ( await playing( page ) ).paused ).toBe( false );

	const search = page.locator( '.riff-app-search input' );
	await search.fill( 'Trombone' );
	await search.press( 'Enter' );
	await expect( page ).toHaveURL( /riff_search=Trombone/ );
	await expect( page.locator( '.riff-row', { hasText: 'Trombone Detritus' } ).first() ).toBeVisible();

	expect( thrown ).toEqual( [] );
} );
