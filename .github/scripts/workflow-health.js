#!/usr/bin/env node
/**
 * Says when a workflow could not start. GitHub records a run that never started as
 * startup_failure and tells no one: from December 2 three workflows ended that way on every pull
 * request for weeks, and the only sign was pull requests that stopped merging. Each run looks at
 * the last day's runs, and a workflow whose newest run for an event could not start is listed on
 * one open `workflow-health` issue, as a comment, or opens it. One that has started since for that
 * event says nothing, so a cause already fixed is not reported, and a run already on the issue is
 * not listed again; close the issue once the cause is fixed.
 *
 * Usage: node .github/scripts/workflow-health.js [--since=<ISO date>] [--dry-run]
 * Defaults to the last 24 hours. Needs GH_TOKEN and GITHUB_REPOSITORY.
 */
const { execFileSync } = require( 'node:child_process' );
const fs = require( 'node:fs' );
const path = require( 'node:path' );

const LABEL = 'workflow-health';

/**
 * The workflows whose newest run for an event could not start, one line each with that run, by
 * workflow, leaving out runs already reported.
 *
 * @param {Array<Object>}                runs     Workflow runs, as the REST API lists them.
 * @param {string}                       reported What the open workflow-health issue already says.
 * @param {(run: Object) => boolean}     current  Whether the default branch's copy of the run's
 *                                                workflow still starts on its event; a run on a
 *                                                trigger since removed is history, not a fault.
 * @return {string[]} Markdown list items.
 */
function stalled( runs, reported = '', current = () => true ) {
	const key = ( r ) => `${ r.path || r.name } ${ r.event }`;
	const newest = new Map();
	for ( const r of runs ) {
		if ( ! newest.has( key( r ) ) || String( r.created_at ) > String( newest.get( key( r ) ).created_at ) ) {
			newest.set( key( r ), r );
		}
	}
	return [ ...newest.values() ]
		.filter( ( r ) => r.conclusion === 'startup_failure' && ! reported.includes( r.html_url ) && current( r ) )
		.sort( ( a, b ) => key( a ).localeCompare( key( b ) ) )
		.map( ( r ) => {
			const failed = runs.filter( ( o ) => key( o ) === key( r ) && o.conclusion === 'startup_failure' ).length;
			return `- [${ r.name || r.path }](${ r.html_url }), on \`${ r.event }\`${ r.head_branch ? ` for \`${ r.head_branch }\`` : '' }, ${ String( r.created_at ).slice( 0, 16 ).replace( 'T', ' ' ) } UTC; ${ failed } ${ failed === 1 ? 'run' : 'runs' } in the window could not start`;
		} );
}

/**
 * The comment or issue body.
 *
 * @param {string[]} lines From stalled().
 * @param {string}   since ISO date the window starts.
 * @return {string} Markdown.
 */
function body( lines, since ) {
	return [
		`The newest run of each of these workflows since ${ since } could not start (\`startup_failure\`): GitHub never ran a job, so a required check from it never reports and its pull request waits. The run page says why; a workflow GitHub no longer starts, a policy, or a syntax error actionlint missed are the usual causes.`,
		'',
		...lines,
	].join( '\n' );
}

/**
 * Where the list goes: a comment on the open workflow-health issue, or a new one.
 *
 * @param {Array<{number: number}>} open The open workflow-health issues, newest first.
 * @return {string[]} The gh issue subcommand and its arguments, before the body.
 */
function where( open ) {
	if ( open.length && Number.isInteger( open[ 0 ].number ) ) {
		return [ 'comment', String( open[ 0 ].number ) ];
	}
	return [ 'create', '--title', 'A workflow could not start', '--label', LABEL ];
}

/**
 * Whether the default branch's copy of a run's workflow still starts on the run's event, read
 * from the checkout. A workflow that is gone, or no longer names the event, does not.
 *
 * @param {Object} run A workflow run.
 * @return {boolean} Whether its event is still a trigger.
 */
function stillTriggers( run ) {
	const file = path.join( __dirname, '..', '..', String( run.path || '' ).replace( /@.*$/, '' ) );
	if ( ! /^\.github\/workflows\/[\w.-]+\.ya?ml/.test( String( run.path || '' ) ) || ! fs.existsSync( file ) ) {
		return false;
	}
	const text = fs.readFileSync( file, 'utf8' );
	const event = String( run.event || '' ).replace( /[^\w-]/g, '' );
	return new RegExp( `^\\s*-?\\s*${ event }\\s*:|^on:.*\\b${ event }\\b`, 'm' ).test( text );
}

function gh( args, input ) {
	return execFileSync( 'gh', args, { encoding: 'utf8', input, maxBuffer: 64 * 1024 * 1024 } );
}

function main( argv ) {
	const dry = argv.includes( '--dry-run' );
	const sinceArg = argv.find( ( a ) => a.startsWith( '--since=' ) );
	const since = sinceArg ? new Date( sinceArg.slice( 8 ) ).toISOString() : new Date( Date.now() - 864e5 ).toISOString();
	const repo = process.env.GITHUB_REPOSITORY;
	if ( ! /^[\w.-]+\/[\w.-]+$/.test( repo || '' ) ) {
		throw new Error( 'GITHUB_REPOSITORY is missing' );
	}
	// Only the fields this reads, picked by gh as it pages, so a busy day's runs stay small.
	const runs = gh( [
		'api',
		'--paginate',
		`repos/${ repo }/actions/runs?created=>=${ since }&per_page=100`,
		'--jq',
		'.workflow_runs[] | {name, path, html_url, event, head_branch, created_at, conclusion}',
	] )
		.split( '\n' )
		.filter( Boolean )
		.map( ( line ) => JSON.parse( line ) );
	const open = JSON.parse( gh( [ 'issue', 'list', '--label', LABEL, '--state', 'open', '--json', 'number', '--limit', '1' ] ) );
	const reported = open.length ? gh( [ 'issue', 'view', String( open[ 0 ].number ), '--json', 'body,comments', '--jq', '[.body, .comments[].body] | join("\\n")' ] ) : '';
	const lines = stalled( runs, reported, stillTriggers );
	process.stdout.write( `workflow-health: of ${ runs.length } runs since ${ since }, ${ lines.length } workflows' newest could not start\n` );
	if ( ! lines.length ) {
		return;
	}
	const text = body( lines, since );
	if ( dry ) {
		process.stdout.write( text + '\n' );
		return;
	}
	gh( [ 'label', 'create', LABEL, '--color', 'B60205', '--description', 'A workflow could not start', '--force' ] );
	gh( [ 'issue', ...where( open ), '--body-file', '-' ], text );
}

if ( require.main === module ) {
	main( process.argv.slice( 2 ) );
}

module.exports = { stalled, body, where, stillTriggers };
