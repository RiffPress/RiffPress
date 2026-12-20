/**
 * apt-mirror.sh sets aside the package sources that aren't Ubuntu's before a job installs system
 * packages, because apt-get update fails when any one source refuses, and these jobs install only
 * Ubuntu's packages. Run against a made-up sources directory.
 */
const { test } = require( 'node:test' );
const assert = require( 'node:assert/strict' );
const { execFileSync } = require( 'node:child_process' );
const fs = require( 'node:fs' );
const os = require( 'node:os' );
const path = require( 'node:path' );

const script = path.join( __dirname, 'apt-mirror.sh' );

test( "a source that isn't Ubuntu's is set aside, and Ubuntu's are kept", () => {
	const dir = fs.mkdtempSync( path.join( os.tmpdir(), 'apt-sources-' ) );
	try {
		const sources = {
			// The hosted runner's own source reads its mirrors from a list.
			'ubuntu.sources': 'Types: deb\nURIs: mirror+file:/etc/apt/apt-mirrors.txt\nSuites: noble noble-updates\n',
			'archive.list': 'deb http://archive.ubuntu.com/ubuntu noble main\n',
			'microsoft-prod.list': 'deb [arch=amd64] https://packages.microsoft.com/ubuntu/24.04/prod noble main\n',
			'azure-cli.sources': 'Types: deb\nURIs: https://packages.microsoft.com/repos/azure-cli/\nSuites: noble\n',
			// A host that only starts like Ubuntu's is not Ubuntu's.
			'lookalike.list': 'deb https://ubuntu.com.example.org/ubuntu noble main\n',
		};
		for ( const [ name, text ] of Object.entries( sources ) ) {
			fs.writeFileSync( path.join( dir, name ), text );
		}
		const run = () =>
			execFileSync( 'bash', [ script ], {
				env: { ...process.env, APT_SOURCES_DIR: dir, APT_MIRRORS_LIST: path.join( dir, 'no-such-list' ) },
				encoding: 'utf8',
			} );
		const out = run();
		assert.deepEqual( fs.readdirSync( dir ).sort(), [
			'archive.list',
			'azure-cli.sources.disabled',
			'lookalike.list.disabled',
			'microsoft-prod.list.disabled',
			'ubuntu.sources',
		] );
		assert.match( out, /microsoft-prod\.list is not Ubuntu's/ );
		// A second run finds nothing left to set aside.
		assert.doesNotMatch( run(), /is not Ubuntu's/ );
	} finally {
		fs.rmSync( dir, { recursive: true, force: true } );
	}
} );

test( "an image whose sources don't read as Ubuntu's keeps them all", () => {
	const dir = fs.mkdtempSync( path.join( os.tmpdir(), 'apt-sources-' ) );
	try {
		fs.writeFileSync( path.join( dir, 'mirror.list' ), 'deb https://mirror.example.org/ubuntu noble main\n' );
		const out = execFileSync( 'bash', [ script ], {
			env: { ...process.env, APT_SOURCES_DIR: dir, APT_MIRRORS_LIST: path.join( dir, 'no-such-list' ) },
			encoding: 'utf8',
		} );
		assert.deepEqual( fs.readdirSync( dir ), [ 'mirror.list' ] );
		assert.match( out, /none is set aside/ );
	} finally {
		fs.rmSync( dir, { recursive: true, force: true } );
	}
} );

test( 'a runner with no sources directory is left as it is', () => {
	const out = execFileSync( 'bash', [ script ], {
		env: { ...process.env, APT_SOURCES_DIR: '/no/such/dir', APT_MIRRORS_LIST: '/no/such/list' },
		encoding: 'utf8',
	} );
	assert.match( out, /apt is left as it is/ );
} );
