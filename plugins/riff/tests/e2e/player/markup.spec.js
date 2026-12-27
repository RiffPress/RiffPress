/**
 * What the player trusts of a page: marks written into a post are taken out as it is rendered, the page's data and the player's own element are the ones WordPress printed whatever else has their ids, and the account's nonce and a pass go to this site only.
 * Runs in desktop Chromium and in Chromium at an iPhone's size; the tests tagged `@smoke` also run in WebKit (see playwright.config.js).
 */
const { test, expect } = require( '@wordpress/e2e-test-utils-playwright' );
const { own } = require( '../helpers/own' );
const { FIXTURES, FILES } = require( '../helpers/site' );
const path = require( 'node:path' );

const FILE = path.join( FIXTURES, FILES[ 1 ] );

const made = own();
let url;

// Riff's marks as a post could carry them: a page's data naming a module to load, a player, a
// Listen app and a track.
const WRITTEN =
	'<pre id="riff-data">{"assets":{"app":"data:text/javascript,window.__riffMarkup=1"},"brand":{"name":"Not Riff"}}</pre>' +
	'<div data-riff-app data-riff-rest="https://elsewhere.example/" data-riff-page="https://elsewhere.example/"><div data-riff-app-view></div></div>' +
	'<div id="riff" class="riff" hidden></div>' +
	'<figure data-riff-track="{&quot;locked&quot;:true,&quot;unlock&quot;:&quot;javascript:void(window.__riffMarkup=2)&quot;,&quot;title&quot;:&quot;Not a track&quot;}"></figure>';

test.beforeAll( async ( { requestUtils } ) => {
	const audio = await made.media( requestUtils, FILE );
	const block = `<!-- wp:audio {"id":${ audio.id }} --><figure class="wp-block-audio"><audio controls src="${ audio.source_url }"></audio></figure><!-- /wp:audio -->`;
	const post = await made.post( requestUtils, {
		title: `Riff markup e2e ${ Date.now() }`,
		status: 'publish',
		content: `<!-- wp:html -->${ WRITTEN }<!-- /wp:html -->${ block }`,
	} );
	url = post.link;
} );

test.afterAll( async ( { requestUtils } ) => {
	await made.cleanUp( requestUtils );
} );

test.describe( 'Player', () => {
	test( 'marks written into a post are taken out of the page', async ( {
		page,
	} ) => {
		await page.goto( url );
		await expect( page.locator( '[id="riff-data"]' ) ).toHaveCount( 1 );
		await expect( page.locator( '[id="riff"]' ) ).toHaveCount( 1 );
		await expect( page.locator( '[data-riff-app]' ) ).toHaveCount( 0 );
		await expect( page.locator( '[data-riff-track]' ) ).toHaveCount( 1 );
		await expect( page.locator( '.riff-row' ) ).toHaveCount( 1 );
		expect( await page.evaluate( () => window.__riffMarkup ) ).toBeUndefined();
	} );

	test( 'data and a player that are not WordPress’s are not the page’s', async ( {
		page,
	} ) => {
		// Past the server, as a theme or another plugin might print them: ahead of Riff's own.
		await page.route( url, async ( route ) => {
			const response = await route.fetch();
			const html = await response.text();
			await route.fulfill( {
				response,
				body: html.replace( /<body[^>]*>/, ( body ) => body + WRITTEN ),
			} );
		} );
		await page.goto( url );
		await expect( page.locator( '[id="riff-data"]' ) ).toHaveCount( 2 );
		await expect( page.locator( '[id="riff"]' ) ).toHaveCount( 2 );

		await page.locator( '.riff-row' ).last().click();
		// The player WordPress printed is the one that plays; the other stays as it was written.
		await expect(
			page.locator( 'script#riff-data ~ #riff .riff-bar' )
		).toBeVisible();
		await expect(
			page.locator( 'script#riff-data ~ #riff' )
		).toHaveAttribute( 'data-playing', 'true' );
		const written = page.locator( 'pre#riff-data ~ #riff' ).first();
		await expect( written ).toBeHidden();
		await expect( written ).not.toHaveAttribute( 'data-playing' );
		expect( await page.evaluate( () => window.__riffMarkup ) ).toBeUndefined();
	} );

	test( 'the nonce and a pass go to this site and to no other', async ( {
		page,
	} ) => {
		await page.goto( `${ url }${ url.includes( '?' ) ? '&' : '?' }riff-pass=e2e` );
		const sent = {};
		await page.route( '**/riff-markup-probe*', ( route ) => {
			const u = new URL( route.request().url() );
			sent[ u.origin === new URL( url ).origin ? 'ours' : 'theirs' ] =
				route.request().headers();
			return route.fulfill( {
				json: {},
				headers: { 'Access-Control-Allow-Origin': '*' },
			} );
		} );
		await page.evaluate( async () => {
			await window.riffInternal.request( '/riff-markup-probe' );
			await window.riffInternal
				.request( 'https://elsewhere.example/riff-markup-probe' )
				.catch( () => {} );
		} );
		expect( sent.ours[ 'x-wp-nonce' ] ).toBeTruthy();
		expect( sent.ours[ 'x-riff-pass' ] ).toBe( 'e2e' );
		expect( sent.theirs ).toBeTruthy();
		expect( sent.theirs[ 'x-wp-nonce' ] ).toBeUndefined();
		expect( sent.theirs[ 'x-riff-pass' ] ).toBeUndefined();
	} );
} );
