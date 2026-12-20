#!/usr/bin/env node
/**
 * Says when a workflow could not start. GitHub records a run that never started as
 * startup_failure and tells no one: from December 2 three workflows ended that way on every pull
 * request for weeks, and the only sign was pull requests that stopped merging. Each run looks at
 * the last day's runs, and a workflow whose newest run could not start is listed on one open
 * `workflow-health` issue, as a comment, or opens it. One that has started since says nothing, so
 * a cause already fixed is not reported; close the issue once the cause is fixed.
 *
 * Usage: node .github/scripts/workflow-health.js [--since=<ISO date>] [--dry-run]
 * Defaults to the last 24 hours. Needs GH_TOKEN and GITHUB_REPOSITORY.
 */
const { execFileSync } = require( 'node:child_process' );

const LABEL = 'workflow-health';

/**
 * The workflows whose newest run could not start, one line each with that run, by workflow.
 *
 * @param {Array<Object>} runs Workflow runs, as the REST API lists them.
 * @return {string[]} Markdown list items.
 */
function stalled( runs ) {
	const newest = new Map();
	for ( const r of runs ) {
		const key = r.path || r.name;
		if ( ! newest.has( key ) || String( r.created_at ) > String( newest.get( key ).created_at ) ) {
			newest.set( key, r );
		}
	}
	return [ ...newest.values() ]
		.filter( ( r ) => r.conclusion === 'startup_failure' )
		.sort( ( a, b ) => String( a.path || a.name ).localeCompare( String( b.path || b.name ) ) )
		.map( ( r ) => {
			const failed = runs.filter( ( o ) => ( o.path || o.name ) === ( r.path || r.name ) && o.conclusion === 'startup_failure' ).length;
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
	const lines = stalled( runs );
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
	const open = JSON.parse( gh( [ 'issue', 'list', '--label', LABEL, '--state', 'open', '--json', 'number', '--limit', '1' ] ) );
	gh( [ 'issue', ...where( open ), '--body-file', '-' ], text );
}

if ( require.main === module ) {
	main( process.argv.slice( 2 ) );
}

module.exports = { stalled, body, where };
