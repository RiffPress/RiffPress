/**
 * What left the repository's automation stopped without a sound, held so it can't again. From
 * December 2 GitHub no longer started pull_request_target workflows in a public repository, and
 * three of them ended in startup_failure for weeks: Dependabot's auto-merge, the required title
 * check and preview cleanup. And a lockfile Dependabot didn't watch kept a high advisory open with
 * no pull request to fix it. Run by `node --test .github/scripts/*.test.js`.
 */
const { test } = require( 'node:test' );
const assert = require( 'node:assert/strict' );
const { execFileSync } = require( 'node:child_process' );
const fs = require( 'node:fs' );
const path = require( 'node:path' );

const ROOT = path.join( __dirname, '..', '..' );
const WORKFLOWS = path.join( ROOT, '.github', 'workflows' );

test( 'no workflow is started by pull_request_target, which GitHub no longer starts here', () => {
	const found = fs
		.readdirSync( WORKFLOWS )
		.filter( ( f ) => /\.ya?ml$/.test( f ) )
		.filter( ( f ) => /^\s*pull_request_target\s*:/m.test( fs.readFileSync( path.join( WORKFLOWS, f ), 'utf8' ) ) );
	assert.deepEqual( found, [], 'use pull_request, or workflow_run for what needs the repository\'s own token on a fork\'s pull request' );
} );

// Each lockfile's ecosystem, as dependabot.yml names it.
const ECOSYSTEM = { 'package-lock.json': 'npm', 'composer.lock': 'composer' };

test( 'Dependabot watches every lockfile the repository keeps', () => {
	const config = fs.readFileSync( path.join( ROOT, '.github', 'dependabot.yml' ), 'utf8' );
	const watched = new Set(
		[ ...config.matchAll( /package-ecosystem:\s*"([^"]+)"\s*\n\s*directory:\s*"([^"]+)"/g ) ].map( ( m ) => `${ m[ 1 ] } ${ m[ 2 ] }` )
	);
	assert.ok( watched.has( 'npm /' ), 'dependabot.yml is where this test looks for it' );
	const lockfiles = execFileSync( 'git', [ 'ls-files', '--', ...Object.keys( ECOSYSTEM ).flatMap( ( f ) => [ f, `**/${ f }` ] ) ], { cwd: ROOT, encoding: 'utf8' } )
		.split( '\n' )
		.filter( Boolean );
	const missing = lockfiles
		.map( ( file ) => `${ ECOSYSTEM[ path.basename( file ) ] } /${ path.dirname( file ) === '.' ? '' : path.dirname( file ) }` )
		.filter( ( entry ) => ! watched.has( entry ) );
	assert.deepEqual( missing, [], 'each needs an entry in .github/dependabot.yml' );
} );
