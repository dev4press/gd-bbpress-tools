import defaultConfig from '@wordpress/scripts/config/webpack.config.js';

const removeEmptyAdminScript = {
    apply( compiler ) {
        const name = 'RemoveEmptyAdminScript';
        compiler.hooks.thisCompilation.tap( name, ( compilation ) => {
            compilation.hooks.processAssets.tap( {
                name,
                stage: compiler.webpack.Compilation.PROCESS_ASSETS_STAGE_REPORT,
            }, () => {
                if ( compilation.getAsset( 'admin.js' )?.source.size() === 0 ) {
                    compilation.deleteAsset( 'admin.js' );
                }
            } );
        } );
    },
};

export default {
    ...defaultConfig,
    entry: {
        admin: './src/admin.scss',
        front: [ './src/front.js', './src/front.scss' ],
    },
    // WordPress dependencies are declared by the PHP asset registrations.
    plugins: [
        ...defaultConfig.plugins.filter( ( plugin ) =>
            ! [ 'DependencyExtractionWebpackPlugin', 'RtlCssPlugin' ].includes( plugin.constructor.name )
        ),
        removeEmptyAdminScript,
    ],
};
