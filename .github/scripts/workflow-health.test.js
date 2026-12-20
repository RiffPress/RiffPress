'use strict';

const { test } = require( 'node:test' );
const assert = require( 'node:assert/strict' );

const { stalled, body, where } = require( './workflow-health.js' );

const run = ( over ) => ( {
	name: 'Lint Pull Request',
	html_url: 'https://github.com/RiffPress/RiffPress/actions/runs/1',
	event: 'pull_request_target',
	head_branch: 'fix/x',
	created_at: '2026-12-14T15:57:00Z',
	conclusion: 'success',
	...over,
} );

test( 'a workflow whose newest run could not start is listed once, with how many could not', () => {
	const lines = stalled( [
		run( { conclusion: 'startup_failure', path: '.github/workflows/lint-pr.yml', html_url: 'https://github.com/RiffPress/RiffPress/actions/runs/2' } ),
		run( { conclusion: 'startup_failure', path: '.github/workflows/lint-pr.yml', created_at: '2026-12-14T16:30:00Z', html_url: 'https://github.com/RiffPress/RiffPress/actions/runs/4' } ),
		run( { conclusion: 'failure', path: '.github/workflows/e2e.yml', name: 'E2E' } ),
	] );
	assert.deepEqual( lines, [
		'- [Lint Pull Request](https://github.com/RiffPress/RiffPress/actions/runs/4), on `pull_request_target` for `fix/x`, 2026-12-14 16:30 UTC; 2 runs in the window could not start',
	] );
	assert.match( body( lines, '2026-12-14T00:00:00.000Z' ), /could not start \(`startup_failure`\)[\s\S]*runs\/4/ );
} );

test( 'a workflow that has started since its last failure to start says nothing, nor does a day with none', () => {
	assert.deepEqual(
		stalled( [
			run( { conclusion: 'startup_failure', path: '.github/workflows/lint-pr.yml' } ),
			run( { conclusion: 'success', path: '.github/workflows/lint-pr.yml', event: 'pull_request', created_at: '2026-12-20T19:05:00Z' } ),
		] ),
		[]
	);
	assert.deepEqual( stalled( [ run( { path: 'a.yml' } ), run( { conclusion: 'cancelled', path: 'b.yml' } ) ] ), [] );
} );

test( 'while a workflow-health issue is open, the list is a comment on it; with none, a new issue', () => {
	assert.deepEqual( where( [ { number: 1200 } ] ), [ 'comment', '1200' ] );
	assert.deepEqual( where( [] ), [ 'create', '--title', 'A workflow could not start', '--label', 'workflow-health' ] );
} );
