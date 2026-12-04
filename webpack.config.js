const path = require( 'path' );
const [ scriptConfig, moduleConfig ] = require( '@wordpress/scripts/config/webpack.config' );

module.exports = [
	{
		...scriptConfig,
		entry: {
			admin: path.resolve( __dirname, 'src/admin/index.js' ),
			frontend: path.resolve( __dirname, 'src/frontend/main.js' ),
			tracking: path.resolve( __dirname, 'src/frontend/tracking.js' ),
		},
	},
	{
		...moduleConfig,
		entry: {
			'modules/interactivity-filter': path.resolve(
				__dirname,
				'src/frontend/interactivity-filter.js'
			),
		},
	},
];
