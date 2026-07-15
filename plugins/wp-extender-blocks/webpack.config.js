const defaultConfig = require( '@wordpress/scripts/config/webpack.config' );
const path = require( 'path' );
const fs = require( 'fs' );

const blocksDir = path.join( __dirname, 'Blocks' );

/**
 * Recursively discover block entry points (index.js).
 *
 * @param {string} dir
 * @param {string} relativePath
 * @return {Record<string, string>}
 */
function collectBlockEntries( dir, relativePath = '' ) {
	/** @type {Record<string, string>} */
	const entries = {};

	if ( ! fs.existsSync( dir ) ) {
		return entries;
	}

	fs.readdirSync( dir, { withFileTypes: true } ).forEach( ( dirent ) => {
		if ( ! dirent.isDirectory() ) {
			return;
		}

		const folderPath = path.join( dir, dirent.name );
		const indexPath = path.join( folderPath, 'index.js' );
		const key = relativePath ? `${ relativePath }/${ dirent.name }` : dirent.name;

		if ( fs.existsSync( indexPath ) ) {
			entries[ `Blocks/${ key }/index` ] = indexPath;
		} else {
			Object.assign( entries, collectBlockEntries( folderPath, key ) );
		}
	} );

	return entries;
}

const entry = {
	global: path.resolve( __dirname, 'src/global.css' ),
	editor: path.resolve( __dirname, 'src/editor.js' ),
	...collectBlockEntries( blocksDir ),
};

module.exports = {
	...defaultConfig,
	entry,
};
